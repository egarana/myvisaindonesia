<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { computed } from 'vue'

const props = defineProps({ status: Number })

const title = computed(() => {
    return {
        503: 'Service Unavailable',
        500: 'Server Error',
        404: 'Page Not Found',
        403: 'Forbidden',
    }[props.status]
})

const description = computed(() => {
    return {
        503: 'Sorry, we are doing some maintenance. Please check back soon.',
        500: 'Whoops, something went wrong on our servers.',
        404: 'Sorry, that page doesn\'t exist.',
        403: 'Sorry, you are forbidden from accessing this page.',
    }[props.status]
})
</script>

<template>
    <AppHead :title="title"/>
    <GuestLayout>
        <section>
            <Container>
                <div class="py-48 text-center md:py-56">
                    <h1 class="text-6xl font-bold mb-3 md:text-8xl">{{ status }}</h1>
                    <p class="text-xl font-semibold text-gray-800 mb-1">{{ title }}</p>
                    <p>{{ description }}</p>
                </div>
            </Container>
        </section>
    </GuestLayout>
</template>