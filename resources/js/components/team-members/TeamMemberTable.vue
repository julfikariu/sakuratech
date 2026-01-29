<script setup lang="ts">
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button';
import { SquarePen, Trash2Icon } from 'lucide-vue-next';
import NoResults from '@/components/NoResults.vue';
import Pagination from '@/components/Pagination.vue';
import { edit as teamMemberEdit } from '@/routes/admin/team-members';
import { destroy as teamMemberDelete } from '@/routes/admin/team-members';
import ModalLink from '@/components/ModalLink.vue';
import { deleteBySwal } from '@/composables/useSwal';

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
        class="overflow-x-auto bg-white dark:bg-gray-900 rounded shadow">
        <Table>
            <TableHeader>
                <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead>Email</TableHead>
                    <TableHead>Phone</TableHead>
                    <TableHead>Job Title</TableHead>
                    <TableHead>Role</TableHead>
                    <TableHead class="text-right">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="item in props.teamMembers.data" :key="item.id">
                    <TableCell>{{ item.name }}</TableCell>
                    <TableCell>{{ item.email }}</TableCell>
                    <TableCell>{{ item.phone || '-' }}</TableCell>
                    <TableCell>{{ item.job_title || '-' }}</TableCell>
                    <TableCell>
                        <span v-for="role in item.roles" :key="role.id" class="px-2 py-1 bg-gray-100 rounded text-xs mr-1">
                            {{ role.name }}
                        </span>
                    </TableCell>
                    <TableCell class="text-right flex gap-2 justify-end">
                        <ModalLink :href="teamMemberEdit(item.id).url" variant="edit" :size="'sm'">
                            <SquarePen class="w-4 h-4" />
                        </ModalLink>
                        <Button @click="deleteBySwal(teamMemberDelete(item.id).url, 'team member')"
                            variant="delete" size="sm" title="Delete team member">
                            <Trash2Icon class="w-4 h-4" />
                        </Button>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
        <Pagination :from="Number(props.teamMembers.from)" :to="Number(props.teamMembers.to)"
            :total="Number(props.teamMembers.total)" :links="props.teamMembers.links" class="mt-4" />
    </div>
    <NoResults v-else />
</template>
