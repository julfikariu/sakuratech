<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import {
	Table,
	TableBody,
	TableCaption,
	TableCell,
	TableFooter,
	TableHead,
	TableHeader,
	TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button';
import { Plus, Eye, SquarePen, Trash2Icon } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
import { dashboard } from "@/routes";
import { type BreadcrumbItem } from '@/types';
import NoResults from '@/components/NoResults.vue';
import type { PaginationLink } from '@/types/models';
import Pagination from '@/components/Pagination.vue';
import { create as ClientCreate } from '@/routes/admin/clients';
import { show as clientShow } from '@/routes/admin/clients';
import { edit as clientEdit } from '@/routes/admin/clients';
import { destroy as clientDelete } from '@/routes/admin/clients';
import Search from './Search.vue';
import ModalLink from '@/components/ModalLink.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { deleteBySwal } from '@/composables/useSwal';

interface Client {
	id: number;
	user_id: number;
	company_name: string;
	phone: string;
	project: number;
	invoice: number;
	payment: number;
	status: string;
	created_at: string;
}

interface Flash {
	message?: string;
	type?: string;
}

interface PaginatedClients {
	data: Client[];
	current_page: number;
	last_page: number;
	per_page: number;
	total?: number;
	from?: number;
	to?: number;
	links: PaginationLink[];
}

const props = defineProps<{
	clients: PaginatedClients | null;
	flash?: Flash;
}>();

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Clients',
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
						<h2 class="text-xl font-bold">All Clients</h2>
					</div>
					<Link :href="ClientCreate().url">
						<Button variant="save">
							<Plus /> Add New
						</Button>
					</Link>
				</div>

				<!-- Right Side -->
				<div>
					<Search />
				</div>
			</div>

			<div v-if="props.clients && props.clients.data.length > 0" class="overflow-x-auto rounded-xl border border-border bg-card">
				<Table>
					<TableHeader>
						<TableRow class="border-b border-border hover:bg-transparent">
							<TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Company Name</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Phone</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Project</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Invoice</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Payments</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
							<TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
						</TableRow>
					</TableHeader>
					<TableBody>
						<TableRow v-for="item in props.clients.data" :key="item.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
							<TableCell class="py-2">
								<span class="inline-flex items-center justify-center text-xs font-medium
								             bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
								             rounded-md px-2  min-w-[16px]">
									{{ item.id }}
								</span>
							</TableCell>
							<TableCell class="py-2 font-medium text-foreground">{{ item.company_name }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ item.phone }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ item.project }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ item.invoice }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ item.payment }}</TableCell>
							<TableCell class="py-2">
								<StatusBadge :status="item.status" />
							</TableCell>
							<TableCell class="py-2">
								<div class="flex gap-1.5 justify-end">
									<Link :href="clientShow(item.id).url">
										<Button variant="ghost" size="sm"
											aria-label="View client"
											class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
											<Eye class="w-3.5 h-3.5" />
										</Button>
									</Link>
									<Link :href="clientEdit(item.id).url">
										<Button variant="ghost" size="sm"
											aria-label="Edit client"
											class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
											<SquarePen class="w-3.5 h-3.5" />
										</Button>
									</Link>
									<Button @click="deleteBySwal(clientDelete({ id: item.id }).url, 'client')"
										variant="ghost" size="sm" title="Delete client"
										class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
										<Trash2Icon class="w-3.5 h-3.5" />
									</Button>
								</div>
							</TableCell>
						</TableRow>
					</TableBody>
				</Table>
				<Pagination :from="Number(props.clients.from)" :to="Number(props.clients.to)"
					:total="Number(props.clients.total)" :links="props.clients.links" class="mt-4" />
			</div>
			<NoResults v-else />
		</div>
	</AppLayout>
</template>
