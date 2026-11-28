<script setup>
// Library Vue dan Inertia di-import di bagian atas komponen.
import { reactive } from 'vue'
import { router } from '@inertiajs/vue3'
import Layout from '../../Layouts/App.vue'

// Props menerima pesan kesalahan validasi dari controller Laravel.
defineProps({
    errors: Object
})

// State menyimpan nilai judul dan isi yang diketik pengguna.
const post = reactive({
    title: '',
    content: ''
})

// Mengirim data form ke route POST /posts untuk disimpan.
function storePost() {
    router.post('/posts', post)
}
</script>

<template>
    <Layout>
        <div class="card border-0 rounded shadow">
            <div class="card-body">
                <h4>TAMBAH POST</h4>
                <hr>
                <form @submit.prevent="storePost">
                    <div class="mb-3">
                        <label class="form-label">TITLE POST</label>
                        <input type="text" class="form-control" v-model="post.title" placeholder="Masukkan Title Post">
                        <div v-if="errors?.title" class="mt-2 alert alert-danger">
                            {{ errors.title }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">CONTENT</label>
                        <textarea class="form-control" rows="5" v-model="post.content"
                            placeholder="Masukkan Content Post"></textarea>
                        <div v-if="errors?.content" class="mt-2 alert alert-danger">
                            {{ errors.content }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-md shadow-sm me-2">SIMPAN</button>
                        <button type="reset" class="btn btn-warning btn-md shadow-sm">RESET</button>
                    </div>
                </form>
            </div>
        </div>
    </Layout>
</template>