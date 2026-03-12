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
import { Form } from '@inertiajs/vue3';
import { Eye, EyeOff, RefreshCw } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { type BreadcrumbItem } from '@/types';
import { dashboard } from "@/routes";
import { index as clientsIndex } from '@/routes/admin/clients';
import { changePassword as clientsChangePassword } from '@/routes/admin/clients';
import TabMenu from './TabMenu.vue';

interface Client {
    id: number;
    company_name?: string;
    email?: string;
}

interface Props {
    client: Client;
}

const props = defineProps<Props>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Clients',
        href: clientsIndex().url,
    },
    {
        title: props.client.company_name ?? `Client #${props.client.id}`,
        href: '',
    },
];

const passwordInput = ref<HTMLInputElement | null>(null);

// Password fields
const password = ref('')
const passwordConfirmation = ref('')
const sendEmail = ref(false)
const passwordVisible = ref(false)
const passwordPasteError = ref('')
const confirmPasswordPasteError = ref('')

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

function generatePassword() {
    const length = 10;
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    let retVal = "";
    for (let i = 0, n = charset.length; i < length; ++i) {
        retVal += charset.charAt(Math.floor(Math.random() * n));
    }
    password.value = retVal;
    passwordConfirmation.value = retVal;

	passwordVisible.value = true;
}

// Password strength
const passwordStrength = ref('')
const passwordHint = 'Password must be 8-12 characters long and include letters and numbers.'

watch(password, (val) => {
    passwordStrength.value = getPasswordStrength(val)
})

function getPasswordStrength(p: string) {
    if (!p) return ''
    const lengthValid = p.length >= 8 && p.length <= 12
    const hasUpper = /[A-Z]/.test(p)
    const hasLower = /[a-z]/.test(p)
    const hasNumber = /\d/.test(p)
    const hasSpecial = /[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(p)

    let score = 0
    if (lengthValid) score++
    if (hasUpper) score++
    if (hasLower) score++
    if (hasNumber) score++
    if (hasSpecial) score++

    if (!lengthValid) return 'Invalid length'
    if (score <= 2) return 'Weak'
    if (score === 3 || score === 4) return 'Medium'
    return 'Strong'
}

const strengthColor = computed(() => {
    switch (passwordStrength.value) {
        case 'Weak':
            return 'bg-red-500'
        case 'Medium':
            return 'bg-yellow-400'
        case 'Strong':
            return 'bg-green-500'
        default:
            return 'bg-gray-300'
    }
});

function onSuccess() {
	password.value = '';
	passwordConfirmation.value = '';
	sendEmail.value = false;
	passwordVisible.value = false;
	passwordStrength.value = '';
	passwordPasteError.value = '';
}

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            			<div class="flex items-center justify-between mb-4">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">{{ `Client - ${props.client.company_name ?? ('#' + props.client.id)}` }}</h2>
					</div>
				</div>


			</div>

            <TabMenu :client_id="props.client.id" />

			<Card>
                <CardHeader>
                    <CardTitle>Reset Password</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="w-full md:w-1/2">
                        <div class="space-y-6">

                          <Form method="post" :action="clientsChangePassword.url(props.client.id)" :options="{
                                preserveScroll: true,
                            }" reset-on-success :reset-on-error="['password', 'password_confirmation']"
                                class="space-y-6" v-slot="{ errors, processing, recentlySuccessful }">
                               <div v-show="recentlySuccessful"
                                    class="text-sm text-white bg-green-500 p-3 w-70 rounded-md">Password changed
                                    successfully.</div>

                                <input type="hidden" name="user_id" :value="props.client.id" />

                                <div class="flex flex-col md:flex-row md:items-center gap-3 md:gap-3">
                                    <Label class="md:w-2/8 md:justify-end">Name & Email :</Label>
                                    <div class="w-full md:w-6/8">
                                        <div class="flex items-center border rounded">
                                            <span class="p-2 text-sm text-gray-600">
                                                {{ props.client.company_name }}
                                                &lt;{{ props.client.email }}&gt;
                                            </span>
                                        </div>
                                    </div>
                                </div>


                                <div class="flex flex-col md:flex-row md:items-start gap-3 md:gap-3">
                                    <Label class="md:w-2/8 md:justify-end md:pt-3"><RequiredSign /> New Password :</Label>
                                    <div class="w-full md:w-6/8">
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                            <div class="relative flex-1">
                                                <Input id="password" ref="passwordInput" name="password" maxlength="12"
                                                    :type="passwordVisible ? 'text' : 'password'" class="block w-full mt-1"
                                                    autocomplete="new-password" placeholder="New password"
                                                    v-model="password"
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
                                        <!-- Password strength bar -->
                                        <div v-if="passwordStrength"  class="mt-2 flex items-center gap-2">
                                            <div class="flex-1 h-2 rounded bg-gray-200 overflow-hidden">
                                                <div :class="['h-2 rounded', strengthColor]"
                                                    :style="{ width: password ? '100%' : '0%' }"></div>
                                            </div>
                                            <span class="text-sm text-gray-500">{{ passwordStrength }}</span>
                                        </div>
                                        <small class="text-xs text-gray-400">{{ passwordHint }}</small>

                                        <InputError :message="passwordPasteError || errors.password" />
                                    </div>
                                </div>

                                <div class="flex flex-col md:flex-row md:items-center gap-3 md:gap-3">
                                    <Label class="md:w-2/8 md:justify-end"><RequiredSign /> Confirm Password :</Label>
                                    <div class="w-full md:w-6/8">
                                        <div class="relative">
                                            <Input id="password_confirmation" name="password_confirmation"
                                                v-model="passwordConfirmation"
                                                :type="passwordVisible ? 'text' : 'password'" class="block w-full mt-1"
                                                autocomplete="new-password" placeholder="Confirm password"
                                                maxlength="12"
                                                @paste="handleConfirmPasswordPaste"
                                            />
                                            <!-- Eye Icon to toggle password visibility -->
                                            <span @click="passwordVisible = !passwordVisible"
                                                class="absolute inset-y-0 end-0 flex items-center z-20 px-3 cursor-pointer text-gray-400 rounded-e-md focus:outline-hidden">
                                                <Eye v-if="passwordVisible" class="w-4 h-4" />
                                                <EyeOff v-else class="w-4 h-4" />
                                            </span>
                                        </div>

                                        <InputError :message="confirmPasswordPasteError || errors.password_confirmation" />
                                    </div>
                                </div>

                                <div class="flex flex-col md:flex-row md:items-center gap-3 md:gap-3">
                                    <div class="md:w-2/8"></div>
                                    <div class="w-full md:w-6/8">
                                        <div class="flex items-center space-x-2 py-2">
                                            <input
                                                type="checkbox"
                                                id="send_email"
                                                name="send_email"
                                                v-model="sendEmail"
                                                class="h-4 w-4 rounded-md border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                                            />
                                            <Label for="send_email" class="text-sm font-medium text-gray-700 cursor-pointer flex items-center gap-1">
                                                Send New Password to Email
                                            </Label>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col md:flex-row md:items-center gap-4 md:gap-4">
                                    <div class="md:w-2/8"></div>
                                    <div class="w-full md:w-6/8">
                                        <Button variant="save" :disabled="processing">Update Password</Button>

                                        <Transition enter-active-class="transition ease-in-out"
                                            enter-from-class="opacity-0" leave-active-class="transition ease-in-out"
                                            leave-to-class="opacity-0">
                                        </Transition>
                                    </div>

                                </div>
                            </Form>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
