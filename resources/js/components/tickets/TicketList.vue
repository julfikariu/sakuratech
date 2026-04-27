<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow
} from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Eye,
    Plus,
    Search,
    MessageSquare,
    Clock,
    AlertCircle
} from 'lucide-vue-next';
import { Input } from '@/components/ui/input';
import { ref, computed } from 'vue';
import { show as ticketShow } from '@/routes/admin/tickets';

interface Ticket {
    id: number;
    title: string;
    status: string;
    priority: string;
    assignee_name: string;
    created_at: string;
}

interface Props {
    tickets: Ticket[];
    createUrl: string;
}

const props = defineProps<Props>();

const search = ref('');

const filteredTickets = computed(() => {
    if (!search.value) return props.tickets;
    return props.tickets.filter(t =>
        t.title.toLowerCase().includes(search.value.toLowerCase()) ||
        t.assignee_name.toLowerCase().includes(search.value.toLowerCase())
    );
});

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
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div class="relative w-72">
                <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                <Input
                    v-model="search"
                    type="search"
                    placeholder="Search tickets..."
                    class="pl-9"
                />
            </div>
            <Button as-child size="sm" class="gap-2">
                <Link :href="createUrl">
                    <Plus class="w-4 h-4" /> Create Ticket
                </Link>
            </Button>
        </div>

        <div class="rounded-md border bg-white dark:bg-slate-950 overflow-hidden">
            <Table>
                <TableHeader class="bg-slate-50/50 dark:bg-slate-900/50">
                    <TableRow>
                        <TableHead class="w-[80px]">ID</TableHead>
                        <TableHead>Ticket Details</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead>Priority</TableHead>
                        <TableHead>Assignee</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="ticket in filteredTickets" :key="ticket.id"
                        class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/50 transition-colors">
                        <TableCell class="font-mono text-xs text-muted-foreground">#{{ ticket.id }}</TableCell>
                        <TableCell>
                            <div class="flex flex-col gap-1">
                                <Link :href="ticketShow(ticket.id).url"
                                    class="font-semibold hover:text-primary transition-colors line-clamp-1">
                                    {{ ticket.title }}
                                </Link>
                                <div class="flex items-center gap-2 text-[10px] text-muted-foreground uppercase tracking-wider font-medium">
                                    <MessageSquare class="w-3 h-3" />
                                    <span>Support Ticket</span>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell>
                            <Badge :class="getStatusColor(ticket.status)" variant="secondary" class="font-medium">
                                {{ ticket.status }}
                            </Badge>
                        </TableCell>
                        <TableCell>
                            <div class="flex items-center gap-2">
                                <div :class="['w-2 h-2 rounded-full', ticket.priority === 'High' ? 'bg-red-500' : ticket.priority === 'Medium' ? 'bg-amber-500' : 'bg-emerald-500']"></div>
                                <span class="text-xs font-medium">{{ ticket.priority }}</span>
                            </div>
                        </TableCell>
                        <TableCell>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center text-[10px] font-bold text-primary">
                                    {{ ticket.assignee_name.charAt(0) }}
                                </div>
                                <span class="text-xs">{{ ticket.assignee_name }}</span>
                            </div>
                        </TableCell>
                        <TableCell>
                            <div class="flex items-center gap-1 text-xs text-muted-foreground">
                                <Clock class="w-3 h-3" />
                                {{ ticket.created_at }}
                            </div>
                        </TableCell>
                        <TableCell class="text-right">
                            <Button variant="ghost" size="icon" as-child class="opacity-0 group-hover:opacity-100 transition-opacity">
                                <Link :href="ticketShow(ticket.id).url">
                                    <Eye class="w-4 h-4" />
                                </Link>
                            </Button>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredTickets.length === 0">
                        <TableCell colspan="7" class="h-32 text-center text-muted-foreground">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <AlertCircle class="w-8 h-8 text-slate-200" />
                                <p>No tickets found.</p>
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>
    </div>
</template>
