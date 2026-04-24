<script setup lang="ts">
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button';
import { Eye, SquarePen, Trash2Icon } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
import NoResults from '@/components/NoResults.vue';
import Pagination from '@/components/Pagination.vue';
import { show as projectShow } from '@/routes/admin/projects';
import { edit as projectEdit } from '@/routes/admin/projects';
import { destroy as projectDelete } from '@/routes/admin/projects';
import ModalLink from '@/components/ModalLink.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { deleteBySwal } from '@/composables/useSwal';
import type { PaginatedProjects } from '@/types/project';

const props = withDefaults(
    defineProps<{
        projects: PaginatedProjects | null;
        showClientColumn?: boolean;
    }>(), {
    showClientColumn: true,
});

</script>

<template>
    <div v-if="props.projects && props.projects.data.length > 0"
        class="overflow-x-auto rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Title</TableHead>
                    <TableHead v-if="props.showClientColumn" class="text-xs uppercase tracking-wide text-muted-foreground">Client</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Start Date</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Deadline</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="item in props.projects.data" :key="item.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                    <TableCell class="py-2">
                        <span class="inline-flex items-center justify-center text-xs font-medium
                                     bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                     rounded-md px-2  min-w-[16px]">
                            {{ item.id }}
                        </span>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground">{{ item.title }}</TableCell>
                    <TableCell v-if="props.showClientColumn" class="py-2 text-sm text-muted-foreground">{{ item.client_name }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.start_date }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.deadline }}</TableCell>
                    <TableCell class="py-2"><StatusBadge :status="item.status" /></TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <Link :href="projectShow(item.id).url">
                                <Button variant="ghost" size="sm"
                                    aria-label="View project"
                                    class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                    <Eye class="w-3.5 h-3.5" />
                                </Button>
                            </Link>
                            <ModalLink :href="projectEdit(item.id).url + (props.showClientColumn ? '' : '?client_id=' + item.client_id)" variant="ghost" :size="'sm'"
                                aria-label="Edit project"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
                                <SquarePen class="w-3.5 h-3.5" />
                            </ModalLink>
                            <Button @click="deleteBySwal(projectDelete({ project: item.id }).url, 'project')"
                                variant="ghost" size="sm" title="Delete project"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                <Trash2Icon class="w-3.5 h-3.5" />
                            </Button>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
        <Pagination :from="Number(props.projects.from)" :to="Number(props.projects.to)"
            :total="Number(props.projects.total)" :links="props.projects.links" class="mt-4" />
    </div>
    <NoResults v-else />
</template>