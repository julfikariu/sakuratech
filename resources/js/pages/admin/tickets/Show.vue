<script setup lang="ts">
import { useForm, Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle, CardFooter } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import TipTapEditor from '@/components/TipTapEditor.vue';
import FileUpload from '@/components/FileUpload.vue';
import {
    Loader2,
    MessageSquare,
    Paperclip,
    Trash2,
    Edit,
    ArrowLeft,
    Clock,
    User as UserIcon,
    Calendar,
    AlertCircle
} from 'lucide-vue-next';
import {
    index as ticketIndex,
    edit as ticketEdit,
} from '@/routes/admin/tickets';
import { store as replyStore } from '@/routes/admin/tickets/replies';
import { Label } from '@/components/ui/label';

interface Props {
    ticket: any;
}

const props = defineProps<Props>();

const replyForm = useForm({
    message: '',
    attachments: [] as File[],
});

const submitReply = () => {
    replyForm.post(replyStore(props.ticket.id).url, {
        preserveScroll: true,
        onSuccess: () => replyForm.reset(),
    });
};

const getPriorityColor = (priority: string) => {
    switch (priority) {
        case 'High': return 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
        case 'Medium': return 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400';
        case 'Low': return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400';
        default: return 'bg-slate-100 text-slate-700';
    }
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'Open': return 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
        case 'Pending': return 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400';
        case 'Closed': return 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-400';
        default: return 'bg-slate-100 text-slate-700';
    }
};

const breadcrumbs = [
    { title: 'Tickets', href: ticketIndex().url },
    { title: `Ticket #${props.ticket.id}`, href: '#' },
];
</script>

