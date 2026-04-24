<script setup lang="ts">
import { ref } from 'vue';
import { Plus, Pencil, Trash2, Eye, SquarePen } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import Modal from '@/components/Modal.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { deleteBySwal } from '@/composables/useSwal';
import { destroy as noteDelete } from '@/routes/admin/notes';
import FormModal from './FormModal.vue';

interface Note {
    id: number;
    title: string;
    description: string;
    added_by: {
        name: string;
        avatar: string | null;
    };
    created_at: string;
    updated_at: string;
}

interface Props {
    noteableId: number;
    noteableType: 'client' | 'project';
    notes: Note[];
}

const props = defineProps<Props>();

const isFormOpen = ref(false);
const isViewModalOpen = ref(false);
const editingNote = ref<Note | null>(null);
const viewingNote = ref<Note | null>(null);

const openAddForm = () => {
    editingNote.value = null;
    isFormOpen.value = true;
};

const openEditForm = (note: Note) => {
    editingNote.value = note;
    isFormOpen.value = true;
};

const openViewModal = (note: Note) => {
    viewingNote.value = note;
    isViewModalOpen.value = true;
};

const handleDelete = (noteId: number) => {
    deleteBySwal(noteDelete({ note: noteId }).url, 'note');
};

const getInitials = (name: string) => {
    return name
        .split(' ')
        .map((n) => n[0])
        .join('')
        .toUpperCase();
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold tracking-tight">Notes</h2>
            <Button @click="openAddForm" size="sm" variant="save" class="flex items-center gap-2">
                <Plus class="w-4 h-4" />
                Add Note
            </Button>
        </div>

        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Added By</TableHead>
                        <TableHead>Title</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead class="text-right">Action</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="note in notes" :key="note.id">
                        <TableCell>
                            <div class="flex items-center gap-3">
                                <Avatar class="h-8 w-8">
                                    <AvatarImage :src="note.added_by.avatar ?? ''" :alt="note.added_by.name" />
                                    <AvatarFallback>{{ getInitials(note.added_by.name) }}</AvatarFallback>
                                </Avatar>
                                <span class="font-medium text-sm">{{ note.added_by.name }}</span>
                            </div>
                        </TableCell>
                        <TableCell class="font-medium text-sm">{{ note.title }}</TableCell>
                        <TableCell class="text-sm text-muted-foreground">{{ note.created_at }}</TableCell>
                        <TableCell class="text-right">
                            <div class="flex gap-1.5 justify-end">
                                <Button @click="openViewModal(note)" variant="ghost" size="sm"
                                    aria-label="View note"
                                    class="w-8 h-8 p-0 rounded-lg border border-border bg-card hover:bg-muted transition-colors text-blue-600">
                                    <Eye class="w-3.5 h-3.5" />
                                </Button>
                                
                                <Button @click="openEditForm(note)" variant="ghost" size="sm"
                                    aria-label="Edit note"
                                    class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400">
                                    <SquarePen class="w-3.5 h-3.5" />
                                </Button>
                                
                                <Button @click="handleDelete(note.id)" variant="ghost" size="sm"
                                    aria-label="Delete note"
                                    class="w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-red-600 dark:text-red-400">
                                    <Trash2 class="w-3.5 h-3.5" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="notes.length === 0">
                        <TableCell colspan="4" class="h-24 text-center text-muted-foreground">
                            No notes found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <!-- Form Modal -->
        <FormModal 
            :show="isFormOpen" 
            :noteable-id="props.noteableId" 
            :noteable-type="props.noteableType" 
            :editing-note="editingNote" 
            @close="isFormOpen = false"
        />

        <!-- View Modal -->
        <Modal 
            :show="isViewModalOpen" 
            :title="viewingNote?.title ?? 'Note Details'" 
            :size="'md'" 
            @close="isViewModalOpen = false"
        >
            <div class="py-4 whitespace-pre-wrap text-sm text-foreground">
                {{ viewingNote?.description }}
            </div>
            <template #footer>
                <div class="flex justify-end w-full">
                    <Button type="button" variant="outline" @click="isViewModalOpen = false">Close</Button>
                </div>
            </template>
        </Modal>
    </div>
</template>
