<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus } from 'lucide-vue-next';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { create as portfolioCreate } from '@/routes/admin/portfolios';
import ModalLink from '@/components/ModalLink.vue';
import PortfolioTable from '@/components/portfolios/PortfolioTable.vue';
import type { PaginatedPortfolios } from '@/types/portfolio';

defineProps<{
    portfolios: PaginatedPortfolios | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Portfolios',
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">All Portfolios</h2>

                <ModalLink :href="portfolioCreate().url" :variant="'save'" title="Create New Portfolio">
                    <Plus /> Add New
                </ModalLink>
            </div>

            <PortfolioTable :portfolios="portfolios" />
        </div>
    </AppLayout>
</template>
