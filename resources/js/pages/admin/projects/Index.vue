<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus } from 'lucide-vue-next';
import { dashboard } from "@/routes";
import { type BreadcrumbItem } from '@/types';
import { create as projectCreate } from '@/routes/admin/projects';
import ModalLink from '@/components/ModalLink.vue';
import ProjectTable from '@/components/projects/ProjectTable.vue';
import type { PaginatedProjects } from '@/types/project';
import { hasPermission } from '@/composables/useHasPermission';
const { can } = hasPermission();

interface Flash {
    message?: string;
    type?: string;
}

const props = defineProps<{
    projects: PaginatedProjects | null;
    flash?: Flash;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Projects',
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
						<h2 class="text-xl font-bold">All Project</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<ModalLink  :href="projectCreate().url" :variant="'save'" title="Create New Project" v-if="can('Project Create')">
						<Plus /> Add New
					</ModalLink>
				</div>
			</div>

            <div class="flex justify-between items-center w-full">
				<div class="w-1/3">
                    <!-- <Search /> -->
                </div>
            </div>

            <ProjectTable :projects="props.projects" />
        </div>
    </AppLayout>
</template>
