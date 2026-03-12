<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import Input from '@/components/ui/input/Input.vue';
import { Textarea } from '@/components/ui/textarea';
import { Label } from '@/components/ui/label';
import { useForm } from '@inertiajs/vue3';
import { Save, LoaderCircle, Settings } from 'lucide-vue-next';
import { dashboard } from "@/routes";
import { ref } from 'vue';

interface Setting {
	id: number;
	group: string;
	key: string;
	value: string;
}

interface Props {
	settings: Record<string, Setting[]>; // Grouped settings
}

const props = defineProps<Props>();

// Flatten settings to create form object
const formObject: Record<string, string> = {};
Object.values(props.settings).flat().forEach(setting => {
	formObject[setting.key] = setting.value || '';
});

const form = useForm(formObject);

const activeTab = ref(Object.keys(props.settings)[0] || '');

const submit = () => {
	form.post(updateSettings().url, {
		preserveScroll: true,
		onSuccess: () => {
			// Toast handled by global listener usually
		}
	});
};

const formatKeyToLabel = (key: string) => {
	return key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
};

const breadcrumbs = [
	{ title: 'Dashboard', href: dashboard().url },
	{ title: 'Settings', href: '' },
];
</script>

<template>
	<AppLayout :breadcrumbs="breadcrumbs">
		<div class="p-6 ">
						<div class="flex items-center justify-between mb-4">
				<!-- Left Side -->
				<div class="flex items-center space-x-3">
					<div class="flex items-center space-x-2">
						<h2 class="text-xl font-bold">System Settings</h2>
					</div>
				</div>

				<!-- Right Side -->
				<div>
					<Settings class="w-6 h-6 text-gray-500" />
				</div>
			</div>

			<form @submit.prevent="submit" class="mt-6 space-y-6">

				<div v-if="Object.keys(props.settings).length === 0"
					class="text-center py-10 text-gray-500 bg-white rounded shadow">
					No settings found. Please seed the settings table.
				</div>

				<div v-else class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

					<!-- Manual Tabs -->
					<div class="border-b border-gray-200 dark:border-gray-700 mb-6">
						<nav class="-mb-px flex space-x-8" aria-label="Tabs">
							<button v-for="(groupSettings, groupName) in props.settings" :key="groupName"
								@click.prevent="activeTab = String(groupName)" :class="[
									activeTab === String(groupName)
										? 'border-indigo-500 text-indigo-600'
										: 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
									'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm capitalize'
								]">
								{{ groupName || 'General' }}
							</button>
						</nav>
					</div>

					<div v-for="(groupSettings, groupName) in props.settings" :key="groupName"
						v-show="activeTab === String(groupName)">
						<div class="grid gap-6">
							<div v-for="setting in groupSettings" :key="setting.id" class="grid gap-2">
								<Label :for="setting.key">{{ formatKeyToLabel(setting.key) }}</Label>
								<div v-if="setting.key.includes('address') || setting.key.includes('description')">
									<Textarea :id="setting.key" v-model="form[setting.key]" class="max-w-xl" rows="3" />
								</div>
								<Input v-else :id="setting.key" v-model="form[setting.key]" type="text"
									class="max-w-xl" />
							</div>
						</div>
					</div>

					<div class="mt-8 flex justify-end">
						<Button type="submit" variant="save" :disabled="form.processing">
							<LoaderCircle v-if="form.processing" class="w-4 h-4 animate-spin mr-2" />
							<Save v-else class="w-4 h-4 mr-2" />
							Save Changes
						</Button>
					</div>
				</div>

			</form>
		</div>
	</AppLayout>
</template>
