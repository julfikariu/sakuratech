<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
	Tooltip,
	TooltipContent,
	TooltipProvider,
	TooltipTrigger,
} from '@/components/ui/tooltip';
import AppLayout from '@/layouts/AppLayout.vue';
import PageHeader from '@/components/PageHeader.vue';
import { type BreadcrumbItem } from '@/types';
import { Form, Head } from '@inertiajs/vue3';
import { Eye, EyeOff, Info, RefreshCw } from 'lucide-vue-next';
import { ref } from 'vue';
import PasswordController from '@/actions/App/Http/Controllers/Settings/PasswordController';
import { dashboard } from "@/routes";


const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Password settings',
        href: '/settings/password',
    },
];

const passwordInput = ref<HTMLInputElement | null>(null);
const currentPasswordInput = ref<HTMLInputElement | null>(null);
const password = ref('');
const passwordConfirmation = ref('');
const passwordVisible = ref(false);
const passwordVisible2 = ref(false);
const passwordPasteError = ref('');
const confirmPasswordPasteError = ref('');

function generatePassword() {
    const length = 10;
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    let retVal = "";
    for (let i = 0, n = charset.length; i < length; ++i) {
        retVal += charset.charAt(Math.floor(Math.random() * n));
    }
    password.value = retVal;
    passwordConfirmation.value = retVal;
}

function handlePasswordPaste(event: ClipboardEvent) {
    const pastedText = event.clipboardData?.getData('text') || '';
    if (pastedText.length > 12) {
        passwordPasteError.value = 'Password cannot exceed 12 characters';
        event.preventDefault();
    } else {
        passwordPasteError.value = '';
    }
}

function handleConfirmPasswordPaste(event: ClipboardEvent) {
    const pastedText = event.clipboardData?.getData('text') || '';
    if (pastedText.length > 12) {
        confirmPasswordPasteError.value = 'Password cannot exceed 12 characters';
        event.preventDefault();
    } else {
        confirmPasswordPasteError.value = '';
    }
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Change Password',
        href: '',
    },
];

</script>

<template>
    <AppLayout>
        <Head title="Password settings" />

        <div class="p-6">
			<PageHeader title="My Account" description="" :breadcrumbs="breadcrumbs">

            </PageHeader>

            <div class="space-y-6">
				 <Card>
					<CardHeader>
						<CardTitle>Change Password</CardTitle>
					</CardHeader>
					<CardContent>
						<Form
							v-bind="PasswordController.update.form()"
							:options="{
								preserveScroll: true,
							}"
							reset-on-success
							:reset-on-error="['password', 'password_confirmation', 'current_password']"
							class="space-y-6 w-full md:w-[60%]"
							v-slot="{ errors, processing, recentlySuccessful }"
						>
							<div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-2">
								<Label class="md:w-2/8 md:justify-end" for="current_password">Current password:</Label>
								<div class="w-full md:w-6/8">
									<Input
										class="block w-full mt-1"
										:class="errors.current_password ? 'border-red-500' : 'border-gray-300'"
										id="current_password"
										ref="currentPasswordInput"
										name="current_password"
										type="password"
										autocomplete="current-password"
										placeholder="Current password"
									/>
									<InputError class="text-lg" :message="errors.current_password" />
								</div>
							</div>

							<div class="flex flex-col md:flex-row md:items-start gap-2 md:gap-2">
								<Label class="md:w-2/8 md:justify-end  pt-2.5" for="password">New password:</Label>
								<div class="w-full md:w-6/8">
										<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
										<div class="relative flex-1">
											<Input
												id="password"
												ref="passwordInput"
												name="password"
												:type="passwordVisible ? 'text' : 'password'"
												class="block w-full mt-1"
												autocomplete="new-password"
												placeholder="New password"
												v-model="password"
												minlength="6"
												maxlength="12"
												@paste="handlePasswordPaste"
											/>
											<!-- Eye Icon to toggle password visibility -->
											<span @click="passwordVisible = !passwordVisible"
												class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-hidden">
												<Eye v-if="passwordVisible" class="w-4 h-4" />
												<EyeOff v-else class="w-4 h-4" />
											</span>

										</div>

										<TooltipProvider>
											<Tooltip>
												<TooltipTrigger as-child>
													<Button type="button" variant="outline" size="icon"
														class="mt-1 h-9 w-9 shrink-0" @click="generatePassword"															>
														<RefreshCw class="w-4 h-4 text-blue-500" />
													</Button>
												</TooltipTrigger>
												<TooltipContent>
													<p>Generate Password</p>
												</TooltipContent>
											</Tooltip>
										</TooltipProvider>
									</div>
									<p :class="'text-xs ' + (passwordPasteError || confirmPasswordPasteError ? 'text-red-500' : 'text-gray-500') + ' mt-1'"><Info class="w-3 h-3 inline mr-1" /> Password must be between 8-12 characters</p>
									<InputError :message="errors.password" />
								</div>
							</div>


							<div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-2">
								<Label class="md:w-2/8 md:justify-end" for="password_confirmation">Confirm password:</Label>
								<div class="w-full md:w-6/8">
									<div class="relative flex-1">
										<Input
											id="password_confirmation"
											name="password_confirmation"
											:type="passwordVisible2 ? 'text' : 'password'"
											class="block w-full mt-1"
											autocomplete="new-password"
											placeholder="Confirm password"
											v-model="passwordConfirmation"
											minlength="6"
											maxlength="12"
											@paste="handleConfirmPasswordPaste"
										/>

										<span @click="passwordVisible2 = !passwordVisible2"
											class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-hidden">
											<Eye v-if="passwordVisible2" class="w-4 h-4" />
											<EyeOff v-else class="w-4 h-4" />
										</span>
									</div>

									<InputError :message="errors.password_confirmation" />
								</div>
							</div>

							<div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-2">
								<Label class="md:w-2/8">&nbsp;</Label>
								<div class="w-full md:w-6/8">
									<div class="flex items-center gap-4">
										<Button variant="save" :disabled="processing">Save password</Button>

										<Transition
											enter-active-class="transition ease-in-out"
											enter-from-class="opacity-0"
											leave-active-class="transition ease-in-out"
											leave-to-class="opacity-0"
										>
											<p v-show="recentlySuccessful" class="text-sm text-neutral-600">Saved.</p>
										</Transition>
									</div>
								</div>

							</div>
						</Form>
					</CardContent>
				</Card>
            </div>
        </div>
    </AppLayout>
</template>
