<template>
    <section class="relative overflow-hidden rounded-2xl border border-gray-200">
        <!-- Background image -->
        <img
            src="/images/showcase/areas-we-cover.webp"
            sizes="(min-width: 1536px) 1280px, (min-width: 1280px) 1152px, (min-width: 1024px) 896px, (min-width: 768px) 752px, (min-width: 576px) 560px, 100vw"
            class="absolute inset-0 h-full w-full object-cover object-bottom"
            alt="Roadside24 mobile tyre fitting coverage across England"
            loading="lazy"
        >

        <!-- Overlay for readability -->
        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative px-4 sm:px-8 py-10 sm:py-12">
            <div class="max-w-6xl mx-auto grid grid-cols-12 sm:gap-x-8 gap-y-8 items-center">
                <!-- Left content -->
                <div class="col-span-12 lg:col-span-5 text-white">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <p class="text-xs uppercase tracking-widest text-white/70">Roadside24</p>
                    </div>

                    <h3 class="mt-3 text-3xl sm:text-4xl font-extrabold font-montserrat leading-tight">
                        Areas We Cover
                    </h3>

                    <p class="mt-4 text-sm sm:text-base text-white/85 leading-relaxed">
                        We cover the majority of England and can often attend quickly for emergency and non-emergency tyre callouts.
                        Call 24/7 to confirm coverage and availability for your exact location.
                    </p>

                    <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:items-center">
                        <a
                            href="tel:07386315315"
                            class="inline-flex items-center justify-center rounded-xl bg-wheelfit-300 px-5 py-3 text-sm font-semibold text-white hover:opacity-90 transition"
                        >
                            Call 07386 315315
                        </a>

                        <Link
                            href="/sitemap"
                            class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/15 transition"
                        >
                            View full sitemap
                        </Link>
                    </div>

                    <p class="mt-3 text-xs text-white/70">
                        60-minute response is an ideal target in many areas, depending on traffic and tyre availability.
                    </p>
                </div>

                <!-- Right links -->
                <div class="col-span-12 lg:col-span-7">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-5 sm:p-6">
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-white font-semibold">Popular service areas</p>
                            <Link href="/sitemap" class="text-xs text-white/80 underline hover:text-white">
                                See all areas
                            </Link>
                        </div>

                        <p class="mt-2 text-xs text-white/75">
                            These are some of our high-demand locations across England. Select a city to view local mobile tyre fitting coverage.
                        </p>

                        <div class="mt-5 grid grid-cols-12 gap-2">
                            <!-- 12–15 high-traffic links -->
                            <Link :href="base + 'london'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">London</Link>
                            <Link :href="base + 'birmingham'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Birmingham</Link>
                            <Link :href="base + 'manchester'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Manchester</Link>
                            <Link :href="base + 'liverpool'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Liverpool</Link>
                            <Link :href="base + 'leeds'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Leeds</Link>
                            <Link :href="base + 'sheffield'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Sheffield</Link>
                            <Link :href="base + 'bristol'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Bristol</Link>
                            <Link :href="base + 'nottingham'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Nottingham</Link>
                            <Link :href="base + 'leicester'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Leicester</Link>
                            <Link :href="base + 'coventry'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Coventry</Link>
                            <Link :href="base + 'reading'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Reading</Link>
                            <Link :href="base + 'oxford'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Oxford</Link>
                            <Link :href="base + 'milton-keynes'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Milton Keynes</Link>
                            <Link :href="base + 'luton'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Luton</Link>
                            <Link :href="base + 'cambridge'" class="col-span-6 sm:col-span-4 lg:col-span-3 inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3 py-2 text-sm font-semibold text-white hover:bg-white/15 transition">Cambridge</Link>
                        </div>

                        <div class="mt-5 rounded-xl border border-white/15 bg-black/20 p-4">
                            <p class="text-white text-sm font-semibold">Not sure if we cover your area?</p>
                            <p class="text-white/80 text-xs mt-1">
                                Call and tell us your postcode area and tyre size. We’ll confirm availability straight away.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Link } from "@inertiajs/vue3"

// Adjust this if your location pages use a different base path
const base = "/mobile-tyre-fitting/"
</script>

<style scoped>

</style>
