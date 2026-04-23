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
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { create as taskCreate, destroy as taskDelete, edit as taskEdit, show as taskShow } from '@/routes/admin/tasks';
import { type BreadcrumbItem } from '@/types';
import { Eye, Plus, SquarePen, Trash2 } from 'lucide-vue-next';

interface Flash {
	message?: string;
	type?: string;
}

const props = defineProps<{
	tasks: any | null;
	flash?: Flash;
}>();

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Tasks',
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
						<h2 class="text-xl font-bold">All Tasks</h2>
					</div>
				</div>

				<div>
					<ModalLink :href="taskCreate().url" :variant="'save'" title="Create New Task">
						<Plus /> Add New
					</ModalLink>
				</div>
			</div>

			<div v-if="props.tasks && props.tasks.data.length > 0"
				class="overflow-x-auto rounded-xl border border-border bg-card">
				<Table>
					<TableHeader>
						<TableRow class="border-b border-border hover:bg-transparent">
							<TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Title</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Project</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Assigned To</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Due Date</TableHead>
							<TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Status</TableHead>
							<TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
						</TableRow>
					</TableHeader>
					<TableBody>
						<TableRow v-for="task in props.tasks.data" :key="task.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
							<TableCell class="py-2">
								<span class="inline-flex items-center justify-center text-xs font-medium
								             bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
								             rounded-md px-2  min-w-[16px]">
									{{ task.id }}
								</span>
							</TableCell>
							<TableCell class="py-2 font-medium text-foreground">{{ task.title }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ task.project_title }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ task.assigned_to_name }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ task.due_date }}</TableCell>
							<TableCell class="py-2 text-sm text-muted-foreground">{{ task.status }}</TableCell>
							<TableCell class="py-2">
								<div class="flex gap-1.5 justify-end">
									<a :href="taskShow({ task: task.id }).url">
										<Button variant="ghost" size="sm"
											aria-label="View task"
											class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
											<Eye class="w-3.5 h-3.5" />
										</Button>
									</a>
									<ModalLink :href="taskEdit({ task: task.id }).url" variant="ghost" :size="'sm'"
										aria-label="Edit task"
										class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
										<SquarePen class="w-3.5 h-3.5" />
									</ModalLink>
									<Button @click="deleteBySwal(taskDelete({ task: task.id }).url, 'task')"
										variant="ghost" size="sm" title="Delete task"
										class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
										<Trash2 class="w-3.5 h-3.5" />
									</Button>
								</div>
							</TableCell>
						</TableRow>
					</TableBody>
				</Table>

				<Pagination :from="Number(props.tasks.from)" :to="Number(props.tasks.to)"
					:total="Number(props.tasks.total)" :links="props.tasks.links" class="mt-4" />

			</div>
			<NoResults v-else message="No tasks found" />
		</div>
	</AppLayout>
</template>
