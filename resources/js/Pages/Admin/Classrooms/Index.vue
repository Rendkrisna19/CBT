<template>
    <Head>
        <title>Kelas - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-3 col-12 mb-2">
                        <Link href="/admin/classrooms/create" class="btn btn-md btn-primary border-0 shadow w-100" type="button"><i
                            class="fa fa-plus-circle"></i>
                        Tambah</Link>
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
                                        <th class="border-0">Nama Kelas</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(classroom, index) in classrooms.data" :key="classroom.id">
                                        <td class="text-center">
                                            <input type="checkbox" :value="classroom.id" v-model="selectedIds">
                                        </td>
                                        <td class="fw-bold text-center">
                                            {{ index + 1 + (classrooms.current_page - 1) * classrooms.per_page }}
                                        </td>
                                        <td>{{ classroom.title }}</td>
                                        <td class="text-center">
                                            <Link :href="`/admin/classrooms/${classroom.id}/edit`" class="btn btn-sm btn-info border-0 shadow me-2" type="button"><i class="fa fa-pencil-alt"></i></Link>
                                            <button @click.prevent="destroy(classroom.id)" class="btn btn-sm btn-danger border-0"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <Pagination :links="classrooms.links" align="end" />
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
            classrooms: Object,
        },
        setup(props) {
            const search = ref(new URL(document.location).searchParams.get('q') || '');

            // State selectedIds dan selectAll
            const selectedIds = ref(JSON.parse(localStorage.getItem('selectedClassroomIds')) || []);
            const selectAll = ref(false);

            const handleSearch = () => {
                router.get('/admin/classrooms', { q: search.value });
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
                        router.delete(`/admin/classrooms/${id}`);
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Kelas berhasil dihapus!',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    }
                });
            };

            const toggleAll = () => {
                const currentPageIds = props.classrooms.data.map(c => c.id);
                if (selectAll.value) {
                    // Tambahkan semua ID halaman saat ini ke selectedIds tanpa duplikat
                    selectedIds.value = Array.from(new Set([...selectedIds.value, ...currentPageIds]));
                } else {
                    // Hapus ID halaman saat ini dari selectedIds
                    selectedIds.value = selectedIds.value.filter(id => !currentPageIds.includes(id));
                }
                localStorage.setItem('selectedClassroomIds', JSON.stringify(selectedIds.value));
            };

            const deleteSelected = () => {
                Swal.fire({
                    title: 'Hapus Beberapa Kelas?',
                    text: `Akan menghapus ${selectedIds.value.length} kelas.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        router.post('/admin/classrooms/mass-delete', {
                            ids: selectedIds.value
                        }, {
                            onSuccess: () => {
                                selectedIds.value = [];
                                localStorage.removeItem('selectedClassroomIds');
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: 'Beberapa kelas telah dihapus.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false,
                                });
                            }
                        });
                    }
                });
            };

            // Watch untuk simpan selectedIds ke localStorage
            watch(selectedIds, (newVal) => {
                localStorage.setItem('selectedClassroomIds', JSON.stringify(newVal));
            }, { deep: true });

            // Watch classrooms.data untuk update selectAll
            watch(() => props.classrooms.data, () => {
                const currentPageIds = props.classrooms.data.map(c => c.id);
                selectAll.value = currentPageIds.every(id => selectedIds.value.includes(id)) && currentPageIds.length > 0;
            }, { immediate: true });

            // Watch selectedIds untuk update selectAll secara otomatis
            watch(selectedIds, () => {
                const currentPageIds = props.classrooms.data.map(c => c.id);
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
