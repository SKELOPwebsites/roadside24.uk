<template>
    <Head>
        <title>Roadside24 Sitemap | Mobile Tyre Fitting & Repair Pages</title>
        <meta
            name="description"
            content="Browse the Roadside24 sitemap for mobile tyre fitting, tyre repair and commercial van tyre services, plus coverage pages across England and the UK."
        >
        <link rel="canonical" href="https://roadside24.uk/sitemap">
    </Head>

    <Container>
        <div class="sm:px-8 px-3 py-10">
            <!-- Header -->
            <div class="max-w-6xl mx-auto">
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="p-6 sm:p-8 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-gray-500">Roadside24</p>
                                <h1 class="sm:text-3xl text-2xl font-semibold mt-1">Site Map</h1>
                                <p class="text-sm text-gray-600 mt-2 max-w-2xl">
                                    Browse all pages on Roadside24, including services and coverage areas. Use the search to quickly find a location.
                                </p>
                            </div>

                            <!-- Coverage search -->
                            <div class="w-full sm:w-80">
                                <label class="block text-xs font-semibold text-gray-600 mb-2">Search coverage</label>
                                <div class="relative">
                                    <input
                                        v-model="search"
                                        type="text"
                                        placeholder="Type a town, area, or postcode..."
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pr-10 text-sm outline-none focus:ring-2 focus:ring-wheelfit-300"
                                    >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 4a6 6 0 104.472 10.03l3.249 3.249a.75.75 0 101.06-1.06l-3.249-3.249A6 6 0 0010 4zm-4.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 sm:p-8">
                        <div class="grid grid-cols-12 gap-6">
                            <!-- Primary links -->
                            <div class="xl:col-span-3 col-span-12">
                                <div class="rounded-2xl border border-gray-200 p-5">
                                    <p class="text-base font-semibold">Roadside24</p>
                                    <div class="mt-4 space-y-2">
                                        <Link :href="'/'" class="block text-sm text-blue-700 hover:underline-link">Home</Link>
                                        <Link href="/mobile-tyre-fitting" class="block text-sm text-blue-700 hover:underline-link">Mobile Tyre Fitting</Link>
                                        <Link href="/mobile-tyre-repair" class="block text-sm text-blue-700 hover:underline-link">Mobile Tyre Repair</Link>
                                        <Link href="/commercial-tyres" class="block text-sm text-blue-700 hover:underline-link">Commercial Tyres</Link>
                                        <Link href="/tyres" class="block text-sm text-blue-700 hover:underline-link">Tyres</Link>
                                        <Link href="/privacy-policy" class="block text-sm text-blue-700 hover:underline-link">Privacy Policy</Link>
                                    </div>
                                </div>
                            </div>

                            <!-- Coverage -->
                            <div class="xl:col-span-9 col-span-12">
                                <div class="rounded-2xl border border-gray-200 p-5">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div>
                                            <p class="text-base font-semibold">Coverage</p>
                                            <p class="text-sm text-gray-600 mt-1">
                                                Expand a letter to browse locations. Use search to filter.
                                            </p>
                                        </div>

                                        <div class="flex gap-2">
                                            <button
                                                type="button"
                                                @click="expandAll"
                                                class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm hover:bg-gray-100 transition"
                                            >
                                                Expand all
                                            </button>
                                            <button
                                                type="button"
                                                @click="collapseAll"
                                                class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm hover:bg-gray-100 transition"
                                            >
                                                Collapse all
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        <div
                                            v-for="(areaGroup, letter) in filteredAreas"
                                            :key="letter"
                                            class="rounded-2xl border border-gray-200 overflow-hidden"
                                        >
                                            <button
                                                type="button"
                                                @click="toggleSection(letter)"
                                                class="w-full flex items-center justify-between px-4 py-3 bg-white hover:bg-gray-50 transition"
                                            >
                                                <div class="flex items-center gap-3">
                                                  <span class="inline-flex items-center justify-center h-8 w-8 rounded-xl bg-gray-100 text-sm font-semibold">
                                                    {{ letter }}
                                                  </span>
                                                    <span class="text-sm text-gray-700">
                                                        {{ areaGroup.length }} locations
                                                      </span>
                                                </div>

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24"
                                                    fill="currentColor"
                                                    :class="{'rotate-180': openSections.includes(letter)}"
                                                    class="h-5 w-5 text-gray-500 transition"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M12.53 16.28a.75.75 0 0 1-1.06 0l-7.5-7.5a.75.75 0 0 1 1.06-1.06L12 14.69l6.97-6.97a.75.75 0 1 1 1.06 1.06l-7.5 7.5Z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>

                                            <div v-show="openSections.includes(letter)" class="px-4 pb-4 pt-2">
                                                <div class="grid grid-cols-12 gap-2">
                                                    <div
                                                        v-for="area in areaGroup"
                                                        :key="area.slug"
                                                        class="lg:col-span-3 sm:col-span-6 col-span-12"
                                                    >
                                                        <Link
                                                            :href="'/mobile-tyre-fitting/' + area.slug"
                                                            class="block rounded-xl border border-gray-100 bg-gray-50 px-3 py-2 text-sm text-blue-700 hover:bg-gray-100 transition"
                                                        >
                                                            {{ toTitleCase(area.area) }}
                                                        </Link>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- No results -->
                                        <div v-if="Object.keys(filteredAreas).length === 0" class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                                            <p class="font-semibold">No locations found</p>
                                            <p class="text-sm text-gray-700 mt-1">
                                                Try a different search term, or clear the search box to view all areas.
                                            </p>
                                            <button
                                                type="button"
                                                @click="search = ''"
                                                class="mt-3 rounded-xl bg-wheelfit-300 text-white px-4 py-2 text-sm font-semibold hover:opacity-90 transition"
                                            >
                                                Clear search
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-xs text-gray-500 mt-3">
                                    Tip: Searching will filter coverage groups. Expand all is helpful after filtering.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer note -->
                <p class="text-xs text-gray-500 mt-6">
                    Roadside24 provides 24/7 mobile tyre fitting and puncture repair for cars and vans across most of the UK.
                </p>
            </div>
        </div>
    </Container>
