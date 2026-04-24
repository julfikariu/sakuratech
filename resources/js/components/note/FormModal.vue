<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import Modal from '@/components/Modal.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { store as noteStore, update as noteUpdate } from '@/routes/admin/notes';
import { watch } from 'vue';

interface Note {
    id: number;
    title: string;
    description: string;
}

interface Props {
    show: boolean;
    noteableId: number;
    noteableType: 'client' | 'project';
    editingNote: Note | null;
}

const props = defineProps<Props>();
const emit = defineEmits(['close']);

const form = useForm({
    title: props.editingNote?.title ?? '',
    description: props.editingNote?.description ?? '',
    noteable_id: props.noteableId,
    noteable_type: props.noteableType,
});

watch(() => props.editingNote, (newNote) => {
    if (newNote) {
        form.title = newNote.title;
        form.description = newNote.description;
    } else {
        form.reset();
    }
    form.noteable_id = props.noteableId;
    form.noteable_type = props.noteableType;
});

const submitForm = () => {
    if (props.editingNote) {
        form.put(noteUpdate({ note: props.editingNote.id }).url, {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
                form.reset();
            },
        });
    } else {
        form.post(noteStore().url, {
            preserveScroll: true,
            onSuccess: () => {
                emit('close');
                form.reset();
            },
        });
    }
};
</script>

<template>
    <Modal :show="show" :title="editingNote ? 'Edit Note' : 'Add New Note'" :size="'md'" @close="emit('close')">
        <form @submit.prevent="submitForm" class="space-y-4 py-4">
            <div class="space-y-2">
                <Label for="title">Title</Label>
                <Input id="title" v-model="form.title" placeholder="Note title" :class="{ 'border-destructive': form.errors.title }" />
                <p v-if="form.errors.title" class="text-xs text-destructive">{{ form.errors.title }}</p>
            </div>
            <div class="space-y-2">
                <Label for="description">Description</Label>
                <Textarea id="description" v-model="form.description" placeholder="Write your note here..." rows="5" :class="{ 'border-destructive': form.errors.description }" />
                <p v-if="form.errors.description" class="text-xs text-destructive">{{ form.errors.description }}</p>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t">
                <Button type="button" variant="outline" @click="emit('close')">Cancel</Button>
                <Button type="submit" :disabled="form.processing">
                    {{ editingNote ? 'Update Note' : 'Save Note' }}
                </Button>
            </div>
        </form>
    </Modal>
</template>
