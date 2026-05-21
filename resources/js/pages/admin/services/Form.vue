<script setup lang="ts">
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { LoaderCircle, Save, X, Layers, Image as ImageIcon } from 'lucide-vue-next';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import Input from '@/components/ui/input/Input.vue';
import Modal from '@/components/Modal.vue';
import { modal, close } from '@/composables/useModal';
import RequiredSign from '@/components/RequiredSign.vue';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import TipTapEditor from '@/components/TipTapEditor.vue';
import SinglePhotoUpload from '@/components/SinglePhotoUpload.vue';
import type { Service } from '@/types/service';
import { store as serviceStore, update as serviceUpdate } from '@/routes/admin/services';

interface Props {
    service?: Service | null;
    is_edit: boolean;
}

const props = defineProps<Props>();

// Determine if existing icon is a file or a string name
const isExistingIconFile = props.service?.icon && (props.service.icon.startsWith('services/') || props.service.icon.includes('.'));
const iconType = ref<'text' | 'file'>(isExistingIconFile ? 'file' : 'text');

const form = useForm({
    _method: props.is_edit ? 'PUT' : 'POST',
    id: props.service?.id || 0,
    title: props.service?.title || '',
    slug: props.service?.slug || '',
    short_description: props.service?.short_description || '',
    description: props.service?.description || '',
    icon: (isExistingIconFile ? null : props.service?.icon) as any,
    thumbnail: null as File | null,
    is_featured: props.service?.is_featured ? 1 : 0,
    status: props.service?.status ? 1 : 1,
    sort_order: props.service?.sort_order ?? 0,
});

function handleIconFileUpdate(file: File | null) {
    if (iconType.value === 'file') {
        form.icon = file;
    }
}

function submitForm() {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            close();
            modal.value = null;
        },
    };

    if (props.is_edit) {
        form.post(serviceUpdate(form.id).url, options);
    } else {
        form.post(serviceStore.url(), options);
    }
}
</script>

