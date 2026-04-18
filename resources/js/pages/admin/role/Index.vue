<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import { Button } from '@/components/ui/button';
import {
	Table,
	TableBody,
	TableCell,
	TableHead,
	TableHeader,
	TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { deleteBySwal } from '@/composables/useSwal';
import { KeyIcon, SquarePen, Trash2Icon, Plus } from 'lucide-vue-next';
// import RolePermissionModal from '@Modules/DevTool/resources/js/pages/rolepermission/RolePermissionModal.vue';
import { ref } from 'vue';
import { type BreadcrumbItem } from '@/types';
import { dashboard } from '@/routes';
import type { Role } from '@/types/models';
import NoResults from '@/components/NoResults.vue';
import RoleForm from './Form.vue';
import { destroy as roleDelete } from '@/routes/admin/role';
import { editPermissions } from '@/actions/App/Http/Controllers/Admin/RoleController';
import ModalLink from '@/components/ModalLink.vue';


interface Props {
	roles: Role[];
}

const props = defineProps<Props>();

const isModalOpen = ref(false);
const modalMode = ref<'create' | 'edit'>('create');
const editingRole = ref<Role | null>(null);
const isPermModalOpen = ref(false);
const permRoleId = ref<number | null>(null);

function addRole() {
	modalMode.value = 'create';
	isModalOpen.value = true;
	editingRole.value = null;
}

// Close modal
function closeModal() {
	isModalOpen.value = false;
}

function editRole(role: Role) {
	modalMode.value = 'edit';
	editingRole.value = role;
	isModalOpen.value = true;
}

function openPermissionModal(role: Role) {
	permRoleId.value = role.id;
	isPermModalOpen.value = true;
}

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Roles',
		href: '',
	},
];

</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6">

			<!-- Modal -->
			<Modal :show="isModalOpen" :title="modalMode === 'create' ? 'Add Role' : 'Edit Role'" @close="closeModal">
				<RoleForm :mode="modalMode" :role="editingRole" @closemodal="closeModal" />
			</Modal>

						<div class="flex items-center justify-between mb-4">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">All Roles</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<Button variant="save" @click="addRole">
					<Plus class="w-4 h-4" /> Add New
				</Button>
				</div>
			</div>

			 <!-- Table -->
    <div v-if="props.roles.length > 0" class="overflow-x-auto rounded-xl border border-border bg-card">
        <Table>
            <TableHeader>
                <TableRow class="border-b border-border hover:bg-transparent">
                    <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Name</TableHead>
                    <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Description</TableHead>
                    <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow
                    v-for="role in props.roles"
                    :key="role.id"
                    class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors"
                >
                    <TableCell class="py-2">
                        <span class="inline-flex items-center justify-center text-xs font-medium
                                     bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                     rounded-md px-2  min-w-[16px]">
                            {{ role.id }}
                        </span>
                    </TableCell>
                    <TableCell class="py-2 font-medium text-foreground">{{ role.name }}</TableCell>
                    <TableCell class="py-2 text-sm text-muted-foreground">{{ role.description }}</TableCell>
                    <TableCell class="py-2">
                        <div class="flex gap-1.5 justify-end">
                            <ModalLink
                                title="Manage Permissions"
                                :href="editPermissions({ id: role.id }).url"
                                variant="show" size="sm"
                                aria-label="Manage Role Permissions"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg
                                       border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                <KeyIcon class="w-3.5 h-3.5" />
                            </ModalLink>

                            <Button
                                @click="editRole(role)"
                                variant="ghost" size="sm"
                                aria-label="Edit role"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
                                <SquarePen class="w-3.5 h-3.5" />
                            </Button>

                            <Button
                                @click="deleteBySwal(roleDelete({ id: role.id }).url, 'role')"
                                variant="ghost" size="sm"
                                title="Delete role"
                                class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                <Trash2Icon class="w-3.5 h-3.5" />
                            </Button>
                        </div>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
			<NoResults v-else />
		</div>
	</AppLayout>

	<!-- Role Permission Modal -->
	<!-- <RolePermissionModal :open="isPermModalOpen" :role-id="permRoleId" @close="isPermModalOpen = false"
        @saved="() => {}" /> -->
</template>
