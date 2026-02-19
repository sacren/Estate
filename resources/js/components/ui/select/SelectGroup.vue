<script setup lang="ts">
import { type HTMLAttributes, computed } from 'vue'
import { SelectGroup } from 'reka-ui'
import { cn } from '@/lib/utils'

const props = defineProps<{ class?: HTMLAttributes['class'] }>()

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props

  return delegated
})
</script>

<template>
  <SelectGroup v-bind="delegatedProps" :class="cn('p-1 w-full', props.class)">
    <slot />
  </SelectGroup>
</template>
