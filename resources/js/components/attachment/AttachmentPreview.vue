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
            class="relative w-40 h-34 border rounded-md flex flex-col items-center justify-start overflow-hidden">

            <!-- Image -->
            <img v-if="file.url && file.url.match(/\.(jpg|jpeg|png|gif)$/i)" :src="file.url"
                :alt="file.file_name" class="w-40 h-36 object-cover" />

            <!-- PDF -->
            <div v-else-if="file.url.match(/\.pdf$/i)"
                class="w-full h-34 flex flex-col items-center justify-center bg-red-50 text-red-600">
                <FileText class="w-10 h-10" />
                <span class="text-xs mt-1 font-medium text-red-600">PDF File</span>
            </div>

            <!-- Word -->
            <div v-else-if="file.url.match(/\.(doc|docx)$/i)"
                class="w-full h-34 flex flex-col items-center justify-center bg-blue-50 text-blue-600">
                <File class="w-10 h-10" />
                <span class="text-xs mt-1 font-medium text-blue-600">Word File</span>
            </div>

            <!-- Excel -->
            <div v-else-if="file.url.match(/\.(xls|xlsx)$/i)"
                class="w-full h-34 flex flex-col items-center justify-center bg-green-50 text-green-600">
                <File class="w-10 h-10" />
                <span class="text-xs mt-1 font-medium text-green-600">Excel File</span>
            </div>

            <!-- Other files -->
            <div v-else
                class="w-full h-34 flex flex-col items-center justify-center bg-gray-50 text-gray-600">
                <File class="w-10 h-10" />
                <span class="text-xs mt-1 font-medium text-gray-600">File</span>
            </div>

            <!-- Action buttons -->
            <div class="absolute top-0 right-1 flex gap-1">
                <a :href="file.url" download
                    class="bg-blue-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-blue-600">
                    <Download class="w-4 h-4" />
                </a>
                <button type="button" @click="deleteAttachment(file.id)"
                    class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 cursor-pointer">
                    <X class="w-4 h-4" />
                </button>
            </div>

            <!-- File name -->
            <span class="text-xs text-gray-700 truncate px-1 w-full text-center">{{ file.file_name }}</span>
        </div>
    </div>
</template>
