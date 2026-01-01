<template>
    <div ref="root" class="relative">
        <!-- Trigger -->
        <div @click="toggle" class="select-none">
            <slot name="trigger" :isOpen="isOpen" />
        </div>

        <!-- Dropdown -->
        <transition name="fade">
            <div
                v-show="isOpen"
                class="absolute left-0 mt-2 z-50 w-72 rounded-xl border border-gray-200 bg-white shadow-xl overflow-hidden"
            >
                <div class="p-3">
                    <slot name="content" :close="close" />
                </div>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from "vue"
import { usePage } from "@inertiajs/vue3"

const isOpen = ref(false)
const root = ref(null)

function open() {
    isOpen.value = true
}
function close() {
    isOpen.value = false
}
function toggle() {
    isOpen.value = !isOpen.value
}

function onClickOutside(e) {
    if (!root.value) return
    if (isOpen.value && !root.value.contains(e.target)) close()
}

function onKeyDown(e) {
    if (e.key === "Escape") close()
}

const page = usePage()

onMounted(() => {
    document.addEventListener("click", onClickOutside)
    document.addEventListener("keydown", onKeyDown)
})

onBeforeUnmount(() => {
    document.removeEventListener("click", onClickOutside)
    document.removeEventListener("keydown", onKeyDown)
})

/**
 * Close dropdown when page changes (Inertia navigation).
 * Watching URL is a simple reliable signal.
 */
watch(
    () => page.url,
    () => close()
)
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 150ms ease, transform 150ms ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(6px);
}
</style>
