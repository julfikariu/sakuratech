<script setup lang="ts">
import TabMenu from './TabMenu.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from "@/routes";
import { index as projectIndex } from '@/routes/admin/projects';
import {
	FolderOpenIcon,
	UserIcon,
	CalendarIcon,
	CalendarCheckIcon,
	DollarSignIcon,
	ClockIcon,
	FileTextIcon,
} from 'lucide-vue-next'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import StatusBadge from '@/components/StatusBadge.vue'
import { type BreadcrumbItem } from '@/types';
import type { Project } from '@/types/models';

const props = defineProps<{
	project: Project;
}>();

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Dashboard',
		href: dashboard().url,
	},
	{
		title: 'Projects',
		href: projectIndex().url,
	},
	{
		title: props.project.title,
		href: '',
	},
];

</script>

<template>

	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6">
			<div class="flex items-center justify-between">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Project - ${props.project.title}` }}</h2>
					</div>
				</div>


			</div>

			<TabMenu :project_id="props.project.id" />
			<div class="space-y-6">

				<!-- Project Header Card -->
				<Card class="overflow-hidden">
					<CardHeader class="flex flex-row items-start justify-between gap-4 px-5 border-b border-border">
						<div class="flex items-center gap-3">
							<div
								class="w-9 h-9 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0">
								<FolderOpenIcon class="w-4 h-4 text-primary" />
							</div>
							<div>
								<h1 class="text-base font-semibold text-foreground leading-tight">
									{{ props.project.title }}
								</h1>
								<p class="text-xs text-muted-foreground mt-0.5">Project Details</p>
							</div>
						</div>
						<StatusBadge :status="props.project.status" />
					</CardHeader>

					<!-- Meta info row -->
					<CardContent class="p-0">
						<dl class="divide-y divide-border text-sm">

							<div class="grid grid-cols-12 gap-4 px-5 hover:bg-muted/40 transition-colors">
								<dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
									<UserIcon class="w-3.5 h-3.5 shrink-0" /> Client
								</dt>
								<dd class="col-span-9 font-medium text-foreground">
									{{ props.project.client?.company_name ?? '—' }}
								</dd>
							</div>

							<div class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
								<dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
									<CalendarIcon class="w-3.5 h-3.5 shrink-0" /> Start Date
								</dt>
								<dd class="col-span-9 font-medium text-foreground">
									{{ props.project.start_date ?? '—' }}
								</dd>
							</div>

							<div v-if="props.project.end_date"
								class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
								<dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
									<CalendarCheckIcon class="w-3.5 h-3.5 shrink-0" /> End Date
								</dt>
								<dd class="col-span-9 font-medium text-foreground">
									{{ props.project.end_date }}
								</dd>
							</div>

							<div v-if="props.project.budget"
								class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
								<dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
									<DollarSignIcon class="w-3.5 h-3.5 shrink-0" /> Budget
								</dt>
								<dd class="col-span-9 font-medium text-foreground">
									{{ props.project.budget }}
								</dd>
							</div>

							<div class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
								<dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
									<ClockIcon class="w-3.5 h-3.5 shrink-0" /> Created
								</dt>
								<dd class="col-span-9 text-xs text-muted-foreground">
									{{ props.project.created_at ?? '—' }}
								</dd>
							</div>

						</dl>
					</CardContent>
				</Card>

				<!-- Description Card -->
				<Card v-if="props.project.description" class="overflow-hidden">
					<CardHeader class="[.border-b]:pb-3  flex flex-row items-center gap-3 px-5 border-b border-border">
						<div
							class="w-8 h-8 rounded-lg bg-muted border border-border flex items-center justify-center shrink-0">
							<FileTextIcon class="w-4 h-4 text-muted-foreground" />
						</div>
						<CardTitle class="text-sm font-medium">Description</CardTitle>
					</CardHeader>
					<CardContent class="px-5 py-2">
						<!-- Rich text content rendered safely -->
						<div class="prose prose-sm dark:prose-invert max-w-none
                       prose-headings:font-medium prose-headings:text-foreground
                       prose-p:text-muted-foreground prose-p:leading-relaxed
                       prose-a:text-primary prose-a:no-underline hover:prose-a:underline
                       prose-strong:text-foreground prose-strong:font-medium
                       prose-ul:text-muted-foreground prose-ol:text-muted-foreground
                       prose-blockquote:border-l-primary prose-blockquote:text-muted-foreground
                       prose-code:text-foreground prose-code:bg-muted prose-code:px-1 prose-code:rounded"
							v-html="props.project.description" />
					</CardContent>
				</Card>

			</div>
		</div>
	</AppLayout>

</template>
