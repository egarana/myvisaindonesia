<script setup>
import { Link } from '@inertiajs/vue3';
import InstagramLogo from '@/Components/InstagramLogo.vue';
import WhatsAppLogo from '@/Components/WhatsAppLogo.vue';
import FacebookLogo from '@/Components/FacebookLogo.vue';
import Container from './Container.vue';
import { EnvelopeIcon, MapPinIcon } from '@heroicons/vue/24/outline';
</script>

<template>
    <footer class="bg-slate-800 text-slate-400">
        <Container :class="'divide-y divide-slate-600'">
            <div class="py-12 space-y-8 xl:flex xl:items-start xl:space-y-0 xl:justify-between">
                <div class="shrink-0 xl:order-2 xl:basis-1/3">
                    <div class="mb-3 md:text-center xl:text-start">
                        <span class="text-white text-base">Our Services</span>
                    </div>
                    <ul class="list-none space-y-3 md:flex md:flex-wrap md:space-x-4 md:space-y-0 md:justify-center xl:block xl:space-x-0 xl:space-y-3">
                        <li>
                            <Link :href="route('visa-services.index')">Visa Services</Link>
                        </li>
                        <li>
                            <Link :href="route('kitas-services.index')">KITAS Services</Link>
                        </li>
                        <li>
                            <Link :href="route('company-establishment.index')">Company Establishment</Link>
                        </li>
                        <li>
                            <Link :href="route('extension.index')">Extension</Link>
                        </li>
                    </ul>
                </div>
                <div class="shrink-0 xl:order-3 xl:basis-1/3">
                    <div class="mb-3 md:text-center xl:text-start">
                        <span class="text-white text-base">Company</span>
                    </div>
                    <ul class="list-none space-y-3 md:flex md:space-x-4 md:space-y-0 md:justify-center xl:block xl:space-x-0 xl:space-y-3">
                        <li>
                            <Link :href="route('contact.index')">Contact Us</Link>
                        </li>
                        <li>
                            <Link :href="route('about.index')">About Us</Link>
                        </li>
                    </ul>
                </div>
                <div class="shrink-0 xl:order-1 xl:basis-1/3">
                    <div class="mb-3 md:text-center xl:text-start">
                        <span class="text-white text-base">Find Us</span>
                    </div>
                    <ul class="list-none space-y-3 md:flex md:flex-wrap md:space-y-0 md:justify-center md:gap-x-4 md:gap-y-3 md:w-[600px] md:mx-auto xl:block xl:space-x-0 xl:space-y-3 xl:w-auto">
                        <li class="flex items-center space-x-2">
                            <WhatsAppLogo class="block h-[18px] w-[18px] !fill-slate-400 mt-0.5"/>
                            <a href="https://api.whatsapp.com/send/?phone=6281236654606&text&type=phone_number&app_absent=0" target="_blank">+62 812 3665 4606</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <InstagramLogo class="block h-4 w-4 !fill-slate-400 mt-1"/>
                            <a href="https://instagram.com/myvisaindonesia" target="_blank">@myvisaindonesia</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <FacebookLogo class="block h-4 w-4 !fill-slate-400 mt-0"/>
                            <a href="https://www.facebook.com/myvisaindonesia" target="_blank">Visa Indonesia</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <EnvelopeIcon class="block h-5 w-5 !stroke-slate-400 mt-0.5"/>
                            <a href="mailto:ask@myvisaindonesia.com" target="_blank">ask@myvisaindonesia.com</a>
                        </li>
                        <li class="flex items-center space-x-2">
                            <MapPinIcon class="block h-5 w-5 !stroke-slate-400"/>
                            <a href="https://www.google.com/maps/place/My+VISA+INDONESIA/@-8.710078,115.1744748,15z/data=!4m6!3m5!1s0x2dd2479adf617dbf:0x5d8716e50ae9413c!8m2!3d-8.710078!4d115.1744748!16s%2Fg%2F11qp07wttc" target="_blank">Click here to open map</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="py-12 md:flex md:justify-center">
                <span class="text-sm">My Visa Indonesia, Bali - Indonesia</span>
            </div>
        </Container>
    </footer>
</template>