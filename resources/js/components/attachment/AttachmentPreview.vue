<script setup lang="ts">
import { useFileUpload } from '@/composables/useFileUpload';
import { Download, File, FileText, X } from 'lucide-vue-next';
import { watch } from 'vue';

interface AttachmentFile {
    id: number
    file_name: string
    url: string
}

const props = defineProps<{
    files: AttachmentFile[]
}>()

// Initialize with files from prop (standalone component manages its own state)
const { existingFiles, deleteAttachment: handleDelete } = useFileUpload(props.files);

// Sync prop changes to internal files state
watch(() => props.files, (newFiles) => {
    existingFiles.value = newFiles;
}, { deep: true });

// Delete handler - composable handles removal from view automatically
const deleteAttachment = (id: number) => {
    handleDelete(id);
}
</script>

<template>
  <div class="flex gap-3 flex-wrap">
    <div v-for="file in existingFiles" :key="file.id"
        class="relative w-40 h-32 border rounded-md flex flex-col justify-between overflow-hidden bg-white shadow-sm">

        <div class="w-full h-20 flex items-center justify-center overflow-hidden bg-gray-50 relative">

            <img v-if="file.url && file.url.match(/\.(jpg|jpeg|png|gif|webp)$/i)" :src="file.url"
                :alt="file.file_name" class="w-full h-full object-cover" />

            <div v-else-if="file.url && file.url.match(/\.pdf$/i)"
                class="w-full h-full flex flex-col items-center justify-center bg-red-50 text-red-600">
                <FileText class="w-10 h-10" />
                <span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">PDF</span>
            </div>

            <div v-else-if="file.url && file.url.match(/\.(doc|docx)$/i)"
                class="w-full h-full flex flex-col items-center justify-center bg-blue-50 text-blue-600">
                <File class="w-10 h-10" />
                <span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">WORD</span>
            </div>

            <div v-else-if="file.url && file.url.match(/\.(xls|xlsx)$/i)"
                class="w-full h-full flex flex-col items-center justify-center bg-green-50 text-green-600">
                <File class="w-10 h-10" />
                <span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">EXCEL</span>
            </div>

            <div v-else
                class="w-full h-full flex flex-col items-center justify-center bg-gray-100 text-gray-600">
                <File class="w-10 h-10" />
                <span class="text-[10px] mt-1 font-semibold uppercase tracking-wider">FILE</span>
            </div>

            <div class="absolute top-1 right-1 flex gap-1 z-10">
                <a :href="file.url" download
                    class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-blue-600 shadow-sm transition-colors">
                    <Download class="w-3.5 h-3.5" />
                </a>
                <button type="button" @click="deleteAttachment(file.id)"
                    class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 shadow-sm cursor-pointer transition-colors">
                    <X class="w-3.5 h-3.5" />
                </button>
            </div>
        </div>

        <div class="w-full bg-white border-t border-gray-300 :dark:border-gray-600 p-1.5 flex items-center justify-center">
            <span class="text-xs text-gray-700 truncate w-full text-center px-1 font-medium" :title="file.file_name">
                {{ file.file_name }}
            </span>
        </div>
    </div>
</div>
</template>
