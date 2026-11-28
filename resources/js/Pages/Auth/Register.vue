<script setup>
import { Link, useForm } from '@inertiajs/vue3'

// State form menyimpan data akun dan konfirmasi password untuk registrasi.
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

// Mengirim data registrasi ke route /register dan membersihkan password dari form.
function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <main class="register-page">
        <section class="register-panel" aria-labelledby="register-heading">
            <h1 id="register-heading">Buat akun</h1>
            <p class="intro">Daftar untuk masuk ke dashboard.</p>

            <form class="register-form" @submit.prevent="submit">
                <div class="field-group">
                    <label for="name">Nama</label>
                    <input id="name" v-model="form.name" type="text" autocomplete="name" required autofocus>
                    <p v-if="form.errors.name" class="field-error" role="alert">{{ form.errors.name }}</p>
                </div>

                <div class="field-group">
                    <label for="email">Email</label>
                    <input id="email" v-model="form.email" type="email" autocomplete="email" required>
                    <p v-if="form.errors.email" class="field-error" role="alert">{{ form.errors.email }}</p>
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input id="password" v-model="form.password" type="password" autocomplete="new-password" minlength="8" required>
                    <p v-if="form.errors.password" class="field-error" role="alert">{{ form.errors.password }}</p>
                </div>

                <div class="field-group">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                </div>

                <button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Memproses...' : 'Daftar' }}
                </button>
            </form>

            <p class="login-link">Sudah punya akun? <Link href="/login">Masuk</Link></p>
        </section>
    </main>
</template>

<style scoped>
.register-page {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 32px 20px;
    background-color: #eef2ef;
    background-image: linear-gradient(rgba(28, 61, 48, 0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(28, 61, 48, 0.035) 1px, transparent 1px);
    background-size: 28px 28px;
}

.register-panel {
    width: min(100%, 440px);
    padding: 40px;
    border: 1px solid #dce5de;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 18px 50px rgba(28, 61, 48, 0.08);
}

h1 {
    margin: 0;
    color: #1c3026;
    font-size: 30px;
}

.intro {
    margin: 8px 0 24px;
    color: #67766d;
}

.register-form,
.field-group {
    display: grid;
    gap: 10px;
}

.register-form {
    gap: 18px;
}

label {
    color: #26392e;
    font-size: 14px;
    font-weight: 600;
}

input {
    width: 100%;
    min-height: 44px;
    padding: 10px 12px;
    border: 1px solid #cbd7ce;
    border-radius: 5px;
    color: #1c3026;
    font: inherit;
}

input:focus {
    border-color: #397557;
    outline: 3px solid rgba(57, 117, 87, 0.16);
}

.field-error {
    margin: 0;
    color: #a52f2a;
    font-size: 13px;
}

button {
    min-height: 46px;
    border: 0;
    border-radius: 5px;
    background: #1c3d30;
    color: #fff;
    font: inherit;
    font-weight: 700;
    cursor: pointer;
}

button:hover:not(:disabled) {
    background: #285640;
}

button:disabled {
    cursor: wait;
    opacity: 0.7;
}

.login-link {
    margin: 20px 0 0;
    color: #67766d;
    font-size: 14px;
    text-align: center;
}

.login-link a {
    color: #286348;
    font-weight: 700;
}

@media (max-width: 480px) {
    .register-panel {
        padding: 30px 24px;
    }
}
</style>