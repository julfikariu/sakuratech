<script setup lang="ts">
import { ref } from "vue";
import { X, Upload, Link } from "lucide-vue-next";

const props = defineProps<{
	multiple?: boolean;
}>();

const emit = defineEmits<{
	(e: "update:files", value: File[]): void;
}>();

const files = ref<File[]>([]);

const handleFiles = (newFiles: FileList | null) => {
	if (!newFiles) return;

	const selected = Array.from(newFiles);

	if (props.multiple) {
		files.value = [...files.value, ...selected];
	} else {
		files.value = selected.slice(0, 1);
	}

	emit("update:files", files.value);
};

const onDrop = (e: DragEvent) => {
	e.preventDefault();
	if (e.dataTransfer) {
		handleFiles(e.dataTransfer.files);
	}
};

const onRemove = (index: number) => {
	files.value.splice(index, 1);
	emit("update:files", files.value);
};

// Helper for preview
const getPreviewUrl = (file: File) => {
	if (file && file.type.startsWith("image/")) {
		return URL.createObjectURL(file);
	}
	return null;
};
</script>

<template>
	<div class="flex gap-3 flex-wrap">
		<!-- File Previews -->
		<div class="flex gap-3 flex-wrap">
			<div v-for="(file, index) in files" :key="index"
				class="relative w-40 h-32 border rounded-md flex flex-col justify-between overflow-hidden bg-white shadow-sm">

				<div class="w-full h-20 flex items-center justify-center overflow-hidden bg-gray-50 relative">

					<img v-if="getPreviewUrl(file) && file.name.match(/\.(jpg|jpeg|png|gif|webp)$/i)" :src="getPreviewUrl(file)!"
						alt="preview" class="w-full h-full object-cover" />

					<div v-else-if="file.name.match(/\.pdf$/i)"
						class="w-full h-full flex flex-col items-center justify-center bg-red-50 text-red-600">
						<FileText class="w-10 h-10" />
						<span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">PDF</span>
					</div>

					<div v-else-if="file.name.match(/\.(doc|docx)$/i)"
						class="w-full h-full flex flex-col items-center justify-center bg-blue-50 text-blue-600">
						<File class="w-10 h-10" />
						<span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">WORD</span>
					</div>

					<div v-else-if="file.name.match(/\.(xls|xlsx)$/i)"
						class="w-full h-full flex flex-col items-center justify-center bg-green-50 text-green-600">
						<File class="w-10 h-10" />
						<span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">EXCEL</span>
					</div>

					<div v-else
						class="w-full h-full flex flex-col items-center justify-center bg-gray-100 text-gray-600">
						<File class="w-10 h-10" />
						<span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">FILE</span>
					</div>

					<button type="button"
						class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 shadow-sm cursor-pointer transition-colors z-10"
						@click.stop="onRemove(index)">
						<X class="w-3.5 h-3.5" />
					</button>
				</div>

				<div class="w-full bg-white border-t border-gray-300 :dark:border-gray-600 p-1.5 flex items-center justify-center">
					<span class="text-xs text-gray-700 truncate w-full text-center px-1 font-medium" :title="file.name">
						{{ file.name }}
					</span>
				</div>
			</div>
		</div>

		<!-- Upload Area -->
		<div class="w-40 h-32 flex flex-col items-center justify-center gap-1 border-2 border-dashed border-gray-400 rounded-md text-center hover:border-blue-400 transition cursor-pointer"
			@dragover.prevent @drop="onDrop" @click="$refs.fileInput?.click()">
			<!-- Upload Icon -->
			 <Upload class="w-8 h-8 text-green-400" />

			<!-- Drag Text -->
			<small class="text-gray-500 font-medium text-xs">Drag & drop files here</small>

			<!-- OR Separator -->
			<span class="text-gray-400 text-xs">or</span>

			<!-- Browse Button -->
			<button type="button"
				class="px-2 py-1 border border-blue-500 text-blue-500 text-xs rounded hover:bg-blue-50 transition cursor-pointer">
				<Link class="w-3 h-3 inline-block mr-1" /> Browse
			</button>

			<!-- Hidden Input -->
			<input type="file" :multiple="multiple" ref="fileInput" class="hidden"
				@change="handleFiles(($event.target as HTMLInputElement).files)"
				accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xlsx"
			/>
		</div>
	</div>
</template>