</template>

<script setup>
import { ref, computed, watch } from "vue"
import { Link, Head } from "@inertiajs/vue3"
import Container from "/resources/js/Shared/Main/Container.vue"

const props = defineProps({
    areas: Object,
})

const openSections = ref([])
const search = ref("")

const toTitleCase = (str = "") => {
    const minorWords = new Set(["and", "or", "the", "of", "in", "on", "at", "to", "for", "by", "a", "an"])
    const keepUpper = new Set(["UK", "U.K."])

    return str
        .trim()
        .toLowerCase()
        .split(/\s+/)
        .map((word, i) => {
            // Keep acronyms
            if (keepUpper.has(word.toUpperCase())) return word.toUpperCase()

            // Handle hyphenated words: "st-albans" -> "St-Albans"
            const parts = word.split("-").map((p, idx) => {
                if (!p) return p
                const isMinor = minorWords.has(p) && (i !== 0 || idx !== 0)
                if (isMinor) return p
                return p.charAt(0).toUpperCase() + p.slice(1)
            })

            return parts.join("-")
        })
        .join(" ")
}


const toggleSection = (letter) => {
    if (openSections.value.includes(letter)) {
        openSections.value = openSections.value.filter((l) => l !== letter)
    } else {
        openSections.value.push(letter)
    }
}

const expandAll = () => {
    openSections.value = Object.keys(filteredAreas.value)
}

const collapseAll = () => {
    openSections.value = []
}

const filteredAreas = computed(() => {
    const q = search.value.trim().toLowerCase()
    if (!q) return props.areas

    const out = {}
    for (const [letter, list] of Object.entries(props.areas || {})) {
        const filtered = (list || []).filter((a) => (a.area || "").toLowerCase().includes(q))
        if (filtered.length) out[letter] = filtered
    }
    return out
})

// If the user searches, auto-expand all matching letter groups
watch(
    () => search.value,
    (val) => {
        const q = (val || "").trim()
        if (!q) return
        openSections.value = Object.keys(filteredAreas.value)
    }
)
</script>

<style scoped>

</style>
