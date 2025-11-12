<template>
    <nav class="navbar navbar-dark navbar-theme-primary px-4 col-12 d-lg-none">
        <a class="navbar-brand me-lg-5" href="/">
            <img class="navbar-brand-dark" src="" />
            <img class="navbar-brand-light" src="" />
        </a>
        <div class="d-flex align-items-center">
            <button class="navbar-toggler d-lg-none collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- sidebar -->
    <Sidebar />

    <main class="content">

        <!-- navbar -->
        <Navbar />

        <!-- content -->
        <slot />

    </main>

</template>

<script>

//import navbar
import Navbar from "../Components/Navbar.vue";

//import sidebar
import Sidebar from '../Components/Sidebar.vue';

export default {

    //register components
    components: {
        Navbar,
        Sidebar
    },
    mounted() {
        // Kamu bisa memuat TinyMCE di sini jika ingin menggunakan global
        const script = document.createElement('script');
        script.src = "https://cdn.tiny.cloud/1/17kvtbuuzbajj745jltandhyyrejjfq3tcc3ix4wnn7u1879/tinymce/6/tinymce.min.js";
        script.referrerpolicy = "origin";
        document.head.appendChild(script);
    },
}

</script>

<style></style>