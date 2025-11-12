<template>
    <Head>
        <title>Ujian - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-3 col-12 mb-2">
                        <Link href="/admin/exams/create" class="btn btn-md btn-primary border-0 shadow w-100" type="button">
                            <i class="fa fa-plus-circle"></i> Tambah
                        </Link>
                    </div>
                    <div class="col-md-9 col-12 mb-2">
                        <form @submit.prevent="handleSearch">
                            <div class="input-group">
                                <input type="text" class="form-control border-0 shadow" v-model="search" placeholder="masukkan kata kunci dan enter...">
                                <span class="input-group-text border-0 shadow">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Mass Delete -->
        <div class="row mt-3">
            <div class="col-md-12">
                <button @click="deleteSelected" class="btn btn-danger mb-2" :disabled="selectedIds.length === 0">
                    <i class="fa fa-trash"></i> Hapus Terpilih
                </button>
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
                                        <th class="border-0 rounded-start" style="width:3%">
                                            <input type="checkbox" v-model="selectAll" @change="toggleAll">
                                        </th>
                                        <th class="border-0" style="width:5%">No.</th>
                                        <th class="border-0">Ujian</th>
                                        <th class="border-0">Pelajaran</th>
                                        <th class="border-0">Kelas</th>
                                        <th class="border-0">Jumlah Soal</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(exam, index) in exams.data" :key="exam.id">
                                        <td class="text-center">
                                            <input type="checkbox" :value="exam.id" v-model="selectedIds">
                                        </td>
                                        <td class="fw-bold text-center">
                                            {{ index + 1 + (exams.current_page - 1) * exams.per_page }}
                                        </td>
                                        <td>{{ exam.title }}</td>
                                        <td>{{ exam.lesson.title }}</td>
                                        <td class="text-center">{{ exam.classroom.title }}</td>
                                        <td class="text-center">{{ exam.questions.length }}</td>
                                        <td class="text-center">
                                            <Link :href="`/admin/exams/${exam.id}`" class="btn btn-sm btn-primary border-0 shadow me-2" type="button">
                                                <i class="fa fa-plus-circle"></i>
                                            </Link>
                                            <Link :href="`/admin/exams/${exam.id}/edit`" class="btn btn-sm btn-info border-0 shadow me-2" type="button">
                                                <i class="fa fa-pencil-alt"></i>
                                            </Link>
                                            <button @click.prevent="destroy(exam.id)" class="btn btn-sm btn-danger border-0">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="exams.links" align="end" />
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
import { ref, watch } from 'vue';
import Swal from 'sweetalert2';

export default {
    layout: LayoutAdmin,
    components: {
        Head,
        Link,
        Pagination
    },
    props: {
        exams: Object,
    },
    setup(props) {
        const search = ref(new URL(document.location).searchParams.get('q') || '');

        // Ambil ID yang sudah terpilih dari localStorage
        const selectedIds = ref(JSON.parse(localStorage.getItem('selectedExamIds')) || []);
        const selectAll = ref(false);

        const handleSearch = () => {
            router.get('/admin/exams', { q: search.value });
        };

        const destroy = (id) => {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak akan dapat mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.delete(`/admin/exams/${id}`);
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Ujian berhasil dihapus!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                }
            });
        };

        const toggleAll = () => {
            const currentPageIds = props.exams.data.map(exam => exam.id);
            if (selectAll.value) {
                // Tambahkan semua ID halaman saat ini ke selectedIds tanpa duplikat
                selectedIds.value = Array.from(new Set([...selectedIds.value, ...currentPageIds]));
            } else {
                // Hapus ID halaman saat ini dari selectedIds
                selectedIds.value = selectedIds.value.filter(id => !currentPageIds.includes(id));
            }
            localStorage.setItem('selectedExamIds', JSON.stringify(selectedIds.value));
        };

        const deleteSelected = () => {
            Swal.fire({
                title: 'Hapus Beberapa Ujian?',
                text: `Akan menghapus ${selectedIds.value.length} ujian.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.post('/admin/exams/mass-delete', {
                        ids: selectedIds.value
                    }, {
                        onSuccess: () => {
                            selectedIds.value = [];
                            localStorage.removeItem('selectedExamIds');
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Beberapa ujian telah dihapus.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    });
                }
            });
        };

        // Simpan selectedIds ke localStorage saat berubah
        watch(selectedIds, (newVal) => {
            localStorage.setItem('selectedExamIds', JSON.stringify(newVal));
        }, { deep: true });

        // Watch selectedIds untuk update selectAll checkbox otomatis
        watch(() => props.exams.data, () => {
            // Reset selectAll ketika data berubah
            const currentPageIds = props.exams.data.map(exam => exam.id);
            selectAll.value = currentPageIds.every(id => selectedIds.value.includes(id)) && currentPageIds.length > 0;
        }, { immediate: true });

        watch(selectedIds, () => {
            const currentPageIds = props.exams.data.map(exam => exam.id);
            selectAll.value = currentPageIds.length > 0 && currentPageIds.every(id => selectedIds.value.includes(id));
        });

        return {
            search,
            handleSearch,
            destroy,
            selectedIds,
            selectAll,
            toggleAll,
            deleteSelected,
        };
    }
};
</script>

<style scoped>
</style>
