<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus } from 'lucide-vue-next';
import { dashboard } from "@/routes";
import { type BreadcrumbItem } from '@/types';
import { create as invoiceCreate } from '@/routes/admin/invoices';
import ModalLink from '@/components/ModalLink.vue';
import type { PaginatedInvoices } from '@/types/invoice';
import InvoiceTable from '@/components/invoice/InvoiceTable.vue';


interface Flash {
	message?: string;
	type?: string;
}

const props = defineProps<{
	invoices: PaginatedInvoices | null;
	flash?: Flash;
}>();

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Invoices',
		href: '',
	},
];

</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">

		<div class="p-6">
			<div class="flex items-center justify-between">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">All Invoice</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<ModalLink :href="invoiceCreate().url" :variant="'save'" title="Create New Invoice">
						<Plus /> Add New
					</ModalLink>
				</div>
			</div>

			<div class="flex justify-between items-center w-full">
				<div class="w-1/3">
					<!-- <Search /> -->
				</div>
			</div>

			<InvoiceTable :invoices="props.invoices" />

		</div>
	</AppLayout>
</template>
