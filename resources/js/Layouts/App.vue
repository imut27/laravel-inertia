<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'

// usePage digunakan untuk membaca URL aktif dan data pengguna dari Inertia.
const page = usePage()

// Mengirim permintaan logout ke route /logout.
function logout() {
    router.post('/logout')
}
</script>

<template>
  <div class="app-shell">
    <nav class="topbar">
      <div class="container topbar-inner">
        <Link class="brand" href="/dashboard">LARAVEL + VUE + INERTIA.JS</Link>
        <div v-if="page.props.auth?.user" class="account-menu">
          <span>Halo, <strong>{{ page.props.auth.user.name }}</strong></span>
          <button type="button" class="logout-button" @click="logout">LOGOUT</button>
        </div>
      </div>
    </nav>

    <main class="container app-main">
      <nav class="section-nav" aria-label="Navigasi utama">
        <Link
          href="/dashboard"
          class="section-link"
          :class="{ active: page.url === '/' || page.url.startsWith('/dashboard') }"
        >Dashboard</Link>
        <Link
          href="/posts"
          class="section-link"
          :class="{ active: page.url.startsWith('/posts') }"
        >Posts</Link>
      </nav>
      <slot />
    </main>
  </div>
</template>

<style scoped>
.app-shell {
  min-height: 100vh;
  background: #f6f8fa;
}

.topbar {
  position: fixed;
  z-index: 10;
  inset: 0 0 auto;
  min-height: 72px;
  background: #212529;
  color: #f8f9fa;
}

.topbar-inner,
.account-menu {
  min-height: 72px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
}

.brand {
  color: #f8f9fa;
  font-size: 20px;
  font-weight: 700;
  text-decoration: none;
}

.account-menu {
  justify-content: flex-end;
  font-size: 14px;
}

.logout-button {
  padding: 6px 10px;
  border: 1px solid #dc3545;
  border-radius: 4px;
  background: transparent;
  color: #f8f9fa;
  font: inherit;
  cursor: pointer;
}

.logout-button:hover {
  background: #dc3545;
}

.app-main {
  padding-top: 144px;
  padding-bottom: 40px;
}

.section-nav {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-bottom: 16px;
}

.section-link {
  padding: 10px 16px;
  border-radius: 5px;
  color: #286348;
  font-size: 14px;
  text-decoration: none;
}

.section-link:hover {
  background: #e9ecef;
}

.section-link.active,
.section-link.active:hover {
  background: #0d6efd;
  color: #fff;
}

@media (max-width: 560px) {
  .brand {
    font-size: 14px;
  }

  .topbar-inner,
  .account-menu {
    gap: 10px;
  }

  .account-menu {
    font-size: 12px;
  }
}
</style>
