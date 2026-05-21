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
import { Eye, SquarePen, Trash2Icon, ArrowUp, ArrowDown, Star, Loader2Icon } from 'lucide-vue-next';
import { Link, router } from '@inertiajs/vue3';
import NoResults from '@/components/NoResults.vue';
import Pagination from '@/components/Pagination.vue';
import ModalLink from '@/components/ModalLink.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import Icon from '@/components/Icon.vue';
import { deleteBySwal } from '@/composables/useSwal';
import type { PaginatedServices } from '@/types/service';
import {
    show as serviceShow,
    edit as serviceEdit,
    destroy as serviceDelete,
    toggleStatus as serviceToggleStatus,
    toggleFeatured as serviceToggleFeatured,
    reorder as serviceReorder,
} from '@/routes/admin/services';
import { ref } from 'vue';

const props = defineProps<{
    services: PaginatedServices | null;
}>();

function toggleStatus(id: number) {
    router.post(
        serviceToggleStatus({ service: id }).url,
        {},
        {
            preserveScroll: true,
        }
    );
}

const loadingServiceId = ref(null);

function toggleFeatured(id: number) {
    router.post(
        serviceToggleFeatured({ service: id }).url,
        {},
        {
            preserveScroll: true,
			showProgress: false,
            onStart: () => {
               loadingServiceId.value = id;
            },
            onFinish: () => {
                loadingServiceId.value = null;
            }
        }
    );
}

function moveOrder(id: number, direction: 'up' | 'down') {
    router.post(
        serviceReorder().url,
        {
            service_id: id,
            direction: direction,
        },
        {
            preserveScroll: true,
        }
    );
}
</script>

<template>
    <div v-if="props.services && props.services.data.length > 0"
        class="overflow-x-auto rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-14 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">Thumb</TableHead>
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground text-center">Icon</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Title</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Short Description</TableHead>
                    <TableHead class="w-24 text-xs uppercase tracking-wide text-muted-foreground text-center">Order</TableHead>
                    <TableHead class="w-24 text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
                    <TableHead class="w-28 text-xs uppercase tracking-wide text-muted-foreground text-center">Featured</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow
                    v-for="(item, index) in props.services.data"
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
                            v-if="item.thumbnail_url"
                            :src="item.thumbnail_url"
                            :alt="item.title"
                            class="h-10 w-14 rounded-md object-cover border border-border"
                        />
                        <span v-else class="text-xs text-muted-foreground">—</span>
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex justify-center">
                            <div v-if="item.icon_url" class="p-1.5 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center w-8 h-8">
                                <img
                                    v-if="item.icon_url.startsWith('http')"
                                    :src="item.icon_url"
                                    :alt="item.title"
                                    class="w-5 h-5 object-contain"
                                />
                                <Icon v-else :name="item.icon_url" class="w-4 h-4" />
                            </div>
                            <span v-else class="text-xs text-muted-foreground">—</span>
                        </div>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground max-w-[180px] truncate">{{ item.title }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground max-w-[240px] truncate">
                        {{ item.short_description || '—' }}
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex items-center justify-center gap-1">
                            <Button
                                variant="ghost"
                                size="sm"
                                class="w-6 h-6 p-0 rounded border border-border bg-card hover:bg-muted text-zinc-600 dark:text-zinc-400"
                                @click="moveOrder(item.id, 'up')"
                                title="Move Up"
                            >
                                <ArrowUp class="w-3.5 h-3.5" />
                            </Button>
                            <Button
                                variant="ghost"
                                size="sm"
                                class="w-6 h-6 p-0 rounded border border-border bg-card hover:bg-muted text-zinc-600 dark:text-zinc-400"
                                @click="moveOrder(item.id, 'down')"
                                title="Move Down"
                            >
                                <ArrowDown class="w-3.5 h-3.5" />
                            </Button>
                        </div>
                    </TableCell>
                    <TableCell class="py-2">
                        <button
                            @click="toggleStatus(item.id)"
                            class="cursor-pointer transition-transform active:scale-95 inline-block text-left"
                            title="Click to toggle Status"
                        >
                            <StatusBadge :status="item.status_label" />
                        </button>
                    </TableCell>
                    <TableCell class="py-2 text-center">
                        <button
                            @click="toggleFeatured(item.id)"
                            class="cursor-pointer transition-transform active:scale-95 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border border-transparent shadow-sm"
                            :class="item.is_featured
                                ? 'bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-900/40'
                                : 'bg-zinc-50 text-zinc-600 border-zinc-200 dark:bg-zinc-900/50 dark:text-zinc-400 dark:border-zinc-800'"
                            title="Click to toggle Featured"
							:disabled="loadingServiceId === item.id"
                        >
							<Loader2Icon v-if="loadingServiceId === item.id" class="animate-spin w-3.5 h-3.5" />
							<Star v-else class="w-3.5 h-3.5" :class="item.is_featured ? 'fill-amber-400 stroke-amber-500' : 'stroke-zinc-400'" />
                            {{ item.featured_label }}
                        </button>
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <Link :href="serviceShow(item.id).url">
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    aria-label="View service"
                                    class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600"
                                >
                                    <Eye class="w-3.5 h-3.5" />
                                </Button>
                            </Link>
                            <ModalLink
                                :href="serviceEdit(item.id).url"
                                variant="ghost"
                                :size="'sm'"
                                aria-label="Edit service"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400"
                            >
                                <SquarePen class="w-3.5 h-3.5" />
                            </ModalLink>
                            <Button
                                @click="deleteBySwal(serviceDelete({ service: item.id }).url, 'service')"
                                variant="ghost"
                                size="sm"
                                title="Delete service"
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
            :from="Number(props.services.from)"
            :to="Number(props.services.to)"
            :total="Number(props.services.total)"
            :links="props.services.links"
            class="mt-4"
        />
    </div>
    <NoResults v-else />
</template>
