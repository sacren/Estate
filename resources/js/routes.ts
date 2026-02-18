/**
 * Route helper functions for generating URLs
 * Mirrors Laravel's route() helper functionality
 */

type RouteParams = Record<string, unknown> | string | number;

const routes: Record<string, string> = {
    'home': '/',
    'dashboard': '/dashboard',
    'students.index': '/students',
    'students.create': '/students/create',
    'students.show': '/students/{id}',
    'students.edit': '/students/{id}/edit',
    'students.destroy': '/students/{id}',
    'attendance.create': '/attendance/mark',
    'attendance.store': '/attendance/mark',
    'attendance.show': '/attendance/{date}',
    'attendance.report': '/attendance/report',
};

export function route(name: string, params?: RouteParams): string {
    const routePattern = routes[name];

    if (!routePattern) {
        console.warn(`Route "${name}" not found`);
        return '#';
    }

    if (!params || typeof params === 'string' || typeof params === 'number') {
        return routePattern.replace('{id}', String(params ?? ''));
    }

    return routePattern.replace(/{(\w+)}/g, (_, key) => {
        return String(params[key] ?? '');
    });
}

export function dashboard(): string {
    return route('dashboard');
}

export function logout(): string {
    return '/logout';
}

export function login(): string {
    return '/login';
}

export function register(): string {
    return '/register';
}

export function home(): string {
    return route('home');
}
