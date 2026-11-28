<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import Passport from '@/Assets/passport.jpg';
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import ExtensionImage from '@/Assets/extension.webp';
import Extension02 from '@/Assets/extension02.jpg';
import Extension03 from '@/Assets/extension03.jpg';
import Extension04 from '@/Assets/extension04.jpg';
import Extension05 from '@/Assets/extension05.jpg';
import Extension06 from '@/Assets/extension06.jpg';
import Extension07 from '@/Assets/extension07.jpg';
</script>

<template>
    <AppHead title="Extension"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="sm:grid sm:grid-cols-2 sm:gap-x-6 md:gap-x-16 lg:grid-cols-6 lg:gap-x-12">
                    <div class="mb-4 sm:flex sm:flex-col sm:justify-end sm:mb-0 sm:pb-4 lg:col-span-2">
                        <h1 class="text-2xl font-bold md:text-4xl lg:text-5xl">Extension</h1>
                    </div>
                    <div class="mb-6 sm:col-start-1 lg:col-span-2">
                        <p>Seamlessly extend your stay with our trusted visa extension services, customized to suit your requirements.</p>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat aspect-[4/3] rounded-md sm:row-span-2 sm:row-start-1 sm:col-start-2 lg:col-span-4 lg:col-start-3 lg:aspect-[16/9]" v-bind:style="{ 'background-image': 'url(' + ExtensionImage + ')' }"></div>
                </div>
            </Container>
        </section>

        <section>
            <Container class="py-9 lg:py-12 xl:py-20">
                <div class="space-y-6 sm:flex sm:flex-wrap sm:space-y-0 md:grid md:grid-cols-4 lg:grid lg:grid-cols-4 lg:gap-x-4">
                    <div class="sm:shrink-0 sm:basis-[calc(50%-12px)] md:order-2 md:col-span-2 md:ps-8 lg:order-2 lg:col-span-2">
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">Visa on Arrival (VOA)</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Single Entry</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 850.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 30 days</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension02 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            Let us take the stress out of your visa extension, so you can continue your travels without delay.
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
                                    5-7 working days
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Your physical passport
                                </li>
                                <li>
                                    A recent colored passport photo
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">EPO/ERP</h1>
                        <div class="mt-3">
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 1.500.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">Normal Process</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension03 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <div>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    EPO / ERP - Kitas Cancellation / Discontinue
                                </li>
                                <li>
                                    EPO ( KITAS  Cancellation onshore  ) & ERP ( KITAS Cancellation offshore )
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    7-14 working days (normal process)
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Boarding Pass ( ERP ) or Flight Book Detail ( EPO )
                                </li>
                                <li>
                                    For EPO , upon EPO issue must fly out from Indonesia within 7 Days
                                </li>
                                <li>
                                    Birth certificate (kitas family)
                                </li>
                                <li>
                                    Marriage certificate (kitas family)
                                </li>
                                <li>
                                    All Company Document (kitas investor)
                                </li>
                                <li>
                                    Passport
                                </li>
                                <li>
                                    Kitas
                                </li>
                                <li>
                                    Colored Pas Photo (close up)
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">Extension C1</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Tourism Purpose</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 2.450.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 60 days</div>
                            </div>
                            <div class="text-sm mt-2">
                                if express + IDR 1.000.000,-
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension04 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <div>
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 7-14 working days (starting from the day the payment is received)
                                </li>
                                <li>
                                    During visa extention process, required to do photo at immigration office
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Physic passport
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Colored pas photo (close up)
                                </li>
                                <li>
                                    Evisa account ID & password
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Sponsorship &amp; extension's fee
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">Ext KITAS E28A</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Investment</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 18.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 2 years</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension05 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Government tax
                                </li>
                                <li>
                                    Sponsorship fee
                                </li>
                                <li>
                                    Visa tax
                                </li>
                                <li>
                                    Multiple re-entry permit,
                                </li>
                                <li>
                                    ITAS
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Up to 7-14 working days (depend on condition)
                                </li>
                                <li>
                                    During visa extention process, required to do photo at immigration office
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Passport that is valid for at least 6 (six) months
                                </li>
                                <li>
                                    Latest color photograph (Close Up)
                                </li>
                                <li>
                                    Evidence of share ownership of at least Rp 10,000,000,000.00 (ten billion rupiah) or equivalent in the guarantor company listed in the Ministry of Investment & Indonesia Investment Coordinating Board. (Akta Notaris, Profil Perseroan AHU, NIB)
                                </li>
                                <li>
                                    Ministry of Law and Human Rights Decree regarding the legalization of the establishment the company. (SK Kemenkumham)
                                </li>
                                <li>
                                    Company documents such as tax card , letterhead , stamps
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Bank Statements 6 Months prior the Extention expiry date
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <p>
                                Send your documents by email to: <a class="underline text-sky-600" href="mailto:info.myvisaindonesia@gmail.com">info.myvisaindonesia@gmail.com</a>
                            </p>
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">EXT Kitas E33G</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">REMOTE WORKER VISA (Digital Nomad Visa)</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 14.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year (Multiple Entry)</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension06 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            A person who works in a foreign country and conducts their assignments in Indonesia.
                        </p>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Sponsorship &amp; Visa's fee
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Exclude:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Extension's fee
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Visa process takes up to 7-14 working days (starting from the day the payment is received)
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Passport that is valid for at least 6 (six) months
                                </li>
                                <li>
                                    A recent color photograph (close up)
                                </li>
                                <li>
                                    Employment contract with a company established outside the Indonesian Territory
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Bank Statements 3 Months prior the expiry date of KITAS
                                </li>
                                <li>
                                    Monthly payslips from 3 months prior the expiry date of KITAS
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <p>
                                Send your documents by email to: <a class="underline text-sky-600" href="mailto:info.myvisaindonesia@gmail.com">info.myvisaindonesia@gmail.com</a>
                            </p>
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
                        <h1 class="text-2xl font-semibold text-gray-800 lg:text-gray-800 lg:text-3xl">EXT Kitas E33F</h1>
                        <h1 class="text-base font-base text-gray-800 mb-3">Retirement (1 year validity)</h1>
                        <div>
                            <div class="bg-sky-600 py-1 px-3 rounded-md inline-block">
                                <h1 class="inline-block text-lg font-bold text-white lg:text-2xl">IDR 14.100.000,-</h1>
                                <div class="text-white ps-2 inline-block text-sm">validity up to 1 year (Multiple Entry)</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-cover bg-center bg-no-repeat rounded-md aspect-[4/3] sm:shrink-0 sm:basis-1/2 sm:aspect-[4/3] md:aspect-auto md:order-1 md:col-span-2 md:row-span-2 lg:aspect-auto lg:order-1 lg:row-span-2 lg:col-span-2 xl:aspect-auto" v-bind:style="{ 'background-image': 'url(' + Extension07 + ')' }"></div>
                    <div class="space-y-4 sm:shrink-0 sm:basis-full sm:pt-8 md:order-3 md:col-span-2 md:ps-8 lg:flex lg:flex-col lg:justify-start lg:space-y-4 lg:order-3 lg:col-span-2">
                        <p>
                            A person aged 60 years or above who wish to retire in Indonesia.
                        </p>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Included:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Sponsorship
                                </li>
                                <li>
                                    Visa &amp; Kitas taxes
                                </li>
                                <li>
                                    Multiple Entry permit tax
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Exclude:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Extension's fee
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Processing:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Visa process takes up to 7-14 working days (starting from the day the payment is received)
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <h1 class="font-semibold mb-1 text-lg">Requirements:</h1>
                            <ul class="ms-5 space-y-2 list-disc">
                                <li>
                                    Passport that is valid for at least 6 (six) months
                                </li>
                                <li>
                                    A recent color photograph (close up)
                                </li>
                                <li>
                                    Address in Indonesia
                                </li>
                                <li>
                                    Bank Statement from the Bank that mention applicant will get allowance per month ( 3 Months prior the Expiry date of Kitas )
                                </li>
                                <li>
                                    Renting a House/villa Letter + Identity card of owner of House / Villa
                                </li>
                                <li>
                                    Hiring a maid Letter + Identity card of Maid
                                </li>
                            </ul>
                        </div>
                        <div class="pb-2">
                            <p>
                                Send your documents by email to: <a class="underline text-sky-600" href="mailto:info.myvisaindonesia@gmail.com">info.myvisaindonesia@gmail.com</a>
                            </p>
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