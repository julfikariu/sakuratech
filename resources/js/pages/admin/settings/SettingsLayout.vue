<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Settings, Bell, Mail, Star } from 'lucide-vue-next';
import { useFlashToast } from '@/composables/useFlashToast';

useFlashToast();

</script>

<template>
    <AppLayout>
        <div class="p-6">

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Sidebar Navigation -->
              <aside class="w-full lg:w-64 shrink-0">
					<nav class="flex flex-col gap-1 rounded-lg border bg-card p-2 text-card-foreground">

						<!-- General -->
						<Link :class="[
							'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
						]">
							<Settings class="h-4 w-4" />
							General Settings
						</Link>

						<!-- Notification -->
						<Link :class="[
							'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
						]">
							<Bell class="h-4 w-4" />
							Notification Settings
						</Link>

						<!-- Rating -->
						<Link :class="[
							'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
						]">
							<Star class="h-4 w-4" />
							Rating Options
						</Link>

						<!-- Email -->
						<Link  :class="[
							'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
						]">
							<Mail class="h-4 w-4" />
							Email Templates
						</Link>

					</nav>
				</aside>

                <!-- Right Side Content -->
                <main class="flex-1 min-w-0">
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                        <slot />
                    </div>
                </main>
            </div>
        </div>
    </AppLayout>
</template>
