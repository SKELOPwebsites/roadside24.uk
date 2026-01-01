<template>
    <div class="relative bg-black">
        <Container class="md:max-w-none sm:max-w-none mx-auto px-0">
            <Carousel
                @next="next"
                @prev="prev"
                @mouseenter="pause"
                @mouseleave="unpause"
            >
                <!-- Slide 1 -->
                <CarouselSlide :index="0" :visibleSlide="visibleSlide" :direction="direction">
                    <div class="relative h-full w-full">
                        <img
                            src="/images/showcase/gallary/mobile-tyre-fitting-1-300.webp"
                            srcset="/images/showcase/gallary/mobile-tyre-fitting-1.webp 1080w,
                      /images/showcase/gallary/mobile-tyre-fitting-1-500.webp 500w,
                      /images/showcase/gallary/mobile-tyre-fitting-1-300.webp 300w"
                            class="object-cover object-center w-full h-full"
                            sizes="(min-width: 1536px) 1280px,
                     (min-width: 1280px) 1152px,
                     (min-width: 1024px) 896px,
                     (min-width: 768px) 400px,
                     (min-width: 640px) 200px,
                     200px"
                            alt="Roadside24 mobile tyre fitting"
                        >

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black/55"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

                        <!-- Content -->
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full px-8 sm:px-10 lg:px-20 text-center text-white">
                                <p class="text-xs uppercase tracking-widest text-white/70">Roadside24</p>
                                <h1 class="mt-2 lg:text-5xl md:text-4xl sm:text-3xl text-2xl font-bold leading-tight">
                                    24/7 Mobile Tyre Fitting
                                </h1>
                                <p class="mt-3 sm:text-base text-sm text-white/85">
                                    We come to you at home, work, or roadside where it’s safe.
                                </p>

                                <div class="mt-6 flex flex-col sm:flex-row sm:px-0 px-12 gap-3 justify-center">
                                    <a
                                        href="tel:07386315315"
                                        class="inline-flex items-center justify-center rounded-xl bg-wheelfit-300 px-6 py-3 text-sm font-semibold text-white hover:opacity-90 transition"
                                    >
                                        Call 07386 315315
                                    </a>
                                    <a
                                        href="/mobile-tyre-fitting"
                                        class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white hover:bg-white/15 transition"
                                    >
                                        View services
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </CarouselSlide>

                <!-- Slide 2 -->
                <CarouselSlide :index="1" :visibleSlide="visibleSlide" :direction="direction">
                    <div class="relative h-full w-full">
                        <img
                            src="/images/showcase/gallary/mobile-tyre-fitting-4.webp"
                            srcset="/images/showcase/gallary/mobile-tyre-fitting-4.webp 1080w,
                      /images/showcase/gallary/mobile-tyre-fitting-4-500.webp 500w,
                      /images/showcase/gallary/mobile-tyre-fitting-4-300.webp 300w"
                            class="object-cover object-center w-full h-full"
                            sizes="(min-width: 1536px) 1280px,
                     (min-width: 1280px) 1152px,
                     (min-width: 1024px) 896px,
                     (min-width: 768px) 400px,
                     (min-width: 640px) 200px,
                     200px"
                            alt="Mobile tyre fitting service"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-black/55"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full px-8 sm:px-10 lg:px-20 text-center text-white">
                                <p class="text-xs uppercase tracking-widest text-white/70">Mobile Tyre Fitting</p>

                                <h2 class="mt-2 lg:text-5xl md:text-4xl sm:text-3xl text-2xl font-bold leading-tight">
                                    <span v-if="!location">Fast Callouts Across England</span>
                                    <span v-else>Mobile Tyre Fitting in {{ location }}</span>
                                </h2>

                                <p class="mt-3 sm:text-base text-sm text-white/85">
                                    Same-day support for emergencies and non-emergencies.
                                </p>

                                <div class="mt-6 flex justify-center">
                                    <a
                                        href="tel:07386315315"
                                        class="inline-flex items-center justify-center rounded-xl bg-wheelfit-300 px-6 py-3 text-sm font-semibold text-white hover:opacity-90 transition"
                                    >
                                        Call 07386 315315
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </CarouselSlide>

                <!-- Slide 3 -->
                <CarouselSlide :index="2" :visibleSlide="visibleSlide" :direction="direction">
                    <div class="relative h-full w-full">
                        <img
                            src="/images/showcase/gallary/mobile-tyre-fitting-8.webp"
                            srcset="/images/showcase/gallary/mobile-tyre-fitting-8.webp 1080w,
                      /images/showcase/gallary/mobile-tyre-fitting-8-500.webp 500w,
                      /images/showcase/gallary/mobile-tyre-fitting-8-300.webp 300w"
                            class="object-cover object-center w-full h-full"
                            sizes="(min-width: 1536px) 1280px,
                     (min-width: 1280px) 1152px,
                     (min-width: 1024px) 896px,
                     (min-width: 768px) 400px,
                     (min-width: 640px) 200px,
                     200px"
                            alt="Roadside24 coverage"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-black/55"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full px-8 sm:px-10 lg:px-20 text-center text-white">
                                <p class="text-xs uppercase tracking-widest text-white/70">Coverage</p>

                                <h2 class="mt-2 lg:text-5xl md:text-4xl sm:text-3xl text-2xl font-bold leading-tight">
                                    <span v-if="!location">Wide Coverage Across the UK</span>
                                    <span v-else>Coverage in {{ location }}</span>
                                </h2>

                                <p class="mt-3 sm:text-base text-sm text-white/85">
                                    Cars and vans supported. Runflats and winter tyres subject to availability.
                                </p>

                                <div class="mt-6 flex justify-center">
                                    <a
                                        href="/sitemap"
                                        class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white hover:bg-white/15 transition"
                                    >
                                        View areas we cover
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </CarouselSlide>

                <!-- Slide 4 -->
                <CarouselSlide :index="3" :visibleSlide="visibleSlide" :direction="direction">
                    <div class="relative h-full w-full">
                        <img
                            src="/images/showcase/gallary/mobile-tyre-fitting-9.webp"
                            srcset="/images/showcase/gallary/mobile-tyre-fitting-9.webp 1080w,
                      /images/showcase/gallary/mobile-tyre-fitting-9-500.webp 500w,
                      /images/showcase/gallary/mobile-tyre-fitting-9-300.webp 300w"
                            class="object-cover object-center w-full h-full"
                            sizes="(min-width: 1536px) 1280px,
                     (min-width: 1280px) 1152px,
                     (min-width: 1024px) 896px,
                     (min-width: 768px) 400px,
                     (min-width: 640px) 200px,
                     200px"
                            alt="Mobile tyre puncture repair"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-black/55"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full px-8 sm:px-10 lg:px-20 text-center text-white">
                                <p class="text-xs uppercase tracking-widest text-white/70">Mobile Tyre Repair</p>

                                <h2 class="mt-2 lg:text-5xl md:text-4xl sm:text-3xl text-2xl font-bold leading-tight">
                                    <span v-if="!location">Puncture Repair or Replacement</span>
                                    <span v-else>Mobile Tyre Repair in {{ location }}</span>
                                </h2>

                                <p class="mt-3 sm:text-base text-sm text-white/85">
                                    60-minute response is an ideal target in many areas, depending on location and demand.
                                </p>

                                <div class="mt-6 flex justify-center">
                                    <a
                                        href="tel:07386315315"
                                        class="inline-flex items-center justify-center rounded-xl bg-wheelfit-300 px-6 py-3 text-sm font-semibold text-white hover:opacity-90 transition"
                                    >
                                        Call 07386 315315
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </CarouselSlide>
            </Carousel>
        </Container>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from "vue"