<template>
    <Modal
        :show="true"
        :size="'lg'"
        :title="props.is_edit ? 'Edit Service' : 'Create Service'"
        @close="close"
    >
        <div class="pb-6">
            <form @submit.prevent="submitForm" enctype="multipart/form-data">
                <div class="grid gap-6">
                    <!-- Title -->
                    <div class="flex items-center">
                        <Label class="w-1/8 justify-end mr-4">
                            <RequiredSign /> Title:
                        </Label>
                        <div class="w-7/8">
                            <Input v-model="form.title" placeholder="e.g. Web Development" />
                            <InputError :message="form.errors.title" />
                        </div>
                    </div>

                    <!-- Custom Slug (Optional) -->
                    <div class="flex items-center">
                        <Label class="w-1/8 justify-end mr-4">Slug :</Label>
                        <div class="w-7/8">
                            <Input v-model="form.slug" placeholder="Auto-generated if left blank" />
                            <InputError :message="form.errors.slug" />
                        </div>
                    </div>

                    <!-- Short Description -->
                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Summary :</Label>
                        <div class="w-7/8">
                            <textarea
                                v-model="form.short_description"
                                rows="2"
                                class="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1.5 focus-visible:ring-primary disabled:cursor-not-allowed disabled:opacity-50"
                                placeholder="A brief one-sentence summary of this service"
                            ></textarea>
                            <InputError :message="form.errors.short_description" />
                        </div>
                    </div>

                    <!-- Icon Toggler -->
                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Icon :</Label>
                        <div class="w-7/8 space-y-3">
                            <div class="flex gap-2 mb-2">
                                <Button
                                    type="button"
                                    size="sm"
                                    :variant="iconType === 'text' ? 'save' : 'secondary'"
                                    @click="iconType = 'text'; form.icon = ''"
                                    class="gap-1.5"
                                >
                                    <Layers class="w-3.5 h-3.5" /> Lucide Icon Name
                                </Button>
                                <Button
                                    type="button"
                                    size="sm"
                                    :variant="iconType === 'file' ? 'save' : 'secondary'"
                                    @click="iconType = 'file'; form.icon = null"
                                    class="gap-1.5"
                                >
                                    <ImageIcon class="w-3.5 h-3.5" /> Upload Image File
                                </Button>
                            </div>

                            <!-- Text Input for Lucide Name -->
                            <div v-if="iconType === 'text'">
                                <Input v-model="form.icon" placeholder="e.g. ConciergeBell, Layers, Laptop, Code" />
                                <p class="text-xxs text-muted-foreground mt-1">
                                    Enter any valid Lucide icon name (PascalCase or camelCase).
                                </p>
                            </div>

                            <!-- Image Upload for Icon -->
                            <div v-else class="space-y-1">
                                <SinglePhotoUpload
                                    name="icon"
                                    :photo-url="isExistingIconFile ? props.service?.icon_url : null"
                                    @update:file="handleIconFileUpdate"
                                />
                            </div>
                            <InputError :message="form.errors.icon" />
                        </div>
                    </div>

                    <!-- Thumbnail -->
                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Thumbnail :</Label>
                        <div class="w-7/8 space-y-3">
                            <SinglePhotoUpload
                                name="thumbnail"
                                :photo-url="props.service?.thumbnail_url"
                                @update:file="(file) => (form.thumbnail = file)"
                            />
                            <InputError :message="form.errors.thumbnail" />
                        </div>
                    </div>

                    <!-- Featured Toggles -->
                    <div class="flex items-center gap-3">
                        <Label class="w-1/8 text-right justify-end">Featured :</Label>
                        <div class="w-7/8">
                            <RadioGroup v-model="form.is_featured" class="flex gap-6">
                                <div class="flex items-center gap-2">
                                    <RadioGroupItem :value="1" id="service-featured-yes" />
                                    <Label for="service-featured-yes">Featured</Label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <RadioGroupItem :value="0" id="service-featured-no" />
                                    <Label for="service-featured-no">Standard</Label>
                                </div>
                            </RadioGroup>
                            <InputError :message="form.errors.is_featured" />
                        </div>
                    </div>

                    <!-- Status Toggles -->
                    <div class="flex items-center gap-3">
                        <Label class="w-1/8 text-right justify-end">Status :</Label>
                        <div class="w-7/8">
                            <RadioGroup v-model="form.status" class="flex gap-6">
                                <div class="flex items-center gap-2">
                                    <RadioGroupItem :value="1" id="service-active" />
                                    <Label for="service-active">Active</Label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <RadioGroupItem :value="0" id="service-inactive" />
                                    <Label for="service-inactive">Inactive</Label>
                                </div>
                            </RadioGroup>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>

                    <!-- Sort Order -->
                    <div class="flex items-center">
                        <Label class="w-1/8 justify-end mr-4">Sort Order :</Label>
                        <div class="w-7/8">
                            <Input v-model="form.sort_order" type="number" min="0" placeholder="0" class="w-32" />
                            <InputError :message="form.errors.sort_order" />
                        </div>
                    </div>

                    <!-- Description (TipTap) -->
                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Description :</Label>
                        <div class="w-7/8">
                            <TipTapEditor v-model="form.description" :error="form.errors.description" />
                            <InputError :message="form.errors.description" />
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <template #footer>
            <div class="flex justify-between items-center w-full gap-2">
                <Button type="button" variant="save" :disabled="form.processing" @click="submitForm">
                    <LoaderCircle v-if="form.processing" class="w-4 h-4 animate-spin mr-2" />
                    <Save v-else class="w-4 h-4" /> Save
                </Button>
                <Button type="button" class="cursor-pointer" variant="secondary" @click.prevent="close">
                    <X class="w-4 h-4" /> Cancel
                </Button>
            </div>
        </template>
    </Modal>
</template>
