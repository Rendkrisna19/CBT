<template>

    <Head>
        <title>Soal dari Lesson - Admin Panel</title>
    </Head>

    <div class="container-fluid mb-5 mt-5">
        <div class="row mb-3">
            <div class="col-md-8">
                <h4>Soal dari Lesson: <strong>{{ lesson.title }}</strong></h4>
            </div>
            <div class="col-md-4 text-end">
                <Link href="/admin/exam-questions" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Kembali
                </Link>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="width:5%">No.</th>
                                        <th>Question</th>
                                        <th>Option 1</th>
                                        <th>Option 2</th>
                                        <th>Option 3</th>
                                        <th>Option 4</th>
                                        <th>Option 5</th>
                                        <th>Answer</th>
                                        <th style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(question, index) in editableQuestions" :key="question.id">
                                        <td class="fw-bold text-center">{{ index + 1 }}</td>
                                        <td>
                                            <input type="text" v-model="question.question"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <input type="text" v-model="question.option_1"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <input type="text" v-model="question.option_2"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <input type="text" v-model="question.option_3"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <input type="text" v-model="question.option_4"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <input type="text" v-model="question.option_5"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <input type="text" v-model="question.answer"
                                                class="form-control form-control-sm" />
                                        </td>
                                        <td>
                                            <button @click="updateQuestion(question)" class="btn btn-sm btn-success">
                                                <i class="fa fa-save"></i> Simpan
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="editableQuestions.length === 0">
                                        <td colspan="9" class="text-center">Tidak ada soal.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, toRefs } from 'vue';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
    },
    props: {
        lesson: Object,
        questions: Array,
    },
    setup(props) {
        // Buat reactive copy dari props.questions supaya bisa diedit
        const state = reactive({
            editableQuestions: props.questions.map(q => ({ ...q })),
        });

        // Fungsi update satu question
        const updateQuestion = (question) => {
            // Validasi minimal: question dan answer tidak boleh kosong
            if (!question.question || !question.answer) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Question dan Answer wajib diisi.',
                });
                return;
            }

            Swal.fire({
                title: 'Yakin ingin memperbarui soal?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, perbarui',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    router.put(`/admin/exam-questions/${question.id}`, {
                        question: question.question,
                        option_1: question.option_1,
                        option_2: question.option_2,
                        option_3: question.option_3,
                        option_4: question.option_4,
                        option_5: question.option_5,
                        answer: question.answer,
                    }, {
                        onSuccess: () => {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Soal berhasil diperbarui.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        },
                        onError: () => {
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat update.',
                                icon: 'error',
                            });
                        }
                    });
                }
            });
        };

        return {
            ...toRefs(state),
            updateQuestion,
        };
    },
};
</script>
