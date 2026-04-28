<script setup lang="ts">
import { ref, watch, onMounted } from 'vue';
import { useForm, Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Button } from '@/components/ui/button';
import InputError from '@/components/InputError.vue';
import TipTapEditor from '@/components/TipTapEditor.vue';
import FileUpload from '@/components/FileUpload.vue';
import AttachmentPreview from '@/components/attachment/AttachmentPreview.vue';
import { Loader2, Save, ArrowLeft } from 'lucide-vue-next';
import {
    index as ticketIndex,
    store as ticketStore,
    update as ticketUpdate,
} from '@/routes/admin/tickets';
import axios from 'axios';

interface Props {
    clients: { id: number; name: string }[];
    users: { id: number; name: string }[];
    initial_client_id?: number | null;
    initial_project_id?: number | null;
    ticket?: any;
    is_edit?: boolean;
}

const props = defineProps<Props>();

const projects = ref<{ id: number; title: string }[]>([]);
const loadingProjects = ref(false);

const form = useForm({
    title: props.ticket?.title || '',
    description: props.ticket?.description || '',
    assigned_to: props.ticket?.assigned_to || null,
    priority: props.ticket?.priority || 'Medium',
    status: props.ticket?.status || 'Open',
    client_id: props.initial_client_id || props.ticket?.client_id || null,
    project_id: props.initial_project_id || props.ticket?.project_id || null,
    attachments: [] as File[],
});

watch(() => form.client_id, async (newClientId, oldClientId) => {
    if (newClientId) {
        if (newClientId !== oldClientId) {
            form.project_id = null;
        }
        fetchProjects(newClientId);
    } else {
        projects.value = [];
        form.project_id = null;
    }
});

const fetchProjects = async (clientId: number) => {
    loadingProjects.value = true;
    try {
        const response = await axios.get(`/admin/get-projects-by-client/${clientId}`);
        projects.value = response.data;
    } catch (error) {
        console.error('Error fetching projects:', error);
    } finally {
        loadingProjects.value = false;
    }
};

onMounted(() => {
    if (form.client_id) {
        fetchProjects(form.client_id);
    }
});

const submit = () => {
    if (props.is_edit) {
        form.put(ticketUpdate(props.ticket.id).url, {
            preserveScroll: true,
        });
    } else {
        form.post(ticketStore().url, {
            preserveScroll: true,
        });
    }
};

const breadcrumbs = [
    { title: 'Tickets', href: ticketIndex().url },
    { title: props.is_edit ? 'Edit Ticket' : 'Create Ticket', href: '#' },
];
</script>

<template>
    <Head :title="is_edit ? 'Edit Ticket' : 'Create Ticket'" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="ticketIndex().url">
                            <ArrowLeft class="w-5 h-5" />
                        </Link>
                    </Button>
                    <h1 class="text-3xl font-bold tracking-tight">{{ is_edit ? 'Edit Ticket' : 'Create New Ticket' }}</h1>
                </div>
                <Button @click="submit" :disabled="form.processing" class="gap-2">
                    <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                    <Save v-else class="w-4 h-4" />
                    {{ is_edit ? 'Update Ticket' : 'Create Ticket' }}
                </Button>
            </div>

            <div class="grid grid-cols-12 gap-6">
                <!-- Left Column: Metadata -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-lg">Ticket Details</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-4">
                            <div class="space-y-2">
                                <Label for="client">Client</Label>
                                <Select v-model="form.client_id">
                                    <SelectTrigger id="client">
                                        <SelectValue placeholder="Select Client" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="client in clients" :key="client.id" :value="client.id">
                                            {{ client.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.client_id" />
                            </div>

                            <div class="space-y-2">
                                <Label for="project">Project (Optional)</Label>
                                <Select v-model="form.project_id" :disabled="!form.client_id || loadingProjects">
                                    <SelectTrigger id="project">
                                        <SelectValue :placeholder="loadingProjects ? 'Loading...' : 'Select Project'" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem :value="null">None (Client Level)</SelectItem>
                                        <SelectItem v-for="project in projects" :key="project.id" :value="project.id">
                                            {{ project.title }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.project_id" />
                            </div>

                            <div class="space-y-2">
                                <Label for="priority">Priority</Label>
                                <Select v-model="form.priority">
                                    <SelectTrigger id="priority">
                                        <SelectValue placeholder="Select Priority" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="Low">Low</SelectItem>
                                        <SelectItem value="Medium">Medium</SelectItem>
                                        <SelectItem value="High">High</SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.priority" />
                            </div>

                            <div class="space-y-2">
                                <Label for="assignee">Assignee</Label>
                                <Select v-model="form.assigned_to">
                                    <SelectTrigger id="assignee">
                                        <SelectValue placeholder="Select Assignee" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem :value="null">Unassigned</SelectItem>
                                        <SelectItem v-for="user in users" :key="user.id" :value="user.id">
                                            {{ user.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.assigned_to" />
                            </div>

                            <div class="space-y-2">
                                <Label for="status">Status</Label>
                                <Select v-model="form.status">
                                    <SelectTrigger id="status">
                                        <SelectValue placeholder="Select Status" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="Open">Open</SelectItem>
                                        <SelectItem value="Pending">Pending</SelectItem>
                                        <SelectItem value="Closed">Closed</SelectItem>
                                    </SelectContent>
                                </Select>
                                <InputError :message="form.errors.status" />
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Right Column: Content -->
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-lg">Ticket Content</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <div class="space-y-2">
                                <Label for="title">Subject / Title</Label>
                                <Input v-model="form.title" id="title" placeholder="What is this ticket about?" class="text-lg font-medium" />
                                <InputError :message="form.errors.title" />
                            </div>

                            <div class="space-y-2">
                                <Label>Description</Label>
                                <TipTapEditor v-model="form.description" placeholder="Describe the issue in detail..." />
                                <InputError :message="form.errors.description" />
                            </div>

                            <div class="space-y-2">
                                <Label>Attachments</Label>
                                <div v-if="is_edit && ticket.attachments?.length > 0" class="mb-4">
                                    <Label class="text-xs text-slate-500 mb-2 block">Existing Attachments</Label>
                                    <AttachmentPreview :files="ticket.attachments" />
                                </div>
                                <FileUpload v-model:files="form.attachments" multiple />
                                <InputError :message="form.errors.attachments" />
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
