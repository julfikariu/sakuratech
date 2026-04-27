<script setup lang="ts">
import { Paperclip } from 'lucide-vue-next';

interface Props {
    count?: number | null;
}

const props = defineProps<Props>();
</script>

<template>
    <div class="flex items-center justify-center gap-1">
        <template v-if="props.count && props.count > 0">
            <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded text-blue-800">
                {{ props.count }}  <Paperclip :size="14" class="ml-1" />
            </span>
        </template>
        <template v-else>
            <span class="flex items-center text-muted-foreground">-</span>
        </template>
    </div>
</template>
