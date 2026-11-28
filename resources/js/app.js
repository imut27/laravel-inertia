// Menyediakan fungsi Vue untuk membuat aplikasi dan elemen virtual.
import { createApp, h } from 'vue'

// Menyediakan fungsi utama untuk menghubungkan Laravel dengan Vue melalui Inertia.
import { createInertiaApp } from '@inertiajs/vue3'

// Memulai aplikasi Inertia dan memuat halaman Vue berdasarkan nama komponen.
createInertiaApp({
  resolve: name => {
    // Memuat semua halaman Vue yang berada di folder Pages.
    const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
    return pages[`./Pages/${name}.vue`]
  },
  setup({ el, App, props, plugin }) {
    // Membuat aplikasi Vue, mengaktifkan plugin Inertia, lalu memasangnya ke elemen HTML.
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .mount(el)
  },
})