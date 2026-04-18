<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const name = page.props.name;

defineProps<{
	title?: string;
	description?: string;
}>();
</script>

<template>
	<div
		class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
		<div class="relative hidden h-full flex-col bg-muted p-10 text-white lg:flex dark:border-r border-white/10">
			<div class="absolute inset-0 bg-cover bg-center bg-no-repeat"
				style="background-image: url('/img/login_left.jpg');">
				<div
					class="absolute inset-0 bg-gradient-to-br from-zinc-950/90 via-zinc-900/80 to-blue-900/40 backdrop-blur-[1px]" />
			</div>

			<Link :href="home()" class="relative z-20 flex items-center text-xl font-bold tracking-tight">
				<div
					class="mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-zinc-600 shadow-lg shadow-zinc-500/20">
					<AppLogoIcon class="size-5 fill-current text-white" />
				</div>
				<span class="tracking-tighter">{{ name }}</span>
			</Link>

			<div class="relative z-20 mt-auto mb-12 max-w-md">
				<div class="space-y-6">
					<span
						class="inline-flex items-center rounded-full bg-[#fb8426] shadow-lg shadow-[#fb8426]/20 px-3 py-1 text-xs font-medium text-white ring-1 ring-inset ring-white/20">
						Sakrura Enterprise
					</span>

					<div class="space-y-3">
						<h1 class="text-4xl font-bold leading-tight tracking-tight">
							Manage your <span class="text-[#fb8426]">customer</span> relationships with precision.
						</h1>
						<p class="text-lg text-zinc-400 leading-relaxed">
							{{ name }} helps you streamline sales, automate workflows, and grow your business with
							data-driven insights.
						</p>
					</div>

					<div class="flex items-center gap-4 pt-4 opacity-70">
						<div class="flex -space-x-2">
							<div v-for="i in 3" :key="i"
								class="inline-block size-8 rounded-full border-2 border-[#fb8426] bg-zinc-800"></div>
						</div>
						<p class="text-xs text-zinc-500 font-medium italic">
							Trusted by 500+ growing agencies
						</p>
					</div>
				</div>
			</div>

			<div
				class="relative z-20 mt-4 flex items-center justify-between text-xs text-zinc-500 border-t border-white/10 pt-6">
				<p>&copy; 2026 {{ name }} Inc.</p>
				<div class="flex gap-4">
					<a href="#" class="hover:text-white transition-colors">Privacy</a>
					<a href="#" class="hover:text-white transition-colors">Terms</a>
				</div>
			</div>
		</div>

		<div
			class="lg:p-8 h-full flex items-center justify-center bg-slate-50/50 dark:bg-zinc-950/50 relative overflow-hidden">
			<div class="absolute -top-[10%] -right-[10%] size-64 rounded-full bg-blue-500/5 blur-3xl" />
			<div class="absolute -bottom-[10%] -left-[10%] size-64 rounded-full bg-indigo-500/5 blur-3xl" />

			<div class="mx-auto flex w-full flex-col justify-center space-y-8 sm:w-[400px] relative z-10">
				<div class="flex flex-col space-y-3 text-center">
					<div
						class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-2xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">

						<AppLogoIcon class="size-5 fill-current text-white" />
					</div>

					<h1 class="text-2xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-50" v-if="title">
						{{ title }}
					</h1>
					<p class="text-balance text-sm text-muted-foreground" v-if="description">
						{{ description }}
					</p>
				</div>

				<div
					class="p-1 rounded-2xl bg-white/40 dark:bg-zinc-900/40 backdrop-blur-sm border border-zinc-200/50 dark:border-zinc-800/50 shadow-xl shadow-zinc-200/20 dark:shadow-none">
					<div class="bg-white dark:bg-zinc-900 p-6 rounded-[calc(1rem-4px)] shadow-sm">
						<slot />
					</div>
				</div>
			</div>
		</div>
	</div>
</template>
