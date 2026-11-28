<script setup>
import Layout from '../../Layouts/App.vue'
import { Link, router } from '@inertiajs/vue3'

// Props posts berisi daftar postingan yang dikirim controller ke halaman ini.
defineProps({
    posts: Array
})

// Fungsi hapus data post menggunakan method spoofing (_method: 'DELETE')
function deletePost(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        router.post(`/posts/${id}`, {
            _method: 'DELETE'
        })
    }
}
</script>

<template>
    <Layout>
        <div class="mt-5">
            <!-- Alert Flash Message -->
            <div v-if="$page.props.flash?.message" class="alert alert-success" role="alert">
                {{ $page.props.flash.message }}
            </div>

            <div class="mb-3">
                <Link href="/posts/create" class="btn btn-md btn-primary">TAMBAH DATA</Link>
            </div>

            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th scope="col">TITLE</th>
                                <th scope="col">CONTENT</th>
                                <th scope="col" class="text-center" style="width: 20%">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="post in posts" :key="post.id">
                                <td>{{ post.title }}</td>
                                <td>{{ post.content }}</td>
                                <td class="text-center">
                                    <!-- Tombol Edit -->
                                    <Link :href="`/posts/${post.id}/edit`" class="btn btn-sm btn-primary me-2">EDIT</Link>

                                    <!-- Tombol Delete menggunakan tag <button> -->
                                    <button @click="deletePost(post.id)" class="btn btn-sm btn-danger">DELETE</button>
                                </td>
                            </tr>
                            <tr v-if="!posts || posts.length === 0">
                                <td colspan="3" class="text-center">Data Belum Tersedia.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </Layout>
</template>