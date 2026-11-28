<script setup>
import { ref } from 'vue'
import { Dialog, DialogPanel, Popover, PopoverButton, PopoverGroup, PopoverPanel} from '@headlessui/vue'
import { Bars3Icon, ChevronDownIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import Logo from '@/Assets/logo.png';
import { Link } from '@inertiajs/vue3';
import InstagramLogo from './InstagramLogo.vue';

const navigation = [
    { id: 1, name: 'Home', href: route('home.index') },
    { id: 2, name: 'About Us', href: route('about.index') },
    { id: 3, name: 'Our Services', href: route('services.index') },
    { id: 4, name: 'Contact Us', href: route('contact.index') },
]

const products = [
    { name: 'VISA Services', description: 'Get your visa hassle-free with our efficient and reliable visa service.', href: route('visa-services.index') },
    { name: 'KITAS Services', description: 'Get your visa hassle-free with our efficient and reliable visa service.', href: route('kitas-services.index') },
    { name: 'Company Establishment', description: 'Get your visa hassle-free with our efficient and reliable visa service.', href: route('company-establishment.index') },
    { name: 'Extension', description: 'Get your visa hassle-free with our efficient and reliable visa service.', href: route('extension.index') },
]

const mobileMenuOpen = ref(false)
</script>

<template>
    <header class="sticky inset-x-0 top-0 bg-white border-b z-20">
        <nav class="max-w-screen-xl mx-auto flex items-center justify-between p-4 lg:px-12 2xl:px-0" aria-label="Global">
            <div class="flex lg:flex-1">
                <Link :href="route('home.index')">
                    <img :src="Logo" class="block h-9 w-auto lg:h-12"/>
                    <!-- <Logo class="block h-9 w-auto lg:h-12"/> -->
                </Link>
            </div>
            <div class="flex lg:hidden">
                <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700" @click="mobileMenuOpen = true">
                    <span class="sr-only">Open main menu</span>
                    <Bars3Icon class="h-6 w-6" aria-hidden="true" />
                </button>
            </div>
            <div class="hidden lg:flex lg:gap-x-12">
                <div v-for="(item, index) in navigation" :key="item.id">
                    <PopoverGroup class="hidden lg:flex lg:gap-x-12" v-if="index == 2">
                        <Popover class="relative">
                            <PopoverButton class="flex items-center gap-x-1 text-sm font-semibold leading-6 text-gray-900 lg:text-base">
                                Our Services
                                <ChevronDownIcon class="h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                            </PopoverButton>
    
                            <transition enter-active-class="transition ease-out duration-200" enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-150" leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 translate-y-1">
                                <PopoverPanel class="absolute right-0 top-full z-10 mt-3 w-screen max-w-sm overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-gray-900/5">
                                    <div class="p-4">
                                        <div v-for="item in products" :key="item.name" class="group relative flex items-center gap-x-6 rounded-lg p-4 text-sm leading-6 hover:bg-gray-50">
                                            <div class="flex-auto">
                                                <a :href="item.href" class="block font-semibold text-gray-900">
                                                    {{ item.name }}
                                                    <span class="absolute inset-0" />
                                                </a>
                                                <p class="mt-1 text-gray-600">{{ item.description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </PopoverPanel>
                            </transition>
                        </Popover>
                    </PopoverGroup>
                    <a v-else :href="item.href" class="text-sm font-semibold leading-6 text-gray-900 lg:text-base">{{ item.name }}</a>
                </div>
                <!-- <a v-for="item in navigation" :key="item.name" :href="item.href" class="text-sm font-semibold leading-6 text-gray-900 lg:text-base">{{ item.name }}</a> -->
            </div>
        </nav>
        <Dialog as="div" class="lg:hidden" @close="mobileMenuOpen = false" :open="mobileMenuOpen">
            <div class="fixed inset-0 z-50" />
            <DialogPanel class="flex flex-col justify-between fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
                <div class="flex items-center justify-end p-4">
                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700" @click="mobileMenuOpen = false">
                        <span class="sr-only">Close menu</span>
                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                    </button>
                </div>
                <div class="flow-root">
                    <div class="space-y-6">
                        <a v-for="item in navigation" :key="item.name" :href="item.href" class="block px-4 text-center text-2xl">{{ item.name }}</a>
                    </div>
                </div>
                <div class="flex justify-center space-x-8 py-8">
                    <a href="https://instagram.com/balimountainguide" target="_blank" class="flex items-center space-x-2 text-sm text-gray-400">
                        <InstagramLogo class="block h-4 w-4 !fill-slate-400"/>
                        <p>@myvisaindonesia</p>
                    </a>
                </div>
            </DialogPanel>
        </Dialog>
    </header>
</template>