// Simple route helper function
export function route(name, params = {}) {
    // Define routes manually for now
    const routes = {
        'dashboard': '/',
        'quizzes.index': '/quizzes',
        'quizzes.show': (id) => `/quizzes/${id}`,
        'quizzes.start': (id) => `/quizzes/${id}/start`,
        'quizzes.submit': (id) => `/quizzes/${id}/submit`,
        'profile.edit': '/profile',
        'login': '/login',
        'register': '/register',
    };

    const route = routes[name];

    if (typeof route === 'function') {
        return route(params);
    }

    if (typeof route === 'string') {
        return route;
    }

    // Fallback - construct URL from name and params
    let url = `/${name}`;
    if (params && Object.keys(params).length > 0) {
        const queryString = new URLSearchParams(params).toString();
        url += `?${queryString}`;
    }

    return url;
}
