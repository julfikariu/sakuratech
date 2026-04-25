<script setup lang="ts">
import { ref, watch } from 'vue'
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogFooter,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Button } from '@/components/ui/button'

interface Props {
  open: boolean
  initialUrl?: string
}

const props = defineProps<Props>()
const emit = defineEmits(['update:open', 'submit', 'remove'])

const url = ref('')

watch(() => props.open, (newVal) => {
  if (newVal) {
    url.value = props.initialUrl || ''
  }
})

const handleSubmit = () => {
  if (url.value) {
    emit('submit', url.value)
  } else {
    emit('remove')
  }
  emit('update:open', false)
}

const handleRemove = () => {
  emit('remove')
  emit('update:open', false)
}
</script>

<template>
  <Dialog :open="open" @update:open="emit('update:open', $event)">
    <DialogContent class="sm:max-w-[425px]">
      <DialogHeader>
        <DialogTitle>Insert/Edit Link</DialogTitle>
      </DialogHeader>
      <div class="grid gap-4 py-4">
        <div class="grid items-center gap-2">
          <Label htmlFor="url">URL</Label>
          <Input
            id="url"
            v-model="url"
            placeholder="https://example.com"
            @keyup.enter="handleSubmit"
          />
        </div>
      </div>
      <DialogFooter class="flex justify-between sm:justify-between">
        <Button
          v-if="initialUrl"
          type="button"
          variant="destructive"
          @click="handleRemove"
        >
          Remove Link
        </Button>
        <div class="flex gap-2 ml-auto">
          <Button type="button" variant="outline" @click="emit('update:open', false)">
            Cancel
          </Button>
          <Button type="button" @click="handleSubmit">
            Save
          </Button>
        </div>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
