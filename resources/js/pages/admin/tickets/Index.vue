<script setup lang="ts">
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
import {
    create as ticketCreate,
    destroy as ticketDelete,
    edit as ticketEdit,
    show as ticketShow,
    index as ticketIndex,
} from '@/routes/admin/tickets';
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
    context_name: string;
    context_type: string;
    created_at: string;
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
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Tickets', href: ticketIndex().url },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <!-- Left Side -->
                <div class="flex items-center space-x-3">
                    <h2 class="text-xl font-bold">All Tickets</h2>
                </div>

                <!-- Right Side -->
                <div>
                    <Link :href="ticketCreate().url"
                        class="inline-flex items-center gap-2 justify-center rounded-md text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                        <Plus class="w-4 h-4" /> Add New
                    </Link>
                </div>
            </div>

            <div v-if="props.tickets && props.tickets.data.length > 0"
                class="overflow-x-auto rounded-xl border border-border bg-card">
                <Table>
                    <TableHeader>
                        <TableRow class="border-b border-border hover:bg-transparent">
                            <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Title</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Context</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Assignee</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Priority</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                            <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="item in props.tickets.data" :key="item.id"
                            class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                            <TableCell class="py-2">
                                <span class="inline-flex items-center justify-center text-xs font-medium
                                             bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                             rounded-md px-2 min-w-[16px]">
                                    {{ item.id }}
                                </span>
                            </TableCell>
                            <TableCell class="py-2">
                                <div class="flex flex-col">
                                    <Link :href="ticketShow(item.id).url" class="text-sm font-medium text-foreground line-clamp-1 hover:text-primary transition-colors">
                                        {{ item.title }}
                                    </Link>
                                    <span class="text-[11px] text-muted-foreground">{{ item.created_at }}</span>
                                </div>
                            </TableCell>
                            <TableCell class="py-2">
                                <div class="flex flex-col">
                                    <span class="text-xs font-medium">{{ item.context_name }}</span>
                                    <span class="text-[10px] uppercase tracking-wider text-muted-foreground/70">{{ item.context_type }}</span>
                                </div>
                            </TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.assignee_name }}</TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.priority }}</TableCell>
                            <TableCell class="py-2"><StatusBadge :status="item.status" /></TableCell>
                            <TableCell class="py-2">
                                <div class="flex gap-1.5 justify-end">
                                    <Link :href="ticketShow(item.id).url">
                                        <Button variant="ghost" size="sm"
                                            class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                            <Eye class="w-3.5 h-3.5" />
                                        </Button>
                                    </Link>
                                    <Link :href="ticketEdit(item.id).url">
                                        <Button variant="ghost" size="sm"
                                            class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
                                            <SquarePen class="w-3.5 h-3.5" />
                                        </Button>
                                    </Link>
                                    <Button @click="deleteBySwal(ticketDelete(item.id).url, 'ticket')"
                                        variant="ghost" size="sm"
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
