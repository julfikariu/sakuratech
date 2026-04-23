<script lang="ts" setup>
import { cn } from '@/lib/utils'
import { onMounted, onBeforeUnmount, ref, watch } from 'vue'
import AirDatepicker from 'air-datepicker'
import 'air-datepicker/air-datepicker.css'
import type { HTMLAttributes } from 'vue'
import localeEn from 'air-datepicker/locale/en'

const props = withDefaults(
    defineProps<{
        modelValue?: string | null
        placeholder?: string
        class?: HTMLAttributes['class']
        /**
         * When true, open the calendar on click only (not focus).
         * Use inside modals so focus traps do not auto-open the picker.
         */
        clickToOpen?: boolean
    }>(),
    { clickToOpen: false },
)

const emits = defineEmits<{
    (e: 'update:modelValue', value: string | null): void
}>()

const inputRef = ref<HTMLInputElement | null>(null)
let dp: AirDatepicker | null = null

function toYMD(date: Date | null): string | null {
    if (!date) return null
    const y = date.getFullYear()
    const m = String(date.getMonth() + 1).padStart(2, '0')
    const d = String(date.getDate()).padStart(2, '0')
    return `${y}-${m}-${d}`
}

onMounted(() => {
	if (!inputRef.value) return

	const initialDate = props.modelValue
		? new Date(props.modelValue)
		: null;

	dp = new AirDatepicker(inputRef.value, {
		locale: localeEn,
		dateFormat: 'd MMMM, yyyy',
		autoClose: true,
		showEvent: props.clickToOpen ? 'click' : 'focus',
		selectedDates: initialDate ? [initialDate] : [],
		buttons: [
			{
				content: 'Today',
				className: 'air-date-btn-today',
				onClick(dp) {
					const today = new Date()
					dp.selectDate(today)
					dp.hide()
				},
			},
			{
				content: 'Clear',
				className: 'air-date-btn-clear',
				onClick(dp) {
					dp.clear()
					dp.hide()
				},
			},
		],
		startDate: props.modelValue
			? new Date(props.modelValue)
			: new Date(),

		onSelect({ date }) {
			emits('update:modelValue', toYMD(date as Date | null))
		},
	})
})

watch(
    () => props.modelValue,
    (value) => {
        if (!dp) return
        if (value) {
            dp.selectDate(new Date(value), { silent: true })
        } else {
            dp.clear({ silent: true })
        }
    }
)

onBeforeUnmount(() => {
    dp?.destroy()
    dp = null
})
</script>

<template>
    <div class="relative w-full">
        <input
            ref="inputRef"
            :placeholder="placeholder"
            :class="cn(
                'flex h-9 w-full border border-input bg-transparent px-3 py-1 text-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50',
                props.class
            )"
            autocomplete="off"
        />
    </div>
</template>

<style>
/* Air Datepicker Professional Theme Overrides */
.air-datepicker {
    --adp-border-radius: 8px;
    --adp-font-size: 14px;
    --adp-width: 260px;
    --adp-z-index: 9999;
    border: 1px solid #e2e8f0;
}

.air-datepicker-footer {
    padding: 10px;
    display: flex;
    gap: 8px;
    border-top: 1px solid #f1f5f9;
}

.air-date-btn-today {
    flex: 1;
    background: var(--primary) !important;
    color: white !important;
    border: none !important;
    border-radius: 6px !important;
    padding: 4px 8px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    cursor: pointer;
    transition: background 0.2s;
}

.air-date-btn-today:hover {
    filter: brightness(0.9) !important;
}

.air-date-btn-clear {
    flex: 1;
    background: #f1f5f9 !important;
    color: #475569 !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 6px !important;
    padding: 4px 8px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    cursor: pointer;
}

.air-date-btn-clear:hover {
    background: hsl(var(--primary-foreground)) !important;
}

.air-datepicker-cell.-selected-,
.air-datepicker-cell.-selected-.-current- {
    background: var(--primary) !important;
}

.air-datepicker-cell.-current- {
    color: var(--primary);
}
</style>
