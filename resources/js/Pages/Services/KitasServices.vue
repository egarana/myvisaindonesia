<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Passport from '@/Assets/passport.jpg';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import KitasServicesImage from '@/Assets/kitas_services.webp';
import KitasService01 from '@/Assets/kitasservice01.jpg';
import KitasService02 from '@/Assets/kitasservice02.jpg';
import KitasService03 from '@/Assets/kitasservice03.jpg';
import KitasService04 from '@/Assets/kitasservice04.jpg';
import KitasService05 from '@/Assets/kitasservice05.jpg';
import KitasService06 from '@/Assets/kitasservice06.jpg';
</script>

<template>
    <AppHead title="KITAS Services"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="sm:grid sm:grid-cols-2 sm:gap-x-6 md:gap-x-16 lg:grid-cols-6 lg:gap-x-12">
                    <div class="mb-4 sm:flex sm:flex-col sm:justify-end sm:mb-0 sm:pb-4 lg:col-span-2">
                        <h1 class="text-2xl font-bold md:text-4xl lg:text-5xl">KITAS Services</h1>
                    </div>
                    <div class="mb-6 sm:col-start-1 lg:col-span-2">
                        <p>Obtain or renew your KITAS with minimal hassle, supported by our dedicated and experienced professionals.</p>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat aspect-[4/3] rounded-md sm:row-span-2 sm:row-start-1 sm:col-start-2 lg:col-span-4 lg:col-start-3 lg:aspect-[16/9]" v-bind:style="{ 'background-image': 'url(' + KitasServicesImage + ')' }"></div>
                </div>
            </Container>
        </section>
        
        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">KITAS INVESTOR - E28A</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Multiple Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 18.100.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + KitasService01 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            The Investor Kitas is a limited stay permit that specifically designed for business investors in Indonesia, allowing them to live and manage their business within the country with relative ease.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay::</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 2 years
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    10-14 working days
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Scanned passport with validity minim. 30 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Evidence of share ownership of at least Rp 10,000,000,000.00 (ten billion rupiah) or equivalent in the guarantor company listed in the Ministry of Investment & Indonesia Investment Coordinating Board. (Akta Notaris, Profil Perseroan AHU, NIB)
                                </li>
                                <li>
                                    Ministry of Law and Human Rights Decree regarding the legalization of the establishment the company. (SK Kemenkumham)
                                </li>
                                <li>
                                    Company Tax Card (NPWP PT)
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
                                    E-Visa, ITAS, Multiple re-entry permit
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">KITAS DIGITAL NOMAD - E33G</h1>
                        <!-- <h1 class="text-base font-base text-gray-800 mb-3">Multiple Entry</h1> -->
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 14.100.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + KitasService02 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            The Digital Nomad Kitas is a limited stay permit that eligible for remote workers who work in company that established outside Indonesia territory, and will conduct their assignments in Indonesia.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay::</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 1 year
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
                                    Scanned passport with validity minim. 18 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Employment contract with a company established outside the Indonesian Territory
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Personal bank statement with minimum amount USD $2000 or equivalent the last 3 months period (including name, date of period, and balance account)
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    E-Visa, ITAS, Multiple re-entry permit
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">KITAS FAMILY (Spouse of Indonesian Citizen) - E31A</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Multiple Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 13.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 16.600.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 2 years</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + KitasService03 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            This limited stay permit (KITAS) can be obtained by foreigner who is married to an Indonesian citizen and recognized by Ministry of Home Affairs of Indonesia or Indonesian Government.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay::</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 2 years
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
                                    Indonesian Spouse : Colored Close Up Photo , KTP ( with married status ) , KK ( with married status) , Akta Kelahiran , NPWP , Indonesian Spousal Bank Statements at least IDR 30.000.000
                                </li>
                                <li>
                                    Scanned passport with validity minim. 30 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Marriage certificate or Surat Bukti Lapor from Indonesian Embassy in English/Indonesian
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
                                    E-Visa, ITAS, Multiple re-entry permit
                                </li>
                                <li>
                                    Sponsorship, Government &amp; Visa taxes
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">KITAS RETIREMENT - E33F</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Multiple Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 14.100.000,-</h1>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + KitasService04 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            Retirement KITAS is a temporary residence permit that eligible for foreigner older than 60 years old who wish to retire in Indonesia and stay up to 1 year.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay::</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 1 year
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
                                    Scanned passport with validity minim. 18 months
                                </li>
                                <li>
                                    Colored passport photo (close up)
                                </li>
                                <li>
                                    Bank account that proves income or allowance worth at least US$ 3.000 per month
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
                                    E-Visa, ITAS, Multiple re-entry permit
                                </li>
                                <li>
                                    Sponsorship, Government &amp; Visa taxes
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">KITAS E30A</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">- Student Purpose - (School)</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 13.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 16.600.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 2 years</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + KitasService05 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            A person who plans to study at an academic institution equivalent to high school or below.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay::</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 2 years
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
                                    Letter of acceptance from the educational institution in Indonesia that explains the length of time the foreigner will be enrolled in the educational institution.
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Personal bank statement with minimum amount USD $2000 or equivalent the last 3 months period (including name, date of period, and balance account).
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">KITAS E30B</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Student Purpose (University)</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 13.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 16.600.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 2 years</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + KitasService06 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            An individual intending to pursue an undergraduate, postgraduate, or doctoral degree program at a college or university.
                        </p>
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Period of Stay::</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 2 years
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
                                    Letter of acceptance from the educational institution in Indonesia that explains the length of time the foreigner will be enrolled in the educational institution.
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Personal bank statement with minimum amount USD $2000 or equivalent the last 3 months period (including name, date of period, and balance account).
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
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
    </GuestLayout>
</template>