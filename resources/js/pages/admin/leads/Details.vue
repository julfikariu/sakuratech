<script setup lang="ts">
import EditNoteModal from '@/components/leads/EditNoteModal.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { index as leadsIndex } from '@/routes/admin/leads';
import { type BreadcrumbItem } from '@/types';
import type { Lead } from '@/types/lead';
import { Briefcase, Calendar, FileTextIcon, Mail, MapPin, MessageSquare, Phone } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    lead: Lead;
}>();

const isEditingNotes = ref(false);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Leads',
        href: leadsIndex().url,
    },
    {
        title: props.lead.name,
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">{{ `Lead - ${props.lead.name}` }}</h2>
                <StatusBadge :status="props.lead.status_label" />
            </div>

            <Card class="overflow-hidden gap-2 py-4">
                <CardHeader class="flex flex-row items-start justify-between gap-4 px-5 border-b border-border [.border-b]:pb-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0"
                        >
                            <Mail class="w-4 h-4 text-primary" />
                        </div>
                        <div>
                            <h1 class="text-base font-semibold text-foreground leading-tight">
                                {{ props.lead.name }}
                            </h1>
                            <p class="text-xs text-muted-foreground mt-0.5">Lead Details</p>
                        </div>
                    </div>
                </CardHeader>

                <CardContent class="p-0">
                    <dl class="divide-y divide-border text-sm">
                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <Mail class="w-3.5 h-3.5 shrink-0" /> Email
                            </dt>
                            <dd class="col-span-10 font-medium text-foreground">{{ props.lead.email }}</dd>
                        </div>

                        <div v-if="props.lead.phone" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <Phone class="w-3.5 h-3.5 shrink-0" /> Phone
                            </dt>
                            <dd class="col-span-10 font-medium text-foreground">{{ props.lead.phone }}</dd>
                        </div>

                        <div v-if="props.lead.subject" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <FileTextIcon class="w-3.5 h-3.5 shrink-0" /> Subject
                            </dt>
                            <dd class="col-span-10 font-medium text-foreground">{{ props.lead.subject }}</dd>
                        </div>

                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <MessageSquare class="w-3.5 h-3.5 shrink-0" /> Message
                            </dt>
                            <dd class="col-span-10 text-foreground whitespace-pre-wrap">{{ props.lead.message }}</dd>
                        </div>

                        <div v-if="props.lead.service" class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <Briefcase class="w-3.5 h-3.5 shrink-0" /> Service
                            </dt>
                            <dd class="col-span-10 font-medium text-foreground">{{ props.lead.service.title }}</dd>
                        </div>

                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <MapPin class="w-3.5 h-3.5 shrink-0" /> Source
                            </dt>
                            <dd class="col-span-10 font-medium text-foreground">
                                {{ props.lead.source === 'landing_page' ? 'Landing Page' : props.lead.source }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-12 gap-4 px-5 py-3">
                            <dt class="col-span-2 flex items-center gap-2 text-muted-foreground">
                                <Calendar class="w-3.5 h-3.5 shrink-0" /> Created
                            </dt>
                            <dd class="col-span-10 text-xs text-muted-foreground">
                                {{ props.lead.created_at ?? '—' }}
                            </dd>
                        </div>
                    </dl>
                </CardContent>
            </Card>

            <Card class="overflow-hidden gap-2 py-4">
                <CardHeader class="flex flex-row items-start justify-between gap-4 px-5 border-b border-border [.border-b]:pb-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center shrink-0"
                        >
                            <FileTextIcon class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div>
                            <h1 class="text-base font-semibold text-foreground leading-tight">
                                Notes
                            </h1>
                            <p class="text-xs text-muted-foreground mt-0.5">Internal notes about this lead</p>
                        </div>
                    </div>
                    <EditNoteModal :lead="props.lead" @updated="isEditingNotes = false" />
                </CardHeader>

                <CardContent class="p-0">
                    <div v-if="props.lead.notes" class="px-5 py-3 text-foreground whitespace-pre-wrap">
                        {{ props.lead.notes }}
                    </div>
                    <div v-else class="px-5 py-3 text-xs text-muted-foreground">
                        No notes added yet.
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
