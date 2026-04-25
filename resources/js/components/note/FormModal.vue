<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import Modal from '@/components/Modal.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { store as noteStore, update as noteUpdate } from '@/routes/admin/notes';
import { watch } from 'vue';
import TipTapEditor from '@/components/TipTapEditor.vue';
import { X, Save, LoaderCircle } from 'lucide-vue-next';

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
    <Modal :show="show" :title="editingNote ? 'Edit Note' : 'Add New Note'" :size="'lg'" @close="emit('close')">
        <form @submit.prevent="submitForm" class="space-y-4 py-4">
            <div class="space-y-2">
                <Label for="title">Title</Label>
                <Input id="title" v-model="form.title" placeholder="Note title" :class="{ 'border-destructive': form.errors.title }" />
                <p v-if="form.errors.title" class="text-xs text-destructive">{{ form.errors.title }}</p>
            </div>
            <div class="space-y-2">
                <Label for="description">Description</Label>
				 <TipTapEditor v-model="form.description" :error="form.errors.description" />
                <p v-if="form.errors.description" class="text-xs text-destructive">{{ form.errors.description }}</p>
            </div>
        </form>
		<template #footer>
			<div class="flex justify-between w-full">
				<Button type="button" variant="outline" @click="emit('close')"><X :class="{ 'animate-spin': form.processing }" />Cancel</Button>
				<Button type="submit" :disabled="form.processing" @click="submitForm">
					<LoaderCircle v-if="form.processing" class="animate-spin w-4 h-4" />
					<Save v-else class="w-4 h-4" />
					{{ editingNote ? 'Update Note' : 'Save Note' }}
				</Button>
			</div>
		</template>
    </Modal>
</template>
