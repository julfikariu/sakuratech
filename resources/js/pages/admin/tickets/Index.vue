<script setup lang="ts">
import ModalLink from '@/components/ModalLink.vue';
import NoResults from '@/components/NoResults.vue';
import Pagination from '@/components/Pagination.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow
} from '@/components/ui/table';
import { deleteBySwal } from '@/composables/useSwal';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { create as ticketCreate, destroy as ticketDelete, edit as ticketEdit, show as ticketShow } from '@/routes/admin/tickets';
import { type BreadcrumbItem } from '@/types';
import type { PaginationLink } from '@/types/models';
import { Link } from '@inertiajs/vue3';
import { Eye, Plus, SquarePen, Trash2Icon } from 'lucide-vue-next';

interface Ticket {
    id: number;
    title: string;
    priority: 'Low' | 'Medium' | 'High';
    status: 'Open' | 'Pending' | 'Closed';
    assignee_name: string | null;
    created_at: string;
}
interface Flash {
    message?: string;
    type?: string;
}

interface PaginatedTickets {
    data: Ticket[];
    current_page: number;
    last_page: number;
    per_page: number;
    total?: number;
    from?: number;
    to?: number;
    links: PaginationLink[];
}

const props = defineProps<{
    tickets: PaginatedTickets | null;
    flash?: Flash;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Tickets',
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
						<h2 class="text-xl font-bold">All Tickets</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<ModalLink  :href="ticketCreate().url" :variant="'save'" title="Create New Ticket">
                    <Plus /> Add New
                </ModalLink>
				</div>
			</div>

            <div class="flex justify-between items-center w-full">
				<div class="w-1/3">
                    <!-- <Search /> -->
                </div>
            </div>

            <div v-if="props.tickets && props.tickets.data.length > 0"
                class="overflow-x-auto rounded-xl border border-border bg-card">
                <Table>
                    <TableHeader>
                        <TableRow class="border-b border-border hover:bg-transparent">
                            <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Title</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Assignee</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Priority</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                            <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="item in props.tickets.data" :key="item.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                            <TableCell class="py-2">
                                <span class="inline-flex items-center justify-center text-xs font-medium
                                             bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                             rounded-md px-2  min-w-[16px]">
                                    {{ item.id }}
                                </span>
                            </TableCell>
                            <TableCell class="py-2 font-medium text-foreground">{{ item.title }}</TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.assignee_name }}</TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.priority }}</TableCell>
                            <TableCell class="py-2"><StatusBadge :status="item.status" /></TableCell>
                            <TableCell class="py-2">
                                <div class="flex gap-1.5 justify-end">
                                    <Link :href="ticketShow(item.id).url">
                                        <Button variant="ghost" size="sm"
                                            aria-label="View ticket"
                                            class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                            <Eye class="w-3.5 h-3.5" />
                                        </Button>
                                    </Link>
                                    <ModalLink :href="ticketEdit(item.id).url" variant="ghost" :size="'sm'"
                                        aria-label="Edit ticket"
                                        class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
                                        <SquarePen class="w-3.5 h-3.5" />
                                    </ModalLink>
                                    <Button @click="deleteBySwal(ticketDelete({ ticket: item.id }).url, 'ticket')"
                                        variant="ghost" size="sm" title="Delete ticket"
                                        class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                        <Trash2Icon class="w-3.5 h-3.5" />
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
                <Pagination :from="Number(props.tickets.from)" :to="Number(props.tickets.to)"
                    :total="Number(props.tickets.total)" :links="props.tickets.links" class="mt-4" />
            </div>
            <NoResults v-else />
        </div>
    </AppLayout>
</template>
