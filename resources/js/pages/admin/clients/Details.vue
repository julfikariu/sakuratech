<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as clientsIndex } from '@/routes/admin/clients';
import { type BreadcrumbItem } from '@/types';
import TabMenu from './TabMenu.vue';
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"
import StatusBadge from '@/components/StatusBadge.vue';
import { PhoneIcon, MapPinIcon, GlobeIcon, ActivityIcon, CalendarIcon } from 'lucide-vue-next'

interface Client {
    id: number;
    user_id?: number;
    company_name?: string;
    phone?: string;
    address?: string;
    website?: string;
    status?: string;
    created_at?: string | null;
}

const props = defineProps<{
    client: Client;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Clients',
        href: clientsIndex().url,
    },
    {
        title: props.client.company_name ?? `Client #${props.client.id}`,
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
						<h2 class="text-xl font-bold">{{ `Client - ${props.client.company_name ?? ('#' + props.client.id)}` }}</h2>
					</div>
				</div>


			</div>

            <TabMenu :client_id="props.client.id" />

            <div class="">
                <Card class="overflow-hidden gap-2 py-4">
    <!-- Header with avatar -->
    <CardHeader class="pb-4 border-b border-border [.border-b]:pb-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                <span class="text-sm font-semibold text-primary">
                    {{ props.client.company_name?.charAt(0).toUpperCase() }}
                </span>
            </div>
            <div>
                <CardTitle class="text-base">{{ props.client.company_name }}</CardTitle>
                <p class="text-xs text-muted-foreground mt-0.5">Client Details</p>
            </div>
        </div>
    </CardHeader>

    <CardContent class="p-0">
        <!-- Detail rows -->
        <dl class="divide-y divide-border text-sm">

            <div class="grid grid-cols-8 gap-2 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-2 text-muted-foreground flex items-center gap-2">
                    <PhoneIcon class="w-3.5 h-3.5 shrink-0" />
                    Phone
                </dt>
                <dd class="col-span-6 font-medium text-foreground">
                    {{ props.client.phone ?? '—' }}
                </dd>
            </div>

            <div class="grid grid-cols-8 gap-2 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-2 text-muted-foreground flex items-center gap-2">
                    <MapPinIcon class="w-3.5 h-3.5 shrink-0" />
                    Address
                </dt>
                <dd class="col-span-6 font-medium text-foreground">
                    {{ props.client.address ?? '—' }}
                </dd>
            </div>

            <div class="grid grid-cols-8 gap-2 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-2 text-muted-foreground flex items-center gap-2">
                    <GlobeIcon class="w-3.5 h-3.5 shrink-0" />
                    Website
                </dt>
                <dd class="col-span-6">
                    <a
                        v-if="props.client.website"
                        :href="props.client.website"
                        target="_blank"
                        class="text-primary hover:underline underline-offset-4 font-medium truncate block">
                        {{ props.client.website }}
                    </a>
                    <span v-else class="text-muted-foreground">—</span>
                </dd>
            </div>

            <div class="grid grid-cols-8 gap-2 px-5 py-3 items-center hover:bg-muted/40 transition-colors">
                <dt class="col-span-2 text-muted-foreground flex items-center gap-2">
                    <ActivityIcon class="w-3.5 h-3.5 shrink-0" />
                    Status
                </dt>
                <dd class="col-span-6">
                    <StatusBadge :status="props.client.status ?? '—'" />
                </dd>
            </div>

            <div class="grid grid-cols-8 gap-2 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-2 text-muted-foreground flex items-center gap-2">
                    <CalendarIcon class="w-3.5 h-3.5 shrink-0" />
                    Created At
                </dt>
                <dd class="col-span-6 font-medium text-foreground">
                    {{ props.client.created_at ?? '—' }}
                </dd>
            </div>

        </dl>
    </CardContent>
</Card>
            </div>
        </div>
    </AppLayout>
</template>
