<script setup>
import AppHead from '@/Components/AppHead.vue';
import Container from '@/Components/Container.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import TeamPhoto from '@/Assets/mvi-team.jpg';
import { Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Passport from '@/Assets/passport.jpg';
import { ArrowLongRightIcon, ChatBubbleBottomCenterTextIcon } from '@heroicons/vue/24/outline';
import Brand001 from '@/Assets/brand-logo/brand-001.webp';
import Brand002 from '@/Assets/brand-logo/brand-002.webp';
import Brand003 from '@/Assets/brand-logo/brand-003.webp';
import Brand004 from '@/Assets/brand-logo/brand-004.webp';
import Brand005 from '@/Assets/brand-logo/brand-005.webp';
import Brand006 from '@/Assets/brand-logo/brand-006.webp';
import Brand007 from '@/Assets/brand-logo/brand-007.webp';
import Brand008 from '@/Assets/brand-logo/brand-008.webp';
import Brand009 from '@/Assets/brand-logo/brand-009.webp';
import Brand010 from '@/Assets/brand-logo/brand-010.webp';
import Brand011 from '@/Assets/brand-logo/brand-011.webp';
import Brand012 from '@/Assets/brand-logo/brand-012.webp';
import Brand013 from '@/Assets/brand-logo/brand-013.webp';
import Brand014 from '@/Assets/brand-logo/brand-014.webp';
import Brand015 from '@/Assets/brand-logo/brand-015.webp';
import Brand016 from '@/Assets/brand-logo/brand-016.webp';
import Brand017 from '@/Assets/brand-logo/brand-017.webp';
import Brand018 from '@/Assets/brand-logo/brand-018.webp';
import Brand019 from '@/Assets/brand-logo/brand-019.webp';
import Brand020 from '@/Assets/brand-logo/brand-020.webp';
import Brand021 from '@/Assets/brand-logo/brand-021.webp';
import Brand022 from '@/Assets/brand-logo/brand-022.webp';
import Brand023 from '@/Assets/brand-logo/brand-023.webp';
import { Carousel, Pagination, Slide } from 'vue3-carousel';
import 'vue3-carousel/dist/carousel.css';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import VisaServicesImage from '@/Assets/visa_services.webp';
import KitasServicesImage from '@/Assets/kitas_services.webp';
import CompanyEstablishmentImage from '@/Assets/company_establishment.webp';
import ExtensionImage from '@/Assets/extension.webp';

const brandLogos = [
    Brand001, Brand002, Brand003, Brand005, Brand006, Brand007, Brand008, Brand009, Brand010, Brand011, Brand012, Brand013, Brand014, Brand015, Brand016, Brand017, Brand018, Brand019, Brand020, Brand021, Brand022, Brand023
];

const benefits = [
    {
        title: 'Reliable',
        description: 'PT. Evimeria Indonesia is a fully registered and legally recognized company under the Indonesian government, BKPM, the Ministry of Law & Human Rights, and Immigration.'
    },
    {
        title: 'On Time',
        description: 'As a team of dedicated professionals, we prioritize efficiency and reliability, ensuring that all our services are delivered on time, every time.'
    },
    {
        title: 'Affordable',
        description: 'We are committed to offering our clients the best value for our services. Our pricing is affordable, reasonable, and highly competitive.'
    },
    {
        title: 'Strategic Location',
        description: 'Our office is situated in a prestigious business center on the main road, conveniently located at Jln. Patih Jelantik No. 57, Legian, Bali.'
    }
]

const services = [
    {
        image: VisaServicesImage,
        name: 'Visa Services',
        description: 'Let our expert team take the hassle out of your visa process, providing clear guidance and a smooth, stress-free experience from start to finish.',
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
        description: 'Start your business with confidence through our comprehensive support in setting up and registering your company.',
        url: route('company-establishment.index')
    },
    {
        image: ExtensionImage,
        name: 'Extension',
        description: 'Seamlessly extend your stay with our trusted visa extension services, customized to suit your requirements.',
        url: route('extension.index')
    },
]

const testimonials = [
    {
        image: "",
        name: "Cleo Pangestu",
        testimonial: "I used My Visa Indonesia to process my wife's visa C317. I highly recommend the service. Anggi is very attentive no matter what time you message her in Whatsapp she will accommodate your request. Anggi also processed my wife's visa so quickly in less than 4 days it's already out. Thank you again for your service.",
        origin: "-",
        url: "https://maps.app.goo.gl/SnxJfs5rc7KLQcv77"
    },
    {
        image: "",
        name: "Maida S.",
        testimonial: "I had a fantastic experience with the Indonesian visa with this agency. The staff was incredibly helpful and kind throughout the entire process. They provided clear guidance, answered all my queries patiently, and ensured a smooth visa application. I appreciate their professionalism and highly recommend their services for a hassle-free experience.",
        origin: "-",
        url: "https://maps.app.goo.gl/SnxJfs5rc7KLQcv77"
    },
    {
        image: "",
        name: "Daniel Shorr",
        testimonial: "The 211A visa process was clear, transparent, fast and efficient. I greatly appreciated Anggi's responsiveness, patience, and kindness in answering questions regarding the ever-changing Indonesian policies for foreign travelers. Their price is competitive and they deliver a great service. Highly recommend! Tip: don't forget to print out your visa to have on hand when you go through immigration. Passing through immigration was smooth and entailed minimal questions.",
        origin: "-",
        url: "https://maps.app.goo.gl/SnxJfs5rc7KLQcv77"
    },
    {
        image: "",
        name: "Richard Lara",
        testimonial: "This was certainly my best experience using a visa facilitator. I was introduced to Anggi by my tour liaison in Bali, and I was very pleased with every step of the process. I applied for 22 visas on behalf of my group, and all visas were received in the time promised. I would recommend this company to anyone visiting Bali. Thanks again, Anggi. It was great doing business with you.",
        origin: "-",
        url: "https://maps.app.goo.gl/SnxJfs5rc7KLQcv77"
    },
    {
        image: "",
        name: "Janel O’leary",
        testimonial: "Lifesavers!!!! They were able to give me a super express one day turn around for visa renewal which I desperately needed for a work trip. Communication was great also, THANK YOU!!!!!!",
        origin: "-",
        url: "https://maps.app.goo.gl/SnxJfs5rc7KLQcv77"
    },
    {
        image: "",
        name: "Inda Todingan",
        testimonial: "Very good and excellent service. They served us very friendly and professional. The visa you applied for was completed properly. They delivered it to me happily and politely. They respond very quickly to chat or telephone. Highly recommended. Thank you Mrs. Ayu and the team for helping me to get a visa to China in a short time 🙏🏻🙏🏻🙏🏻",
        origin: "-",
        url: "https://maps.app.goo.gl/SnxJfs5rc7KLQcv77"
    },
    {
        image: "https://lh3.googleusercontent.com/a-/AD_cMMQQIER4ZBUPRvAzl2NUPMB3ldgiq3Rcw5cpQDJdQIlxB7LO=w36-h36-p-rp-mo-br100",
        name: 'Лілія Бутенко',
        testimonial: 'This is a great company! Everything is clear and understandable. Anggi is quick to respond, even considering the time difference ♥️also gave all the information I needed. My visa was ready even earlier than stated. I recommend my VISA INDONESIA to everyone. Thank you for your kindness, professionalism and speed! Дякую Вам за допомогу!',
        origin: 'Rusia',
        url: 'https://g.co/kgs/kg3xua'
    },
    {
        image: "https://lh3.googleusercontent.com/a-/AD_cMMRPnbcZWsYvSTAguU9n0qYHdWV19eV_hg6fdnrG9Dj7IA=w36-h36-p-rp-mo-ba3-br100",
        name: 'Javier Albeniz',
        testimonial: 'If you are looking for a visa service agent, these guys are the ones to go with. We were extending out VoA and had some bad experiences with other agents. My Visa Indonesia were very profesional, spoke great english and answered our WhatsApp messages very quickly. They have a very pleasant office in Kuta and will give you exact information of what the process is and what to expect in the immigration office.',
        origin: 'Spain',
        url: 'https://g.co/kgs/JA3rS1'
    },
    {
        image: "https://lh3.googleusercontent.com/a/AAcHTteKr3VnAMgv8msMVEK1FLuWb4RfzAezCV6yhb1eBLXF=w36-h36-p-rp-mo-br100",
        name: 'Zhuo Chen',
        testimonial: 'Great team. Fair prices. Saved me lots of time compared to doing it myself. Literally 10 minutes at their office to see what kind of help I needed, then 30 minutes at immigration office to do biometrics (I’m pretty sure they fast track you also). And then pick up your passport with visa. Quick and painless. Well worth it.',
        origin: 'Hong Kong',
        url: 'https://g.co/kgs/vZQt8R'
    },
    {
        image: "https://lh3.googleusercontent.com/a-/AD_cMMSOZhq9UQj4-EGvcRYb-qM1WuNnKiTve2QAfd70j8HSWl0=w36-h36-p-rp-mo-br100",
        name: 'Caroline Scott',
        testimonial: 'Sherly was fantastic. I was nervous about finding the right agency to assist me with my visa requirements. Sherly’s knowledge and communication with me was informative and always prompt, which made me feel confident I was working with the right agency. Thank you making the process smooth, easy and stress free.',
        origin: 'United States',
        url: 'https://g.co/kgs/hcdqGV'
    },
    {
        image: "https://lh3.googleusercontent.com/a/AAcHTtdVtvkEvNLrrrjHDUC1FfE5DaCIs2lPb3-wKr0gsTPOxA=w36-h36-p-rp-mo-br100",
        name: 'Sella Octavia',
        testimonial: 'Great service! At first I was reluctant as never had anyone that I know of using their service and only find out about them through instagram but it doesn\'t disappoint us at all. They are very helpful and attentive and price is quite competitive as well. Will definitely use their service again and recommend to my friends & family.',
        origin: 'Spain',
        url: 'https://g.co/kgs/qEAkuZ'
    },
]

const testimonialSettings = {
    itemsToShow: 1.15,
    snapAlign: 'center',
    wrapAround: true
}

const testimonialBreakpoints = {
    640: {

    },
    768: {
        itemsToShow: 1.5,
        snapAlign: 'center',
    },
    1024: {
        itemsToShow: 3,
        snapAlign: 'start',
    },
}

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

// let recentlySuccessful = true;

const submit = () => {
    form.post(route('inbox.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppHead title="Home"/>

    <a href="https://wa.me/6281236654606" target="_blank" class="fixed z-50 !shadow-sm bg-[#57D365] bottom-6 right-6 text-white flex items-center gap-2 px-3.5 py-2 rounded-xl hover:brightness-110">
        <span class="whitespace-nowrap font-medium">Get in touch</span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" class="block w-7 h-7"><rect width="256" height="256" fill="none"/><path d="M72,104a32,32,0,0,1,32-32l16,32-12.32,18.47a48.19,48.19,0,0,0,25.85,25.85L152,136l32,16a32,32,0,0,1-32,32A80,80,0,0,1,72,104Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="12"/><path d="M79.93,211.11a96,96,0,1,0-35-35h0L32.42,213.46a8,8,0,0,0,10.12,10.12l37.39-12.47Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="12"/></svg>
    </a>

    <GuestLayout>
        <section class="border-b border-b-gray-100">
            <Container class="py-9 lg:py-16 xl:py-20">
                <div class="space-y-6 sm:grid sm:grid-cols-2 sm:space-y-0 sm:gap-x-6 lg:gap-x-14 xl:gap-x-28 xl:grid-cols-5">
                    <div class="sm:order-1 sm:col-start-1 sm:pb-4 lg:pb-6 xl:col-span-2 xl:flex xl:flex-col xl:justify-end">
                        <h1 class="text-2xl font-bold md:text-3xl lg:text-5xl">The Only Visa Agency You Will Ever Need!</h1>
                    </div>
                    <div class="aspect-[4/3] bg-no-repeat bg-cover bg-center rounded-md sm:order-4 sm:col-start-2 sm:row-start-1 sm:row-span-2 sm:aspect-auto xl:col-span-3 xl:col-start-3 xl:aspect-[16/11]" v-bind:style="{ 'background-image': 'url(' + TeamPhoto + ')' }"></div>
                    <div class="sm:order-2 sm:col-start-1 xl:col-span-2 xl:flex xl:flex-col xl:justify-start">
                        <p class="mb-6 lg:mb-8">At My Visa Indonesia, customer satisfaction is our top priority. Our CEO ensures that every client receives top-notch service from our dedicated team. With strong connections to immigration authorities and other relevant departments, we have built a reputation as a trusted and reliable visa agency.</p>
                        <p class="mb-6 lg:mb-8">Our professional team works with discipline and efficiency, maintaining seamless communication to deliver timely and hassle-free solutions. We take pride in our expertise, ensuring every client experiences a smooth and stress-free process from start to finish.</p>
                        <Link :href="route('about.index')">
                            <PrimaryButton>Get to Know</PrimaryButton>
                        </Link>
                    </div>
                </div>
            </Container>
        </section>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 lg:pt-12 lg:pb-16 xl:py-20">
                <h1 class="text-2xl font-bold mb-8 md:font-semibold lg:font-semibold lg:text-center lg:text-3xl lg:mb-12 xl:text-4xl">We are Trusted Visa Agency</h1>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="bg-white rounded-md border border-gray-100 py-4 flex flex-col items-center lg:py-6 xl:py-8">
                        <h1 class="text-sky-500 text-2xl font-semibold mb-1 lg:text-4xl lg:font-bold">1.000+</h1>
                        <span>Clients</span>
                    </div>
                    <div class="bg-white rounded-md border border-gray-100 py-4 flex flex-col items-center lg:py-6 xl:py-8">
                        <h1 class="text-sky-500 text-2xl font-semibold mb-1 lg:text-4xl lg:font-bold">50+</h1>
                        <span>Collaborations</span>
                    </div>
                    <div class="bg-white rounded-md border border-gray-100 py-4 flex flex-col items-center lg:py-6 xl:py-8">
                        <h1 class="text-sky-500 text-2xl font-semibold mb-1 lg:text-4xl lg:font-bold">50+</h1>
                        <span>Products</span>
                    </div>
                    <div class="bg-white rounded-md border border-gray-100 py-4 flex flex-col items-center lg:py-6 xl:py-8">
                        <h1 class="text-sky-500 text-2xl font-semibold mb-1 lg:text-4xl lg:font-bold">2.000+</h1>
                        <span>Inquiries</span>
                    </div>
                </div>
            </Container>
        </section>
        <section class="border-b border-b-gray-100">
            <Container class="py-9 lg:pt-12 lg:pb-16 xl:py-20">
                <h1 class="text-2xl font-bold mb-8 md:font-semibold lg:font-semibold lg:text-center lg:text-3xl lg:mb-12 xl:text-4xl">Why My Visa Indonesia?</h1>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div v-for="benefit in benefits" class="border border-gray-200 rounded-md p-6">
                        <h1 class="text-xl font-semibold mb-4">{{ benefit.title }}</h1>
                        <p>{{ benefit.description }}</p>
                    </div>
                </div>
            </Container>
        </section>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 !px-0 lg:pt-12 lg:pb-16 xl:py-20">
                <h1 class="text-2xl font-bold mb-8 mx-6 md:font-semibold lg:font-semibold lg:text-center lg:text-3xl lg:mb-12 xl:text-4xl">Our Services</h1>
                <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 px-6 scrollbar-hide lg:px-12 lg:grid lg:grid-cols-4 2xl:px-0">
                    <Link :href="service.url" v-for="service in services" class="block rounded-md border border-gray-200 shrink-0 basis-10/12 snap-always snap-center sm:basis-7/12 md:basis-5/12">
                        <div class="bg-cover bg-center bg-no-repeat aspect-[4/3] lg:aspect-[16/10] xl:aspect-[4/3]" v-bind:style="{ 'background-image': 'url(' + service.image + ')' }"></div>
                        <div class="bg-white px-4 pt-4 pb-5 space-y-2">
                            <h1 class="text-lg font-semibold line-clamp-1">{{ service.name }}</h1>
                            <p class="line-clamp-2">{{ service.description }}</p>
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
        <section class="border-b border-b-gray-100">
            <Container class="py-9 lg:pt-12 lg:pb-16 xl:py-20">
                <h1 class="text-2xl font-bold mb-8 md:font-semibold lg:font-semibold lg:text-center lg:text-3xl lg:mb-12 xl:text-4xl">Trusted by</h1>
                <div class="grid grid-cols-3 gap-10 sm:grid-cols-4 md:grid-cols-6">
                    <div v-for="(logo, index) in brandLogos" :key="index" class="flex items-center">
                        <img :src="logo" class="block opacity-90" />
                    </div>
                </div>
            </Container>
        </section>
        <section class="bg-gray-50 border-b border-b-gray-100">
            <Container class="py-9 !px-0 lg:!px-12 lg:pt-12 lg:pb-16 xl:py-20">
                <h1 class="text-2xl font-bold mb-8 md:font-semibold lg:font-semibold lg:text-center lg:text-3xl lg:mb-12 xl:text-4xl mx-6">Hear From Our Satisfied Clients</h1>
                <Carousel v-bind="testimonialSettings" :breakpoints="testimonialBreakpoints" id="testimonial-pagination">
                    <template #slides>
                        <Slide v-for="(testimonial, i) in testimonials" :key="i">
                            <div class="bg-white border border-200 rounded-md mx-1.5">
                                <div class="p-8 text-start">
                                    <p class="mb-4 line-clamp-6 sm:line-clamp-3 lg:line-clamp-4">"{{ testimonial.testimonial }}</p>
                                    <a :href="testimonial.url" target="_blank" class="text-sky-600 text-sm">Read more</a>
                                </div>
                                <div class="border-t border-gray-200 flex items-center py-6 px-8">
                                    <div v-if="testimonial.image" class="bg-cover bg-center bg-no-repeat w-14 h-14 shrink-0 rounded-full" v-bind:style="{ 'background-image': 'url(' + testimonial.image + ')' }"></div>
                                    <div v-else class="bg-cover bg-center bg-no-repeat w-14 h-14 shrink-0 rounded-full bg-zinc-200"></div>
                                    <div class="shrink-0 text-start ms-4">
                                        <h1 class="font-semibold">{{ testimonial.name }}</h1>
                                        <p>{{ testimonial.origin }}</p>
                                    </div>
                                    <ChatBubbleBottomCenterTextIcon class="stroke-1 w-7 h-7 shrink-0 stroke-gray-400 block ms-auto"/>
                                </div>
                            </div>
                        </Slide>
                    </template>
                    <template #addons>
                        <Pagination class="!mt-8 !space-x-3"/>
                    </template>
                </Carousel>
            </Container>
        </section>
        <section class="bg-gray-200/50">
            <Container class="pt-9 pb-12 lg:pt-12 lg:pb-16 xl:py-20">
                <div class="md:mx-auto md:w-[600px] xl:max-w-[660px]">
                    <h1 class="text-2xl font-bold mb-4 md:text-center md:font-semibold lg:font-semibold lg:text-3xl lg:mb-4 xl:text-4xl">Do you prefer online consultation?</h1>
                    <p class="mb-12 md:text-center">Or need more advice regarding the stay permit in Indonesia?</p>
                    <div class="bg-white border border-gray-200 rounded-md p-8">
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