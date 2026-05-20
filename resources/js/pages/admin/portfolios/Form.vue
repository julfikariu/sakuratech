<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import Input from '@/components/ui/input/Input.vue';
import { useForm } from '@inertiajs/vue3';
import { LoaderCircle, Save, X } from 'lucide-vue-next';
import Modal from '@/components/Modal.vue';
import { modal, close } from '@/composables/useModal';
import { store as portfolioStore } from '@/routes/admin/portfolios';
import { update as portfolioUpdate } from '@/routes/admin/portfolios';
import RequiredSign from '@/components/RequiredSign.vue';
import { RadioGroup, RadioGroupItem } from '@/components/ui/radio-group';
import TipTapEditor from '@/components/TipTapEditor.vue';
import FileUpload from '@/components/FileUpload.vue';
import SinglePhotoUpload from '@/components/SinglePhotoUpload.vue';
import type { Portfolio, PortfolioAttachment } from '@/types/portfolio';
import { ref } from 'vue';
import AttachmentPreview from '@/components/attachment/AttachmentPreview.vue';
import Swal from 'sweetalert2';
import type { Attachment } from '@/types';

interface Props {
    portfolio?: Portfolio | null;
    is_edit: boolean;
}

const props = defineProps<Props>();

const existingAttachments = ref<Attachment[]>([...(props.portfolio?.attachments ?? [])]);
const removedAttachmentIds = ref<number[]>([]);

const form = useForm({
    _method: props.is_edit ? 'PUT' : 'POST',
    id: props.portfolio?.id || 0,
    title: props.portfolio?.title || '',
    description: props.portfolio?.description || '',
    link: props.portfolio?.link || '',
    status: props.portfolio?.status ?? 1,
    thumb: null as File | null,
    attachments: [] as File[],
    removed_attachment_ids: [] as number[],
});

async function markAttachmentRemoved(id: number) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: 'This will remove the attachment from the portfolio.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, remove it!',
    });

    if (result.isConfirmed) {
        removedAttachmentIds.value.push(id);
        existingAttachments.value = existingAttachments.value.filter((attachment) => attachment.id !== id);
    }
}

function submitForm() {
    form.removed_attachment_ids = removedAttachmentIds.value;

    const options = {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            close();
            modal.value = null;
        },
    };

    if (props.is_edit) {
        form.post(portfolioUpdate(form.id).url, options);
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
                            <SinglePhotoUpload
                                name="thumb"
                                :photo-url="props.portfolio?.thumb_url"
                                @update:file="(file) => (form.thumb = file)"
                            />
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

							<div class="flex gap-2">
							<AttachmentPreview
								:files="existingAttachments"
								:server-delete="false"
								@remove="markAttachmentRemoved"
							/>

                            <FileUpload v-model:files="form.attachments" multiple />
							</div>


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
