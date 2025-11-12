<template>
    <Head>
        <title>Mata Pelajaran - CBT MAN Pematangsiantar</title>
    </Head>
    <div class="container-fluid mb-5 mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-3 col-12 mb-2">
                        <Link href="/admin/lessons/create" class="btn btn-md btn-primary border-0 shadow w-100" type="button">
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
                                        <th class="border-0">Nama Mata Pelajaran</th>
                                        <th class="border-0 rounded-end" style="width:15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(lesson, index) in lessons.data" :key="lesson.id">
                                        <td class="text-center">
                                            <input type="checkbox" :value="lesson.id" v-model="selectedIds">
                                        </td>
                                        <td class="fw-bold text-center">
                                            {{ index + 1 + (lessons.current_page - 1) * lessons.per_page }}
                                        </td>
                                        <td>{{ lesson.title }}</td>
                                        <td class="text-center">
                                            <Link :href="`/admin/lessons/${lesson.id}/edit`" class="btn btn-sm btn-info border-0 shadow me-2" type="button"><i class="fa fa-pencil-alt"></i></Link>
                                            <button @click.prevent="destroy(lesson.id)" class="btn btn-sm btn-danger border-0"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <Pagination :links="lessons.links" align="end" />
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
            lessons: Object,
        },
        setup(props) {
            const search = ref(new URL(document.location).searchParams.get('q') || '');

            const selectedIds = ref(JSON.parse(localStorage.getItem('selectedLessonIds')) || []);
            const selectAll = ref(false);

            const handleSearch = () => {
                router.get('/admin/lessons', { q: search.value });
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
                        router.delete(`/admin/lessons/${id}`);
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Mata pelajaran berhasil dihapus!',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    }
                });
            };

            const toggleAll = () => {
                const currentPageIds = props.lessons.data.map(l => l.id);
                if (selectAll.value) {
                    selectedIds.value = Array.from(new Set([...selectedIds.value, ...currentPageIds]));
                } else {
                    selectedIds.value = selectedIds.value.filter(id => !currentPageIds.includes(id));
                }
                localStorage.setItem('selectedLessonIds', JSON.stringify(selectedIds.value));
            };

            const deleteSelected = () => {
                Swal.fire({
                    title: 'Hapus Beberapa Mata Pelajaran?',
                    text: `Akan menghapus ${selectedIds.value.length} mata pelajaran.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        router.post('/admin/lessons/mass-delete', {
                            ids: selectedIds.value
                        }, {
                            onSuccess: () => {
                                selectedIds.value = [];
                                localStorage.removeItem('selectedLessonIds');
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: 'Beberapa mata pelajaran telah dihapus.',
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false,
                                });
                            }
                        });
                    }
                });
            };

            watch(selectedIds, (newVal) => {
                localStorage.setItem('selectedLessonIds', JSON.stringify(newVal));
            }, { deep: true });

            watch(() => props.lessons.data, () => {
                const currentPageIds = props.lessons.data.map(l => l.id);
                selectAll.value = currentPageIds.every(id => selectedIds.value.includes(id)) && currentPageIds.length > 0;
            }, { immediate: true });

            watch(selectedIds, () => {
                const currentPageIds = props.lessons.data.map(l => l.id);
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
