<template>
    <footer class="mt-16">
        <!-- Top footer -->
        <div class="bg-stone-800 text-white">
            <Container>
                <div class="py-12 sm:py-14">
                    <div class="grid grid-cols-12 lg:gap-10 gap-y-10">
                        <!-- Brand -->
                        <div class="col-span-12 lg:col-span-5">
                            <p class="text-xs uppercase tracking-widest text-stone-400">Roadside24</p>
                            <p class="mt-2 text-2xl font-semibold">
                                24/7 Mobile Tyre Fitting &amp; Repair
                            </p>

                            <p class="mt-4 text-sm leading-relaxed text-stone-300 max-w-xl">
                                Flat tyre at home, at work, or roadside? Roadside24 brings mobile tyre fitting and puncture repair to your vehicle, 24/7.
                                We cover cars and vans across most of the UK, with fast callouts in many areas.
                            </p>

                            <!-- Call CTA -->
                            <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:items-center">
                                <a
                                    href="tel:07386315315"
                                    class="inline-flex items-center justify-center rounded-xl bg-wheelfit-300 px-5 py-3 text-sm font-semibold text-white hover:opacity-90 transition"
                                >
                                    Call 07386 315315
                                </a>
                                <p class="text-xs text-stone-400">
                                    24/7 availability. Cars and vans only. No HGV coverage.
                                </p>
                            </div>
                        </div>

                        <!-- Links -->
                        <div class="col-span-12 lg:col-span-7">
                            <div class="grid grid-cols-12 lg:gap-x-8 gap-y-8">
                                <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                                    <p class="text-sm font-semibold tracking-wide">Services</p>
                                    <div class="mt-4 space-y-3">
                                        <Link class="block text-sm text-stone-300 hover:text-white transition" href="/mobile-tyre-fitting" title="Mobile Tyre Fitting">Mobile Tyre Fitting</Link>
                                        <Link class="block text-sm text-stone-300 hover:text-white transition" href="/mobile-tyre-repair" title="Mobile Tyre Repair">Mobile Tyre Repair</Link>
                                        <Link class="block text-sm text-stone-300 hover:text-white transition" href="/commercial-tyres" title="Commercial Tyres">Commercial Tyres</Link>
                                        <Link class="block text-sm text-stone-300 hover:text-white transition" href="/tyres" title="Tyres">Tyres</Link>
                                    </div>
                                </div>

                                <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                                    <p class="text-sm font-semibold tracking-wide">Help</p>
                                    <div class="mt-4 space-y-3">
                                        <Link class="block text-sm text-stone-300 hover:text-white transition" href="/privacy-policy" title="Privacy Policy">Privacy Policy</Link>
                                        <Link class="block text-sm text-stone-300 hover:text-white transition" href="/sitemap" title="Sitemap">Sitemap</Link>
                                    </div>
                                </div>

                                <div class="col-span-12 lg:col-span-4">
                                    <p class="text-sm font-semibold tracking-wide">Contact</p>

                                    <div class="mt-4 space-y-3">
                                        <a class="block text-sm text-stone-300 hover:text-white transition" href="tel:07386315315" title="Call Roadside24">
                                            07386 315315
                                        </a>

                                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                            <p class="text-sm font-semibold">Hours</p>
                                            <p class="mt-1 text-xs text-stone-300">Open 24 hours, 7 days a week</p>

                                            <p class="mt-3 text-sm font-semibold">Coverage</p>
                                            <p class="mt-1 text-xs text-stone-300">
                                                Most of the UK, with strong coverage across England.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="mt-10 border-t border-white/10 pt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <p class="text-xs text-stone-400">
                            © {{ new Date().getFullYear() }} Roadside24 | All Rights Reserved
                        </p>
                        <p class="text-xs text-stone-400">
                            Website by:
                            <a class="text-white hover:underline" href="https://skelop.com" target="_blank" rel="noreferrer">
                                SKELOP Website Design &amp; Development
                            </a>
                        </p>
                    </div>
                </div>
            </Container>
        </div>
    </footer>
</template>

<script setup>
import { computed } from "vue"
import { Link } from "@inertiajs/vue3"
import Container from "/resources/js/Shared/Main/Container.vue"

const year = computed(() => new Date().getFullYear())
</script>

<style scoped>
</style>
