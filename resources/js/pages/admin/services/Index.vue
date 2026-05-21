<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus } from 'lucide-vue-next';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { create as serviceCreate } from '@/routes/admin/services';
import ModalLink from '@/components/ModalLink.vue';
import ServiceTable from '@/components/services/ServiceTable.vue';
import type { PaginatedServices } from '@/types/service';

defineProps<{
    services: PaginatedServices | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Services',
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">All Services</h2>

                <ModalLink :href="serviceCreate().url" :variant="'save'" title="Create New Service">
                    <Plus /> Add New
                </ModalLink>
            </div>

            <ServiceTable :services="services" />
        </div>
    </AppLayout>
</template>
