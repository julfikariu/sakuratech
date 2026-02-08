<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import Input from '@/components/ui/input/Input.vue';
import { useForm } from '@inertiajs/vue3';
import { LoaderCircle, Save, X } from 'lucide-vue-next';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import Modal from '@/components/Modal.vue';
import { modal, close } from '@/composables/useModal';
import { store as teamMemberStore } from '@/routes/admin/team-members';
import { update as teamMemberUpdate } from '@/routes/admin/team-members';
import RequiredSign from '@/components/RequiredSign.vue';
import { Toast } from '@/composables/useToast';

interface Role {
	id: number;
	name: string;
}

interface TeamMember {
	id: number;
	name: string;
	email: string;
	phone: string;
	job_title: string;
	roles: Role[];
}

interface Props {
	roles: Role[];
	teamMember?: TeamMember | null;
	is_edit: boolean;
}

const props = defineProps<Props>();

const form = useForm({
	id: props.teamMember?.id || 0,
	name: props.teamMember?.name || '',
	email: props.teamMember?.email || '',
	phone: props.teamMember?.phone || '',
	job_title: props.teamMember?.job_title || '',
	role: props.teamMember?.roles?.[0]?.name || '', // Default to first role or empty
});

function submitForm() {
	if (props.is_edit) {
		form.put(teamMemberUpdate(form.id).url, {
			onSuccess: () => {
				form.reset();
				close();
				modal.value = null;
				Toast.fire({
                    icon: 'success',
                    title: 'Team member updated successfully!',
                });
			},
			onError: (e) => {
				console.log('Error occurred', e);
			}
		});
	} else {

		form.post(teamMemberStore.url(), {
			onSuccess: () => {
				form.reset();
				close();
				modal.value = null;
				Toast.fire({
					icon: 'success',
					title: 'Team member created successfully!',
				});
			}
		});
	}
}

</script>

<template>
	<Modal :show="true" :size="'lg'" :title="props.is_edit ? 'Edit Team Member' : 'Create Team Member'" @close="close">
		<div class="pb-6 pr-6">
			<form @submit.prevent="submitForm">
				<div class="grid gap-6">

					<div class="flex items-center">
						<Label class="w-1/8 justify-end mr-4">
							<RequiredSign /> Name:
						</Label>
						<div class="w-7/8">
							<Input v-model="form.name" class="" />
							<InputError :message="form.errors.name" />
						</div>
					</div>

					<div class="flex items-center">
						<Label class="w-1/8 justify-end mr-4">
							<RequiredSign /> Email:
						</Label>
						<div class="w-7/8">
							<Input v-model="form.email" type="email" class="" />
							<InputError :message="form.errors.email" />
						</div>
					</div>

					<div class="flex items-center">
						<Label class="w-1/8 justify-end mr-4">Phone:</Label>
						<div class="w-7/8">
							<Input v-model="form.phone" class="" />
							<InputError :message="form.errors.phone" />
						</div>
					</div>

					<div class="flex items-center">
						<Label class="w-1/8 justify-end mr-4">Job Title:</Label>
						<div class="w-7/8">
							<Input v-model="form.job_title" class="" />
							<InputError :message="form.errors.job_title" />
						</div>
					</div>

					<div class="flex items-center">
						<Label class="w-1/8 justify-end mr-4">
							<RequiredSign /> Role:
						</Label>
						<div class="w-7/8">
							<Select v-model="form.role" name="role">
								<SelectTrigger class="w-full">
									<SelectValue placeholder="Select role" />
								</SelectTrigger>
								<SelectContent>
									<SelectItem v-for="role in props.roles" :key="role.id" :value="role.name">{{
										role.name }}</SelectItem>
								</SelectContent>
							</Select>
							<InputError :message="form.errors.role" />
						</div>
					</div>

					<div class="flex items-center">
						<Label class="w-1/8 justify-end mr-4"></Label>
						<div class="flex gap-2 w-1/12">
							<Button type="submit" variant="save" :disabled="form.processing">
								<LoaderCircle v-if="form.processing" class="w-4 h-4 animate-spin mr-2" />
								<Save v-else class="w-4 h-4" /> Save
							</Button>
							<Button type="button" class="cursor-pointer" variant="secondary" @click.prevent="close">
								<X class="w-4 h-4" /> Close
							</Button>
						</div>
					</div>

				</div>
			</form>
		</div>
	</Modal>


</template>
