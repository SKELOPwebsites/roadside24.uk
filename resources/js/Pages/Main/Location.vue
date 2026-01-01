<template>
    <Head>
        <title>Mobile Tyre Fitting in {{ location }} | 24/7 Callout | Roadside24</title>
        <meta name="description" :content="`24/7 mobile tyre fitting in ${location}. Fast roadside, home or workplace callouts for car and van tyres, puncture repairs, runflats and winter tyres.`">
        <link rel="canonical" :href="'https://roadside24.uk/locations/' + slug">
    </Head>
    <MainCarousel :location="location" />

    <Container>
        <OurServices />
        <AreasWeCover/>
        <PopularTyreBrands />
        <CustomerRating class="px-3 pt-12"/>
    </Container>

    <Container>
        <Content>
            <div class="xl:px-11 sm:px-8 px-4">
                <!-- Hero -->
                <div>
                    <h1 class="font-montserrat font-bold md:text-3xl sm:text-2xl text-xl mb-3 uppercase leading-tight">
                        24/7 <span class="text-wheelfit-300">Mobile Tyre Fitting in {{ location }}</span>
                    </h1>

                    <p class="text-base leading-relaxed">
                        Need a tyre fitted quickly in <b>{{ location }}</b>? Roadside24 provides <b>24/7 mobile tyre fitting</b> with fast callouts to your home, workplace,
                        or many safe roadside locations. Whether it’s an emergency puncture or a planned tyre change, we bring the service to you so you can get back on the road
                        without the hassle of visiting a garage.
                    </p>

                    <p class="text-base leading-relaxed mt-4">
                        We supply and fit tyres for <b>cars and vans</b>, including many common sizes plus <b>runflats</b>, <b>winter tyres</b>, and premium branded options
                        subject to availability. We also offer <b>mobile puncture repairs</b> where the tyre is safe and suitable to repair.
                    </p>

                    <!-- CTA -->
                    <div class="mt-6 rounded-2xl border border-gray-200 bg-gray-50 p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="font-semibold text-lg">Need a mobile tyre fitter in {{ location }} now?</p>
                                <p class="text-sm text-gray-700">
                                    Call us 24/7. In many areas, a <b>60-minute response</b> is an ideal target and often achievable, depending on location, traffic, and tyre availability.
                                </p>
                            </div>

                            <a
                                href="tel:07386315315"
                                class="inline-flex text-nowrap items-center justify-center rounded-xl px-5 py-3 font-semibold bg-wheelfit-300 text-white hover:opacity-90 transition"
                            >
                                Call 07386 315315
                            </a>
                        </div>

                        <p class="text-xs text-gray-600 mt-3">
                            If it’s safe to do so, have your tyre size ready (example: 205/55 R16). If you can’t check safely, call anyway and we will guide you.
                        </p>
                    </div>

                    <!-- Highlights -->
                    <div class="mt-6 grid sm:grid-cols-3 gap-3">
                        <div class="rounded-2xl border border-gray-200 p-4">
                            <p class="font-semibold">Home, Work, Roadside</p>
                            <p class="text-sm text-gray-700 mt-1">We come to you anywhere in and around {{ location }} where it’s safe to work.</p>
                        </div>
                        <div class="rounded-2xl border border-gray-200 p-4">
                            <p class="font-semibold">Cars & Vans</p>
                            <p class="text-sm text-gray-700 mt-1">Car tyres and commercial van tyres supported. No HGV coverage.</p>
                        </div>
                        <div class="rounded-2xl border border-gray-200 p-4">
                            <p class="font-semibold">Repair or Replace</p>
                            <p class="text-sm text-gray-700 mt-1">Puncture repairs where suitable, or a replacement tyre fitted on-site.</p>
                        </div>
                    </div>
                </div>

                <!-- Main content -->
                <div class="md:grid grid-cols-12 gap-y-10 lg:gap-x-6 md:gap-x-8 md:space-y-0 space-y-12 md:mt-10 mt-8">
                    <!-- Services -->
                    <div class="col-span-12 lg:p-4 space-y-4">
                        <h2 class="lg:text-3xl text-2xl font-semibold">Mobile Tyre Services in {{ location }}</h2>
                        <p class="leading-relaxed">
                            Roadside24 is built around quick, reliable mobile support. If your tyre fails suddenly or you notice a slow puncture, we can often help without you needing
                            to drive anywhere. Our mobile service is ideal for urgent breakdowns and everyday convenience.
                        </p>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-3">
                            <div class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">Emergency Callouts</p>
                                <p class="text-sm text-gray-700 mt-1">Flat tyres, blowouts, and urgent replacements in {{ location }}.</p>
                            </div>
                            <div class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">Mobile Tyre Fitting</p>
                                <p class="text-sm text-gray-700 mt-1">New tyres fitted at home or work, at a time that suits you.</p>
                            </div>
                            <div class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">Mobile Tyre Repair</p>
                                <p class="text-sm text-gray-700 mt-1">Puncture repairs where safe and suitable.</p>
                            </div>
                            <div class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">Van Tyre Support</p>
                                <p class="text-sm text-gray-700 mt-1">Commercial tyres for vans and work vehicles (no HGV tyres).</p>
                            </div>
                        </div>

                        <ul class="list-disc pl-5 mt-4 space-y-1">
                            <li>24/7 mobile tyre fitting in {{ location }}</li>
                            <li>Emergency mobile tyre replacement</li>
                            <li>Mobile puncture repair (where safe and suitable)</li>
                            <li>Car and van tyres supplied and fitted</li>
                            <li>Runflat tyre support (subject to availability)</li>
                            <li>Winter tyres and seasonal tyre swaps (availability varies)</li>
                            <li>Premium branded and budget tyre options</li>
                        </ul>

                        <div class="rounded-2xl bg-gray-50 border border-gray-200 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <p class="text-sm text-gray-800">
                                Tell us your location in {{ location }} and your tyre size, and we will confirm availability.
                            </p>
                            <a class="text-blue-600 underline font-semibold" href="tel:07386315315">Call 07386 315315</a>
                        </div>
                    </div>

                    <!-- Where we can attend -->
                    <div class="col-span-12 lg:p-4 space-y-4">
                        <h2 class="lg:text-3xl text-2xl font-semibold">Where We Can Fit or Repair Tyres in {{ location }}</h2>
                        <p class="leading-relaxed">
                            Mobile tyre fitting is designed to be convenient. In most cases, we can attend you wherever your vehicle is parked in {{ location }}, as long as the location
                            is safe and accessible.
                        </p>

                        <div class="grid lg:grid-cols-2 gap-4">
                            <div class="rounded-2xl border border-gray-200 p-5 space-y-2">
                                <p class="font-semibold">Typical callout locations</p>
                                <ul class="list-disc pl-5 text-sm text-gray-700 mt-2 space-y-1">
                                    <li>Home driveways and residential streets</li>
                                    <li>Workplace car parks and business parks</li>
                                    <li>Public car parks and retail parks</li>
                                    <li>Hotels and venues</li>
                                    <li>Service stations and lay-bys</li>
                                    <li>Many safe roadside locations</li>
                                </ul>
                            </div>

                            <div class="rounded-2xl bg-gray-50 border border-gray-200 p-5 space-y-2">
                                <p class="font-semibold">If you’re on a fast road</p>
                                <p class="text-sm text-gray-700 leading-relaxed mt-2">
                                    If you’re on a motorway or a busy A-road, prioritise safety first. If possible, get to a safer place such as a service station or a safe exit.
                                    Call us when it’s safe to do so and tell us your nearest landmark or postcode area.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- How it works -->
                    <div class="col-span-12 lg:p-4 space-y-4">
                        <h2 class="lg:text-3xl text-2xl font-semibold">How Roadside24 Works in {{ location }}</h2>
                        <p class="leading-relaxed">
                            We keep the process simple so you can get help quickly.
                        </p>

                        <ol class="space-y-3">
                            <li class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">1) Call us and share your location</p>
                                <p class="text-sm text-gray-700 mt-1">
                                    A postcode is ideal. Tell us where you are in {{ location }} and what has happened.
                                </p>
                            </li>

                            <li class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">2) Confirm your tyre details</p>
                                <p class="text-sm text-gray-700 mt-1">
                                    If safe to do so, check the tyre size on the sidewall. Tell us if you need runflats, winter tyres, or a preferred tyre brand.
                                </p>
                            </li>

                            <li class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">3) We attend and assess the tyre</p>
                                <p class="text-sm text-gray-700 mt-1">
                                    We’ll check whether a puncture repair is suitable or whether a replacement is required.
                                </p>
                            </li>

                            <li class="rounded-2xl border border-gray-200 p-4">
                                <p class="font-semibold">4) Tyre repaired or replaced</p>
                                <p class="text-sm text-gray-700 mt-1">
                                    If repair is safe, we carry it out. If not, we fit a suitable replacement tyre so you can continue your journey.
                                </p>
                            </li>
                        </ol>
                    </div>

                    <!-- Tyres we supply -->
                    <div class="col-span-12 lg:p-4 space-y-4">
                        <h2 class="lg:text-3xl text-2xl font-semibold">Tyres We Supply and Fit in {{ location }}</h2>
                        <p class="leading-relaxed">
                            Roadside24 supplies and fits tyres to match your vehicle and driving needs. Availability can vary by area and time of day, especially for specialist tyres,
                            but we aim to provide the most suitable option we can for customers in {{ location }}.
                        </p>

                        <div class="grid lg:grid-cols-2 gap-4">
                            <div class="rounded-2xl border border-gray-200 p-5">
                                <p class="font-semibold">Car tyres</p>
                                <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                    Tyres for everyday driving, commuting, and long-distance journeys. We can supply reliable budget tyres and premium branded options.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-gray-200 p-5">
                                <p class="font-semibold">Van tyres (commercial)</p>
                                <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                    Commercial-rated tyres for vans and light work vehicles. Ideal for trades, couriers, and businesses operating in and around {{ location }}.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-gray-200 p-5">
                                <p class="font-semibold">Runflat tyres</p>
                                <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                    Supported subject to size and availability. Let us know on the call if your vehicle requires runflats.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-gray-200 p-5">
                                <p class="font-semibold">Winter tyres</p>
                                <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                    Seasonal tyre support where available. If you’re planning ahead for colder months, we can advise on options.
                                </p>
                            </div>
                        </div>

                        <p class="text-sm text-gray-700">
                            <b>Note:</b> Roadside24 focuses on cars and vans. We do not cover HGV tyres.
                        </p>
                    </div>

                    <!-- Repair vs replace -->
                    <div class="col-span-12 lg:p-4 space-y-4">
                        <h2 class="lg:text-3xl text-2xl font-semibold">Puncture Repair or Replacement in {{ location }}?</h2>
                        <p class="leading-relaxed">
                            Many punctures can be repaired, but not all. If your tyre is losing pressure in {{ location }}, we will assess the tyre and recommend the safest option.
                            If a repair is suitable, we can often repair it on-site. If it isn’t, we can fit a replacement tyre subject to availability.
                        </p>

                        <div class="grid lg:grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-gray-50 border border-gray-200 p-5">
                                <p class="font-semibold">A repair may be suitable when</p>
                                <ul class="list-disc pl-5 text-sm text-gray-700 mt-2 space-y-1">
                                    <li>The puncture is in the main tread area</li>
                                    <li>The damage is small and clean</li>
                                    <li>The tyre has adequate tread depth and no structural damage</li>
                                    <li>The tyre hasn’t been driven on while completely flat for long</li>
                                </ul>
                            </div>

                            <div class="rounded-2xl border border-gray-200 p-5">
                                <p class="font-semibold">Replacement is usually needed when</p>
                                <ul class="list-disc pl-5 text-sm text-gray-700 mt-2 space-y-1">
                                    <li>The puncture is in the sidewall or shoulder</li>
                                    <li>There is a bulge, tear, or structural damage</li>
                                    <li>The tyre is heavily worn or unevenly worn</li>
                                    <li>There is internal damage from low pressure driving</li>
                                </ul>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-gray-50 border border-gray-200 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <p class="text-sm text-gray-800">
                                Want a quick answer? Call us and we’ll advise based on your tyre and location in {{ location }}.
                            </p>
                            <a class="text-blue-600 underline font-semibold" href="tel:07386315315">Call 07386 315315</a>
                        </div>
                    </div>

                    <!-- Why choose -->
                    <div class="col-span-12 lg:p-4">
                        <div class="grid lg:grid-cols-2 gap-6">
                            <div class="space-y-4 rounded-2xl border border-gray-200 p-5">
                                <h2 class="lg:text-3xl text-2xl font-semibold">Why Choose Roadside24 in {{ location }}?</h2>
                                <p class="text-sm text-gray-700 leading-relaxed">
                                    When you need tyres fitted quickly, you want a service that is clear, professional, and dependable. Roadside24 focuses on fast attendance, honest advice,
                                    and fitting tyres that match your vehicle’s needs.
                                </p>
                                <ul class="list-disc pl-5 text-sm text-gray-700 space-y-1">
                                    <li>24/7 mobile tyre fitting and puncture repair</li>
                                    <li>Home, work, and many roadside locations supported</li>
                                    <li>Cars and vans covered (no HGV tyres)</li>
                                    <li>Runflats and winter tyres supported subject to availability</li>
                                    <li>Fast callouts in many areas, depending on location and demand</li>
                                </ul>
                            </div>

                            <div class="space-y-4 rounded-2xl border border-gray-200 p-5">
                                <h2 class="lg:text-3xl text-2xl font-semibold">Frequently Asked Questions</h2>

                                <div class="space-y-3">
                                    <div>
                                        <p class="font-semibold">How quickly can you reach {{ location }}?</p>
                                        <p class="text-sm text-gray-700 mt-1 leading-relaxed">
                                            In many areas, a 60-minute response is an ideal target and often achievable, but it depends on traffic, time of day, and tyre availability.
                                        </p>
                                    </div>

                                    <div>
                                        <p class="font-semibold">Can you fit tyres at my workplace in {{ location }}?</p>
                                        <p class="text-sm text-gray-700 mt-1 leading-relaxed">
                                            Yes, as long as access is allowed and it’s safe to work. We regularly attend workplace car parks and business parks.
                                        </p>
                                    </div>

                                    <div>
                                        <p class="font-semibold">Do you repair punctures in {{ location }}?</p>
                                        <p class="text-sm text-gray-700 mt-1 leading-relaxed">
                                            Yes, where the puncture is safe and suitable to repair. If not, we can discuss replacement options.
                                        </p>
                                    </div>

                                    <div>
                                        <p class="font-semibold">Do you fit van tyres?</p>
                                        <p class="text-sm text-gray-700 mt-1 leading-relaxed">
                                            Yes, we supply and fit commercial van tyres for many light vans and work vehicles.
                                        </p>
                                    </div>
                                </div>

                                <div class="pt-3">
                                    <a class="text-blue-600 underline font-semibold" href="tel:07386315315">Call 07386 315315</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Final CTA -->
                    <div class="col-span-12 lg:p-4">
                        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                            <p class="text-lg font-semibold">Book Mobile Tyre Fitting in {{ location }} Now</p>
                            <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                If you need a mobile tyre fitter in {{ location }}, Roadside24 is ready to help 24/7. From puncture repairs to full tyre replacements for cars and vans,
                                we bring the service to you.
                            </p>

                            <div class="mt-4 flex flex-col sm:flex-row gap-3 sm:items-center">
                                <a
                                    href="tel:07386315315"
                                    class="inline-flex items-center justify-center rounded-xl px-5 py-3 font-semibold bg-wheelfit-300 text-white hover:opacity-90 transition"
                                >
                                    Call 07386 315315
                                </a>
                                <p class="text-xs text-gray-600">
                                    24/7 availability. Cars and vans only. Specialist tyres subject to availability.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Content>
    </Container>
</template>


<script setup>
import { Head } from "@inertiajs/vue3"
import MainCarousel from "/resources/js/Shared/Main/Carousel/MainCarousel.vue";
import Container from "/resources/js/Shared/Main/Container.vue";
import CustomerRating from "/resources/js/Shared/Main/Misc/CustomerRating.vue";
import PopularTyreBrands from "/resources/js/Shared/Main/Misc/PopularTyreBrands.vue";
import AreasWeCover from "/resources/js/Shared/Main/Misc/AreasWeCover.vue";
import OurServices from "/resources/js/Shared/Main/Misc/OurServices.vue";
import Content from "/resources/js/Shared/Main/Content.vue";

defineProps({
    location: String,
    slug: String,
})
</script>

<style scoped>

</style>
