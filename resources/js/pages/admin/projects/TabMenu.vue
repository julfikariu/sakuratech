<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { FileText, FolderOpen, RefreshCcw, User, MessageSquareText } from 'lucide-vue-next';

const page = usePage();

interface Props {
    project_id: number;
}

const props = defineProps<Props>();

const view_details = '/admin/projects/' + props.project_id;
const view_files = '/admin/projects/' + props.project_id + '/files';
const view_tasks = '/admin/projects/' + props.project_id + '/tasks';
const view_milestones = '/admin/projects/' + props.project_id + '/milestone';
const view_tickets = '/admin/projects/' + props.project_id + '/tickets';
const view_notes = '/admin/projects/' + props.project_id + '/notes';

const tabs = [
    { icon: User, label: 'Details', route: view_details },
    { icon: FolderOpen, label: 'Files', route: view_files },
    { icon: FileText, label: 'Tasks', route: view_tasks },
    { icon: RefreshCcw, label: 'Milestones', route: view_milestones },
	{ icon: MessageSquareText, label: 'Tickets', route: view_tickets },
    { icon: MessageSquareText, label: 'Notes', route: view_notes },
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
