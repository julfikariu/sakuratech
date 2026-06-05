<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import { Button } from '@/components/ui/button';
import {
	Select,
	SelectContent,
	SelectItem,
	SelectTrigger,
	SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { update as leadUpdate } from '@/routes/admin/leads';
import type { Lead } from '@/types/lead';
import { router } from '@inertiajs/vue3';
import { SquarePen } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Props {
    lead: Lead;
    variant?: 'default' | 'icon';
    size?: 'default' | 'sm';
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'default',
    size: 'default',
});

const emit = defineEmits<{
    updated: [];
}>();

const isOpen = ref(false);
const notes = ref(props.lead.notes || '');
const status = ref(props.lead.status);
const isLoading = ref(false);

// Update local state when prop changes
watch(() => props.lead, (newLead) => {
    notes.value = newLead.notes || '';
    status.value = newLead.status;
}, { deep: true });

const handleSubmit = () => {
    isLoading.value = true;
    router.put(leadUpdate({ lead: props.lead.id }).url, {
        status: status.value,
        notes: notes.value,
    }, {
        onSuccess: () => {
            isOpen.value = false;
            emit('updated');
        },
        onFinish: () => {
            isLoading.value = false;
        },
    });
};
</script>

<template>
    <div>
        <button
            @click="isOpen = true"
            :class="{
                'w-8 h-8 p-0 rounded-lg border border-border hover:bg-muted text-green-700 dark:text-green-400': variant === 'icon' && size === 'sm',
            }"
            class="inline-flex items-center gap-2 transition-colors"
            v-if="variant === 'icon'"
        >
            <SquarePen :class="{ 'w-3.5 h-3.5': size === 'sm', 'w-4 h-4': size === 'default' }" />
        </button>
        <Button
            v-else
            @click="isOpen = true"
            variant="outline"
            size="sm"
            class="gap-2"
        >
            <SquarePen class="w-3.5 h-3.5" />
            Edit Notes
        </Button>

        <Modal :show="isOpen" :size="'md'" title="Edit Lead Notes & Status" @close="isOpen = false">
            <div class="space-y-4 py-2">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground">Status</label>
                    <Select v-model="status">
                        <SelectTrigger>
                            <SelectValue placeholder="Select status" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="new">New</SelectItem>
                            <SelectItem value="processing">Processing</SelectItem>
                            <SelectItem value="won">Won</SelectItem>
                            <SelectItem value="lost">Lost</SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-foreground">Notes</label>
                    <Textarea
                        v-model="notes"
                        placeholder="Add internal notes about this lead..."
                        class="min-h-[150px] resize-none"
                    />
                </div>

                <div class="flex gap-2 justify-end pt-2">
                    <Button
                        variant="outline"
                        @click="isOpen = false"
                        :disabled="isLoading"
                    >
                        Cancel
                    </Button>
                    <Button
                        @click="handleSubmit"
                        :disabled="isLoading"
                    >
                        {{ isLoading ? 'Saving...' : 'Save Changes' }}
                    </Button>
                </div>
            </div>
        </Modal>
    </div>
</template>
