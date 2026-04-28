<script setup lang="ts">
import type { SidebarProps } from "."
import { cn } from "@/lib/utils"
import { Sheet, SheetContent } from '@/components/ui/sheet'
import SheetDescription from '@/components/ui/sheet/SheetDescription.vue'
import SheetHeader from '@/components/ui/sheet/SheetHeader.vue'
import SheetTitle from '@/components/ui/sheet/SheetTitle.vue'
import { SIDEBAR_WIDTH_MOBILE, useSidebar } from "./utils"

defineOptions({
  inheritAttrs: false,
})

const props = withDefaults(defineProps<SidebarProps>(), {
  side: "right", // Ubah ke right agar di HP muncul dari kanan
  variant: "sidebar",
  collapsible: "none", // Ubah default menjadi 'none' agar fiks di laptop
})

const { isMobile, state, openMobile, setOpenMobile } = useSidebar()
</script>

<template>
  <div
    v-if="!isMobile"
    data-slot="sidebar"
    :class="cn('bg-sidebar text-sidebar-foreground hidden md:flex h-screen w-(--sidebar-width) flex-col border-r sticky top-0', props.class)"
    v-bind="$attrs"
  >
    <slot />
  </div>

  <Sheet v-else :open="openMobile" v-bind="$attrs" @update:open="setOpenMobile">
    <SheetContent
      data-sidebar="sidebar"
      data-slot="sidebar"
      data-mobile="true"
      side="right" 
      class="bg-sidebar text-sidebar-foreground w-(--sidebar-width) p-0 [&>button]:hidden shadow-xl"
      :style="{
        '--sidebar-width': SIDEBAR_WIDTH_MOBILE,
      }"
    >
      <SheetHeader class="sr-only">
        <SheetTitle>Menu Navigasi</SheetTitle>
        <SheetDescription>Tampilan menu untuk perangkat mobile.</SheetDescription>
      </SheetHeader>
      <div class="flex h-full w-full flex-col">
        <slot />
      </div>
    </SheetContent>
  </Sheet>
</template>
