<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { index as serviceIndex } from '@/routes/admin/services';
import { type BreadcrumbItem } from '@/types';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import StatusBadge from '@/components/StatusBadge.vue';
import Icon from '@/components/Icon.vue';
import { Layers, FileTextIcon, HelpCircle, Star } from 'lucide-vue-next';
import type { Service } from '@/types/service';

const props = defineProps<{
    service: Service;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Services',
        href: serviceIndex().url,
    },
    {
        title: props.service.title,
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">{{ `Service - ${props.service.title}` }}</h2>
            </div>

            <Card class="overflow-hidden gap-2 py-4">
                <CardHeader class="flex flex-row items-start justify-between gap-4 px-5 border-b border-border [.border-b]:pb-4">
                    <div class="flex items-center gap-3">
                        <!-- Icon (Image or Lucide Component) -->
                        <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0">
                            <template v-if="props.service.icon_url">
                                <img
                                    v-if="props.service.icon_url.startsWith('http')"
                                    :src="props.service.icon_url"
                                    :alt="props.service.title"
                                    class="w-6 h-6 object-contain"
                                />
                                <Icon v-else :name="props.service.icon_url" class="w-5 h-5 text-primary" />
                            </template>
                            <Layers v-else class="w-5 h-5 text-primary" />
                        </div>
                        <div>
                            <h1 class="text-base font-semibold text-foreground leading-tight">
                                {{ props.service.title }}
                            </h1>
                            <p class="text-xs text-muted-foreground mt-0.5">Service Management Details</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <!-- Featured Badge -->
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold"
                            :class="props.service.is_featured
                                ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'
                                : 'bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400'"
                        >
                            <Star class="w-3 h-3" :class="props.service.is_featured ? 'fill-amber-400 stroke-amber-500' : 'stroke-zinc-400'" />
                            {{ props.service.featured_label }}
                        </span>
                        
                        <!-- Status Badge -->
                        <StatusBadge :status="props.service.status_label" />
                    </div>
                </CardHeader>

                <CardContent class="p-0">
                    <dl class="divide-y divide-border text-sm">
                        <!-- Slug -->
                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 text-muted-foreground">Slug</dt>
                            <dd class="col-span-10 font-mono text-xs text-foreground bg-muted/40 px-2 py-0.5 rounded border border-border/50 inline-block w-fit">
                                {{ props.service.slug }}
                            </dd>
                        </div>

                        <!-- Short Description -->
                        <div v-if="props.service.short_description" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 text-muted-foreground">Summary</dt>
                            <dd class="col-span-10 font-medium text-foreground">
                                {{ props.service.short_description }}
                            </dd>
                        </div>

                        <!-- Thumbnail -->
                        <div v-if="props.service.thumbnail_url" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 text-muted-foreground">Thumbnail</dt>
                            <dd class="col-span-10">
                                <img
                                    :src="props.service.thumbnail_url"
                                    :alt="props.service.title"
                                    class="h-32 w-48 rounded-md border border-border object-cover"
                                />
                            </dd>
                        </div>

                        <!-- Sort Order -->
                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 text-muted-foreground">Sort Order</dt>
                            <dd class="col-span-10 font-medium text-foreground">
                                {{ props.service.sort_order }}
                            </dd>
                        </div>

                        <!-- Created At -->
                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 text-muted-foreground">Created At</dt>
                            <dd class="col-span-10 text-xs text-muted-foreground">
                                {{ props.service.created_at ?? '—' }}
                            </dd>
                        </div>
                    </dl>
                </CardContent>
            </Card>

            <!-- Full Description Card -->
            <Card v-if="props.service.description" class="overflow-hidden gap-3 py-3">
                <CardHeader class="flex flex-row items-center gap-3 px-5 border-b border-border [.border-b]:pb-3">
                    <div class="w-8 h-8 rounded-lg bg-muted border border-border flex items-center justify-center shrink-0">
                        <FileTextIcon class="w-4 h-4 text-muted-foreground" />
                    </div>
                    <CardTitle class="text-sm font-medium">Description</CardTitle>
                </CardHeader>
                <CardContent class="px-5 py-2">
                    <div
                        class="prose prose-sm dark:prose-invert max-w-none"
                        v-html="props.service.description"
                    />
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
