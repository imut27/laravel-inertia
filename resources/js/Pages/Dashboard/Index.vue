<script setup>
import { Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/App.vue'

// Layout App.vue membungkus isi dashboard dengan navigasi dan informasi login.
</script>

<template>
    <Layout>
        <section class="dashboard-card">
            <h1>Dashboard</h1>
            <p>You're logged in!</p>
        </section>
    </Layout>
</template>

<style scoped>
.dashboard-card {
    padding: 16px;
    border: 1px solid #f0f0f0;
    border-radius: 6px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
}

h1 {
    margin: 0 0 8px;
    color: #292d32;
    font-size: 26px;
}

p {
    margin: 0;
    color: #6c757d;
}
</style>