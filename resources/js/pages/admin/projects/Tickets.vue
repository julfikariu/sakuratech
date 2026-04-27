<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import TabMenu from '@/pages/admin/projects/TabMenu.vue';
import TicketList from '@/components/tickets/TicketList.vue';
import { Head } from '@inertiajs/vue3';
import { dashboard } from "@/routes";
import { index as projectIndex, show as projectShow } from '@/routes/admin/projects';
import { create as ticketCreate } from '@/routes/admin/tickets';

interface Props {
    project: any;
    tickets: any[];
}

const props = defineProps<Props>();

// Pre-scope the create URL to this project (and its client)
const createUrl = ticketCreate.url({
    query: {
        client_id: props.project.client_id,
        project_id: props.project.id,
    }
});

const breadcrumbs = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Projects', href: projectIndex().url },
    { title: props.project.title, href: projectShow(props.project.id).url },
    { title: 'Tickets', href: '#' },
];
</script>

<template>
    <Head :title="`${project.title} - Tickets`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight mb-2">{{ project.title }}</h1>
                <TabMenu :project_id="project.id" />
            </div>

            <div class="mt-4">
                <TicketList :tickets="tickets" :createUrl="createUrl" />
            </div>
        </div>
    </AppLayout>
</template>
