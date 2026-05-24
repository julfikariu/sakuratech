import { usePage } from '@inertiajs/vue3'

export function hasPermission() {
	const page = usePage();

	const can = (permissionKey: string) => {
		const permissions = page.props.auth?.permissions || [];
		return permissions.includes(permissionKey)
	}

	return { can }
}
