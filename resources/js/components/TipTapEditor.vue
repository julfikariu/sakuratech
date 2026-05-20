<script setup lang="ts">
import { ref, watch, computed, onBeforeUnmount } from 'vue'
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import { Underline } from '@tiptap/extension-underline'
import { TextAlign } from '@tiptap/extension-text-align'
import { Link } from '@tiptap/extension-link'
import { Table } from '@tiptap/extension-table'
import { TableRow } from '@tiptap/extension-table-row'
import { TableHeader } from '@tiptap/extension-table-header'
import { TableCell } from '@tiptap/extension-table-cell'
import { Placeholder } from '@tiptap/extension-placeholder'
import EditorToolbar from './tiptap/EditorToolbar.vue'
import LinkModal from './tiptap/LinkModal.vue'
import { Textarea } from '@/components/ui/textarea'

interface Props {
  modelValue: string
  placeholder?: string
  maxLength?: number
  /** Server validation message (e.g. Inertia form error) */
  error?: string
}

const props = withDefaults(defineProps<Props>(), {
  modelValue: '',
  placeholder: 'Start typing...',
})

const emit = defineEmits(['update:modelValue'])

const isSourceMode = ref(false)
const sourceContent = ref('')
const isLinkModalOpen = ref(false)
const initialLinkUrl = ref('')

const editor = useEditor({
  content: props.modelValue,
  extensions: [
    StarterKit,
    Underline,
    TextAlign.configure({
      types: ['heading', 'paragraph'],
    }),
    Link.configure({
      openOnClick: false,
      HTMLAttributes: {
        class: 'text-primary underline decoration-primary/50 underline-offset-4 hover:text-primary/80 transition-colors cursor-pointer',
      },
    }),
    Table.configure({
      resizable: true,
      HTMLAttributes: {
        class: 'border-collapse table-fixed w-full',
      },
    }),
    TableRow,
    TableHeader,
    TableCell,
    Placeholder.configure({
      placeholder: props.placeholder,
    }),
  ],
  onUpdate: ({ editor }) => {
    const html = editor.getHTML()
    emit('update:modelValue', html)
    sourceContent.value = html
  },
})

// Sync modelValue -> Editor
watch(() => props.modelValue, (newVal) => {
  if (editor.value && newVal !== editor.value.getHTML()) {
    editor.value.commands.setContent(newVal, {
      emitUpdate: true
    })
  }
})

const toggleSourceMode = () => {
  if (isSourceMode.value) {
    // Switching back to editor
    editor.value?.commands.setContent(sourceContent.value, {
      emitUpdate: true
    })
  } else {
    // Switching to source
    sourceContent.value = editor.value?.getHTML() || ''
  }
  isSourceMode.value = !isSourceMode.value
}

const handleSourceChange = (e: Event) => {
  const target = e.target as HTMLTextAreaElement
  sourceContent.value = target.value
  emit('update:modelValue', target.value)
}

const openLinkModal = () => {
  if (!editor.value) return
  initialLinkUrl.value = editor.value.getAttributes('link').href || ''
  isLinkModalOpen.value = true
}

const setLink = (url: string) => {
  editor.value
    ?.chain()
    .focus()
    .extendMarkRange('link')
    .setLink({ href: url })
    .run()
}

const removeLink = () => {
  editor.value
    ?.chain()
    .focus()
    .extendMarkRange('link')
    .unsetLink()
    .run()
}

// Word and character count removed since extension is missing
const characterCount = computed(() => {
  return editor.value?.getText().length || 0
})

const wordsCount = computed(() => {
  const text = editor.value?.getText() || ''
  return text.trim() ? text.trim().split(/\s+/).length : 0
})

onBeforeUnmount(() => {
  editor.value?.destroy()
})
</script>

