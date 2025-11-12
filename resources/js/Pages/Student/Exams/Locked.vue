<template>
    <Head>
        <title>Hasil Ujian - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container mt-5 text-center">
        <h2>Ujian Terkunci</h2>
        <p class="text-danger">
            Anda telah keluar dari mode layar penuh. Silakan hubungi pengawas untuk melanjutkan ujian.
        </p>
        <Link href="/student/dashboard" class="btn btn-info text-white mt-3">
        <i class="fa fa-exclamation-circle me-2"></i> Lapor Admin
        </Link>
    </div>
</template>

<script>
import LayoutStudent from '../../../Layouts/Student.vue'
import {
    Head,
    Link
} from '@inertiajs/vue3';
export default {
    layout: LayoutStudent,
    components: {
        Link,
        Head
    },
}
</script>
