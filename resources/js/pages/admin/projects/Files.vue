<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import TabMenu from './TabMenu.vue';
import { type BreadcrumbItem } from '@/types';
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import Button from '@/components/ui/button/Button.vue';
import { Plus } from 'lucide-vue-next';
import Modal from '@/components/Modal.vue';
import { ref } from 'vue';
import UploadFile from '@/components/files/UploadFile.vue';
import FilesTable from '@/components/files/FilesTable.vue';
import type { AppFile } from '@/types/models';


interface Project {
    id: number;
    name?: string;
}

const props = defineProps<{
    project: Project;
    files: AppFile[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Projects',
        href: '/admin/projects',
    },
    {
        title: props.project.name ?? `Project #${props.project.id}`,
        href: '',
    },
];
const showModal = ref(false);

const close = () => {
    showModal.value = false;
};

const addNewFile = () => {
    showModal.value = true;
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
			<div class="flex items-center justify-between">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Project - ${props.project.name ?? ('#' + props.project.id)}` }}</h2>
					</div>
				</div>

				<div>
					<Button variant="save" class="w-25" @click="addNewFile">
						<Plus class="w-4 h-4" /> Add New
					</Button>
				</div>

			</div>

            <TabMenu :project_id="props.project.id" />

            <div class="">
                <Card class="gap-0">

                    <CardContent class="text-sm">
                        <FilesTable :files="props.files" type="project" />
                    </CardContent>
                </Card>
            </div>
        </div>

        <Modal :show="showModal" :size="'lg'" title="File Upload" @close="close">
            <UploadFile :project_id="props.project.id" @close="close"/>
        </Modal>
    </AppLayout>

</template>
