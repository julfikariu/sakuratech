<script setup lang="ts">
import ModalLink from '@/components/ModalLink.vue';
import NoResults from '@/components/NoResults.vue';
import Pagination from '@/components/Pagination.vue';
import { Button } from '@/components/ui/button';
import {
	Table,
	TableBody,
	TableCell,
	TableHead,
	TableHeader,
	TableRow,
} from '@/components/ui/table';
import { deleteBySwal } from '@/composables/useSwal';
import { destroy as teamMemberDelete, edit as teamMemberEdit } from '@/routes/admin/team-members';
import { SquarePen, Trash2Icon } from 'lucide-vue-next';

interface Role {
    id: number;
    name: string;
}

interface TeamMember {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    job_title: string | null;
    roles: Role[];
}

interface PaginatedTeamMembers {
    data: TeamMember[];
    links: any[];
    from: number;
    to: number;
    total: number;
}

const props = defineProps<{
    teamMembers: PaginatedTeamMembers | null;
}>();

</script>

<template>
    <div v-if="props.teamMembers && props.teamMembers.data.length > 0"
        class="overflow-x-auto rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Name</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Email</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Phone</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Job Title</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Role</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="item in props.teamMembers.data" :key="item.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                    <TableCell class="py-2">
                        <span class="inline-flex items-center justify-center text-xs font-medium
                                     bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                     rounded-md px-2  min-w-[16px]">
                            {{ item.id }}
                        </span>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground">{{ item.name }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.email }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.phone || '-' }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ item.job_title || '-' }}</TableCell>
                    <TableCell class="py-2">
                        <span v-for="role in item.roles" :key="role.id" class="px-2 py-1 bg-gray-100 rounded text-xs mr-1">
                            {{ role.name }}
                        </span>
                    </TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <ModalLink :href="teamMemberEdit(item.id).url" variant="ghost" :size="'sm'"
                                aria-label="Edit team member"
                                class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-green-700 dark:text-green-400">
                                <SquarePen class="w-3.5 h-3.5" />
                            </ModalLink>
                            <Button @click="deleteBySwal(teamMemberDelete(item.id).url, 'team member')"
                                variant="ghost" size="sm" title="Delete team member"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                <Trash2Icon class="w-3.5 h-3.5" />
                            </Button>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
        <Pagination :from="Number(props.teamMembers.from)" :to="Number(props.teamMembers.to)"
            :total="Number(props.teamMembers.total)" :links="props.teamMembers.links" class="mt-4" />
    </div>
    <NoResults v-else />
</template>
