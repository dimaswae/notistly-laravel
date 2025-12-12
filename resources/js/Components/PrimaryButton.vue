<template>
    <button
        :type="type"
        class="inline-flex items-center px-6 py-3 bg-stormy-teal border border-transparent rounded-xl font-semibold text-white text-sm tracking-wide transition-all duration-200 hover:bg-opacity-90 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-pacific-blue focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
        :class="additionalClasses"
        :disabled="disabled"
    >
        <slot />
    </button>
</template>

<script setup>
defineProps({
    type: { type: String, default: 'button' },
    disabled: { type: Boolean, default: false },
    additionalClasses: { type: String, default: '' }
});
</script>