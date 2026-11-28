<script setup>
import { Link, useForm } from '@inertiajs/vue3'

// State form menyimpan email, password, dan pilihan ingat sesi login.
const form = useForm({
    email: '',
    password: '',
    remember: false,
})

// Mengirim data login ke route /login dan menghapus password setelah selesai.
function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    })
}
</script>

<template>
    <main class="login-page">
        <div class="login-content">
            <svg class="application-logo" viewBox="0 0 316 316" xmlns="http://www.w3.org/2000/svg" aria-label="Laravel">
                <path d="M305.8 81.125C305.77 80.995 305.69 80.885 305.65 80.755C305.56 80.525 305.49 80.285 305.37 80.075C305.29 79.935 305.17 79.815 305.07 79.685C304.94 79.515 304.83 79.325 304.68 79.175C304.55 79.045 304.39 78.955 304.25 78.845C304.09 78.715 303.95 78.575 303.77 78.475L251.32 48.275C249.97 47.495 248.31 47.495 246.96 48.275L194.51 78.475C194.33 78.575 194.19 78.725 194.03 78.845C193.89 78.955 193.73 79.045 193.6 79.175C193.45 79.325 193.34 79.515 193.21 79.685C193.11 79.815 192.99 79.935 192.91 80.075C192.79 80.285 192.71 80.525 192.63 80.755C192.58 80.875 192.51 80.995 192.48 81.125C192.38 81.495 192.33 81.875 192.33 82.265V139.625L148.62 164.795V52.575C148.62 52.185 148.57 51.805 148.47 51.435C148.44 51.305 148.36 51.195 148.32 51.065C148.23 50.835 148.16 50.595 148.04 50.385C147.96 50.245 147.84 50.125 147.74 49.995C147.61 49.825 147.5 49.635 147.35 49.485C147.22 49.355 147.06 49.265 146.92 49.155C146.76 49.025 146.62 48.885 146.44 48.785L93.99 18.585C92.64 17.805 90.98 17.805 89.63 18.585L37.18 48.785C37 48.885 36.86 49.035 36.7 49.155C36.56 49.265 36.4 49.355 36.27 49.485C36.12 49.635 36.01 49.825 35.88 49.995C35.78 50.125 35.66 50.245 35.58 50.385C35.46 50.595 35.38 50.835 35.3 51.065C35.25 51.185 35.18 51.305 35.15 51.435C35.05 51.805 35 52.185 35 52.575V232.235C35 233.795 35.84 235.245 37.19 236.025L142.1 296.425C142.33 296.555 142.58 296.635 142.82 296.725C142.93 296.765 143.04 296.835 143.16 296.865C143.53 296.965 143.9 297.015 144.28 297.015C144.66 297.015 145.03 296.965 145.4 296.865C145.5 296.835 145.59 296.775 145.69 296.745C145.95 296.655 146.21 296.565 146.45 296.435L251.36 236.035C252.72 235.255 253.55 233.815 253.55 232.245V174.885L303.81 145.945C305.17 145.165 306 143.725 306 142.155V82.265C305.95 81.875 305.89 81.495 305.8 81.125ZM144.2 227.205L100.57 202.515L146.39 176.135L196.66 147.195L240.33 172.335L208.29 190.625L144.2 227.205ZM244.75 114.995V164.795L226.39 154.225L201.03 139.625V89.825L219.39 100.395L244.75 114.995ZM249.12 57.105L292.81 82.265L249.12 107.425L205.43 82.265L249.12 57.105ZM114.49 184.425L96.13 194.995V85.305L121.49 70.705L139.85 60.135V169.815L114.49 184.425ZM91.76 27.425L135.45 52.585L91.76 77.745L48.07 52.585L91.76 27.425ZM43.67 60.135L62.03 70.705L87.39 85.305V202.545V202.555V202.565C87.39 202.735 87.44 202.895 87.46 203.055C87.49 203.265 87.49 203.485 87.55 203.695V203.705C87.6 203.875 87.69 204.035 87.76 204.195C87.84 204.375 87.89 204.575 87.99 204.745C87.99 204.745 87.99 204.755 88 204.755C88.09 204.905 88.22 205.035 88.33 205.175C88.45 205.335 88.55 205.495 88.69 205.635L88.7 205.645C88.82 205.765 88.98 205.855 89.12 205.965C89.28 206.085 89.42 206.225 89.59 206.325C89.6 206.325 89.6 206.335 89.61 206.335C89.62 206.335 89.62 206.345 89.63 206.345L139.87 234.775V285.065L43.67 229.705V60.135ZM244.75 229.705L148.58 285.075V234.775L219.8 194.115L244.75 179.875V229.705ZM297.2 139.625L253.49 164.795V114.995L278.85 100.395L297.21 89.825V139.625H297.2Z" />
            </svg>

            <section class="login-panel" aria-labelledby="login-heading">
                <h1 id="login-heading">Masuk ke akun Anda</h1>

                <form class="login-form" @submit.prevent="submit">
                    <div class="field-group">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            name="email"
                            autocomplete="username"
                            required
                            autofocus
                            :aria-invalid="Boolean(form.errors.email)"
                            :aria-describedby="form.errors.email ? 'email-error' : undefined"
                        >
                        <p v-if="form.errors.email" id="email-error" class="field-error" role="alert">
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <div class="field-group">
                        <label for="password">Password</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            :aria-invalid="Boolean(form.errors.password)"
                            :aria-describedby="form.errors.password ? 'password-error' : undefined"
                        >
                        <p v-if="form.errors.password" id="password-error" class="field-error" role="alert">
                            {{ form.errors.password }}
                        </p>
                    </div>

                    <div class="form-footer">
                        <label class="remember-field" for="remember">
                            <input id="remember" v-model="form.remember" type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>

                        <button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Memproses...' : 'Masuk' }}
                        </button>
                    </div>
                </form>
            </section>

            <p class="register-link">Belum punya akun? <Link href="/register">Daftar</Link></p>
        </div>
    </main>
