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
                    <Link :href="item.href" class="flex items-center w-full">
                        <component :is="item.icon" class="mr-2 h-4 w-4 transition-colors" :class="urlIsActive(item.href, page.url) ? 'text-primary' : 'text-gray-500'" />
                        <span class="transition-colors" :class="urlIsActive(item.href, page.url) ? 'font-semibold text-primary' : 'text-gray-600'">{{ item.title }}</span>

                        <!-- Active Indicator -->
                        <div v-if="urlIsActive(item.href, page.url)" class="absolute left-0 h-4 w-1 bg-primary rounded-r-full" />
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
