<script>
import { Head } from '@inertiajs/vue3'
import Favicon from '@/Assets/favicon.png'

export default {
    data: function() {
        return {
            Favicon: Favicon,
        }
    },
    components: {
        Head,
    },
    props: {
        title: String,
    },
}
</script>

<template>
    <Head :title="title">
        <link rel="icon" :href="Favicon" sizes="any" type="image/svg+xml" />
        <slot />
    </Head>
</template>
