<template>

    <Head>
        <title>Ujian Dengan Nomor Soal : {{ page }} - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="row mb-5">
        <div class="col-md-7">
            <div class="card border-0 shadow">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="mb-0">Soal No. <strong class="fw-bold">{{ page }}</strong></h5>
                        </div>
                        <div>
                            <VueCountdown :time="duration" @progress="handleChangeDuration"
                                @end="showModalEndTimeExam = true" v-slot="{ hours, minutes, seconds }">
                                <span class="badge bg-info p-2"> <i class="fa fa-clock"></i> {{ hours }} jam,
                                    {{ minutes }} menit, {{ seconds }} detik.</span>
                            </VueCountdown>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div v-if="question_active !== null">

                        <div>
                            <div v-if="isImage(question_active.question.question)">
                                <img :src="getImageUrl(question_active.question.question)" alt="Question Image"
                                    style="max-width: 100%; height: auto" />
                            </div>
                            <p v-else v-html="question_active.question.question"></p>
                        </div>

                        <table>
                            <tbody>
                                <tr v-for="(answer, index) in answer_order" :key="index">
                                    <td width="50" style="padding: 10px;">
                                        <button v-if="answer == question_active.answer"
                                            class="btn btn-info btn-sm w-100 shdaow">
                                            {{ options[index] }}
                                        </button>

                                        <button v-else @click.prevent="submitAnswer(
                                            question_active.question.exam.id,
                                            question_active.question.id,
                                            answer
                                        )" class="btn btn-outline-info btn-sm w-100 shdaow">
                                            {{ options[index] }}
                                        </button>
                                    </td>

                                    <td style="padding: 10px;">
                                        <div v-if="isImage(question_active.question['option_' + answer])">
                                            <img :src="getImageUrl(question_active.question['option_' + answer])" alt="Option Image"
                                                style="max-width: 100px; max-height: 100px" />
                                        </div>
                                        <p v-else v-html="question_active.question['option_' + answer]"></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>


                    <div v-else>
                        <div class="alert alert-danger border-0 shadow">
                            <i class="fa fa-exclamation-triangle"></i> Soal Tidak Ditemukan!.
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <div class="text-start">
                            <button v-if="page > 1" @click.prevent="prevPage" type="button"
                                class="btn btn-gray-400 btn-sm btn-block mb-2">Sebelumnya</button>
                        </div>
                        <div class="text-end">
                            <button v-if="page < Object.keys(all_questions).length" @click.prevent="nextPage"
                                type="button" class="btn btn-gray-400 btn-sm">Selanjutnya</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow">
                <div class="card-header text-center">
                    <div class="badge bg-success p-2"> {{ question_answered }} dikerjakan</div>
                </div>
                <div class="card-body" style="height: 330px;overflow-y: auto">

                    <div v-for="(question, index) in all_questions" :key="index">
                        <div width="20%" style="width: 20%; float: left;">
                            <div style="padding: 5px;">

                                <button @click.prevent="clickQuestion(index)" v-if="index + 1 == page"
                                    class="btn btn-gray-400 btn-sm w-100">{{ index + 1 }}</button>

                                <button @click.prevent="clickQuestion(index)"
                                    v-if="index + 1 != page && question.answer == 0"
                                    class="btn btn-outline-info btn-sm w-100">{{ index + 1 }}</button>

                                <button @click.prevent="clickQuestion(index)"
                                    v-if="index + 1 != page && question.answer != 0"
                                    class="btn btn-info btn-sm w-100">{{
                                        index + 1 }}</button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <button @click="showModalEndExam = true" class="btn btn-danger btn-md border-0 shadow w-100">Akhiri
                        Ujian</button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal akhiri ujian -->
    <div v-if="showModalEndExam" class="modal fade" :class="{ 'show': showModalEndExam }" tabindex="-1"
        aria-hidden="true" style="display:block;" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Akhiri Ujian ?</h5>
                </div>
                <div class="modal-body">
                    Setelah mengakhiri ujian, Anda tidak dapat kembali ke ujian ini lagi. Yakin akan mengakhiri ujian?
                </div>
                <div class="modal-footer">
                    <button @click.prevent="endExam" type="button" class="btn btn-primary">Ya, Akhiri</button>
                    <button @click.prevent="showModalEndExam = false" type="button"
                        class="btn btn-secondary">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal waktu ujian berakhir -->
    <div v-if="showModalEndTimeExam" class="modal fade" :class="{ 'show': showModalEndTimeExam }"
        data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" style="display:block;"
        role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Waktu Habis !</h5>
                </div>
                <div class="modal-body">
                    Waktu ujian sudah berakhir!. Klik <strong class="fw-bold">Ya</strong> untuk mengakhiri ujian.
                </div>
                <div class="modal-footer">
                    <button @click.prevent="endExam" type="button" class="btn btn-primary">Ya</button>
                </div>
            </div>
        </div>
    </div>