<template>
    <Head :title="`Ticket - ${ticket.title}`" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 max-w-7xl mx-auto">
            <!-- Header Actions -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div class="flex items-center gap-4">
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="ticketIndex().url">
                            <ArrowLeft class="w-5 h-5" />
                        </Link>
                    </Button>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <Badge variant="outline" class="font-mono">#{{ ticket.id }}</Badge>
                            <Badge :class="getStatusColor(ticket.status)">{{ ticket.status }}</Badge>
                        </div>
                        <h1 class="text-3xl font-bold tracking-tight">{{ ticket.title }}</h1>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <Button variant="outline" size="sm" as-child class="gap-2">
                        <Link :href="ticketEdit(ticket.id).url">
                            <Edit class="w-4 h-4" /> Edit
                        </Link>
                    </Button>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-6">
                <!-- Left Column: Summary -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-lg">Metadata</CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800">
                                        <UserIcon class="w-4 h-4 text-slate-600 dark:text-slate-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Requester</p>
                                        <p class="font-semibold">{{ ticket.creator.name }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800">
                                        <Calendar class="w-4 h-4 text-slate-600 dark:text-slate-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Created At</p>
                                        <p class="font-semibold">{{ ticket.created_at }}</p>
                                        <p class="text-xs text-slate-400">{{ ticket.creator.time_ago }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800">
                                        <MessageSquare class="w-4 h-4 text-slate-600 dark:text-slate-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Context</p>
                                        <p class="font-semibold text-primary">{{ ticket.context.name }}</p>
                                        <Badge variant="secondary" class="mt-1 text-[10px] py-0 px-1.5 h-4">{{ ticket.context.type }}</Badge>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800">
                                        <AlertCircle class="w-4 h-4 text-slate-600 dark:text-slate-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Priority</p>
                                        <Badge :class="getPriorityColor(ticket.priority)" class="mt-1">{{ ticket.priority }}</Badge>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="p-2 rounded-lg bg-slate-100 dark:bg-slate-800">
                                        <UserIcon class="w-4 h-4 text-slate-600 dark:text-slate-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Assignee</p>
                                        <p class="font-semibold">{{ ticket.assigned_to?.name || 'Unassigned' }}</p>
                                    </div>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card v-if="ticket.attachments.length > 0">
                        <CardHeader>
                            <CardTitle class="text-lg flex items-center gap-2">
                                <Paperclip class="w-4 h-4" /> Attachments
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <ul class="space-y-2">
                                <li v-for="attachment in ticket.attachments" :key="attachment.id">
                                    <a :href="attachment.url" target="_blank"
                                        class="flex items-center gap-2 text-sm text-primary hover:underline group">
                                        <div class="p-1.5 rounded border group-hover:bg-slate-50">
                                            <Paperclip class="w-3 h-3" />
                                        </div>
                                        <span class="truncate max-w-[200px]">{{ attachment.name }}</span>
                                    </a>
                                </li>
                            </ul>
                        </CardContent>
                    </Card>
                </div>

                <!-- Right Column: Thread -->
                <div class="col-span-12 lg:col-span-8 space-y-8">
                    <!-- Original Post -->
                    <Card class="border-primary/20 shadow-lg shadow-primary/5">
                        <CardHeader class="flex flex-row items-center gap-4 bg-slate-50/50 dark:bg-slate-900/50 border-b pb-4">
                            <Avatar class="h-10 w-10 border-2 border-background ring-2 ring-primary/20">
                                <AvatarFallback>{{ ticket.creator.name.charAt(0) }}</AvatarFallback>
                            </Avatar>
                            <div class="flex-1">
                                <p class="font-bold text-slate-900 dark:text-slate-100">{{ ticket.creator.name }}</p>
                                <p class="text-xs text-slate-500 flex items-center gap-1">
                                    <Clock class="w-3 h-3" /> {{ ticket.creator.time_ago }}
                                </p>
                            </div>
                            <Badge variant="outline" class="bg-primary/5 text-primary border-primary/20">OP</Badge>
                        </CardHeader>
                        <CardContent class="pt-6">
                            <div class="prose prose-slate dark:prose-invert max-w-none" v-html="ticket.description"></div>
                        </CardContent>
                    </Card>

                    <!-- Replies -->
                    <div v-if="ticket.replies.length > 0"
                        class="space-y-6 relative before:absolute before:left-5 before:top-0 before:bottom-0 before:w-0.5 before:bg-slate-100 dark:before:bg-slate-800">
                        <div v-for="reply in ticket.replies" :key="reply.id" class="relative pl-12">
                            <!-- Timeline Dot -->
                            <div class="absolute left-3 top-5 h-4 w-4 rounded-full border-4 border-background bg-slate-300 dark:bg-slate-600 z-10"></div>

                            <Card>
                                <CardHeader class="flex flex-row items-center gap-4 py-3 border-b bg-slate-50/30">
                                    <Avatar class="h-8 w-8">
                                        <AvatarFallback>{{ reply.user.name.charAt(0) }}</AvatarFallback>
                                    </Avatar>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold">{{ reply.user.name }}</p>
                                        <p class="text-[10px] text-slate-500 flex items-center gap-1 uppercase tracking-tighter">
                                            <Clock class="w-2.5 h-2.5" /> {{ reply.time_ago }}
                                        </p>
                                    </div>
                                </CardHeader>
                                <CardContent class="pt-4 text-sm leading-relaxed">
                                    <div class="prose prose-sm dark:prose-invert max-w-none" v-html="reply.message"></div>

                                    <div v-if="reply.attachments?.length > 0" class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                                        <div class="flex flex-wrap gap-2">
                                            <a v-for="a in reply.attachments" :key="a.id" :href="a.url" target="_blank"
                                                class="flex items-center gap-2 px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 text-xs text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                                <Paperclip class="w-3 h-3" />
                                                <span>{{ a.name }}</span>
                                            </a>
                                        </div>
                                    </div>
                                </CardContent>
                            </Card>
                        </div>
                    </div>

                    <!-- Reply Form -->
                    <Card class="mt-12 border-2 border-primary/10 shadow-xl">
                        <CardHeader>
                            <CardTitle class="text-lg flex items-center gap-2 text-primary">
                                <MessageSquare class="w-5 h-5" /> Post a Reply
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="space-y-6">
                            <TipTapEditor v-model="replyForm.message" placeholder="Type your response here..." />

                            <div class="space-y-2">
                                <Label class="text-xs font-bold uppercase tracking-widest text-slate-500">Attachments</Label>
                                <FileUpload v-model:files="replyForm.attachments" multiple />
                            </div>
                        </CardContent>
                        <CardFooter class="bg-slate-50/50 dark:bg-slate-900/50 border-t flex justify-end py-4">
                            <Button @click="submitReply" :disabled="replyForm.processing || !replyForm.message" class="gap-2">
                                <Loader2 v-if="replyForm.processing" class="w-4 h-4 animate-spin" />
                                <MessageSquare v-else class="w-4 h-4" />
                                Submit Reply
                            </Button>
                        </CardFooter>
                    </Card>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
