<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Passport from '@/Assets/passport.jpg';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import VisaServicesImage from '@/Assets/visa_services.webp';
import Extension01 from '@/Assets/extension01.jpg';
import VisaService01 from '@/Assets/visaservice01.jpg';
import VisaService02 from '@/Assets/visaservice02.jpg';
import VisaService03 from '@/Assets/visaservice03.jpg';
import VisaService04 from '@/Assets/visaservice04.jpg';
import VisaService05 from '@/Assets/visaservice05.jpg';
import VisaService06 from '@/Assets/visaservice06.jpg';
import VisaService07 from '@/Assets/visaservice07.jpg';
</script>

<template>
    <AppHead title="Visa Services"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="sm:grid sm:grid-cols-2 sm:gap-x-6 md:gap-x-16 lg:grid-cols-6 lg:gap-x-12">
                    <div class="mb-4 sm:flex sm:flex-col sm:justify-end sm:mb-0 sm:pb-4 lg:col-span-2">
                        <h1 class="text-2xl font-bold md:text-4xl lg:text-5xl">Visa Services</h1>
                    </div>
                    <div class="mb-6 sm:col-start-1 lg:col-span-2">
                        <p>Let our expert team take the hassle out of your visa process, providing clear guidance and a smooth, stress-free experience from start to finish.</p>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat aspect-[4/3] rounded-md sm:row-span-2 sm:row-start-1 sm:col-start-2 lg:col-span-4 lg:col-start-3 lg:aspect-[16/9]" v-bind:style="{ 'background-image': 'url(' + VisaServicesImage + ')' }"></div>
                </div>
            </Container>
        </section>

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">Electronic Visa on Arrival (E-VOA)</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 1.000.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 30 days</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension01 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This is a convenient online visa that allows eligible travelers to enter Indonesia for tourism, business, or transit.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 30 years
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    2-3 working days
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Outbound ticket from Indonesia
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Username, password of new e-mail (gmail)
                                </li>
                                <li>
                                    During visa extention process, required to do photo at immigration office
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Visa's fee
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA C1</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Tourism Purpose - Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 2.500.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">Normal Process</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService01 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner who is going to visit Indonesia for tourism purpose and planning to stay longer than 60 days.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days (normal process)
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa 60 days upon arrival
                                </li>
                                <li>
                                    Extendable up to 2 x 60days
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA C2</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Business Purpose - Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 3.500.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">Normal Process</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService02 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner who is going to visit Indonesia for business related purpose such as: attend a meeting, purchase of goods including but not limited to checking goods at the office, factory, or production site of goods, discuss, negotiate, or sign business contracts.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days (normal process)
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Invitation letter from the Company where the foreigner will conducts the business activity
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa 60 days upon arrival
                                </li>
                                <li>
                                    Extendable up to 2 x 60days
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA C6</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Voluntary Program - Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 3.900.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService03 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner who is going to do the voluntary program in Indonesia.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Invitation letter from the Foundation where the foreigner will do voluntary program
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa 60 days upon arrival
                                </li>
                                <li>
                                    Sponsorship &amp; Visa taxes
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA D12</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Pre-Investment - Multiple Entry Visa</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 9.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 13.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 2 years</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService04 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner that will carry out activities to start a business, including field surveys and/or feasibility studies.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 180 Days per entry
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Bank statement of at least US$ 5,000 (five thousand United States Dollars) or equivalent
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa
                                </li>
                                <li>
                                    Sponsorship &amp; Visa taxes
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA D1</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Tourism Purpose - Multiple Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 6.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 10.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 2 years</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService05 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner who is going to visit Indonesia for tourism purpose.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 60 days per entry
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days (normal process)
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa 60 days upon arrival
                                </li>
                                <li>
                                    Sponsorship &amp; Visa's fee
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA C18</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Foreign Worker Candidate/Work Trial - Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 6.500.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService06 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner who will conduct work trial at the company in Indonesia.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Invitation letter from the Foundation where the foreigner will do voluntary program
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa 60 days upon arrival
                                </li>
                                <li>
                                    Sponsorship &amp; Visa's fee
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

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">VISA C22B</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Company Internship - Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 8.100.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + VisaService07 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This visa is eligible for foreigner who will conduct an internship in Indonesia to develop skill and talent at the company, office, or workplace.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 6 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Internship contract with from the company in Indonesia
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa 60 days upon arrival
                                </li>
                                <li>
                                    Sponsorship &amp; Visa's fee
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