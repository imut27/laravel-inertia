<script setup>
import { reactive } from 'vue'
import { router } from '@inertiajs/vue3'
import Layout from '../../Layouts/App.vue'

// Props menerima data postingan dan pesan kesalahan dari Controller.
const props = defineProps({
    post: Object,
    errors: Object
})

// Inisialisasi state form menggunakan optional chaining (?.)
const form = reactive({
    title: props.post?.title || '',
    content: props.post?.content || ''
})

// Fungsi untuk mengirim pembaruan data
function updatePost() {
    // Pastikan ID tersedia sebelum mengirimkan request
    if (!props.post?.id) {
        alert('ID Post tidak ditemukan. Silakan muat ulang halaman.')
        return
    }

    // Menggunakan POST dengan _method: 'PUT' untuk kestabilan request di Laravel/Inertia
    router.post(`/posts/${props.post.id}`, {
        _method: 'PUT',
        title: form.title,
        content: form.content
    })
}
</script>

<template>
    <Layout>
        <div class="card border-0 rounded shadow">
            <div class="card-body">
                <h4>EDIT POSTINGAN</h4>
                <hr>
                <form @submit.prevent="updatePost">
                    <div class="mb-3">
                        <label class="form-label">TITLE POST</label>
                        <input type="text" class="form-control" v-model="form.title" placeholder="Masukkan Title Post">
                        <div v-if="errors?.title" class="mt-2 alert alert-danger">
                            {{ errors.title }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">CONTENT</label>
                        <textarea class="form-control" rows="5" v-model="form.content" placeholder="Masukkan Content Post"></textarea>
                        <div v-if="errors?.content" class="mt-2 alert alert-danger">
                            {{ errors.content }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-md shadow-sm me-2">UPDATE</button>
                    </div>
                </form>
            </div>
        </div>
    </Layout>
</template>