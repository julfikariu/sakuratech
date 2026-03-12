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

	<div class="flex aspect-square size-8 items-center justify-center rounded-md">
		<img :src="$page.props.general_settings.logo" :alt="$page.props.general_settings.name" class="w-full h-8 object-cover" />
	</div>
	<div class="ml-1 grid flex-1 text-left text-sm">
		<span class="mb-0.5 truncate leading-tight font-semibold text-xl">{{ $page.props.general_settings.name}}</span>
	</div>

</template>
