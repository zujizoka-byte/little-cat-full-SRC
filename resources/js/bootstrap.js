import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Prefer JSON responses for AJAX (validation/errors) instead of HTML redirects where applicable.
window.axios.defaults.headers.common['Accept'] = 'application/json';

// Send session cookies with same-site requests (XHR/fetch parity with browser navigations).
window.axios.defaults.withCredentials = true;

// Do not set X-CSRF-TOKEN from <meta> here: it goes stale after Inertia SPA navigations
// and Laravel prefers that header over X-XSRF-TOKEN, causing 419 Page Expired on POST.
// Axios already sends X-XSRF-TOKEN from the XSRF-TOKEN cookie (see defaults.xsrf*).
