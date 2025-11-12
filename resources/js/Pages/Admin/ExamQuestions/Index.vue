<template>

    <Head>
        <title>Exam Questions - Admin Panel</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-3 col-12 mb-2">
                        <Link href="/admin/exam-questions/create" class="btn btn-md btn-primary border-0 shadow w-100"
                            type="button">
                        <i class="fa fa-plus-circle"></i> Tambah
                        </Link>
                    </div>
                    <div class="col-md-7 col-12 mb-2">
                        <form @submit.prevent="handleSearch">
                            <div class="input-group">
                                <input type="text" class="form-control border-0 shadow" v-model="search"
                                    placeholder="masukkan kata kunci dan enter...">
                                <span class="input-group-text border-0 shadow">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-1">
            <div class="col-md-12">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                <thead class="thead-dark">
                                    <tr class="border-0">
                                        <th class="border-0 rounded-start" style="width:5%">No.</th>
                                        <th class="border-0">Question</th>
                                        <th class="border-0">Lesson</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in uniqueLessons" :key="item.id">
                                        <td class="fw-bold text-center">
                                            {{ index + 1 }}
                                        </td>
                                        <td>{{ item.question && item.question.question ? item.question.question.slice(0, 20) + (item.question.question.length > 20 ? '...' : '') : '-' }}</td>
                                        <td>{{ item.lesson ? item.lesson.title : '-' }}</td>
                                        <td class="text-center">
                                            <Link :href="`/admin/exam-questions/${item.lesson_id}/show`"
                                                class="btn btn-sm btn-info border-0 shadow me-2" type="button">
                                            <i class="fa fa-eye"></i>
                                            </Link>
                                            <button @click.prevent="deleteItem(item.grouping_id)"
                                                class="btn btn-sm btn-danger border-0">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="uniqueLessons.length === 0">
                                        <td colspan="6" class="text-center">Tidak ada data.</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <Pagination :links="examQuestions.links" align="end" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from '../../../Layouts/Admin.vue';
import Pagination from '../../../Components/Pagination.vue';
import {
    Head,
    Link,
    router
} from '@inertiajs/vue3';
import { ref } from 'vue';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
        Pagination,
    },
    props: {
        examQuestions: Object,
    },
    computed: {
        uniqueLessons() {
            const seen = new Set();
            // filter data supaya hanya 1 per lesson_id
            return this.examQuestions.data.filter(item => {
                if (!item.lesson) return false; // skip kalau lesson tidak ada
                if (seen.has(item.lesson.id)) {
                    return false; // sudah ada, skip
                } else {
                    seen.add(item.lesson.id);
                    return true; // baru, tampilkan
                }
            });
        }
    },
    setup() {
        const search = ref('' || (new URL(document.location)).searchParams.get('q'));

        const handleSearch = () => {
            router.get('/admin/exam-questions', { q: search.value });
        };

        const deleteItem = (grouping_id) => {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Grup soal akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/admin/exam-questions/group/${grouping_id}`, {
                        onSuccess: () => {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Grup soal berhasil dihapus.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    });
                }
            });
        };


        return {
            search,
            handleSearch,
            deleteItem,
        };
    }
};
</script>
