<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import SettingsLayout from './SettingsLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Save, LoaderCircle } from 'lucide-vue-next';
import SinglePhotoUpload from '@/components/SinglePhotoUpload.vue';
import InputError from '@/components/InputError.vue';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import SettingController from '@/actions/App/Http/Controllers/Admin/SettingController';

interface Props {
    settings: Record<string, string>;
}

const props = defineProps<Props>();

const form = useForm({
    company_name: props.settings.company_name ?? '',
    company_phone: props.settings.company_phone ?? '',
    company_email: props.settings.company_email ?? '',
    company_logo: null as File | null,
    company_logo_url: props.settings.company_logo ?? '',
	signature: props.settings.signature ?? '',
});

function submit() {
    form.post(SettingController.updateGeneral.url(), {
        forceFormData: true,
        preserveScroll: true,
		onSuccess: () => {
			// Optional: Add success notification here.
			// Toast.success('Settings updated successfully.');
		},
    });
}

</script>

<template>
    <SettingsLayout>
        <div class="p-6">
			<div class="mb-6 space-y-1">
				<h2 class="text-lg font-semibold tracking-tight">
					Setup Settings
				</h2>
				<p class="text-sm text-muted-foreground">
					Manage your application global configurations and preferences.
				</p>
			</div>

            <form @submit.prevent="submit" class="mt-8 max-w-3xl space-y-6">

				<div class="grid gap-6">
                    <div class="flex items-center">
                        <Label class="mr-4 w-1/6 justify-end"> Company Name :</Label>
                        <div class="w-5/6">
                            <Input id="company_name" v-model="form.company_name" placeholder="Enter company name" :disabled="form.processing" />
                            <InputError :message="form.errors.company_name" />
                        </div>
                    </div>
				</div>
				<div class="grid gap-6">
                    <div class="flex items-center">
						<Label class="mr-4 w-1/6 justify-end"> Company Phone :</Label>
						<div class="w-5/6">
							<Input id="company_phone" v-model="form.company_phone" placeholder="+1 (555) 000-0000" :disabled="form.processing" />
							<InputError :message="form.errors.company_phone" />
						</div>
					</div>
				</div>
				<div class="grid gap-6">
					<div class="flex items-center">
						<Label class="mr-4 w-1/6 justify-end"> Company Email :</Label>
						<div class="w-5/6">
							<Input id="company_email" v-model="form.company_email" type="email" placeholder="support@company.com" :disabled="form.processing" />
							<InputError :message="form.errors.company_email" />
						</div>
					</div>
				</div>


				<div class="grid gap-6">
					<div class="flex items-start">
						<Label class="mr-4 mt-1 w-1/6 justify-end"> Signature :</Label>
						<div class="w-5/6">
							<Textarea v-model="form.signature" rows="3" placeholder="Enter signature content" :disabled="form.processing" />
						</div>
					</div>
				</div>


                <div class="grid gap-6">
					<div class="flex items-center">
						<Label class="mr-4 w-1/6 justify-end">Company Logo:</Label>
						<div class="w-5/6">
							<SinglePhotoUpload name="company_logo" v-model:file="form.company_logo" :photoUrl="form.company_logo_url" />
							<InputError :message="form.errors.company_logo" />
						</div>
					</div>
                </div>

                <div class="pt-6 border-t flex justify-end">
                    <Button type="submit" variant="save" :disabled="form.processing" class="h-11 px-8">
                        <LoaderCircle v-if="form.processing" class="w-4 h-4 mr-2 animate-spin" />
                        <Save v-else class="w-4 h-4 mr-2" />
                        Save Changes
                    </Button>
                </div>
            </form>
        </div>
    </SettingsLayout>
</template>
