<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Passport from '@/Assets/passport.jpg';
import { Link } from '@inertiajs/vue3';
import { ArrowLongRightIcon } from '@heroicons/vue/24/outline';
import VisaServicesImage from '@/Assets/visa_services.webp';
import KitasServicesImage from '@/Assets/kitas_services.webp';
import CompanyEstablishmentImage from '@/Assets/company_establishment.webp';
import ExtensionImage from '@/Assets/extension.webp';

const services = [
{
        image: VisaServicesImage,
        name: 'Visa Services',
        description: 'Secure your visa easily with our expert team, ensuring a smooth and straightforward process.',
        url: route('visa-services.index')
    },
    {
        image: KitasServicesImage,
        name: 'KITAS Services',
        description: 'Obtain or renew your KITAS with minimal hassle, supported by our dedicated and experienced professionals.',
        url: route('kitas-services.index')
    },
    {
        image: CompanyEstablishmentImage,
        name: 'Company Establishment',
        description: 'Start your company smoothly with our comprehensive assistance in setting up and registering your business.',
        url: route('company-establishment.index')
    },
    {
        image: ExtensionImage,
        name: 'Extension',
        description: 'Easily extend your stay with our reliable visa extension services, tailored to meet your needs.',
        url: route('extension.index')
    },
]
</script>

<template>
    <AppHead title="Our Services"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="pt-8 pb-9 lg:py-12 xl:py-20">
                <div class="mx-auto lg:w-full">
                    <h1 class="text-2xl font-bold mb-4 md:text-4xl md:font-bold">Our Services</h1>
                    <p class="md:w-[550px]">Our comprehensive range of services includes Visa processing, KITAS services, Company establishment, and extensions, all designed to simplify your international journey and help you achieve your goals.</p>
                </div>
            </Container>
        </section>
        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    <Link :href="service.url" v-for="service in services" class="block rounded-md border border-gray-200">
                        <div class="bg-cover bg-center bg-no-repeat aspect-[4/3] lg:aspect-[16/10] xl:aspect-[4/3]" v-bind:style="{ 'background-image': 'url(' + service.image + ')' }"></div>
                        <div class="bg-white px-4 pt-4 pb-5 space-y-2">
                            <h1 class="text-lg font-semibold">{{ service.name }}</h1>
                            <p>Get your visa hassle-free with our efficient and reliable visa service.</p>
                        </div>
                        <div class="bg-gray-100 p-4">
                            <Link :href="service.url" class="flex items-center space-x-2 text-sky-500">
                                <span class="text-sm">See details</span>
                                <ArrowLongRightIcon class="w-6 h-6"/>
                            </Link>
                        </div>
                    </Link>
                </div>
            </Container>
        </section>
    </GuestLayout>
</template>