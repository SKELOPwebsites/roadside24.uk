<template>
    <div class="">
        <h2 class="text-center font-montserrat sm:text-3xl text-2xl font-bold mb-2">See what our customers think</h2>
        <p class="text-center md:text-xl sm:text-lg text-sm font-light mb-4">Browse through our customers testimonials.</p>
        <div class="flex items-center justify-center">
            <div class="rating flex items-center justify-center bg-gray-100">
                <span class="font-montserrat font-extrabold text-sm mr-2.5">RATED SUPERB</span>
                <span class="flex items-center text-yellow-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </span>
            </div>
        </div>
        <div class="w-full md:h-[300px] h-auto pb-8 md:mt-0 sn:mt-12 mt-6 relative select-none">
            <div class="review-wrapper mx-auto md:h-full flex items-center justify-center overflow-hidden" ref="reviewTray">
                <div class="flex items-start justify-start flex-nowrap w-full transition-transform duration-700 ease-in-out" :style="`transform: translateX(${translate}px)`">
                    <div v-for="review in reviews" class="lg:w-1/3 md:w-1/2 w-full md:p-7 p-5 shrink-0 grow-0">
                        <span class="flex items-center justify-center text-yellow-400">
                            <svg v-for="rating in review.rating" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </span>
                        <span class="block text-center text-sm my-4">{{ review.message }}</span>
                        <span class="block text-center text-wheelfit-600 font-montserrat uppercase font-bold md:text-xl text-lg">{{ review.author }}</span>
                    </div>
                </div>
            </div>
            <div class="md:hidden flex items-center justify-center flex-row space-x-3">
                <button @click="moveReviews(-1)" class="bg-gray-800 text-white w-10 h-10 outline-0 border-0 text-3xl" type="button" name="button">&lt;</button>
                <button @click="moveReviews(1)" class="bg-gray-800 text-white w-10 h-10 outline-0 border-0 text-3xl" type="button" name="button">&gt;</button>
            </div>
            <button @click="moveReviews(-1)" class="md:block hidden absolute top-1/2 left-0 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 m-1 outline-0 border-0 text-3xl" type="button" name="button">&lt;</button>
            <button @click="moveReviews(1)" class="md:block hidden absolute top-1/2 right-0 -translate-y-1/2 bg-gray-800 text-white w-10 h-10 m-1 outline-0 border-0 text-3xl" type="button" name="button">&gt;</button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";

const reviews = [
    {
        rating: 5,
        author: "Tracy W.",
        message:
            "Called and sent tyre details and location via WhatsApp. Clear pricing, quick arrival, and the job was sorted without any hassle.",
    },
    {
        rating: 5,
        author: "Catherine P.",
        message:
            "Fast response and very efficient callout. Fair price and job done properly. Would recommend.",
    },
    {
        rating: 5,
        author: "Gavin H.",
        message:
            "Excellent service and the tyre was fitted quickly. Very professional.",
    },
    {
        rating: 5,
        author: "Paul R.",
        message:
            "Prompt, professional, and straightforward. Highly recommended.",
    },
    {
        rating: 5,
        author: "Jasmin F.",
        message:
            "Helped us when we were stranded far from home with two flats. Quick turnaround and really reassuring service.",
    },
    {
        rating: 5,
        author: "Rebecca C.",
        message:
            "Had a blowout and got a quote straight away. Arrived quickly and replaced the tyre with no stress.",
    },
    {
        rating: 5,
        author: "Christopher A.",
        message:
            "Superb service and great value. Arrived fast and got me back on the road.",
    },
    {
        rating: 5,
        author: "Darren S.",
        message:
            "Called very late at night with no spare available for my car. They arrived soon after and had me moving again.",
    },
    {
        rating: 5,
        author: "Waleed H.",
        message:
            "Great service. Arrived quickly and changed the tyre fast.",
    },
    {
        rating: 5,
        author: "Aaron F.",
        message:
            "The only company that answered early in the morning. Tyres sourced and fitted as promised. Excellent service.",
    },
    {
        rating: 5,
        author: "Joseph A.",
        message:
            "Really quick response and sorted the issue fast. Great service.",
    },
    {
        rating: 5,
        author: "Ben C.",
        message:
            "Called the number and the problem was solved. Helpful, quick arrival, and good value for the service.",
    },
    {
        rating: 5,
        author: "Yan L.",
        message:
            "Very helpful when my car had an issue near Bicester. Reasonable price and good service.",
    },
    {
        rating: 5,
        author: "Steve J.",
        message:
            "Total lifesaver after a blowout. Arrived quickly and fitted the tyre properly so we could continue our trip.",
    },
    {
        rating: 5,
        author: "Hugo F.",
        message:
            "Excellent service on a weekend evening. Efficient fitting and good value. Would use again.",
    },
    {
        rating: 5,
        author: "Austin Y.",
        message:
            "Arrived quickly and changed the flat tyre fast. 10/10.",
    },
    {
        rating: 5,
        author: "Fleur B.",
        message:
            "Only place open on a bank holiday. Rapid, professional service and fair pricing. Highly recommend.",
    },
    {
        rating: 5,
        author: "Hamed I.",
        message:
            "Arrived quickly with the right tyre and had us back on the road in no time.",
    },
    {
        rating: 5,
        author: "Agata K.",
        message:
            "Very quick response, professional service, and great aftercare support.",
    },
    {
        rating: 5,
        author: "Paula N.",
        message:
            "Absolutely amazing service. Helped when other services couldn’t. Thank you.",
    },
    {
        rating: 5,
        author: "Tom L.",
        message:
            "Highly recommended. Got me out of a tricky situation quickly and professionally.",
    },
    {
        rating: 5,
        author: "Charlotte P.",
        message:
            "Brilliant service. Arrived fast and replaced two tyres quickly. Definitely recommend.",
    },
]

shuffle(reviews);

const translate = ref(0);
const index = ref(0);

const reviewTray = ref(null);
const reviewsPerSlide = ref(0);

const reviewPages = computed(() => {
    return Math.ceil((reviews.length / reviewsPerSlide.value))
})

onMounted(() => {
    window.addEventListener('resize', setReviewsPerSlide);
    setReviewsPerSlide();
})
onUnmounted(() => {
    window.removeEventListener('resize', setReviewsPerSlide);
})
function setReviewsPerSlide() {
    reviewsPerSlide.value = getReviewsPerSlide();
    translate.value = 0;
    index.value = 0;
}
function getReviewsPerSlide(){
    let width = window.innerWidth;

    if(width >= 1024){
        return 3;
    }else if(width < 1024 && width >= 768){
        return 2;
    }else{
        return 1;
    }
}

function moveReviews(dir){
    let newIndex = index.value + dir;

    if(newIndex >= reviewPages.value) return;
    if(newIndex < 0) return;

    index.value = newIndex;
    translate.value = -index.value * reviewTray.value.clientWidth;
}
function shuffle(array) {
    let currentIndex = array.length,  randomIndex;

    // While there remain elements to shuffle...
    while (currentIndex !== 0) {

        // Pick a remaining element...
        randomIndex = Math.floor(Math.random() * currentIndex);
        currentIndex--;

        // And swap it with the current element.
        [array[currentIndex], array[randomIndex]] = [
            array[randomIndex], array[currentIndex]];
    }

    return array;
}

</script>

<style scoped>
.rating{
    box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
    padding: 7px 20px;
}
.review-wrapper{
    width: 100%;
}
@media screen and (min-width: 768px) {
    .review-wrapper {
        width: calc(100% - 100px);
    }
}
</style>
