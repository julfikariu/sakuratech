<script setup lang="ts">
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import { edit } from '@/routes/profile';
import { send } from '@/routes/verification';
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from "@/routes";
import PageHeader from '@/components/PageHeader.vue';
import SinglePhotoUpload from '@/components/SinglePhotoUpload.vue';

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
}

defineProps<Props>();

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Profile settings',
        href: edit().url,
    },
];

const page = usePage();
const user = page.props.auth.user;

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Update Profile',
        href: '',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Profile settings" />

		 <div class="p-6">
			<PageHeader title="My Account" description="" :breadcrumbs="breadcrumbs">

            </PageHeader>

				<div class="space-y-6">
				 <Card>
					<CardHeader>
						<CardTitle>Update Profile</CardTitle>
					</CardHeader>
					<CardContent>

						<Form
							v-bind="ProfileController.update.form()"
							class="space-y-6 w-full md:w-[60%]"
							v-slot="{ errors, processing, recentlySuccessful }"
						>
							<div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-2">
								<Label class="md:w-2/8 md:justify-end" for="name">Name:</Label>
								<div class="w-full md:w-6/8">
									<Input
										id="name"
										class="mt-1 block w-full"
										name="name"
										:default-value="user.name"
										required
										autocomplete="name"
										placeholder="Full name"
									/>
									<InputError class="mt-2" :message="errors.name" />
								</div>
							</div>

							<div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-2">
								<Label class="md:w-2/8 md:justify-end" for="email">Email address:</Label>
								<div class="w-full md:w-6/8">
									<Input
										id="email"
										type="email"
										class="mt-1 block w-full"
										name="email"
										:default-value="user.email"
										required
										autocomplete="username"
										placeholder="Email address"
									/>
									<InputError class="mt-2" :message="errors.email" />
								</div>
							</div>

							<div class="flex flex-col md:flex-row md:items-start gap-2 md:gap-2">
								<Label class="md:w-2/8 mt-2 md:justify-end" for="email">Photo:</Label>
								<div class="w-full md:w-6/8">
									<div class="w-40 h-40 flex items-center mb-4">
										<SinglePhotoUpload name="avatar" v-model:file="user.avatar" :photoUrl="user.avatar" />
									</div>
									<InputError :message="errors.avatar" />
								</div>
							</div>

							<div v-if="mustVerifyEmail && !user.email_verified_at">
								<p class="-mt-4 text-sm text-muted-foreground">
									Your email address is unverified.
									<Link
										:href="send()"
										as="button"
										class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
									>
										Click here to resend the verification email.
									</Link>
								</p>

								<div
									v-if="status === 'verification-link-sent'"
									class="mt-2 text-sm font-medium text-green-600"
								>
									A new verification link has been sent to your email
									address.
								</div>
							</div>

							<div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-2">
								<Label class="md:w-2/8">&nbsp;</Label>
								<div class="w-full md:w-6/8">
									<Button
										:disabled="processing"
										data-test="update-profile-button"
										>Save</Button
									>

									<Transition
										enter-active-class="transition ease-in-out"
										enter-from-class="opacity-0"
										leave-active-class="transition ease-in-out"
										leave-to-class="opacity-0"
									>
										<p
											v-show="recentlySuccessful"
											class="text-sm text-neutral-600"
										>
											Saved.
										</p>
									</Transition>
								</div>
							</div>
						</Form>
					</CardContent>
				</Card>
            </div>
			</div>
    </AppLayout>
</template>
