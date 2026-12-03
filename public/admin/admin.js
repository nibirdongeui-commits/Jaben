/*
 * admin.js - admin dashboard (US-12, US-13, FR-ADM-01, FR-ADM-02).
 * See docs/design/admin-wireframe.md.
 */

const admin = requireUser('admin');
let chart = null;
let users = [];

async function loadStats() {
    const result = await apiGet('/admin/dashboard_stats.php');
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    const s = result.data;
    document.getElementById('kpi-users').textContent = s.total_users;
    document.getElementById('kpi-drivers').textContent = s.online_drivers;
    document.getElementById('kpi-rides').textContent = s.active_rides;
    document.getElementById('kpi-revenue').textContent = money(s.total_revenue);

    const labels = s.rides_per_day.map((d) => d.date.slice(5));
    const counts = s.rides_per_day.map((d) => d.count);
    if (chart) {
        chart.data.labels = labels;
        chart.data.datasets[0].data = counts;
        chart.update();
    } else {
        chart = new Chart(document.getElementById('rides-chart'), {
            type: 'bar',
            data: { labels: labels, datasets: [{ label: 'Rides', data: counts, backgroundColor: '#1B8A5A' }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
        });
    }
}

async function loadUsers() {
    const result = await apiGet('/admin/manage_users.php');
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    users = result.data;
    renderUsers();
}

function renderUsers() {
    const query = document.getElementById('search').value.trim().toLowerCase();
    const body = document.getElementById('users-body');
    body.innerHTML = '';
    users
        .filter((u) => !query || u.full_name.toLowerCase().includes(query) || u.email.toLowerCase().includes(query))
        .forEach((u) => {
            const row = document.createElement('tr');
            const cells = [u.user_id, u.full_name, u.email, u.role];
            cells.forEach((text) => {
                const td = document.createElement('td');
                td.textContent = text;   // textContent, never innerHTML, for user data
                row.appendChild(td);
            });

            const statusTd = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = 'badge ' + (u.status === 'active' ? 'bg-success' : 'bg-secondary');
            badge.textContent = u.status;
            statusTd.appendChild(badge);
            row.appendChild(statusTd);

            const actionTd = document.createElement('td');
            if (u.user_id !== admin.user_id) {
                const suspend = u.status === 'active';
                const button = document.createElement('button');
                button.className = 'btn btn-sm ' + (suspend ? 'btn-danger' : 'btn-success');
                button.textContent = suspend ? 'Suspend' : 'Reactivate';
                button.addEventListener('click', () => setStatus(u, suspend ? 'suspended' : 'active'));
                actionTd.appendChild(button);
            }
            row.appendChild(actionTd);
            body.appendChild(row);
        });
}

async function setStatus(user, status) {
    const result = await apiPost('/admin/manage_users.php', { user_id: user.user_id, status: status });
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    showAlert('alert', result.message + ': ' + user.full_name, 'success');
    await Promise.all([loadUsers(), loadStats()]);
}

document.getElementById('search').addEventListener('input', renderUsers);

loadStats();
loadUsers();
setInterval(loadStats, 10000);   // refresh the cards every 10 seconds