<template>
  <div
    class="tiptap-editor w-full border rounded-lg shadow-sm bg-white dark:bg-slate-950 flex flex-col transition-all focus-within:ring-1 focus-within:ring-ring focus-within:border-ring overflow-hidden"
    :class="{ 'ring-2 ring-destructive focus-within:ring-destructive border-destructive': props.error }"
  >
    <EditorToolbar
      :editor="editor"
      :is-source-mode="isSourceMode"
      @toggle-source="toggleSourceMode"
      @add-link="openLinkModal"
    />

    <div class="relative flex-1 flex flex-col min-h-[300px]">
      <div v-show="!isSourceMode" class="flex-1 overflow-y-auto bg-white dark:bg-slate-950">
        <editor-content
          :editor="editor"
          class="prose prose-slate dark:prose-invert max-w-none p-3 outline-none min-h-full"
        />
      </div>

      <div v-if="isSourceMode" class="flex-1 p-0">
        <Textarea
          v-model="sourceContent"
          class="w-full h-full min-h-[250px] font-mono text-sm p-4 border-none rounded-none focus-visible:ring-0 resize-none bg-slate-900 text-slate-100 dark:bg-slate-900 dark:text-slate-100"
          @input="handleSourceChange"
        />
      </div>
    </div>

    <!-- <div class="px-4 py-2 border-t bg-white dark:bg-slate-950 flex items-center justify-between text-[11px] text-muted-foreground uppercase tracking-wider font-medium">
      <div class="flex items-center gap-4">
        <span>{{ wordsCount }} words</span>
        <span>{{ characterCount }}{{ maxLength ? ` / ${maxLength}` : '' }} characters</span>
      </div>
      <div class="flex items-center gap-2">
        <span v-if="isSourceMode" class="px-1.5 py-0.5 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400 rounded">Source View</span>
        <span v-else class="px-1.5 py-0.5 bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 rounded">Rich Text</span>
      </div>
    </div> -->

    <LinkModal
      v-model:open="isLinkModalOpen"
      :initial-url="initialLinkUrl"
      @submit="setLink"
      @remove="removeLink"
    />
  </div>
</template>

<style>
/* Tiptap specific styles */
.tiptap-editor .ProseMirror {
  min-height: 200px;
  outline: none !important;
}

.tiptap-editor .ProseMirror p.is-editor-empty:first-child::before {
  content: attr(data-placeholder);
  float: left;
  color: #adb5bd;
  pointer-events: none;
  height: 0;
}

.dark .tiptap-editor .ProseMirror p.is-editor-empty:first-child::before {
  color: hsl(var(--muted-foreground) / 0.65);
}

.tiptap-editor .ProseMirror table {
  border-collapse: collapse;
  margin: 0;
  overflow: hidden;
  table-layout: fixed;
  width: 100%;
}

.tiptap-editor .ProseMirror table td,
.tiptap-editor .ProseMirror table th {
  border: 1px solid #ced4da;
  box-sizing: border-box;
  min-width: 1em;
  padding: 2px 4px;
  position: relative;
  vertical-align: top;
}

.tiptap-editor .ProseMirror table th {
  background-color: #f8f9fa;
  font-weight: bold;
  text-align: left;
}

.dark .tiptap-editor .ProseMirror table td,
.dark .tiptap-editor .ProseMirror table th {
  border-color: hsl(var(--border));
}

.dark .tiptap-editor .ProseMirror table th {
  background-color: hsl(var(--muted));
}

.dark .tiptap-editor .ProseMirror [data-type="horizontalRule"] {
  border-top-color: hsl(var(--border));
}

.tiptap-editor .ProseMirror table .selectedCell:after {
  background: rgba(200, 200, 255, 0.4);
  content: "";
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
  pointer-events: none;
  position: absolute;
  z-index: 2;
}

.tiptap-editor .ProseMirror table .column-resize-handle {
  background-color: #adf;
  bottom: -2px;
  position: absolute;
  right: -2px;
  top: 0;
  width: 4px;
  z-index: 20;
}

.tiptap-editor .ProseMirror .tableWrapper {
  overflow-x: auto;
}

.tiptap-editor .ProseMirror [data-type="horizontalRule"] {
  border-top: 2px solid #efefef;
  cursor: default;
  margin: 2rem 0;
}

.tiptap-editor .ProseMirror ul {
  list-style-type: disc;
  padding-left: 1.5rem;
}

.tiptap-editor .ProseMirror ol {
  list-style-type: decimal;
  padding-left: 1.5rem;
}

/* Typography styles to match ShadCN/Notion feel */
.prose h1 {
  font-size: 1.875rem;
  font-weight: 700;
  margin-top: 1rem;
  margin-bottom: 1rem;
}

.prose h2 {
  font-size: 1.5rem;
  font-weight: 600;
  margin-top: 1.25rem;
  margin-bottom: 0.75rem;
}

.prose h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-top: 1rem;
  margin-bottom: 0.5rem;
}

.prose p {
  line-height: 1.6;
}
</style>
