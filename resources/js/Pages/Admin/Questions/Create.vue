<template>
    <Head>
        <title>Tambah Soal Ujian - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-12">
                <Link :href="`/admin/exams/${exam.id}`" class="btn btn-md btn-primary border-0 shadow mb-3" type="button">
                    <i class="fa fa-long-arrow-alt-left me-2"></i> Kembali
                </Link>
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h5><i class="fa fa-question-circle"></i> Tambah Soal Ujian</h5>
                        <hr>
                        <form @submit.prevent="submit">
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                    <tbody>
                                        <!-- Soal -->
                                        <tr>
                                            <td class="fw-bold">Tipe Soal</td>
                                            <td>
                                                <select v-model="form.question_type" class="form-control">
                                                    <option value="text">Teks</option>
                                                    <option value="image">Gambar</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Soal</td>
                                            <td>
                                                <div v-if="form.question_type === 'text'">
                                                    <textarea class="form-control" v-model="form.question" rows="4"></textarea>
                                                </div>
                                                <div v-else>
                                                    <input type="file" @change="handleImage($event, 'question')" class="form-control">
                                                    <div v-if="preview.question" class="mt-2">
                                                        <img :src="preview.question" class="img-fluid rounded shadow" style="max-height: 200px;">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Pilihan -->
                                        <template v-for="(label, index) in ['A', 'B', 'C', 'D', 'E']" :key="index">
                                            <tr>
                                                <td class="fw-bold">Tipe Pilihan {{ label }}</td>
                                                <td>
                                                    <select v-model="form[`option_${index+1}_type`]" class="form-control">
                                                        <option value="text">Teks</option>
                                                        <option value="image">Gambar</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Pilihan {{ label }}</td>
                                                <td>
                                                    <div v-if="form[`option_${index+1}_type`] === 'text'">
                                                        <textarea class="form-control" v-model="form[`option_${index+1}`]" rows="3"></textarea>
                                                    </div>
                                                    <div v-else>
                                                        <input type="file" @change="handleImage($event, `option_${index+1}`)" class="form-control">
                                                        <div v-if="preview[`option_${index+1}`]" class="mt-2">
                                                            <img :src="preview[`option_${index+1}`]" class="img-fluid rounded shadow" style="max-height: 150px;">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>

                                        <!-- Jawaban -->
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
import { reactive, ref } from 'vue';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: { Head, Link },

    props: {
        errors: Object,
        exam: Object,
    },

    setup(props) {
        const form = reactive({
            question_type: 'text',
            question: '',
            question_image: null,
            option_1_type: 'text',
            option_2_type: 'text',
            option_3_type: 'text',
            option_4_type: 'text',
            option_5_type: 'text',
            option_1: '',
            option_2: '',
            option_3: '',
            option_4: '',
            option_5: '',
            option_1_image: null,
            option_2_image: null,
            option_3_image: null,
            option_4_image: null,
            option_5_image: null,
            answer: '',
        });

        const preview = reactive({
            question: null,
            option_1: null,
            option_2: null,
            option_3: null,
            option_4: null,
            option_5: null,
        });

        const handleImage = (event, field) => {
            const file = event.target.files[0];
            if (file) {
                if (field === 'question') {
                    form.question_image = file;
                } else {
                    form[`${field}_image`] = file;
                }
                preview[field] = URL.createObjectURL(file);
            }
        };

        const submit = () => {
            const data = new FormData();
            data.append('question_type', form.question_type);
            if (form.question_type === 'text') {
                data.append('question', form.question);
            } else {
                data.append('question_image', form.question_image);
            }

            for (let i = 1; i <= 5; i++) {
                data.append(`option_${i}_type`, form[`option_${i}_type`]);
                if (form[`option_${i}_type`] === 'text') {
                    data.append(`option_${i}`, form[`option_${i}`]);
                } else {
                    data.append(`option_${i}_image`, form[`option_${i}_image`]);
                }
            }

            data.append('answer', form.answer);

            router.post(`/admin/exams/${props.exam.id}/questions/store`, data, {
                forceFormData: true,
                onSuccess: () => {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Soal Ujian Berhasil Disimpan!',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 2000
                    });
                },
            });
        };

        return {
            form,
            preview,
            handleImage,
            submit,
        };
    }
}
</script>

<style scoped>
/* Tambahan styling jika diperlukan */
</style>
