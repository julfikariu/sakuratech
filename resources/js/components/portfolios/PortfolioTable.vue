<script setup lang="ts">
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Button } from '@/components/ui/button';
import { Eye, SquarePen, Trash2Icon, ExternalLink } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
import NoResults from '@/components/NoResults.vue';
import Pagination from '@/components/Pagination.vue';
import { show as portfolioShow } from '@/routes/admin/portfolios';
import { edit as portfolioEdit } from '@/routes/admin/portfolios';
import { destroy as portfolioDelete } from '@/routes/admin/portfolios';
import ModalLink from '@/components/ModalLink.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { deleteBySwal } from '@/composables/useSwal';
import type { PaginatedPortfolios } from '@/types/portfolio';
import AttachmentBadge from '@/components/attachment/AttachmentBadge.vue';

const props = defineProps<{
    portfolios: PaginatedPortfolios | null;
}>();
</script>

<template>
    <div v-if="props.portfolios && props.portfolios.data.length > 0"
        class="overflow-x-auto rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="w-20 text-xs uppercase tracking-wide text-muted-foreground">Thumb</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Title</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Link</TableHead>
                    <TableHead class="text-xs text-center uppercase tracking-wide text-muted-foreground">Files</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow
                    v-for="item in props.portfolios.data"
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
                    <TableCell class="py-2">
                        <img
                            v-if="item.thumb_url"
                            :src="item.thumb_url"
                            :alt="item.title"
                            class="h-10 w-14 rounded-md object-cover border border-border"
                        />
                        <span v-else class="text-xs text-muted-foreground">—</span>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground">{{ item.title }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground max-w-[180px] truncate">
                        <a
                            v-if="item.link"
                            :href="item.link"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 text-primary hover:underline"
                        >
                            {{ item.link }}
                            <ExternalLink class="w-3 h-3 shrink-0" />
                        </a>
                        <span v-else>—</span>
                    </TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">
                       <AttachmentBadge :count="item.attachments_count"/>
                    </TableCell>
                    <TableCell class="py-2">
                        <StatusBadge :status="item.status_label" />
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <Link :href="portfolioShow(item.id).url">
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    aria-label="View portfolio"
                                    class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600"
                                >
                                    <Eye class="w-3.5 h-3.5" />
                                </Button>
                            </Link>
                            <ModalLink
                                :href="portfolioEdit(item.id).url"
                                variant="ghost"
                                :size="'sm'"
                                aria-label="Edit portfolio"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400"
                            >
                                <SquarePen class="w-3.5 h-3.5" />
                            </ModalLink>
                            <Button
                                @click="deleteBySwal(portfolioDelete({ portfolio: item.id }).url, 'portfolio')"
                                variant="ghost"
                                size="sm"
                                title="Delete portfolio"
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
            :from="Number(props.portfolios.from)"
            :to="Number(props.portfolios.to)"
            :total="Number(props.portfolios.total)"
            :links="props.portfolios.links"
            class="mt-4"
        />
    </div>
    <NoResults v-else />
</template>