</template>
<script>
import LayoutStudent from '../../../Layouts/Student.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import VueCountdown from '@chenfengyuan/vue-countdown';
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
    layout: LayoutStudent,
    components: {
        Head,
        Link,
        VueCountdown
    },
    props: {
        id: Number,
        page: Number,
        exam_group: Object,
        all_questions: Array,
        question_answered: Number,
        question_active: Object,
        answer_order: Array,
        duration: Object,
    },
    setup(props) {
        let options = ["A", "B", "C", "D", "E"];
        const counter = ref(0);
        const counterWarnings = ref(0);
        const duration = ref(props.duration.duration);
        const showModalEndExam = ref(false);
        const showModalEndTimeExam = ref(false);

        const handleChangeDuration = () => {
            duration.value -= 1000;
            counter.value++;
            if (duration.value > 0 && counter.value % 10 == 1) {
                axios.put(`/student/exam-duration/update/${props.duration.id}`, {
                    duration: duration.value
                });
            }
        };

        const isNotFullscreen = () => {
            return !document.fullscreenElement &&
                !document.webkitFullscreenElement &&
                !document.mozFullScreenElement &&
                !document.msFullscreenElement;
        };

        const handleFullscreenChange = () => {
            if (isNotFullscreen()) {
                if (counterWarnings.value >= 3) {
                    axios.put(`/student/exam-duration/lock/${props.duration.id}`, {
                        duration: duration.value
                    }).then(() => {
                        router.visit('/student/exam-locked');
                    });
                } else {
                    counterWarnings.value++;
                    Swal.fire({
                        title: 'Peringatan!',
                        html: `Anda sudah keluar dari fullscreen <b>${counterWarnings.value}</b> kali.<br>Keluar lebih dari 3 kali akan mengunci ujian.`,
                        icon: 'warning',
                        confirmButtonText: 'Masuk Lagi ke Fullscreen',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const elem = document.documentElement;
                            if (elem.requestFullscreen) elem.requestFullscreen();
                            else if (elem.webkitRequestFullscreen) elem.webkitRequestFullscreen();
                            else if (elem.mozRequestFullScreen) elem.mozRequestFullScreen();
                            else if (elem.msRequestFullscreen) elem.msRequestFullscreen();
                        }
                    });
                }
            }
        };

        const preventCheating = () => {
            document.addEventListener('contextmenu', e => e.preventDefault());
            document.addEventListener('copy', e => e.preventDefault());
            document.addEventListener('cut', e => e.preventDefault());
            document.addEventListener('paste', e => e.preventDefault());
            document.addEventListener('keydown', e => {
                // Cegah Ctrl+C, Ctrl+V, Ctrl+X, Ctrl+A
                if ((e.ctrlKey || e.metaKey) && ['c', 'v', 'x', 'a'].includes(e.key.toLowerCase())) {
                    e.preventDefault();
                }

                // Cegah PrintScreen
                if (e.key === 'PrintScreen') {
                    e.preventDefault();
                }

                // Cegah F5 dan Ctrl+R
                if (e.key === 'F5' || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'r')) {
                    e.preventDefault();
                }
            });
        };


        const prevPage = () => {
            axios.put(`/student/exam-duration/update/${props.duration.id}`, {
                duration: duration.value
            });
            router.get(`/student/exam/${props.id}/${props.page - 1}`);
        };

        const nextPage = () => {
            axios.put(`/student/exam-duration/update/${props.duration.id}`, {
                duration: duration.value
            });
            router.get(`/student/exam/${props.id}/${props.page + 1}`);
        };

        const clickQuestion = (index) => {
            axios.put(`/student/exam-duration/update/${props.duration.id}`, {
                duration: duration.value
            });
            router.get(`/student/exam/${props.id}/${index + 1}`);
        };

        const submitAnswer = (exam_id, question_id, answer) => {
            router.post('/student/exam-answer', {
                exam_id: exam_id,
                exam_session_id: props.exam_group.exam_session.id,
                question_id: question_id,
                answer: answer,
                duration: duration.value
            });
        };

        const endExam = () => {
            router.post('/student/exam-end', {
                exam_group_id: props.exam_group.id,
                exam_id: props.exam_group.exam.id,
                exam_session_id: props.exam_group.exam_session.id,
            });
            Swal.fire({
                title: 'Success!',
                text: 'Ujian Selesai!.',
                icon: 'success',
                showConfirmButton: false,
                timer: 4000
            });
        };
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
        onMounted(() => {
            // Proteksi copy paste dll
            preventCheating();

            // Deteksi perubahan fullscreen
            document.addEventListener("fullscreenchange", handleFullscreenChange);
            document.addEventListener("webkitfullscreenchange", handleFullscreenChange);
            document.addEventListener("mozfullscreenchange", handleFullscreenChange);
            document.addEventListener("MSFullscreenChange", handleFullscreenChange);

            // Masuk fullscreen saat awal
            const elem = document.documentElement;
            if (elem.requestFullscreen) elem.requestFullscreen();
            else if (elem.webkitRequestFullscreen) elem.webkitRequestFullscreen();
            else if (elem.mozRequestFullScreen) elem.mozRequestFullScreen();
            else if (elem.msRequestFullscreen) elem.msRequestFullscreen();
        });

        onBeforeUnmount(() => {
            document.removeEventListener("fullscreenchange", handleFullscreenChange);
            document.removeEventListener("webkitfullscreenchange", handleFullscreenChange);
            document.removeEventListener("mozfullscreenchange", handleFullscreenChange);
            document.removeEventListener("MSFullscreenChange", handleFullscreenChange);
        });

        return {
            options,
            duration,
            handleChangeDuration,
            showModalEndExam,
            showModalEndTimeExam,
            endExam,
            prevPage,
            nextPage,
            clickQuestion,
            submitAnswer,
            isImage,
            getImageUrl,
        };
    }
}
</script>

<style>
body {
    user-select: none;
    -webkit-user-select: none;
    -ms-user-select: none;
    -moz-user-select: none;
}
</style>



<style></style>