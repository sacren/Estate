<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'

const props = defineProps<{
    class?: HTMLAttributes['class']
}>()
</script>

<template>
    <td
        :class="
            cn(
                'p-4 whitespace-nowrap align-middle text-sm text-foreground',
                props.class,
            )
        "
        v-bind="$attrs"
    >
        <div class="flex items-center gap-2">
            <slot />
        </div>
    </td>
</template>
