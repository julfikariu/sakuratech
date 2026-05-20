<script setup lang="ts">
import { type Editor } from '@tiptap/vue-3'
import {
  Bold,
  Italic,
  Underline as UnderlineIcon,
  List,
  ListOrdered,
  AlignLeft,
  AlignCenter,
  AlignRight,
  AlignJustify,
  Link as LinkIcon,
  Table as TableIcon,
  Heading1,
  Heading2,
  Heading3,
  Type,
  Code,
  Undo,
  Redo,
  Plus,
  Trash2,
  Columns,
  Rows,
} from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Separator } from '@/components/ui/separator'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import {
  Tooltip,
  TooltipContent,
  TooltipProvider,
  TooltipTrigger,
} from '@/components/ui/tooltip'

interface Props {
  editor: Editor | null | undefined
  isSourceMode: boolean
}

const props = defineProps<Props>()
const emit = defineEmits(['toggle-source', 'add-link'])

const setHeading = (level: 1 | 2 | 3 | 0) => {
  if (!props.editor) return
  if (level === 0) {
    props.editor.chain().focus().setParagraph().run()
  } else {
    props.editor.chain().focus().toggleHeading({ level }).run()
  }
}

const addTable = () => {
  props.editor?.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run()
}
</script>

<template>
  <div
    v-if="editor"
    class="flex flex-wrap items-center gap-1 p-1 bg-slate-50 border-b border-border sticky top-0 z-10 dark:bg-muted/80 dark:border-border text-foreground"
  >
    <TooltipProvider :delay-duration="400">
      <!-- History -->
      <div class="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :disabled="!editor.can().undo()"
              @click="editor.chain().focus().undo().run()"
            >
              <Undo class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Undo</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :disabled="!editor.can().redo()"
              @click="editor.chain().focus().redo().run()"
            >
              <Redo class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Redo</TooltipContent>
        </Tooltip>
      </div>

      <Separator orientation="vertical" class="h-6 mx-1" />

      <!-- Headings -->
      <DropdownMenu>
        <DropdownMenuTrigger as-child>
          <Button
            type="button"
            variant="ghost"
            size="sm"
            class="h-8 gap-2 px-2 hover:bg-slate-200 dark:hover:bg-accent/80"
          >
            <Type class="h-4 w-4" />
            <span class="text-xs font-medium">
              {{ editor.isActive('heading', { level: 1 }) ? 'H1' :
                 editor.isActive('heading', { level: 2 }) ? 'H2' :
                 editor.isActive('heading', { level: 3 }) ? 'H3' : 'Paragraph' }}
            </span>
          </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="start" class="z-50">
          <DropdownMenuItem @click="setHeading(0)" :class="{ 'bg-accent': !editor.isActive('heading') }">
            <Type class="h-4 w-4 mr-2" />
            Paragraph
          </DropdownMenuItem>
          <DropdownMenuItem @click="setHeading(1)" :class="{ 'bg-accent': editor.isActive('heading', { level: 1 }) }">
            <Heading1 class="h-4 w-4 mr-2" />
            Heading 1
          </DropdownMenuItem>
          <DropdownMenuItem @click="setHeading(2)" :class="{ 'bg-accent': editor.isActive('heading', { level: 2 }) }">
            <Heading2 class="h-4 w-4 mr-2" />
            Heading 2
          </DropdownMenuItem>
          <DropdownMenuItem @click="setHeading(3)" :class="{ 'bg-accent': editor.isActive('heading', { level: 3 }) }">
            <Heading3 class="h-4 w-4 mr-2" />
            Heading 3
          </DropdownMenuItem>
        </DropdownMenuContent>
      </DropdownMenu>

      <Separator orientation="vertical" class="h-6 mx-1" />

      <!-- Formatting -->
      <div class="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('bold') }"
              @click="editor.chain().focus().toggleBold().run()"
            >
              <Bold class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Bold</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('italic') }"
              @click="editor.chain().focus().toggleItalic().run()"
            >
              <Italic class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Italic</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('underline') }"
              @click="editor.chain().focus().toggleUnderline().run()"
            >
              <UnderlineIcon class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Underline</TooltipContent>
        </Tooltip>
      </div>

      <Separator orientation="vertical" class="h-6 mx-1" />

      <!-- Alignment -->
      <div class="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive({ textAlign: 'left' }) }"
              @click="editor.chain().focus().setTextAlign('left').run()"
            >
              <AlignLeft class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Align Left</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive({ textAlign: 'center' }) }"
              @click="editor.chain().focus().setTextAlign('center').run()"
            >
              <AlignCenter class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Align Center</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive({ textAlign: 'right' }) }"
              @click="editor.chain().focus().setTextAlign('right').run()"
            >
              <AlignRight class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Align Right</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive({ textAlign: 'justify' }) }"
              @click="editor.chain().focus().setTextAlign('justify').run()"
            >
              <AlignJustify class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Justify</TooltipContent>
        </Tooltip>
      </div>

      <Separator orientation="vertical" class="h-6 mx-1" />

      <!-- Lists -->
      <div class="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('bulletList') }"
              @click="editor.chain().focus().toggleBulletList().run()"
            >
              <List class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Bullet List</TooltipContent>
        </Tooltip>

        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('orderedList') }"
              @click="editor.chain().focus().toggleOrderedList().run()"
            >
              <ListOrdered class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Ordered List</TooltipContent>
        </Tooltip>
      </div>

      <Separator orientation="vertical" class="h-6 mx-1" />

      <!-- Links & Tables -->
      <div class="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('link') }"
              @click="emit('add-link')"
            >
              <LinkIcon class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">Insert Link</TooltipContent>
        </Tooltip>

        <DropdownMenu>
          <DropdownMenuTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': editor.isActive('table') }"
            >
              <TableIcon class="h-4 w-4" />
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" class="z-50">
            <DropdownMenuItem v-if="!editor.isActive('table')" @click="addTable">
              <Plus class="h-4 w-4 mr-2" />
              Insert Table
            </DropdownMenuItem>
            <template v-else>
              <DropdownMenuItem @click="editor.chain().focus().addColumnBefore().run()">
                <Columns class="h-4 w-4 mr-2" />
                Add Column Before
              </DropdownMenuItem>
              <DropdownMenuItem @click="editor.chain().focus().addColumnAfter().run()">
                <Columns class="h-4 w-4 mr-2" />
                Add Column After
              </DropdownMenuItem>
              <DropdownMenuItem @click="editor.chain().focus().deleteColumn().run()">
                <Trash2 class="h-4 w-4 mr-2" />
                Delete Column
              </DropdownMenuItem>
              <Separator class="my-1" />
              <DropdownMenuItem @click="editor.chain().focus().addRowBefore().run()">
                <Rows class="h-4 w-4 mr-2" />
                Add Row Before
              </DropdownMenuItem>
              <DropdownMenuItem @click="editor.chain().focus().addRowAfter().run()">
                <Rows class="h-4 w-4 mr-2" />
                Add Row After
              </DropdownMenuItem>
              <DropdownMenuItem @click="editor.chain().focus().deleteRow().run()">
                <Trash2 class="h-4 w-4 mr-2" />
                Delete Row
              </DropdownMenuItem>
              <Separator class="my-1" />
              <DropdownMenuItem @click="editor.chain().focus().deleteTable().run()" class="text-destructive focus:text-destructive">
                <Trash2 class="h-4 w-4 mr-2" />
                Delete Table
              </DropdownMenuItem>
            </template>
          </DropdownMenuContent>
        </DropdownMenu>
      </div>

      <div class="flex items-center gap-1">
        <Tooltip>
          <TooltipTrigger as-child>
            <Button
              type="button"
              variant="ghost"
              size="icon"
              class="h-8 w-8"
              :class="{ 'bg-slate-200 text-slate-900 dark:bg-accent dark:text-accent-foreground': isSourceMode }"
              @click="emit('toggle-source')"
            >
              <Code class="h-4 w-4" />
            </Button>
          </TooltipTrigger>
          <TooltipContent side="bottom">View Source</TooltipContent>
        </Tooltip>
      </div>
    </TooltipProvider>
  </div>
</template>

<style scoped>
.bg-accent {
  background-color: hsl(var(--accent));
}
</style>
