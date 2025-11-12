<template>

    <Head>
        <title>Import Soal Ujian - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-12">
                <Link :href="`/admin/exams/${exam.id}`" class="btn btn-md btn-primary border-0 shadow mb-3 me-3"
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
                        <h5><i class="fa fa-question-circle"></i> Import Soal</h5>
                        <hr>
                        <form @submit.prevent="submit">

                            <div class="mb-4">
                                <label>File Excel</label>
                                <input type="file" class="form-control" @input="form.excelFile = $event.target.files[0]"
                                    accept=".xls, .xlsx">
                                <div v-if="errors.excelFile" class="alert alert-danger mt-2">
                                    {{ errors.excelFile }}
                                </div>
                            </div>

                            <div class="mb-4">
                                <label>File Word</label>
                                <input type="file" class="form-control" @input="form.wordFile = $event.target.files[0]"
                                    accept=".docx">
                                <div v-if="errors.wordFile" class="alert alert-danger mt-2">
                                    {{ errors.wordFile }}
                                </div>
                            </div>

                            <button type="submit" class="btn btn-md btn-primary border-0 shadow me-2">Upload</button>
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
    components: {
        Head,
        Link
    },
    props: {
        errors: Object,
        exam: Object,
    },
    setup(props) {
        const form = reactive({
            excelFile: '',
            wordFile: '',
        });

        const submit = () => {
            const data = new FormData();
            if (form.excelFile) data.append('file', form.excelFile);
            if (form.wordFile) data.append('file', form.wordFile);

            router.post(`/admin/exams/${props.exam.id}/questions/import`, data, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Import Soal Ujian Berhasil Disimpan!',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 2000
                    });
                },
            });
        };

        return {
            form,
            submit
        };
    }
}
</script>
