<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as projectIndex } from '@/routes/admin/projects';
import { type BreadcrumbItem } from '@/types';
import TabMenu from './TabMenu.vue';
import NoteManager from '@/components/note/NoteManager.vue';

interface Project {
	id: number;
	title: string;
}

const props = defineProps<{
	project: Project;
	notes: { data: any[] };
}>();

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Projects',
		href: projectIndex().url,
	},
	{
		title: props.project.title,
		href: '',
	},
];
</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6">
			<div class="flex items-center justify-between mb-4">
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Project - ${props.project.title}` }}</h2>
					</div>
				</div>
			</div>

			<TabMenu :project_id="props.project.id" />

			<div class="bg-card p-6 rounded-lg border shadow-sm mt-4">
				<NoteManager 
                    :noteable-id="props.project.id" 
                    noteable-type="project" 
                    :notes="props.notes.data" 
                />
			</div>
		</div>
	</AppLayout>
</template>
