<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import Modal from '@/components/Modal.vue';
import { modal, close } from '@/composables/useModal';
import { X } from 'lucide-vue-next';
import { type Contact } from '@/types/models';
import {
    Table,
    TableBody,
    TableCell,
    TableRow,
} from '@/components/ui/table';

const props = defineProps<{
    contact: Contact;
}>();
</script>

<template>
    <Modal :show="true" :size="'lg'" title="Contact Details" @close="close">

		<div class="overflow-x-auto  bg-white dark:bg-gray-900 rounded overflow-y-hidden ">
		<Table>
			<TableBody>
				<TableRow>
					<TableCell class="py-2 font-semibold text-gray-700 w-1/7">Name</TableCell>
					<TableCell class="py-2 text-center w-2">:</TableCell>
					<TableCell class="py-2">{{ props.contact.name }}</TableCell>
				</TableRow>
				<TableRow>
					<TableCell class="py-2 font-semibold text-gray-700 w-1/7">Email</TableCell>
					<TableCell class="py-2 text-center w-2">:</TableCell>
					<TableCell class="py-2">{{ props.contact.email }}</TableCell>
				</TableRow>
				<TableRow>
					<TableCell class="py-2 font-semibold text-gray-700 w-1/7">Subject</TableCell>
					<TableCell class="py-2 text-center w-2">:</TableCell>
					<TableCell class="py-2">{{ props.contact.subject }}</TableCell>
				</TableRow>
				<TableRow>
					<TableCell class="py-2 font-semibold text-gray-700 w-1/7">Message</TableCell>
					<TableCell class="py-2 text-center w-2">:</TableCell>
					<TableCell class="py-2">{{ props.contact.message }}</TableCell>
				</TableRow>
				<TableRow>
					<TableCell class="py-2 font-semibold text-gray-700 w-1/7">Submitted At</TableCell>
					<TableCell class="py-2 text-center w-2">:</TableCell>
					<TableCell class="py-2">{{ props.contact.created_at }}</TableCell>
				</TableRow>
			</TableBody>
		</Table>
		</div>

		<template #footer>
			 <div class="flex justify-start gap-3">

                <Button @click.prevent="close" variant="secondary" class="cursor-pointer">
                    <X class="w-4 h-4" /> Close
                </Button>
            </div>
		</template>
    </Modal>
</template>
