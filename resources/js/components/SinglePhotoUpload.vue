<script setup lang="ts">
import { ref, watch, onBeforeUnmount } from 'vue'
import { X, Upload } from 'lucide-vue-next'

interface Props {
    name: string
    modelValue?: File | null       // For new uploaded file
    photoUrl?: string | null       // Existing uploaded image URL (edit page)
    defaultImage?: string          // Fallback default image
}

const props = defineProps<Props>()
const emit = defineEmits<{
    (e: 'update:file', value: File | null): void
}>()

const file = ref<File | null>(props.modelValue ?? null)
const previewUrl = ref<string | null>(
    props.modelValue
        ? URL.createObjectURL(props.modelValue)
        : props.photoUrl ?? null
)
const defaultImage = props.defaultImage || '/single_user.png'

// Handle file change (upload)
function handleFileChange(event: Event) {
    const input = event.target as HTMLInputElement
    const selectedFile = input.files?.[0] ?? null

    file.value = selectedFile
    emit('update:file', selectedFile)

    if (selectedFile) {
        if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
        previewUrl.value = URL.createObjectURL(selectedFile)
    } else {
        // If no file selected, revert to existing photoUrl or default
        previewUrl.value = props.photoUrl ?? null
    }
}

// Remove uploaded file
function resetFile() {
    file.value = null
    emit('update:file', null)
    if (previewUrl.value && props.modelValue) URL.revokeObjectURL(previewUrl.value)
    previewUrl.value = props.photoUrl ?? null
}

// Watch for external modelValue changes
watch(
    () => props.modelValue,
    (newFile) => {
        file.value = newFile ?? null
        if (newFile) {
            if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
            previewUrl.value = URL.createObjectURL(newFile)
        } else {
            previewUrl.value = props.photoUrl ?? null
        }
    }
)

onBeforeUnmount(() => {
    if (previewUrl.value && file.value) URL.revokeObjectURL(previewUrl.value)
})
</script>

<template>
    <div class="flex flex-col  gap-4">

        <!-- Clickable Image Upload -->
        <label
            :for="props.name"
            class="group relative w-40 h-40 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-sm flex items-center justify-center cursor-pointer">

            <!-- Image -->
            <img
                :src="previewUrl || defaultImage"
                alt="Preview"
                class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105"
            />

            <!-- Hover Overlay -->
            <div
                class="absolute inset-0 bg-black/40 opacity-0
                       group-hover:opacity-100 transition
                       flex flex-col items-center justify-center gap-1">

                <Upload class="w-5 h-5 text-white" />
                <span class="text-white text-xs font-medium">
                    {{ previewUrl ? 'Change photo' : 'Upload photo' }}
                </span>
            </div>

            <!-- Hidden File Input -->
            <input
                :id="props.name"
                type="file"
                accept="image/*"
                class="hidden"
                @change="handleFileChange"
            />

            <!-- Remove Button -->
            <button
                v-if="file"
                type="button"
                @click.stop.prevent="resetFile"
                class="absolute top-2 right-2 bg-red-500/90 text-white rounded-full p-1 shadow hover:bg-red-600 transition cursor-pointer"
            >
                <X class="w-4 h-4" />
            </button>
        </label>

    </div>
</template>
