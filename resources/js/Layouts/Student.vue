<template>
    <nav class="navbar navbar-expand-lg navbar-transparent navbar-dark navbar-theme-primary mb-0 shadow">
        <div class="container position-relative">
            <Link class="navbar-brand me-lg-3" href="/student/dashboard">
            <img class="navbar-brand-dark" src="/assets/images/logo.png" style="height:70px">
            </Link>

            <!-- Tombol toggle untuk mobile -->
            <!-- Tombol toggle hanya muncul jika user sudah login -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation"
                v-if="$page.props.auth.student">
                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <!-- Tambah item jika perlu -->
                </ul>

                <!-- Tombol Logout akan tampil di semua resolusi -->
                <form class="d-flex mt-2 mt-lg-0" v-if="$page.props.auth.student">
                    <Link href="/logout" method="POST" class="btn btn-secondary shadow w-100 w-lg-auto" as="button"
                        @click="closeNavbar">
                    LOGOUT
                    </Link>
                </form>

            </div>
        </div>
    </nav>

    <section class="vh-lg-100 mt-5 mt-lg-0 d-flex align-items-center"
        style="background: url('/assets/images/bg-18.jpg') no-repeat center center / cover; min-height: 100vh;">
        <div class="container">
            <slot />
        </div>
    </section>
</template>


<script>
import { Link } from '@inertiajs/vue3';

export default {
    components: {
        Link
    },
    methods: {
        closeNavbar() {
            const navbarCollapse = document.getElementById('navbarCollapse');
            if (navbarCollapse.classList.contains('show')) {
                const collapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                collapse.hide();
            }
        }
    }
}
</script>


<style></style>