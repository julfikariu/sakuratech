<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus } from 'lucide-vue-next';
import { dashboard } from "@/routes";
import { type BreadcrumbItem } from '@/types';
import { create as teamMemberCreate } from '@/routes/admin/team-members';
import ModalLink from '@/components/ModalLink.vue';
import TeamMemberTable from '@/components/team-members/TeamMemberTable.vue';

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

interface Flash {
    message?: string;
    type?: string;
}

const props = defineProps<{
    teamMembers: PaginatedTeamMembers | null;
    flash?: Flash;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Team Members',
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
						<h2 class="text-xl font-bold">All Team Members</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<ModalLink  :href="teamMemberCreate().url" :variant="'save'" title="Create New Team Member">
                    <Plus /> Add New
                </ModalLink>
				</div>
			</div>

            <div class="flex justify-between items-center w-full">

                <div class="w-1/3">
                    <!-- <Search /> -->
                </div>
            </div>

            <TeamMemberTable :teamMembers="props.teamMembers" />
        </div>
    </AppLayout>
</template>
