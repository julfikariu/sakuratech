<script setup lang="ts">
import EditNoteModal from '@/components/leads/EditNoteModal.vue';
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
    TableRow,
} from '@/components/ui/table';
import { deleteBySwal } from '@/composables/useSwal';
import { destroy as leadsDelete, show as leadsShow } from '@/routes/admin/leads';
import type { PaginatedLeads } from '@/types/lead';
import { Link } from '@inertiajs/vue3';
import { Eye, Trash2Icon } from 'lucide-vue-next';

const props = defineProps<{
    leads: PaginatedLeads | null;
}>();
</script>

<template>
    <div v-if="props.leads && props.leads.data.length > 0"
        class="overflow-x-auto rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Name</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Email</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Phone</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Service</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Source</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Created</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-32">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow
                    v-for="item in props.leads.data"
                    :key="item.id"
                    class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors"
                >
                    <TableCell class="py-2">
                        <span
                            class="inline-flex items-center justify-center text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 rounded-md px-2 min-w-[16px]"
                        >
                            {{ item.id }}
                        </span>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground">{{ item.name }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground max-w-[200px] truncate">
                        {{ item.email }}
                    </TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">
                        {{ item.phone ?? '—' }}
                    </TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">
                        {{ item.service?.title ?? '—' }}
                    </TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">
                        {{ item.source === 'landing_page' ? 'Landing Page' : item.source }}
                    </TableCell>
                    <TableCell class="py-2">
                        <StatusBadge :status="item.status_label" />
                    </TableCell>
                    <TableCell class="py-2 text-xs text-muted-foreground">
                        {{ item.created_at }}
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <Link :href="leadsShow(item.id).url">
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    aria-label="View lead"
                                    class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600"
                                >
                                    <Eye class="w-3.5 h-3.5" />
                                </Button>
                            </Link>
                            <EditNoteModal :lead="item" variant="icon" size="sm" />
                            <Button
                                @click="deleteBySwal(leadsDelete({ lead: item.id }).url, 'lead')"
                                variant="ghost"
                                size="sm"
                                title="Delete lead"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400"
                            >
                                <Trash2Icon class="w-3.5 h-3.5" />
                            </Button>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
        <Pagination
            :from="Number(props.leads.from)"
            :to="Number(props.leads.to)"
            :total="Number(props.leads.total)"
            :links="props.leads.links"
            class="mt-4"
        />
    </div>
    <NoResults v-else />
</template>
