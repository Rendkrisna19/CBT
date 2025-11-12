<template>
    <Head>
        <title>Daftar Siswa Terkunci - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="row justify-content-end mb-3">
                    <div class="col-md-5 col-12">
                        <form @submit.prevent="handleSearch">
                            <div class="input-group">
                                <input type="text" class="form-control border-0 shadow" v-model="search" placeholder="Cari nama siswa...">
                                <span class="input-group-text border-0 shadow">
                                    <i class="fa fa-search"></i>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Daftar Siswa Terkunci</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-centered table-nowrap mb-0 rounded">
                                <thead class="thead-dark">
                                    <tr class="border-0">
                                        <th class="border-0 rounded-start" style="width:5%">No.</th>
                                        <th class="border-0">Nama Siswa</th>
                                        <th class="border-0">Kelas</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(student, index) in locked_students.data" :key="student.id">
                                        <td class="fw-bold text-center">
                                            {{ index + 1 + (locked_students.current_page - 1) * locked_students.per_page }}
                                        </td>
                                        <td>{{ student.student?.name ?? '-' }}</td>
                                        <td>{{ student.exam_session?.exam?.classroom?.title ?? '-' }}</td>
                                        <td class="text-center">
                                            <button @click.prevent="unlockStudent(student.id)" class="btn btn-sm btn-success border-0 shadow me-2">
                                                <i class="fa fa-unlock-alt"></i> Buka Kunci
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="locked_students.links" align="end" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import LayoutAdmin from '@/Layouts/Admin.vue';
import { ref } from 'vue';
import { router, Head } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import Pagination from '@/Components/Pagination.vue';

defineOptions({ layout: LayoutAdmin });

const props = defineProps({
    locked_students: Object
});

const search = ref((new URL(document.location)).searchParams.get('q') || '');

const handleSearch = () => {
    router.get('/admin/locked-students', {
        q: search.value,
    }, {
        preserveScroll: true,
        preserveState: true,
    });
};

const unlockStudent = (id) => {
    Swal.fire({
        title: 'Yakin ingin membuka kunci siswa ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, buka kunci',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.put(`/admin/locked-students/unlock/${id}`, {}, {
                onSuccess: () => {
                    Swal.fire('Berhasil!', 'Siswa berhasil di-unlock.', 'success');
                },
                onError: () => {
                    Swal.fire('Gagal', 'Terjadi kesalahan saat membuka kunci.', 'error');
                }
            });
        }
    });
};
</script>
