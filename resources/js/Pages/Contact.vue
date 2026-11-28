<script setup>
import AppHead from '@/Components/AppHead.vue';
import Checkbox from '@/Components/Checkbox.vue';
import Container from '@/Components/Container.vue';
import FacebookLogo from '@/Components/FacebookLogo.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InstagramLogo from '@/Components/InstagramLogo.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { EnvelopeIcon, GlobeAsiaAustraliaIcon, MapPinIcon, PhoneIcon } from '@heroicons/vue/24/outline';
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    firstName: '',
    lastName: '',
    email: '',
    mobileNumber: '',
    service: 'Visa Services',
    details: '',
    contact: 'Yes',
    time: ''
});

const submit = () => {
    form.post(route('inbox.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppHead title="Contact Us"/>
    <GuestLayout>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="pt-8 pb-9 lg:py-12 xl:py-20">
                <div class="mx-auto md:w-96 md:text-center lg:text-start lg:w-full">
                    <h1 class="text-2xl font-bold mb-4 md:text-4xl md:font-bold">Contact Us</h1>
                    <p class="lg:w-[350px]">Let us know what you need and we will get back to you in no time.</p>
                </div>
            </Container>
        </section>
        <section>
            <Container class="pt-8 pb-12 space-y-12 lg:py-12 lg:flex lg:items-start lg:space-y-0 lg:space-x-16 lg:justify-start xl:py-20">
                <div class="space-y-6 md:mx-auto md:w-96 lg:shrink-0 lg:basis-80 lg:mx-0">
                    <div class="space-y-1.5 md:flex md:flex-col md:items-center lg:items-start">
                        <div class="flex items-center space-x-2">
                            <PhoneIcon class="h-5 w-5 stroke-gray-400 lg:w-7 lg:h-7"></PhoneIcon>
                            <h1 class="text-lg font-semibold lg:text-xl">Call Us</h1>
                        </div>
                        <p class="pb-2">Speak with us directly, call now.</p>
                        <a href="tel:+6281236654606" class="text-sky-400 hover:underline" target="_blank">
                            <span class="block text-zinc-700 text-sm">MyVisaIndonesia</span>
                            <span class="block">+62 812 3665 4606</span>
                        </a>
                        <a href="tel:+6287858416602" class="text-sky-400 hover:underline" target="_blank">
                            <span class="block text-zinc-700 text-sm">MyBaliGuide</span>
                            <span class="block">+62 878-5841-6602</span>
                        </a>
                    </div>
                    <div class="space-y-1.5 md:flex md:flex-col md:items-center lg:items-start">
                        <div class="flex items-center space-x-2">
                            <EnvelopeIcon class="h-5 w-5 stroke-gray-400 lg:w-7 lg:h-7"></EnvelopeIcon>
                            <h1 class="text-lg font-semibold lg:text-xl">Email</h1>
                        </div>
                        <p>Drop us a line, email us anytime.</p>
                        <a href="mailto:ask@myvisaindonesia.com" class="text-sky-400">ask@myvisaindonesia.com</a>
                    </div>
                    <div class="space-y-1.5 md:flex md:flex-col md:items-center lg:items-start">
                        <div class="flex items-center space-x-2">
                            <MapPinIcon class="h-6 w-6 stroke-gray-400 lg:h-8 lg:w-8"></MapPinIcon>
                            <h1 class="text-lg font-semibold lg:text-xl">Our Office</h1>
                        </div>
                        <p class="md:text-center lg:text-start">Jl. Patih Jelantik No.57, Legian, Kec. Kuta, Kabupaten Badung, Bali 80361</p>
                    </div>
                    <div class="space-y-1.5 md:flex md:flex-col md:items-center lg:items-start">
                        <div class="flex items-center space-x-2">
                            <GlobeAsiaAustraliaIcon class="h-6 w-6 stroke-gray-400 lg:h-8 lg:w-8"></GlobeAsiaAustraliaIcon>
                            <h1 class="text-lg font-semibold lg:text-xl">Follow Us</h1>
                        </div>
                        <div class="flex items-center space-x-2 ms-1">
                            <InstagramLogo class="h-4 w-4 fill-blue-400"></InstagramLogo>
                            <a href="https://instagram.com/myvisaindonesia">@myvisaindonesia</a>
                        </div>
                        <div class="flex items-center space-x-2 ms-1">
                            <FacebookLogo class="h-4 w-4 fill-blue-400"></FacebookLogo>
                            <a href="https://www.facebook.com/myvisaindonesia">Visa Indonesia</a>
                        </div>
                    </div>
                </div>
                <div class="md:mx-auto md:w-[550px] lg:w-auto lg:basis-full xl:max-w-[660px]">
                    <h1 class="text-2xl font-bold mb-4 md:text-center lg:text-start">Do you prefer online consultation?</h1>
                    <p class="mb-12 md:text-center lg:text-start">Or need more advice regarding the stay permit in Indonesia?</p>
                    <div class="border border-gray-200 rounded-md p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <InputLabel for="firstName" value="First Name *" />
        
                                <TextInput
                                    id="firstName"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.firstName"
                                    required
                                />
        
                                <InputError class="mt-2" :message="form.errors.firstName" />
                            </div>
                            <div>
                                <InputLabel for="lastName" value="Last Name *" />
        
                                <TextInput
                                    id="lastName"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.lastName"
                                    required
                                />
        
                                <InputError class="mt-2" :message="form.errors.lastName" />
                            </div>
                            <div>
                                <InputLabel for="email" value="Email *" />
        
                                <TextInput
                                    id="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    v-model="form.email"
                                    required
                                />
        
                                <InputError class="mt-2" :message="form.errors.email" />
                            </div>
                            <div>
                                <InputLabel for="mobileNumber" value="Mobile Number *" />
        
                                <TextInput
                                    id="mobileNumber"
                                    type="number"
                                    class="mt-1 block w-full"
                                    v-model="form.mobileNumber"
                                    required
                                />
        
                                <InputError class="mt-2" :message="form.errors.mobileNumber" />
                            </div>
                            <div>
                                <InputLabel for="service" value="Type of Service *" />
    
                                <select
                                    class="w-full border-gray-200 focus:border-sky-400 focus:ring-0 rounded-md"
                                    v-model="form.service"
                                    name="service" 
                                    id="service"
                                    required
                                >
                                    <option :value="'Visa Services'">Visa Services</option>
                                    <option :value="'KITAS Services'">KITAS Services</option>
                                    <option :value="'Company Establishment'">Company Establishment</option>
                                    <option :value="'Extension'">Extension</option>
                                </select>
        
                                <InputError class="mt-2" :message="form.errors.service" />
                            </div>
                            <div>
                                <InputLabel for="contact" value="May we contact you? *" />
    
                                <select
                                    class="w-full border-gray-200 focus:border-sky-400 focus:ring-0 rounded-md"
                                    v-model="form.contact"
                                    name="contact" 
                                    id="contact"
                                    required
                                >
                                    <option :value="'Yes'">Yes</option>
                                    <option :value="'No'">No</option>
                                </select>
        
                                <InputError class="mt-2" :message="form.errors.contact" />
                            </div>
                            <div>
                                <InputLabel for="time" value="Best Time to Call *" />
        
                                <TextInput
                                    id="time"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.time"
                                    required
                                />
        
                                <InputError class="mt-2" :message="form.errors.time" />
                            </div>
                            <div>
                                <InputLabel for="details" value="Details *" />
    
                                <textarea v-model="form.details" class="w-full h-56 border-gray-200 focus:border-sky-400 focus:ring-0 rounded-md resize-none"></textarea>
        
                                <InputError class="mt-2" :message="form.errors.details" />
                            </div>
                            <div>
                                <div>
                                    <PrimaryButton :disabled="form.processing">Submit</PrimaryButton>
                                </div>
                                <Transition enter-from-class="opacity-0" leave-to-class="opacity-0" class="transition ease-in-out mt-4">
                                    <p v-if="form.wasSuccessful" class="text-sm !text-green-600 bg-green-200 py-2 px-4 rounded-md">Your message has been successfully sent. We kindly request that you check your email regularly for our prompt response. Thank you for your interest in our services.</p>
                                </Transition>
                            </div>
                        </form>
                    </div>
                </div>
            </Container>
        </section>
    </GuestLayout>
</template>