import Container from "/resources/js/Shared/Main/Container.vue"
import Carousel from "/resources/js/Shared/Main/Carousel/Carousel.vue"
import CarouselSlide from "/resources/js/Shared/Main/Carousel/CarouselSlide.vue"

defineProps({
    location: {
        type: String,
        required: false,
        default: null,
    },
})

const isSliding = ref(false)
const visibleSlide = ref(0)
const direction = ref("left")
const slidesLen = 4

const isPaused = ref(false)
let timerId = null

const startTimer = () => {
    stopTimer()
    timerId = setInterval(() => {
        if (!isPaused.value) next()
    }, 6500) // change slide every 6.5s
}

const stopTimer = () => {
    if (timerId) clearInterval(timerId)
    timerId = null
}

function next() {
    if (isSliding.value) return
    visibleSlide.value = visibleSlide.value >= slidesLen - 1 ? 0 : visibleSlide.value + 1
    direction.value = "left"
    setSliding()
}

function prev() {
    if (isSliding.value) return
    visibleSlide.value = visibleSlide.value <= 0 ? slidesLen - 1 : visibleSlide.value - 1
    direction.value = "right"
    setSliding()
}

function setSliding() {
    isSliding.value = true
    setTimeout(() => {
        isSliding.value = false
    }, 600)
}

function pause() {
    isPaused.value = true
}

function unpause() {
    isPaused.value = false
}

onMounted(() => startTimer())
onBeforeUnmount(() => stopTimer())
</script>
