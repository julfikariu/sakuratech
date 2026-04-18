<script setup lang="ts">
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { urlIsActive } from '@/lib/utils';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

defineProps<{
    items: NavItem[];
}>();

const page = usePage();
</script>

<template>
    <SidebarGroup class="px-2 py-0 mt-3">

        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="urlIsActive(item.href, page.url)"
                    :tooltip="item.title"
                    class="group relative"
                >
                   <Link :href="item.href" class="relative flex items-center w-full px-3 py-2 rounded-lg transition-all duration-200  dark:hover:bg-white/5">
						<component
							:is="item.icon"
							class="mr-3 h-4 w-4 transition-colors"
							:class="urlIsActive(item.href, page.url)
								? 'text-primary'
								: 'text-zinc-500 dark:text-zinc-400'"
						/>

						<span
							class="transition-colors text-sm"
							:class="urlIsActive(item.href, page.url)
								? 'font-semibold text-primary'
								: 'text-zinc-600 dark:text-zinc-400 '"
						>
							{{ item.title }}
						</span>

						<div
							v-if="urlIsActive(item.href, page.url)"
							class="absolute left-0 h-5 w-1 bg-primary rounded-r-full shadow-[0_0_10px_rgba(251,132,38,0.5)]"
						/>
					</Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
