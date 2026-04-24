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
import { destroy as invoiceDelete, download as invoiceDownload, edit as invoiceEdit, show as invoiceShow } from '@/routes/admin/invoices';
import type { PaginatedInvoices } from '@/types/invoice';
import { Link } from '@inertiajs/vue3';
import { Download, Eye, SquarePen, Trash2Icon } from 'lucide-vue-next';

const props = withDefaults(
    defineProps<{
        invoices: PaginatedInvoices | null;
        showClientColumn?: boolean;
    }>(),     {
    showClientColumn: true,
});

function downloadPdf(id: number) {
    const url = invoiceDownload({ invoice: id }).url;
    window.open(url, '_blank');
}

</script>

<template>
    <div v-if="props.invoices && props.invoices.data.length > 0"
        class="overflow-x-auto  mt-3 rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Invoice ID</TableHead>
                    <TableHead v-if="props.showClientColumn" class="text-xs uppercase tracking-wide text-muted-foreground">Client</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Project</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Issue Date</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Due Date</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="item in props.invoices.data" :key="item.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                    <TableCell class="py-2">
                        <span class="inline-flex items-center justify-center text-xs font-medium
                                     bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                     rounded-md px-2  min-w-[16px]">
                            {{ item.id }}
                        </span>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground">{{ item.inv_unique_id }}</TableCell>
                    <TableCell v-if="props.showClientColumn" class="py-2 text-sm text-muted-foreground">{{ item.client }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.project }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.issue_date }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.due_date }}</TableCell>
                    <TableCell class="py-2">
                        <StatusBadge :status="item.status" />
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <Link :href="invoiceShow(item.id).url">
                                <Button variant="ghost" size="sm"
                                    aria-label="View invoice"
                                    class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                    <Eye class="w-3.5 h-3.5" />
                                </Button>
                            </Link>
                            <Button @click="downloadPdf(item.id)" variant="ghost" size="sm" title="Download Invoice"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-purple-600 dark:text-purple-400">
                                <Download class="w-3.5 h-3.5" />
                            </Button>
                            <Link :href="invoiceEdit(item.id).url + (props.showClientColumn ? '' : '?client_id=' + item.client_id)">
                                <Button variant="ghost" size="sm"
                                    aria-label="Edit invoice"
                                    class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
                                    <SquarePen class="w-3.5 h-3.5" />
                                </Button>
                            </Link>
                            <Button @click="deleteBySwal(invoiceDelete({ invoice: item.id }).url, 'invoice')"
                                variant="ghost" size="sm" title="Delete invoice"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                <Trash2Icon class="w-3.5 h-3.5" />
                            </Button>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
        <Pagination :from="Number(props.invoices.from)" :to="Number(props.invoices.to)"
            :total="Number(props.invoices.total)" :links="props.invoices.links" class="mt-4" />
    </div>
    <NoResults v-else />
</template>
