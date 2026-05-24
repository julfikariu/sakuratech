<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import {
	Sidebar,
	SidebarContent,
	SidebarFooter,
	SidebarHeader,
	SidebarMenu,
	SidebarMenuButton,
	SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from "@/routes";
import { index as clients } from '@/routes/admin/clients';
import { index as contacts } from '@/routes/admin/contacts';
import { index as invoices } from '@/routes/admin/invoices';
import { index as leads } from '@/routes/admin/leads';
import { index as payments } from '@/routes/admin/payments';
import { index as permissions } from '@/routes/admin/permission';
import { index as portfolios } from '@/routes/admin/portfolios';
import { index as services } from '@/routes/admin/services';
import { index as projects } from '@/routes/admin/projects';
import { index as roles } from '@/routes/admin/role';
import { index as tasks } from '@/routes/admin/tasks';
import { index as teamMembers } from '@/routes/admin/team-members';
import { index as tickets } from '@/routes/admin/tickets';
import { general } from '@/routes/admin/settings';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { hasPermission } from '@/composables/useHasPermission';
import { computed } from 'vue';
import {
	Briefcase,
	ConciergeBell,
	ContactRound,
	Key,
	LayoutGrid,
	ListChecks,
	Mail,
	Receipt,
	SquareKanban,
	Settings,
	User,
	Users,
	WalletCards
} from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
const { can } = hasPermission();

const mainNavItems: NavItem[] = [
	{
		title: 'Dashboard',
		href: dashboard(),
		icon: LayoutGrid,
	},
	{
		title: 'Leads',
		href: leads(),
		icon: Mail,
		permission: 'Lead List',
	},
	{
		title: 'Contacts',
		href: contacts(),
		icon: ContactRound,
		permission: 'Contact List',
	},
	{
		title: 'Team Members',
		href: teamMembers(),
		icon: Users,
		permission: 'User List',
	},
	{
		title: 'Roles',
		href: roles(),
		icon: ListChecks,
		permission: 'Role List',
	},
	{
		title: 'Permissions',
		href: permissions(),
		icon: Key,
		permission: 'Permission List',
	},
	{
		title: 'Clients',
		href: clients(),
		icon: User,
		permission: 'Client List',
	},
	{
		title: 'Portfolios',
		href: portfolios(),
		icon: Briefcase,
		permission: 'Portfolio List',
	},
	{
		title: 'Services',
		href: services(),
		icon: ConciergeBell,
		permission: 'Service List',
	},
	{
		title: 'Projects',
		href: projects(),
		icon: SquareKanban,
		permission: 'Project List',
	},
	{
		title: 'Tasks',
		href: tasks(),
		icon: ListChecks,
		permission: 'Task List',
	},
	{
		title: 'Tickets',
		href: tickets(),
		icon: SquareKanban,
		permission: 'Ticket List',
	},
	{
		title: 'Invoices',
		href: invoices(),
		icon: Receipt,
		permission: 'Invoice List',
	},
	{
		title: 'Payments',
		href: payments(),
		icon: WalletCards,
		permission: 'Payment List',
	},
	{
		title: 'Settings',
		href: general(),
		icon: Settings,
		permission: 'Settings',
	},
];

const filteredNavItems = computed(() => {
	return mainNavItems.filter(item => {
		if (!item.permission) return true;
		if (Array.isArray(item.permission)) {
			return item.permission.some(p => can(p));
		}
		return can(item.permission);
	});
});

const footerNavItems: NavItem[] = [

];
</script>

<template>
	<Sidebar collapsible="icon" variant="inset">
		<SidebarHeader>
			<SidebarMenu>
				<SidebarMenuItem>
					<SidebarMenuButton size="lg" as-child>
						<Link :href="dashboard()">
							<AppLogo />
						</Link>
					</SidebarMenuButton>
				</SidebarMenuItem>
			</SidebarMenu>
		</SidebarHeader>

		<SidebarContent>
			<NavMain :items="filteredNavItems" />
		</SidebarContent>

		<SidebarFooter>
			<NavFooter :items="footerNavItems" />
			<!-- <NavUser /> -->
		</SidebarFooter>
	</Sidebar>
	<slot />
</template>
