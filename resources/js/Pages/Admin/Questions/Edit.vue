<template>

    <Head>
        <title>Edit Soal Ujian - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-12">
                <Link :href="`/admin/exams/${exam.id}`" class="btn btn-md btn-primary border-0 shadow mb-3">
                <i class="fa fa-long-arrow-alt-left me-2"></i> Kembali
                </Link>
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h5><i class="fa fa-question-circle"></i> Edit Soal Ujian</h5>
                        <hr>
                        <form @submit.prevent="submit" enctype="multipart/form-data">
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                    <tbody>
                                        <!-- Soal -->
                                        <tr>
                                            <td class="fw-bold" style="width:20%">Soal</td>
                                            <td>
                                                <textarea class="form-control mb-2" v-model="form.question" rows="4"
                                                    placeholder="Teks soal (opsional jika pakai gambar)"></textarea>
                                                <input type="file" class="form-control"
                                                    @change="handleFileChange($event, 'question_image')">
                                            </td>
                                        </tr>

                                        <!-- Pilihan A - E -->
                                        <tr v-for="(label, index) in ['A', 'B', 'C', 'D', 'E']" :key="index">
                                            <td class="fw-bold">Pilihan {{ label }}</td>
                                            <td>
                                                <textarea class="form-control mb-2"
                                                    v-model="form[`option_${index + 1}`]" rows="3"
                                                    :placeholder="`Teks pilihan ${label} (opsional jika pakai gambar)`"></textarea>
                                                <input type="file" class="form-control"
                                                    @change="handleFileChange($event, `option_${index + 1}_image`)">
                                            </td>
                                        </tr>

                                        <!-- Jawaban Benar -->
                                        <tr>
                                            <td class="fw-bold">Jawaban Benar</td>
                                            <td>
                                                <select class="form-control" v-model="form.answer">
                                                    <option value="1">A</option>
                                                    <option value="2">B</option>
                                                    <option value="3">C</option>
                                                    <option value="4">D</option>
                                                    <option value="5">E</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <button type="submit" class="btn btn-md btn-primary border-0 shadow me-2">Simpan</button>
                            <button type="reset" class="btn btn-md btn-warning border-0 shadow">Reset</button>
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
    components: { Head, Link },
    props: {
        errors: Object,
        exam: Object,
        question: Object,
    },
    setup(props) {
        const form = reactive({
            question: props.question.question,
            option_1: props.question.option_1,
            option_2: props.question.option_2,
            option_3: props.question.option_3,
            option_4: props.question.option_4,
            option_5: props.question.option_5,
            answer: props.question.answer,
            question_image: null,
            option_1_image: null,
            option_2_image: null,
            option_3_image: null,
            option_4_image: null,
            option_5_image: null,
        });

        const handleFileChange = (event, field) => {
            form[field] = event.target.files[0];
        };

        const submit = () => {
            const formData = new FormData();
            formData.append('question', form.question);
            formData.append('option_1', form.option_1);
            formData.append('option_2', form.option_2);
            formData.append('option_3', form.option_3);
            formData.append('option_4', form.option_4);
            formData.append('option_5', form.option_5);
            formData.append('answer', form.answer);

            if (form.question_image) formData.append('question_image', form.question_image);
            if (form.option_1_image) formData.append('option_1_image', form.option_1_image);
            if (form.option_2_image) formData.append('option_2_image', form.option_2_image);
            if (form.option_3_image) formData.append('option_3_image', form.option_3_image);
            if (form.option_4_image) formData.append('option_4_image', form.option_4_image);
            if (form.option_5_image) formData.append('option_5_image', form.option_5_image);

            // Method spoofing karena FormData tidak mendukung PUT
            formData.append('_method', 'PUT');

            router.post(`/admin/exams/${props.exam.id}/questions/${props.question.id}/update`, formData, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Soal Ujian Berhasil Diupdate!',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        };


        return {
            form,
            submit,
            handleFileChange,
        };
    }
}
</script>

<style scoped>
textarea.form-control {
    resize: vertical;
}
</style>
