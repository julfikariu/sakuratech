<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import TabMenu from '@/pages/admin/clients/TabMenu.vue';
import TicketList from '@/components/tickets/TicketList.vue';
import { Head } from '@inertiajs/vue3';
import { dashboard } from "@/routes";
import { index as clientIndex, show as clientShow } from '@/routes/admin/clients';
import { create as ticketCreate } from '@/routes/admin/tickets';

interface Props {
    client: any;
    tickets: any[];
}

const props = defineProps<Props>();

// Build the "create ticket" URL pre-scoped to this client
const createUrl = ticketCreate.url({ query: { client_id: props.client.id } });

const breadcrumbs = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Clients', href: clientIndex().url },
    { title: props.client.company_name, href: clientShow(props.client.id).url },
    { title: 'Tickets', href: '#' },
];
</script>

<template>
    <Head :title="`${client.company_name} - Tickets`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight mb-2">{{ client.company_name }}</h1>
                <TabMenu :client_id="client.id" />
            </div>

            <div class="mt-4">
                <TicketList :tickets="tickets" :createUrl="createUrl" />
            </div>
        </div>
    </AppLayout>
</template>
