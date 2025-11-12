<template>

    <Head>
        <title>Tambah Exam Question - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-12">
                <Link href="/admin/exam-questions" class="btn btn-md btn-primary border-0 shadow mb-3 me-3"
                    type="button"><i class="fa fa-long-arrow-alt-left me-2"></i> Kembali</Link>
                <a href="/assets/excel/questions.xls" target="_blank"
                    class="btn btn-md btn-success border-0 shadow mb-3 text-white me-2" type="button">
                    <i class="fa fa-file-excel me-2"></i> Contoh Format Excel
                </a>
                <a href="/assets/word/Pertanyaan.docx" target="_blank"
                    class="btn btn-md btn-success border-0 shadow mb-3 text-white" type="button">
                    <i class="fa fa-file-excel me-2"></i> Contoh Format Word
                </a>
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h5><i class="fa fa-edit"></i> Tambah Exam Question</h5>
                        <hr>
                        <form @submit.prevent="submit">

                            <div class="mb-4">
                                <label>Mata Pelajaran</label>
                                <select class="form-select" v-model="form.lesson_id" required>
                                    <option value="" disabled>Pilih Mata Pelajaran</option>
                                    <option v-for="(lesson, index) in lessons" :key="index" :value="lesson.id">
                                        {{ lesson.title }}
                                    </option>
                                </select>
                                <div v-if="errors.lesson_id" class="alert alert-danger mt-2">
                                    {{ errors.lesson_id }}
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="mb-4">
                                    <label>File Excel</label>
                                    <input type="file" class="form-control"
                                        @input="form.excelFile = $event.target.files[0]" accept=".xls, .xlsx">
                                    <div v-if="errors.excelFile" class="alert alert-danger mt-2">
                                        {{ errors.excelFile }}
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label>File Word</label>
                                    <input type="file" class="form-control"
                                        @input="form.wordFile = $event.target.files[0]" accept=".docx">
                                    <div v-if="errors.wordFile" class="alert alert-danger mt-2">
                                        {{ errors.wordFile }}
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-md btn-primary border-0 shadow me-2">Simpan</button>
                            <button type="reset" @click="resetForm"
                                class="btn btn-md btn-warning border-0 shadow">Reset</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
        lessons: Array,   // Array dari server, berisi mata pelajaran
        questions: Array, // Array dari server, berisi daftar soal
    },

    setup() {
        const form = reactive({
            lesson_id: '',
            question_ids: [],  // array untuk multiple select soal
        });

        const submit = () => {
            const payload = new FormData();
            payload.append('lesson_id', form.lesson_id);
            if (form.excelFile) {
                payload.append('excelFile', form.excelFile);
            }
            if (form.wordFile) {
                payload.append('wordFile', form.wordFile);
            }

            router.post('/admin/exam-questions/import', payload, {
                forceFormData: true,
                onSuccess: () => {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Exam Questions berhasil diimpor dan disimpan.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                }
            });
        };


        const resetForm = () => {
            form.lesson_id = '';
            form.question_ids = [];
        };

        return {
            form,
            submit,
            resetForm,
        };
    }
}
</script>

<style>
/* Kosong dulu, bisa kamu tambah styling jika perlu */
</style>
