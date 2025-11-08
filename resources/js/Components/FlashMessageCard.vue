<template>
    <div
        v-if="visible && flashMessage"
        class="fixed right-8 bottom-5 px-6 py-3 flex items-center gap-4 text-white rounded-lg shadow-lg"
        :class="flashColor"
    >
        <span class="font-medium">{{ flashMessage }}</span>

        <!-- Pulsante X -->
        <button
            class="text-white text-xl leading-none hover:text-gray-200"
            @click="visible = false"
        >
            &times;
        </button>
    </div>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'
import { ref, computed, watch } from 'vue'

const page = usePage()

// visibilità toast
const visible = ref(true)

// messaggio flash compatibile con success / error
const flashMessage = computed(() =>
    page.props.flash?.success ??
    page.props.flash?.error ??
    page.props.flash?.message ??
    null
)

// colore dinamico
const flashColor = computed(() => {
    if (page.props.flash?.error) return 'bg-red-500'
    return 'bg-green-500'
})

// se cambia pagina e compare nuovo messaggio → riattiva visibilità
watch(() => flashMessage.value, () => {
    visible.value = true
})
</script>
