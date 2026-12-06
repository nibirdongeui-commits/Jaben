/*
 * api.js - shared helpers for every Jaben page.
 *
 * - apiGet / apiPost call the PHP API and always return {success, message, data, status}.
 * - The API folder is found from the page address, so it works in any XAMPP folder name.
 * - The logged-in user is kept in sessionStorage only to show their name; the server
 *   still checks every request (NFR-SEC-04).
 */

const API_BASE = window.location.pathname.split('/public/')[0] + '/api';
const USER_KEY = 'jaben_user';

async function apiRequest(method, path, body) {
    const options = {
        method: method,
        credentials: 'include',
        headers: { 'Content-Type': 'application/json' },
    };
    if (body !== undefined) {
        options.body = JSON.stringify(body);
    }
    try {
        const response = await fetch(API_BASE + path, options);
        const json = await response.json();
        json.status = response.status;
        if (response.status === 401 && !path.startsWith('/auth/')) {
            // Session expired or not logged in: go back to the login page.
            sessionStorage.removeItem(USER_KEY);
            window.location.href = publicUrl('index.html');
        }
        return json;
    } catch (error) {
        return { success: false, message: 'Cannot reach the server. Is XAMPP running?', data: null, status: 0 };
    }
}

function apiGet(path) {
    return apiRequest('GET', path);
}

function apiPost(path, body) {
    return apiRequest('POST', path, body || {});
}

/* Address of a page inside public/, e.g. publicUrl('passenger/index.html'). */
function publicUrl(page) {
    return window.location.pathname.split('/public/')[0] + '/public/' + page;
}

/* Page for each role after login (FR-AUTH-03). */
function homePageFor(role) {
    if (role === 'driver') return publicUrl('driver/index.html');
    if (role === 'admin') return publicUrl('admin/index.html');
    return publicUrl('passenger/index.html');
}

function saveUser(user) {
    sessionStorage.setItem(USER_KEY, JSON.stringify(user));
}

function currentUser() {
    try {
        return JSON.parse(sessionStorage.getItem(USER_KEY));
    } catch (e) {
        return null;
    }
}

/* Call at the top of a protected page. Sends the user to login if needed. */
function requireUser(role) {
    const user = currentUser();
    if (!user || (role && user.role !== role)) {
        window.location.href = publicUrl('index.html');
        return null;
    }
    const nameEl = document.getElementById('user-name');
    if (nameEl) nameEl.textContent = user.full_name;
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) logoutBtn.addEventListener('click', logout);
    return user;
}

async function logout() {
    await apiPost('/auth/logout.php');
    sessionStorage.removeItem(USER_KEY);
    window.location.href = publicUrl('index.html');
}

/* Money is always shown as "৳ 167.70" (NFR-USE-02). */
function money(amount) {
    return '৳ ' + Number(amount).toFixed(2);
}

/* Shows a Bootstrap alert inside the element with the given id. */
function showAlert(elementId, message, type) {
    const el = document.getElementById(elementId);
    if (!el) return;
    el.className = 'alert alert-' + (type || 'danger');
    el.textContent = message;
    el.classList.remove('d-none');
    if (type === 'success') {
        setTimeout(() => el.classList.add('d-none'), 3000);
    }
}

function hideAlert(elementId) {
    const el = document.getElementById(elementId);
    if (el) el.classList.add('d-none');
}
