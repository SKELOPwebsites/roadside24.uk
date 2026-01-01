<template>
    <section class="border-x border-t border-gray-300 bg-white">
        <div class="px-4 sm:px-8 lg:px-12 pt-10 pb-16">
            <!-- Heading -->
            <div class="max-w-5xl mx-auto text-center">
                <p class="text-xs uppercase tracking-widest text-gray-500">Roadside24</p>
                <h2 class="text-3xl sm:text-4xl font-montserrat font-bold mt-2">Our Emergency Services</h2>
                <p class="mt-3 text-sm sm:text-base text-gray-600">
                    24/7 mobile tyre support for cars and vans. We come to you where it’s safe and accessible.
                </p>
            </div>

            <!-- Cards -->
            <div class="max-w-6xl mx-auto mt-10 grid grid-cols-12 gap-4 sm:gap-6">
                <!-- Card 1 -->
                <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                    <Link href="/mobile-tyre-fitting" title="Mobile Tyre Fitting" class="group block">
                        <div class="relative overflow-hidden rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition">
                            <img
                                class="absolute inset-0 h-full w-full object-cover"
                                src="/images/services/mobile-tyre-fitting.webp"
                                alt="Mobile Tyre Fitting"
                                loading="lazy"
                            >

                            <!-- Stronger overlay for readability -->
                            <div class="absolute inset-0 bg-black/55 group-hover:bg-black/45 transition"></div>

                            <div class="relative p-6 h-56 sm:h-60 flex flex-col justify-end">
                                <p class="text-white text-xl font-montserrat font-bold uppercase leading-tight">
                                    Mobile Tyre Fitting
                                </p>

                                <!-- Shorter, cleaner line -->
                                <p class="text-white/90 text-sm mt-2">
                                    Replacement tyres fitted on-site.
                                </p>

                                <div class="mt-4 inline-flex items-center gap-2 text-white text-sm font-semibold">
                                    <span class="underline underline-offset-4">View service</span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                        class="h-4 w-4 translate-x-0 group-hover:translate-x-1 transition"
                                    >
                                        <path fill-rule="evenodd" d="M13.28 4.22a.75.75 0 0 1 1.06 0l7 7a.75.75 0 0 1 0 1.06l-7 7a.75.75 0 1 1-1.06-1.06L18.94 12l-5.66-5.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Card 2 -->
                <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                    <Link href="/mobile-tyre-repair" title="Mobile Tyre Repair" class="group block">
                        <div class="relative overflow-hidden rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition">
                            <img
                                class="absolute inset-0 h-full w-full object-cover"
                                src="/images/services/mobile-tyre-repair.webp"
                                alt="Mobile Tyre Repair"
                                loading="lazy"
                            >

                            <div class="absolute inset-0 bg-black/55 group-hover:bg-black/45 transition"></div>

                            <div class="relative p-6 h-56 sm:h-60 flex flex-col justify-end">
                                <p class="text-white text-xl font-montserrat font-bold uppercase leading-tight">
                                    Mobile Tyre Repair
                                </p>

                                <p class="text-white/90 text-sm mt-2">
                                    Puncture repairs when suitable.
                                </p>

                                <div class="mt-4 inline-flex items-center gap-2 text-white text-sm font-semibold">
                                    <span class="underline underline-offset-4">View service</span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                        class="h-4 w-4 translate-x-0 group-hover:translate-x-1 transition"
                                    >
                                        <path fill-rule="evenodd" d="M13.28 4.22a.75.75 0 0 1 1.06 0l7 7a.75.75 0 0 1 0 1.06l-7 7a.75.75 0 1 1-1.06-1.06L18.94 12l-5.66-5.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Card 3 -->
                <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                    <Link href="/commercial-tyres" title="Van Mobile Tyre Fitting" class="group block">
                        <div class="relative overflow-hidden rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition">
                            <img
                                class="absolute inset-0 h-full w-full object-cover"
                                src="/images/services/van-mobile-tyre-fitting.webp"
                                alt="Van mobile tyre fitting"
                                loading="lazy"
                            >

                            <div class="absolute inset-0 bg-black/55 group-hover:bg-black/45 transition"></div>

                            <div class="relative p-6 h-56 sm:h-60 flex flex-col justify-end">
                                <p class="text-white text-xl font-montserrat font-bold uppercase leading-tight">
                                    Van Mobile Tyre Fitting
                                </p>

                                <p class="text-white/90 text-sm mt-2">
                                    Commercial tyres for vans.
                                </p>

                                <div class="mt-4 inline-flex items-center gap-2 text-white text-sm font-semibold">
                                    <span class="underline underline-offset-4">View service</span>
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                        class="h-4 w-4 translate-x-0 group-hover:translate-x-1 transition"
                                    >
                                        <path fill-rule="evenodd" d="M13.28 4.22a.75.75 0 0 1 1.06 0l7 7a.75.75 0 0 1 0 1.06l-7 7a.75.75 0 1 1-1.06-1.06L18.94 12l-5.66-5.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Bottom CTA -->
            <div class="max-w-6xl mx-auto mt-10">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-lg font-semibold">Need help right now?</p>
                        <p class="text-sm text-gray-700 mt-1">
                            Call Roadside24 24/7 for mobile tyre fitting or puncture repair.
                        </p>
                    </div>

                    <a
                        href="tel:07386315315"
                        class="inline-flex items-center justify-center rounded-xl bg-wheelfit-300 px-5 py-3 text-sm font-semibold text-white hover:opacity-90 transition"
                    >
                        Call 07386 315315
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Link } from "@inertiajs/vue3"
</script>
