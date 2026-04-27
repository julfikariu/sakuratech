<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { FileText, FolderOpen, RefreshCcw, User, SquarePen, MessageSquareText } from 'lucide-vue-next';

const page = usePage();

interface Props {
    client_id: number;
}

const props = defineProps<Props>();

const view_details = '/admin/clients/' + props.client_id;
const edit_client = '/admin/clients/' + props.client_id + '/edit';
const view_projects = '/admin/clients/' + props.client_id + '/projects';
const view_invoices = '/admin/clients/' + props.client_id + '/invoices';
const view_files = '/admin/clients/' + props.client_id + '/files';
const view_notes = '/admin/clients/' + props.client_id + '/notes';
const view_tickets = '/admin/clients/' + props.client_id + '/tickets';
const change_password = '/admin/clients/' + props.client_id + '/change-password';

const tabs = [
    { icon: User, label: 'Details', route: view_details },
	{ icon: SquarePen, label: 'Edit', route: edit_client },
    { icon: FolderOpen, label: 'Project', route: view_projects },
    { icon: FileText, label: 'Invoice', route: view_invoices },
	{ icon: FolderOpen, label: 'Files', route: view_files },
	{ icon: MessageSquareText, label: 'Tickets', route: view_tickets },
    { icon: MessageSquareText, label: 'Notes', route: view_notes },
    { icon: RefreshCcw, label: 'Reset Password', route: change_password },
];

const isTabActive = (tab: string) => {
    const tabPath = new URL(tab, window.location.origin).pathname;
    const currentPath = new URL(page.url, window.location.origin).pathname;
    return tabPath === currentPath;
};
</script>

<template>
    <div class="bg-background border-b border-border px-0 pt-2 mb-4">
		<nav class="flex flex-wrap items-center gap-1 text-sm font-medium">
			<template v-for="(tab, index) in tabs" :key="index">
				<Link
					:href="tab.route"
					class="flex items-center gap-2 px-3 py-2 rounded-md transition-all duration-200 cursor-pointer relative"
					:class="isTabActive(tab.route)
						? 'text-primary font-semibold after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-full'
						: 'text-muted-foreground hover:text-foreground hover:bg-muted'">
					<component :is="tab.icon" class="w-4 h-4 shrink-0" />
					<span>{{ tab.label }}</span>
				</Link>
			</template>
		</nav>
	</div>
</template>
