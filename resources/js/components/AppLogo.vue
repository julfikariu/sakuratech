<script setup lang="ts">
// import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <!-- <div
        class="flex aspect-square size-8 items-center justify-center rounded-md  text-sidebar-primary-foreground"
    >
        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate leading-tight font-semibold">{{ $page.props.general_settings.name}}</span>
    </div> -->

	<div class="flex items-center gap-3 px-1">
		<div class="flex aspect-square size-9 items-center justify-center rounded-xl p-1.5 shadow-sm bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700">
			<img
				:src="$page.props.general_settings.logo"
				:alt="$page.props.general_settings.name"
				class="w-full h-full object-contain"
			/>
		</div>

		<div class="grid flex-1 text-left">
			<span class="truncate leading-tight font-bold text-lg tracking-tight text-zinc-900 dark:text-zinc-100">
				{{ $page.props.general_settings.name }}
			</span>
			<span class="text-[10px] uppercase tracking-widest text-zinc-500 font-medium">
				Management System
			</span>
		</div>
	</div>

</template>
