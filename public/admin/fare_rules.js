/*
 * fare_rules.js - CR-01: the admin changes the fare rates (api/admin/fare_rules.php).
 * Loaded after admin.js on the admin page. Every save adds a new row, so the table
 * below the form is the change history.
 */

const fareFields = {
    base_fare: 'fr-base',
    per_km_rate: 'fr-km',
    per_min_rate: 'fr-min',
    surge_multiplier: 'fr-surge',
};

function renderFareRules(data) {
    if (data.current) {
        Object.entries(fareFields).forEach(([key, id]) => {
            document.getElementById(id).value = data.current[key];
        });
    }
    const body = document.getElementById('fare-history');
    body.replaceChildren();
    data.history.forEach((rule) => {
        const row = document.createElement('tr');
        [
            rule.rule_id,
            money(rule.base_fare),
            money(rule.per_km_rate),
            money(rule.per_min_rate),
            'x' + Number(rule.surge_multiplier).toFixed(2),
            rule.updated_at,
        ].forEach((text) => {
            const cell = document.createElement('td');
            cell.textContent = text;
            row.appendChild(cell);
        });
        body.appendChild(row);
    });
}

async function loadFareRules() {
    const result = await apiGet('/admin/fare_rules.php');
    if (result.success) {
        renderFareRules(result.data);
    }
}

document.getElementById('fare-form').addEventListener('submit', async (event) => {
    event.preventDefault();
    const body = {};
    Object.entries(fareFields).forEach(([key, id]) => {
        body[key] = Number(document.getElementById(id).value);
    });
    document.getElementById('fare-save').disabled = true;
    const result = await apiPost('/admin/fare_rules.php', body);
    document.getElementById('fare-save').disabled = false;
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    renderFareRules(result.data);
    showAlert('alert', 'Fare rates saved. New estimates use them now.', 'success');
});

loadFareRules();
