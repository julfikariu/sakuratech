import { usePage } from '@inertiajs/vue3';

export function usePermission() {
    const page = usePage();

    const hasPermission = (permission: string) => {
        if (hasRole('Super Admin')) return true;
        const permissions = page.props.auth?.permissions || [];
        return permissions.includes(permission);
    };

    const hasAnyPermission = (permissionsArray: string[]) => {
        if (hasRole('Super Admin')) return true;
        const permissions = page.props.auth?.permissions || [];
        return permissionsArray.some((p) => permissions.includes(p));
    };

    const hasRole = (role: string) => {
        const roles = page.props.auth?.roles || [];
        return roles.includes(role);
    };

    const hasAnyRole = (rolesArray: string[]) => {
        const roles = page.props.auth?.roles || [];
        return rolesArray.some((r) => roles.includes(r));
    };

    const can = (permission: string) => hasPermission(permission);
    const canAny = (permissions: string[]) => hasAnyPermission(permissions);

    return {
        hasPermission,
        hasAnyPermission,
        hasRole,
        hasAnyRole,
        can,
        canAny,
    };
}
