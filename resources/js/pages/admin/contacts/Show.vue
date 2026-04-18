<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import Modal from '@/components/Modal.vue';
import { modal, close } from '@/composables/useModal';
import { X } from 'lucide-vue-next';
import { type Contact } from '@/types/models';
import { UserIcon, MailIcon, TagIcon, MessageSquareIcon, CalendarIcon } from 'lucide-vue-next'
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
const props = defineProps<{
    contact: Contact;
}>();
</script>

<template>
    <Modal :show="true" :size="'lg'" title="Contact Details" @close="close">

		<Card class="overflow-hidden gap-0">

    <!-- Header -->
    <CardHeader class="flex flex-row items-center gap-3 py-3.5 px-5 border-b border-border bg-muted dark:bg-muted-foreground">
        <div class="w-8 h-8 rounded-lg bg-muted border border-border flex items-center justify-center shrink-0">
            <UserIcon class="w-4 h-4 text-muted-foreground" />
        </div>
        <div>
            <CardTitle class="text-sm font-medium">{{ props.contact.name }}</CardTitle>
            <p class="text-xs text-muted-foreground mt-0.5">Contact Submission</p>
        </div>
    </CardHeader>

    <!-- Details -->
    <CardContent class="p-0">
        <dl class="divide-y divide-border text-sm">

            <div class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
                    <MailIcon class="w-3.5 h-3.5 shrink-0" /> Email
                </dt>
                <dd class="col-span-9 font-medium text-foreground break-all">
                    {{ props.contact.email ?? '—' }}
                </dd>
            </div>

            <div class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
                    <TagIcon class="w-3.5 h-3.5 shrink-0" /> Subject
                </dt>
                <dd class="col-span-9 font-medium text-foreground">
                    {{ props.contact.subject ?? '—' }}
                </dd>
            </div>

            <div class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors items-start">
                <dt class="col-span-3 flex items-center gap-2 text-muted-foreground pt-0.5">
                    <MessageSquareIcon class="w-3.5 h-3.5 shrink-0" /> Message
                </dt>
                <dd class="col-span-9 text-foreground leading-relaxed whitespace-pre-wrap">
                    {{ props.contact.message ?? '—' }}
                </dd>
            </div>

            <div class="grid grid-cols-12 gap-4 px-5 py-3 hover:bg-muted/40 transition-colors">
                <dt class="col-span-3 flex items-center gap-2 text-muted-foreground">
                    <CalendarIcon class="w-3.5 h-3.5 shrink-0" /> Submitted
                </dt>
                <dd class="col-span-9 text-muted-foreground text-xs">
                    {{ props.contact.created_at ?? '—' }}
                </dd>
            </div>

        </dl>
    </CardContent>

</Card>

		<template #footer>
			 <div class="flex justify-start gap-3">

                <Button @click.prevent="close" variant="secondary" class="cursor-pointer">
                    <X class="w-4 h-4" /> Close
                </Button>
            </div>
		</template>
    </Modal>
</template>
