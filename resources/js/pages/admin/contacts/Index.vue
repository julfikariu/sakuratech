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
import { destroy as contactDestroy, show as contactShow } from '@/routes/admin/contacts';
import { type BreadcrumbItem } from '@/types';
import type { Contact, PaginationLink } from '@/types/models';
import { Eye, Trash2Icon } from 'lucide-vue-next';
import Search from './Search.vue';

interface PaginatedContacts {
    data: Contact[];
    current_page: number;
    last_page: number;
    per_page: number;
    total?: number;
    from?: number;
    to?: number;
    links: PaginationLink[];
}

const props = defineProps<{
    contacts: PaginatedContacts | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Contacts',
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
						<h2 class="text-xl font-bold">List of all contacts</h2>
					</div>
				</div>

				<!-- Right  -->
				<div>
				 	<Search />
				</div>
			</div>

            <div v-if="props.contacts && props.contacts.data.length > 0"
                class="overflow-x-auto rounded-xl border border-border bg-card">
                <Table>
                    <TableHeader>
                        <TableRow class="border-b border-border hover:bg-transparent">
                            <TableHead class="w-16 text-xs uppercase tracking-wide text-muted-foreground">ID</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Name</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Email</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Message</TableHead>
                            <TableHead class="text-xs uppercase tracking-wide text-muted-foreground">Submitted At</TableHead>
                            <TableHead class="text-center text-xs uppercase tracking-wide text-muted-foreground w-28">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="item in props.contacts.data" :key="item.id" class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                            <TableCell class="py-2">
                                <span class="inline-flex items-center justify-center text-xs font-medium
                                             bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300
                                             rounded-md px-2  min-w-[16px]">
                                    {{ item.id }}
                                </span>
                            </TableCell>
                            <TableCell class="py-2 font-medium text-foreground">{{ item.name }}</TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.email }}</TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.message }}</TableCell>
                            <TableCell class="py-2 text-sm text-muted-foreground">{{ item.created_at }}</TableCell>
                            <TableCell class="py-2">
                                <div class="flex gap-1.5 justify-end">
                                    <ModalLink :href="contactShow(item.id).url" :itemid="item.id" variant="ghost" :size="'sm'"
                                        aria-label="View contact"
                                        class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                        <Eye class="w-3.5 h-3.5" />
                                    </ModalLink>
                                    <Button @click="deleteBySwal(contactDestroy({ contact: item.id }).url, 'contact')" variant="ghost" size="sm"
                                        aria-label="Delete contact"
                                        class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                        <Trash2Icon class="w-3.5 h-3.5" />
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
                <Pagination :from="Number(props.contacts.from)" :to="Number(props.contacts.to)"
                    :total="Number(props.contacts.total)" :links="props.contacts.links" class="mt-4" />
            </div>
            <NoResults v-else />

        </div>
    </AppLayout>
</template>
