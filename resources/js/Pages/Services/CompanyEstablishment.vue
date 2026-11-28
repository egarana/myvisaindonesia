<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Passport from '@/Assets/passport.jpg';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import CompanyEstablishmentImage from '@/Assets/company_establishment.webp';
import CompanyEstablishment01 from '@/Assets/companyestablishment01.jpg';
</script>

<template>
    <AppHead title="Company Establishment"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="sm:grid sm:grid-cols-2 sm:gap-x-6 md:gap-x-16 lg:grid-cols-6 lg:gap-x-12">
                    <div class="mb-4 sm:flex sm:flex-col sm:justify-end sm:mb-0 sm:pb-4 lg:col-span-2">
                        <h1 class="text-2xl font-bold md:text-4xl lg:text-5xl">Company Establishment</h1>
                    </div>
                    <div class="mb-6 sm:col-start-1 lg:col-span-2">
                        <p>Start your business with confidence through our comprehensive support in setting up and registering your company.</p>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat aspect-[4/3] rounded-md sm:row-span-2 sm:row-start-1 sm:col-start-2 lg:col-span-4 lg:col-start-3 lg:aspect-[16/9]" v-bind:style="{ 'background-image': 'url(' + CompanyEstablishmentImage + ')' }"></div>
                </div>
            </Container>
        </section>
        
        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">PMA Establishment</h1>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 26.000.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + CompanyEstablishment01 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            Foreign investment or PMA is an activity of investing to carry out a business in the territory of the Republic of Indonesia by foreign investors, either using foreign capital entirely or jointly with domestic investors. PMA is a form of investment by building, buying total or acquiring companies.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    1-2 months
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Minimum 2 stakeholders
                                </li>
                                <li>
                                    Scanned passport's identity page
                                </li>
                                <li>
                                    Company address in Bali
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Notary Establishment
                                </li>
                                <li>
                                    Deed from Ministry Human Right and Law
                                </li>
                                <li>
                                    OSS with maximum 3 business category
                                </li>
                                <li>
                                    Business Registration Number
                                </li>
                                <li>
                                    Company Tax number
                                </li>
                            </ul>
                        </div>
                        <div class="pb-4">
                            <p class="text-xs">*prices are subject to change at any time without any prior notification</p>
                        </div>
                        <Link :href="route('contact.index')" class="block">
                            <PrimaryButton>Contact Us Now</PrimaryButton>
                        </Link>
                    </div>
                </div>
            </Container>
        </section>
    </GuestLayout>
</template>