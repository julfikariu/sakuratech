<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as clientsIndex } from '@/routes/admin/clients';
import { type BreadcrumbItem } from '@/types';
import TabMenu from './TabMenu.vue';
import NoteManager from '@/components/note/NoteManager.vue';

interface Client {
	id: number;
	company_name?: string;
}

const props = defineProps<{
	client: Client;
	notes: { data: any[] };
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
</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6">
			<div class="flex items-center justify-between mb-2">
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Client - ${props.client.company_name ?? ('#' + props.client.id) }` }}</h2>
					</div>
				</div>
			</div>

			<TabMenu :client_id="props.client.id" />

			<div class="bg-card p-6 rounded-lg border shadow-sm mt-4">
				<NoteManager 
                    :noteable-id="props.client.id" 
                    noteable-type="client" 
                    :notes="props.notes.data" 
                />
			</div>
		</div>
	</AppLayout>
</template>
