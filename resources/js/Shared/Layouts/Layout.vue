<template>
    <header class="bg-white">
        <Header />
        <Navbar />
    </header>

    <slot />

    <Footer />

    <WhatsappIcon name="Roadside24" phoneNumber="+447386315315"/>
</template>

<script setup>
import Header from "/resources/js/Shared/Main/Header.vue"
import Navbar from "/resources/js/Shared/Main/Navbar.vue"
import Footer from "/resources/js/Shared/Main/Footer.vue"
import WhatsappIcon from "/resources/js/Shared/Main/WhatsappIcon.vue"

</script>

<style scoped>

</style>
