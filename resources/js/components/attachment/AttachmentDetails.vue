<script setup lang="ts">
import { DownloadCloud, Eye, File, FileText, Paperclip } from "lucide-vue-next";
import { ref } from "vue";
import { Button } from "@/components/ui/button";

interface Attachment {
	id: number;
	file_name: string;
	url: string;
	size: number;
	download_url: string;
}

defineProps<{
	attachments?: Attachment[];
	totalSize?: number;
}>();


const previewImage = ref<string | null>(null);

const isImageFile = (url: string): boolean => /\.(jpg|jpeg|png|gif|webp|svg)$/i.test(url);

function formatBytes(bytes: number): string {
	if (!bytes) return "0 B";
	const k = 1024;
	const sizes = ["B", "KB", "MB", "GB", "TB"];
	const i = Math.floor(Math.log(bytes) / Math.log(k));
	const value = Math.ceil(bytes / Math.pow(k, i));
	return `${value} ${sizes[i]}`;
}
</script>

<template>
	<div v-if="attachments?.length">
		<!-- Header -->
		<div class="flex items-center gap-2 mb-4">
			<h3 class="font-bold text-gray-800 dark:text-gray-200 text-md flex items-center gap-1">
				<Paperclip class="w-4 h-4 text-gray-600" />
				Attachments
			</h3>
			<span class="text-gray-500 text-sm">
				(Total size: {{ formatBytes(totalSize ?? 0) }})
			</span>
		</div>

		<!-- Files -->
		<div class="flex flex-wrap gap-4">
			<div v-for="file in attachments" :key="file.id"
				class="relative w-40 h-36 border rounded-lg overflow-hidden flex flex-col items-center justify-center shadow-sm hover:shadow-md transition bg-white">
				<!-- Image -->
				<img v-if="isImageFile(file.url)" :src="file.url" :alt="file.file_name"
					class="w-full h-28 object-cover" />

				<!-- PDF -->
				<div v-else-if="/\.pdf$/i.test(file.url)"
					class="w-full h-28 flex flex-col items-center justify-center bg-red-50 text-red-600">
					<FileText class="w-10 h-10" />
					<span class="text-xs mt-1 font-medium">PDF File</span>
				</div>

				<!-- Word -->
				<div v-else-if="/\.(doc|docx)$/i.test(file.url)"
					class="w-full h-28 flex flex-col items-center justify-center bg-blue-50 text-blue-600">
					<File class="w-10 h-10" />
					<span class="text-xs mt-1 font-medium">Word File</span>
				</div>

				<!-- Default -->
				<div v-else class="w-full h-28 flex items-center justify-center bg-gray-100 text-gray-400 text-sm">
					No preview
				</div>

				<!-- Overlay -->
				<div
					class="absolute top-2 right-2 flex items-center gap-1 bg-white/80 backdrop-blur px-2 py-0.5 rounded-full border shadow">
					<span class="text-[10px] font-medium text-gray-600">
						{{ formatBytes(file.size) }}
					</span>

					<a :href="file.download_url" download
						class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-blue-600">
						<DownloadCloud class="w-4 h-4" />
					</a>

					<Button v-if="isImageFile(file.url)" @click.stop="previewImage = file.url"
						variant="edit" size="icon" class="w-6 h-6 rounded-full p-0 flex items-center justify-center">
						<Eye class="w-4 h-4" />
					</Button>
				</div>

				<!-- File name -->
				<span class="text-xs text-gray-700 truncate px-2 mt-2 w-full text-center" :title="file.file_name">
					{{ file.file_name }}
				</span>
			</div>
		</div>
	</div>

	<!-- Image Preview Modal -->
	<div v-if="previewImage" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4"
		@click="previewImage = null">
		<div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-auto" @click.stop>
			<div class="flex justify-between items-center p-4 border-b">
				<h3 class="text-lg font-semibold">Preview</h3>
				<Button variant="destructive" size="sm" @click="previewImage = null">
					✕
				</Button>
			</div>
			<img :src="previewImage" alt="Preview" class="w-full h-auto object-contain" />
		</div>
	</div>
</template>
