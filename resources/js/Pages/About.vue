<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import TeamPhoto01 from '@/Assets/mvi-team-2.jpg';
import TeamPhoto02 from '@/Assets/mvi-team-3.jpg';
import Anggi from '@/Assets/anggi.jpg';
import Dito from '@/Assets/dito.jpg';
import Andrian from '@/Assets/andrian.jpg';
import Angel from '@/Assets/angel.jpg';
import Gandhi from '@/Assets/gandhi.jpg';
import Ayu from '@/Assets/ayu.jpg';
import Nashwa from '@/Assets/nashwa.jpg';

const teams = [
    {
        image: Anggi,
        name: 'Anggi',
        position: 'Chief Executive Officer'
    },
    {
        image: Ayu,
        name: 'Ayu',
        position: 'Operational Manager'
    },
    {
        image: Dito,
        name: 'Dito',
        position: 'Project & Data Analyst Manager'
    },
    {
        image: Angel,
        name: 'Angel',
        position: 'Sales & Marketing Executive'
    },
    {
        image: Andrian,
        name: 'Andrian',
        position: 'Admin'
    },
    {
        image: Gandhi,
        name: 'Gandhi',
        position: 'Accountant'
    },
    {
        image: Nashwa,
        name: 'Nashwa',
        position: 'Visa & Travel Assistant'
    },
]
</script>

<template>
    <AppHead title="About Us"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="pt-8 pb-9 lg:py-12 xl:py-20">
                <div class="mx-auto lg:w-full">
                    <h1 class="text-2xl font-bold mb-4 md:text-4xl md:font-bold">About Us</h1>
                    <p class="md:w-[550px]">My Visa Indonesia is a local company that provides you with a very easy way to travel, live, invest, and even work in Indonesia.</p>
                </div>
            </Container>
        </section>
        <section class="border-b border-b-gray-100">
            <Container class="pt-8 pb-9 space-y-8 lg:py-12 lg:space-y-12 xl:py-20 xl:space-y-20">
                <div class="space-y-6 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-x-6 lg:gap-x-9 lg:grid-cols-5 xl:gap-x-12">
                    <div class="sm:order-2 sm:mb-4 lg:col-span-2 lg:mb-0 lg:flex lg:flex-col lg:justify-end lg:pb-4">
                        <h1 class="text-2xl font-bold lg:text-3xl">Our Goal: Customer Satisfaction and Easy Communication</h1>
                    </div>
                    <div class="aspect-[4/3] bg-no-repeat bg-cover bg-center rounded-md sm:order-1 sm:row-span-2 sm:aspect-auto lg:col-span-3 lg:aspect-[4/3] xl:aspect-[16/9]" v-bind:style="{ 'background-image': 'url(' + TeamPhoto01 + ')' }"></div>
                    <div class="sm:order-3 lg:col-span-2">
                        <p>Indeed our CEO always makes sure that the customers get the best service from our representative. A great relationship with immigration and another department relevant is our key to be the best and trusted Visa agency. We have solid communication among our team which obliges us to be disciplines and punctual in meeting the needs of our clients.</p>
                    </div>
                </div>
                <div class="space-y-6 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-x-6 lg:gap-x-9 lg:grid-cols-5 xl:gap-x-12">
                    <div class="sm:order-1 sm:col-start-1 sm:mb-4 lg:col-span-2 lg:mb-0 lg:flex lg:flex-col lg:justify-end lg:pb-4">
                        <h1 class="text-2xl font-bold lg:text-3xl">Don't hesitate to contact us and tell your needs!</h1>
                    </div>
                    <div class="aspect-[4/3] bg-no-repeat bg-cover bg-center rounded-md sm:order-3 sm:col-start-2 sm:row-start-1 sm:row-span-2 sm:aspect-auto lg:col-span-3 lg:aspect-[4/3] lg:col-start-3 xl:aspect-[16/9]" v-bind:style="{ 'background-image': 'url(' + TeamPhoto02 + ')' }"></div>
                    <div class="sm:order-2 sm:col-start-1 lg:col-span-2">
                        <p>We can assure you that the services provided at our company will not be available at other companies, because our CEO always ensures that all the representatives work their best to achieve the company's goal and clients are satisfied with our services. It is mandatory to keep our clients updated with their visa application process in order to build your confidence in doing business with us.</p>
                    </div>
                </div>
            </Container>
        </section>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="pt-8 pb-9 lg:py-12 lg:max-w-screen-lg xl:py-20 xl:flex xl:items-start xl:max-w-screen-xl">
                <div class="sm:w-[410px] sm:text-center sm:mx-auto xl:w-auto xl:basis-2/5 xl:shrink-0 xl:mx-0 xl:text-start xl:pe-16">
                    <h1 class="text-2xl font-bold mb-4 lg:text-3xl">Our Team</h1>
                    <p class="mb-12">A dedicated group of experts collaborating to exceed your expectations and ensure customer satisfaction through effective communication and understanding your needs.</p>
                </div>
                <div class="grid grid-cols-2 gap-6 sm:grid-cols-3 xl:shrink-0 xl:basis-3/5">
                    <div v-for="team in teams">
                        <div class="aspect-square bg-no-repeat bg-cover bg-center rounded-full mb-6" v-bind:style="{ 'background-image': 'url(' + team.image + ')' }"></div>
                        <h1 class="text-lg font-semibold text-center mb-1">{{ team.name }}</h1>
                        <p class="text-center">{{ team.position }}</p>
                    </div>
                </div>
            </Container>
        </section>
    </GuestLayout>
</template>