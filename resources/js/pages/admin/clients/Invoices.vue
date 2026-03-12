<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as clientsIndex } from '@/routes/admin/clients';
import { type BreadcrumbItem } from '@/types';
import TabMenu from './TabMenu.vue';
import type { PaginatedInvoices } from '@/types/invoice';
import InvoiceTable from '@/components/invoice/InvoiceTable.vue';

interface Client {
    id: number;
    company_name?: string;
}

const props = defineProps<{
    client: Client;
    invoices: PaginatedInvoices | null;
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
        			<div class="flex items-center justify-between mb-4">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Client - ${props.client.company_name ?? ('#' + props.client.id)}` }}</h2>
					</div>
				</div>

				
			</div>

        <TabMenu :client_id="props.client.id" />
       
        <InvoiceTable :invoices="props.invoices" :showClientColumn="false" />

    </div>
</AppLayout>
</template>