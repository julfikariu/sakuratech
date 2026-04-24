<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as clientsIndex } from '@/routes/admin/clients';
import { type BreadcrumbItem } from '@/types';
import TabMenu from './TabMenu.vue';
import ProjectTable from '@/components/projects/ProjectTable.vue';
import type { PaginatedProjects } from '@/types/project';
import { markRaw } from 'vue';
import { Plus } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { modal } from '@/composables/useModal';
import ProjectCreate from '@/pages/admin/projects/Form.vue';

interface Client {
	id: number;
	company_name?: string;
}

const props = defineProps<{
	client: Client;
	projects: PaginatedProjects | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Clients',
		href: clientsIndex().url,
	},
	{
		title: props.client.company_name ?? `Client #${props.client.id}`,
		href: '',
	},
];

const openCreateProjectModal = () => {
	modal.value = {
		show: true,
		component: markRaw(ProjectCreate),
		props: {
			is_edit: false,
			clients: [props.client],
			project: {
				client_id: props.client.id,
			},
		},
	};
};
</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6">
			<div class="flex items-center justify-between mb-2">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Client - ${props.client.company_name ?? ('#' + props.client.id) }` }}</h2>
					</div>
				</div>

				<div>
					<Button @click="openCreateProjectModal" variant="save">
						<Plus class="h-4 w-4" /> Add New
					</Button>
				</div>

			</div>

			<TabMenu :client_id="props.client.id" />

			<ProjectTable :projects="props.projects" :showClientColumn="false" />

		</div>
	</AppLayout>
</template>
