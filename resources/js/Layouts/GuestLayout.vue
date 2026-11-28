<script setup>
import NavHeader from '@/Components/NavHeader.vue';
import Footer from '@/Components/Footer.vue';
</script>

<template>
    <NavHeader/>
    <slot />
    <Footer/>
</template>
