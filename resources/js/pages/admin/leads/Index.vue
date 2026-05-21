<script setup lang="ts">
import LeadTable from '@/components/leads/LeadTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import type { PaginatedLeads } from '@/types/lead';

defineProps<{
    leads: PaginatedLeads | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Leads',
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">All Leads</h2>
            </div>

            <LeadTable :leads="leads" />
        </div>
    </AppLayout>
</template>