</template>

<style scoped>
.login-page {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 32px 20px 48px;
    background: #f3f4f6;
}

.login-content {
    width: min(100%, 420px);
}

.application-logo {
    display: block;
    width: 48px;
    height: 48px;
    margin: 0 auto 16px;
    fill: #6b7280;
}

.login-panel {
    padding: 32px;
    border-radius: 7px;
    background: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
}

h1 {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

.register-link {
    margin: 18px 0 0;
    color: #6b7280;
    font-size: 13px;
    text-align: center;
}

.register-link a {
    color: #374151;
    text-decoration: underline;
}

.login-form,
.field-group {
    display: grid;
    gap: 6px;
}

.login-form {
    gap: 14px;
}

label {
    color: #4b5563;
    font-size: 12px;
}

input {
    width: 100%;
    min-height: 38px;
    padding: 8px 10px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #fff;
    color: #111827;
    font: inherit;
}

input:focus {
    border-color: #6366f1;
    outline: 2px solid rgba(99, 102, 241, 0.2);
}

input[aria-invalid="true"] {
    border-color: #dc2626;
}

.field-error {
    margin: 0;
    color: #b91c1c;
    font-size: 12px;
}

.form-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-top: 2px;
}

.remember-field {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.remember-field input {
    width: 14px;
    min-height: 14px;
    margin: 0;
    accent-color: #374151;
}

button {
    min-height: 36px;
    padding: 0 14px;
    border: 0;
    border-radius: 4px;
    background: #1f2937;
    color: #fff;
    font: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

button:hover:not(:disabled) {
    background: #111827;
}

button:disabled {
    cursor: wait;
    opacity: 0.7;
}

@media (max-width: 480px) {
    .login-panel {
        padding: 26px 22px;
    }
}
</style>