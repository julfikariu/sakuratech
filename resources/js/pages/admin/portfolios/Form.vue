<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import Input from '@/components/ui/input/Input.vue';
import { useForm } from '@inertiajs/vue3';
import { LoaderCircle, Save, X, ImageIcon } from 'lucide-vue-next';
import Modal from '@/components/Modal.vue';
import { modal, close } from '@/composables/useModal';
import { store as portfolioStore } from '@/routes/admin/portfolios';
import { update as portfolioUpdate } from '@/routes/admin/portfolios';
import RequiredSign from '@/components/RequiredSign.vue';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import TipTapEditor from '@/components/TipTapEditor.vue';
import FileUpload from '@/components/FileUpload.vue';
import type { Portfolio, PortfolioAttachment } from '@/types/portfolio';
import { ref } from 'vue';

interface Props {
    portfolio?: Portfolio | null;
    is_edit: boolean;
}

const props = defineProps<Props>();

const thumbPreview = ref<string | null>(props.portfolio?.thumb_url ?? null);
const existingAttachments = ref<PortfolioAttachment[]>([...(props.portfolio?.attachments ?? [])]);
const removedAttachmentIds = ref<number[]>([]);

const form = useForm({
    id: props.portfolio?.id || 0,
    title: props.portfolio?.title || '',
    description: props.portfolio?.description || '',
    link: props.portfolio?.link || '',
    status: props.portfolio?.status ?? 1,
    thumb: null as File | null,
    attachments: [] as File[],
    removed_attachment_ids: [] as number[],
});

function onThumbChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) {
        return;
    }

    form.thumb = file;
    thumbPreview.value = URL.createObjectURL(file);
}

function markAttachmentRemoved(id: number) {
    removedAttachmentIds.value.push(id);
    existingAttachments.value = existingAttachments.value.filter((attachment) => attachment.id !== id);
}

function submitForm() {
    form.removed_attachment_ids = removedAttachmentIds.value;

    const options = {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            close();
            modal.value = null;
        },
    };

    if (props.is_edit) {
        form.put(portfolioUpdate(form.id).url, options);
    } else {
        form.post(portfolioStore.url(), options);
    }
}
</script>

<template>
    <Modal
        :show="true"
        :size="'lg'"
        :title="props.is_edit ? 'Edit Portfolio' : 'Create Portfolio'"
        @close="close"
    >
        <div class="pb-6">
            <form @submit.prevent="submitForm" enctype="multipart/form-data">
                <div class="grid gap-6">
                    <div class="flex items-center">
                        <Label class="w-1/8 justify-end mr-4">
                            <RequiredSign /> Title:
                        </Label>
                        <div class="w-7/8">
                            <Input v-model="form.title" />
                            <InputError :message="form.errors.title" />
                        </div>
                    </div>

                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Link :</Label>
                        <div class="w-7/8">
                            <Input v-model="form.link" type="url" placeholder="https://example.com" />
                            <InputError :message="form.errors.link" />
                        </div>
                    </div>

                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Thumbnail :</Label>
                        <div class="w-7/8 space-y-3">
                            <img
                                v-if="thumbPreview"
                                :src="thumbPreview"
                                alt="Thumbnail preview"
                                class="h-24 w-36 rounded-md border border-border object-cover"
                            />
                            <div
                                class="flex items-center gap-2 rounded-md border border-dashed border-border px-3 py-2"
                            >
                                <ImageIcon class="h-4 w-4 text-muted-foreground" />
                                <input type="file" accept="image/*" @change="onThumbChange" />
                            </div>
                            <InputError :message="form.errors.thumb" />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <Label class="w-1/8 text-right justify-end">Status :</Label>
                        <div class="w-7/8">
                            <RadioGroup v-model="form.status" class="flex gap-6">
                                <div class="flex items-center gap-2">
                                    <RadioGroupItem :value="1" id="portfolio-active" />
                                    <Label for="portfolio-active">Active</Label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <RadioGroupItem :value="0" id="portfolio-inactive" />
                                    <Label for="portfolio-inactive">Inactive</Label>
                                </div>
                            </RadioGroup>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>

                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">Description :</Label>
                        <div class="w-7/8">
                            <TipTapEditor v-model="form.description" :error="form.errors.description" />
                            <InputError :message="form.errors.description" />
                        </div>
                    </div>

                    <div class="flex items-start">
                        <Label class="w-1/8 justify-end mr-4">
                            <RequiredSign v-if="!props.is_edit" /> Project Files :
                        </Label>
                        <div class="w-7/8 space-y-3">
                            <div v-if="props.is_edit && existingAttachments.length > 0" class="space-y-2">
                                <Label class="block text-xs text-muted-foreground">Existing Files</Label>
                                <ul class="space-y-1 text-sm">
                                    <li
                                        v-for="file in existingAttachments"
                                        :key="file.id"
                                        class="flex items-center justify-between rounded-md border border-border px-3 py-2"
                                    >
                                        <a :href="file.url" target="_blank" rel="noopener noreferrer" class="truncate text-primary hover:underline">
                                            {{ file.file_name }}
                                        </a>
                                        <Button type="button" variant="ghost" size="sm" @click="markAttachmentRemoved(file.id)">
                                            Remove
                                        </Button>
                                    </li>
                                </ul>
                            </div>
                            <FileUpload v-model:files="form.attachments" multiple />
                            <InputError :message="form.errors.attachments" />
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
