<template>

    <Head>
        <title>Detail Ujian - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-12">

                <Link href="/admin/exams" class="btn btn-md btn-primary border-0 shadow mb-3" type="button">
                <i class="fa fa-long-arrow-alt-left me-2"></i> Kembali
                </Link>

                <div class="card border-0 shadow mb-4">
                    <div class="card-body">
                        <h5><i class="fa fa-edit"></i> Detail Ujian</h5>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                <tbody>
                                    <tr>
                                        <td style="width:30%" class="fw-bold">Nama Ujian</td>
                                        <td>{{ exam.title }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Mata Pelajaran</td>
                                        <td>{{ exam.lesson.title }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Kelas</td>
                                        <td>{{ exam.classroom.title }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Jumlah Soal</td>
                                        <td>{{ exam.questions.data.length }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Durasi (Menit)</td>
                                        <td>{{ exam.duration }} Menit</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h5><i class="fa fa-question-circle"></i> Soal Ujian</h5>
                        <hr>

                        <Link :href="`/admin/exams/${exam.id}/questions/create`"
                            class="btn btn-md btn-primary border-0 shadow me-2" type="button"><i
                            class="fa fa-plus-circle"></i> Tambah</Link>
                        <Link :href="`/admin/exams/${exam.id}/questions/import`"
                            class="btn btn-md btn-success border-0 shadow me-2 text-white" type="button"><i
                            class="fa fa-file-excel"></i> Import</Link>
                        <a :href="`/admin/exams/${exam.id}/export`"
                            class="btn btn-md btn-warning border-0 shadow text-white" target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa fa-download"></i> Export
                        </a>

                        <div class="table-responsive mt-3">
                            <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                <thead class="thead-dark">
                                    <tr class="border-0">
                                        <th class="border-0 rounded-start" style="width:5%">No.</th>
                                        <th class="border-0">Soal</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(question, index) in exam.questions.data" :key="index">
                                        <td class="fw-bold text-center">
                                            {{ ++index + (exam.questions.current_page - 1) * exam.questions.per_page }}
                                        </td>
                                        <td>
                                            <!-- Soal -->
                                            <div class="fw-bold">
                                                <template v-if="isImage(question.question)">
                                                    <img :src="getImageUrl(question.question)" alt="Soal image"
                                                        class="img-fluid" style="max-height: 200px;">
                                                </template>
                                                <template v-else>
                                                    {{ (question.question && question.question.length > 20) ?
                                                        question.question.slice(0, 20) + '...' : question.question }}
                                                </template>

                                            </div>
                                            <hr>
                                            <!-- Opsi jawaban -->
                                            <ol type="A">
                                                <li :class="{ 'text-success fw-bold': question.answer == '1' }">
                                                    <template v-if="isImage(question.option_1)">
                                                        <img :src="getImageUrl(question.option_1)" alt="Option 1"
                                                            class="img-fluid" style="max-height: 150px;">
                                                    </template>
                                                    <template v-else>{{ question.option_1 }}</template>
                                                </li>
                                                <li :class="{ 'text-success fw-bold': question.answer == '2' }">
                                                    <template v-if="isImage(question.option_2)">
                                                        <img :src="getImageUrl(question.option_2)" alt="Option 2"
                                                            class="img-fluid" style="max-height: 150px;">
                                                    </template>
                                                    <template v-else>{{ question.option_2 }}</template>
                                                </li>
                                                <li :class="{ 'text-success fw-bold': question.answer == '3' }">
                                                    <template v-if="isImage(question.option_3)">
                                                        <img :src="getImageUrl(question.option_3)" alt="Option 3"
                                                            class="img-fluid" style="max-height: 150px;">
                                                    </template>
                                                    <template v-else>{{ question.option_3 }}</template>
                                                </li>
                                                <li :class="{ 'text-success fw-bold': question.answer == '4' }">
                                                    <template v-if="isImage(question.option_4)">
                                                        <img :src="getImageUrl(question.option_4)" alt="Option 4"
                                                            class="img-fluid" style="max-height: 150px;">
                                                    </template>
                                                    <template v-else>{{ question.option_4 }}</template>
                                                </li>
                                                <li :class="{ 'text-success fw-bold': question.answer == '5' }">
                                                    <template v-if="isImage(question.option_5)">
                                                        <img :src="getImageUrl(question.option_5)" alt="Option 5"
                                                            class="img-fluid" style="max-height: 150px;">
                                                    </template>
                                                    <template v-else>{{ question.option_5 }}</template>
                                                </li>
                                            </ol>
                                        </td>
                                        <td class="text-center">
                                            <Link :href="`/admin/exams/${exam.id}/questions/${question.id}/edit`"
                                                class="btn btn-sm btn-info border-0 shadow me-2" type="button"><i
                                                class="fa fa-pencil-alt"></i></Link>
                                            <button @click.prevent="destroy(exam.id, question.id)"
                                                class="btn btn-sm btn-danger border-0">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <Pagination :links="exam.questions.links" align="end" />
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import Pagination from '../../../Components/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
        Pagination,
    },
    props: {
        errors: Object,
        exam: Object,
    },
    setup() {
        const destroy = (exam_id, question_id) => {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak akan dapat mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/admin/exams/${exam_id}/questions/${question_id}/destroy`);
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Soal Ujian Berhasil Dihapus!.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                }
            });
        };

        // Fungsi cek apakah value adalah path gambar berdasarkan ekstensi gambar
        const isImage = (val) => {
            if (!val) return false;
            // cek apakah val adalah path gambar dengan ekstensi umum
            return /\.(jpg|jpeg|png|gif|bmp|svg)$/i.test(val);
        };

        // Fungsi untuk generate URL lengkap gambar jika yang disimpan hanya path relatif
        // Ganti BASE_URL sesuai dengan root folder penyimpanan gambarmu
        const BASE_URL = 'https://cbtmanpematangsiantar.online/storage/'; // contoh

        const getImageUrl = (val) => {
            if (val.startsWith('http')) return val; // kalau sudah URL lengkap
            return BASE_URL + val;
        };

        return {
            destroy,
            isImage,
            getImageUrl,
        };
    },
};
</script>
