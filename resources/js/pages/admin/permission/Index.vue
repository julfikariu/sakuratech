<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import NoResults from '@/components/NoResults.vue';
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
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { destroy as permissionDelete } from '@/routes/admin/permission';
import { type BreadcrumbItem } from '@/types';
import { Plus, SquarePen, Trash2Icon } from 'lucide-vue-next';
import { ref } from 'vue';
import PermissionForm from './Form.vue';

interface Permission {
	id: number;
	name: string;
}

interface Props {
	permissions: Permission[];
}

const props = defineProps<Props>();

const isModalOpen = ref(false);
const modalMode = ref<'create' | 'edit'>('create');
const editingPermission = ref<Permission | null>(null);

function addPermission() {
	modalMode.value = 'create';
	isModalOpen.value = true;
	editingPermission.value = null;
}

function closeModal() {
	isModalOpen.value = false;
}

function editPermission(permission: Permission) {
	modalMode.value = 'edit';
	editingPermission.value = permission;
	isModalOpen.value = true;
}

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Permissions',
		href: '',
	},
];
</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6">

			<!-- Modal with transition -->
			<Transition enter-active-class="transition duration-300 ease-out"
				enter-from-class="transform scale-95 opacity-0" enter-to-class="transform scale-100 opacity-100"
				leave-active-class="transition duration-200 ease-in" leave-from-class="transform scale-100 opacity-100"
				leave-to-class="transform scale-95 opacity-0">
				<Modal v-if="isModalOpen" :show="isModalOpen"
					:title="modalMode === 'create' ? 'Add Permission' : 'Edit Permission'" @close="closeModal">
					<PermissionForm :mode="modalMode" :permission="editingPermission" @closemodal="closeModal" />
				</Modal>
			</Transition>

			<div class="flex items-center justify-between">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">Permission</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<Button variant="save" @click="addPermission">
						<Plus class="w-4 h-4" /> Add New
					</Button>
				</div>
			</div>

			<div v-if="props.permissions && props.permissions.length > 0" class="mt-4 overflow-x-auto  rounded-xl border border-border bg-card">
				<Table>
        <TableHeader>
            <TableRow class="border-b border-border hover:bg-transparent">
                <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Name</TableHead>
                <TableHead class="text-right text-xs uppercase tracking-wide text-muted-foreground w-24">Actions</TableHead>
            </TableRow>
        </TableHeader>
        <TableBody>
            <TableRow
                v-for="permission in props.permissions"
                :key="permission.id"
                class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                <TableCell class="py-1.5">
                    <span class="inline-flex items-center justify-center text-xs font-medium
                                 bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                 rounded-md px-2 py-0.5 min-w-[28px]">
                        {{ permission.id }}
                    </span>
                </TableCell>
                <TableCell class="py-1.5 font-medium text-foreground">{{ permission.name }}</TableCell>
                <TableCell class="py-1.5 text-right">
                    <div class="flex gap-1.5 justify-end">
                        <Button
                            @click="editPermission(permission)"
                            variant="edit"
                            size="icon-sm"
                            aria-label="Edit permission">
                            <SquarePen class="w-3.5 h-3.5" />
                        </Button>

                        <Button
                            @click="deleteBySwal(permissionDelete({ id: permission.id }).url, 'permission')"
                            variant="delete"
                            size="icon-sm"
                            title="Delete permission">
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
</template>
