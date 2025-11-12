<template>
    <Head>
        <title>Siswa - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <!-- Tombol Tambah & Import -->
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-5 col-12 mb-2">
                        <div class="row">
                            <div class="col-md-6 col-12 mb-2">
                                <Link href="/admin/students/create" class="btn btn-md btn-primary border-0 shadow w-100">
                                    <i class="fa fa-plus-circle"></i> Tambah
                                </Link>
                            </div>
                            <div class="col-md-6 col-12 mb-2">
                                <Link href="/admin/students/import" class="btn btn-md btn-success border-0 shadow w-100 text-white">
                                    <i class="fa fa-file-excel"></i> Import
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 col-12 mb-2">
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

        <!-- Tabel -->
        <div class="row">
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
                                        <th class="border-0">Nisn</th>
                                        <th class="border-0">Nama</th>
                                        <th class="border-0">Kelas</th>
                                        <th class="border-0">Jenis Kelamin</th>
                                        <th class="border-0">Password</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(student, index) in students.data" :key="student.id">
                                        <td class="text-center">
                                            <input type="checkbox" :value="student.id" v-model="selectedIds">
                                        </td>
                                        <td class="fw-bold text-center">
                                            {{ ++index + (students.current_page - 1) * students.per_page }}
                                        </td>
                                        <td>{{ student.nisn }}</td>
                                        <td>{{ student.name }}</td>
                                        <td class="text-center">{{ student.classroom.title }}</td>
                                        <td class="text-center">{{ student.gender }}</td>
                                        <td>{{ student.password }}</td>
                                        <td class="text-center">
                                            <Link :href="`/admin/students/${student.id}/edit`" class="btn btn-sm btn-info border-0 shadow me-2">
                                                <i class="fa fa-pencil-alt"></i>
                                            </Link>
                                            <button @click.prevent="destroy(student.id)" class="btn btn-sm btn-danger border-0 me-2">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                            <button @click.prevent="resetPassword(student.id)" class="btn btn-sm btn-warning border-0">
                                                <i class="fa fa-key"></i> Reset
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <Pagination :links="students.links" align="end" />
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
        students: Object,
    },
    setup(props) {
        const search = ref(new URL(document.location).searchParams.get('q') || '');

        // ✅ Ambil ID yang sudah terpilih dari localStorage
        const selectedIds = ref(JSON.parse(localStorage.getItem('selectedStudentIds')) || []);
        const selectAll = ref(false);

        const handleSearch = () => {
            router.get('/admin/students', {
                q: search.value,
            });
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
                    router.delete(`/admin/students/${id}`);
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Siswa berhasil dihapus!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                }
            });
        };

        const toggleAll = () => {
            const currentPageIds = props.students.data.map(student => student.id);

            if (selectAll.value) {
                // Gabungkan ID saat ini ke selectedIds (hindari duplikat)
                selectedIds.value = Array.from(new Set([...selectedIds.value, ...currentPageIds]));
            } else {
                // Hapus ID dari halaman saat ini
                selectedIds.value = selectedIds.value.filter(id => !currentPageIds.includes(id));
            }

            localStorage.setItem('selectedStudentIds', JSON.stringify(selectedIds.value));
        };

        const deleteSelected = () => {
            Swal.fire({
                title: 'Hapus Beberapa Siswa?',
                text: `Akan menghapus ${selectedIds.value.length} siswa.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.post('/admin/students/mass-delete', {
                        ids: selectedIds.value
                    }, {
                        onSuccess: () => {
                            selectedIds.value = [];
                            localStorage.removeItem('selectedStudentIds');
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Beberapa siswa telah dihapus.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    });
                }
            });
        };

        const resetPassword = (id) => {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Password akan direset ke 'reset123'!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, reset sekarang!'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.put(`/admin/students/${id}/reset-password`, {}, {
                        onSuccess: () => {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Password telah direset ke "reset123".',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                            });
                        }
                    });
                }
            });
        };

        // Simpan perubahan selectedIds ke localStorage
        watch(selectedIds, (newVal) => {
            localStorage.setItem('selectedStudentIds', JSON.stringify(newVal));
        }, { deep: true });

        return {
            search,
            handleSearch,
            destroy,
            selectedIds,
            selectAll,
            toggleAll,
            deleteSelected,
            resetPassword,
        };
    }
};
</script>

<style scoped></style>
