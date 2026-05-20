<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { index as portfolioIndex } from '@/routes/admin/portfolios';
import { type BreadcrumbItem } from '@/types';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import StatusBadge from '@/components/StatusBadge.vue';
import { Briefcase, ExternalLink, FileTextIcon, LinkIcon } from 'lucide-vue-next';
import type { Portfolio } from '@/types/portfolio';

interface PortfolioFile {
    id: number;
    name: string;
    path: string;
    size: string;
    type: string;
    uploaded_at: string;
    uploaded_by: string;
    url: string;
}

interface PortfolioDetails extends Portfolio {
    attachments: PortfolioFile[];
}

const props = defineProps<{
    portfolio: PortfolioDetails;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Portfolios',
        href: portfolioIndex().url,
    },
    {
        title: props.portfolio.title,
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">{{ `Portfolio - ${props.portfolio.title}` }}</h2>
            </div>

            <Card class="overflow-hidden">
                <CardHeader class="flex flex-row items-start justify-between gap-4 px-5 border-b border-border">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0"
                        >
                            <Briefcase class="w-4 h-4 text-primary" />
                        </div>
                        <div>
                            <h1 class="text-base font-semibold text-foreground leading-tight">
                                {{ props.portfolio.title }}
                            </h1>
                            <p class="text-xs text-muted-foreground mt-0.5">Portfolio Details</p>
                        </div>
                    </div>
                    <StatusBadge :status="props.portfolio.status_label" />
                </CardHeader>

                <CardContent class="p-0">
                    <dl class="divide-y divide-border text-sm">
                        <div v-if="props.portfolio.thumb_url" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-3 text-muted-foreground">Thumbnail</dt>
                            <dd class="col-span-9">
                                <img
                                    :src="props.portfolio.thumb_url"
                                    :alt="props.portfolio.title"
                                    class="h-28 w-40 rounded-md border border-border object-cover"
                                />
                            </dd>
                        </div>

                        <div v-if="props.portfolio.link" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
                                <LinkIcon class="w-3.5 h-3.5 shrink-0" /> Link
                            </dt>
                            <dd class="col-span-9 font-medium text-foreground">
                                <a
                                    :href="props.portfolio.link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 text-primary hover:underline"
                                >
                                    {{ props.portfolio.link }}
                                    <ExternalLink class="w-3.5 h-3.5" />
                                </a>
                            </dd>
                        </div>

                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-3 text-muted-foreground">Created</dt>
                            <dd class="col-span-9 text-xs text-muted-foreground">
                                {{ props.portfolio.created_at ?? '—' }}
                            </dd>
                        </div>
                    </dl>
                </CardContent>
            </Card>

            <Card v-if="props.portfolio.description" class="overflow-hidden">
                <CardHeader class="flex flex-row items-center gap-3 px-5 border-b border-border">
                    <div
                        class="w-8 h-8 rounded-lg bg-muted border border-border flex items-center justify-center shrink-0"
                    >
                        <FileTextIcon class="w-4 h-4 text-muted-foreground" />
                    </div>
                    <CardTitle class="text-sm font-medium">Description</CardTitle>
                </CardHeader>
                <CardContent class="px-5 py-2">
                    <div
                        class="prose prose-sm dark:prose-invert max-w-none"
                        v-html="props.portfolio.description"
                    />
                </CardContent>
            </Card>

            <Card v-if="props.portfolio.attachments?.length" class="overflow-hidden">
                <CardHeader class="px-5 border-b border-border">
                    <CardTitle class="text-sm font-medium">Project Files</CardTitle>
                </CardHeader>
                <CardContent class="px-5 py-4">
                    <ul class="space-y-2 text-sm">
                        <li
                            v-for="file in props.portfolio.attachments"
                            :key="file.id"
                            class="flex flex-col gap-1 rounded-md border border-border px-3 py-2 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <a
                                :href="file.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-medium text-primary hover:underline"
                            >
                                {{ file.name }}
                            </a>
                            <span class="text-xs text-muted-foreground">{{ file.size }} · {{ file.uploaded_at }}</span>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
