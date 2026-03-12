<script setup lang="ts">
import TabMenu from './TabMenu.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as projectIndex } from '@/routes/admin/projects';

import { type BreadcrumbItem } from '@/types';
import type { Project } from '@/types/models';

const props = defineProps<{
    project: Project;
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
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Project Details - ${props.project.title}` }}</h2>
					</div>
				</div>

				
			</div>

        <TabMenu :project_id="props.project.id" />
        <div class="mt-6 bg-white dark:bg-gray-900 rounded shadow">
            <div class="p-6">
                <!-- Project details content goes here -->
                <h2 class="text-2xl font-semibold mb-4">Project Information</h2>
                <p><strong>Project Name:</strong> {{ props.project.title }}</p>
                <p><strong>Description:</strong> {{ props.project.description }}</p>
                <p><strong>Start Date:</strong> {{ props.project.start_date }}</p>
            </div>
        </div>
    </div>
</AppLayout>

</template>


