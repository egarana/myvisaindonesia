<script setup>
defineProps({
    type: {
        type: String,
        default: 'submit',
    },
});
</script>

<template>
    <button :type="type" class="inline-flex items-center px-4 py-3 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700 focus:bg-blue-800 active:bg-blue-500 focus:outline-none focus:ring-0 transition ease-in-out duration-150">
        <slot />
    </button>
</template>
