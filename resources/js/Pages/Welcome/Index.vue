<script setup>
import { Link, usePage } from '@inertiajs/vue3'

// usePage digunakan untuk menentukan apakah pengunjung sudah login.
const page = usePage()
</script>

<template>
    <main class="donut-page">
        <header class="site-header">
            <Link href="/" class="wordmark" aria-label="Donat Pagi, beranda">DONAT PAGI<span>.</span></Link>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="menu-link" href="#menu">Menu</a>
                <template v-if="page.props.auth?.user">
                    <Link href="/dashboard" class="account-link">Dashboard</Link>
                </template>
                <template v-else>
                    <Link href="/login" class="account-link">Masuk</Link>
                    <Link href="/register" class="account-button">Buat akun</Link>
                </template>
            </nav>
        </header>

        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow">DIBUAT SEGAR SETIAP PAGI</p>
                <h1 id="hero-title">Hari yang manis dimulai dari donat.</h1>
                <p class="hero-description">
                    Adonan lembut, topping melimpah, dan selalu dibuat dengan sepenuh hati.
                </p>
                <div class="hero-actions">
                    <a href="#menu" class="primary-action">
                        Lihat menu <span aria-hidden="true">→</span>
                    </a>
                    <Link v-if="page.props.auth?.user" href="/dashboard" class="secondary-action">Buka dashboard</Link>
                    <Link v-else href="/register" class="secondary-action">Buat akun untuk mulai</Link>
                </div>
            </div>
            <p class="image-caption">DONAT HARI INI, DIBUAT DENGAN HATI</p>
        </section>

        <section id="menu" class="menu-section" aria-labelledby="menu-heading">
            <div class="menu-intro">
                <p class="menu-kicker">PILIHAN FAVORIT</p>
                <h2 id="menu-heading">Dari dapur kami</h2>
            </div>
            <div class="menu-list">
                <article class="menu-item">
                    <span class="menu-number">01</span>
                    <div>
                        <h3>Gula Klasik</h3>
                        <p>Donat lembut dengan taburan gula halus.</p>
                    </div>
                    <span class="menu-price">Rp12.000</span>
                </article>
                <article class="menu-item">
                    <span class="menu-number">02</span>
                    <div>
                        <h3>Cokelat Pekat</h3>
                        <p>Glaze cokelat dengan sentuhan kakao.</p>
                    </div>
                    <span class="menu-price">Rp15.000</span>
                </article>
                <article class="menu-item">
                    <span class="menu-number">03</span>
                    <div>
                        <h3>Berry Merah</h3>
                        <p>Lapisan stroberi manis dan sedikit asam.</p>
                    </div>
                    <span class="menu-price">Rp15.000</span>
                </article>
            </div>
        </section>

        <footer class="site-footer">
            <span>DONAT PAGI</span>
            <span>Hangat dari oven, manis untuk harimu.</span>
        </footer>
    </main>
</template>

<style scoped>
:global(body) {
    margin: 0;
    background: #faf6f2;
}

.donut-page {
    --burgundy: #651d36;
    --deep-burgundy: #391222;
    --rose: #d69aa0;
    --paper: #faf6f2;
    min-height: 100vh;
    color: #2d2023;
    background: var(--paper);
    font-family: 'DM Sans', Arial, sans-serif;
}

.site-header {
    min-height: 76px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 0 clamp(22px, 7vw, 100px);
    background: var(--paper);
}

.wordmark {
    color: var(--deep-burgundy);
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 1px;
    text-decoration: none;
}

.wordmark span {
    color: #b45267;
}

.main-nav {
    display: flex;
    align-items: center;
    gap: 26px;
    font-size: 14px;
}

.menu-link,
.account-link {
    color: var(--deep-burgundy);
    text-decoration: none;
}

.menu-link:hover,
.account-link:hover {
    color: #a5445b;
}

.account-button {
    padding: 10px 15px;
    border-radius: 4px;
    background: var(--burgundy);
    color: #fff;
    text-decoration: none;
}

.account-button:hover,
.primary-action:hover {
    background: #83304c;
}

.hero {
    position: relative;
    min-height: min(590px, 70vh);
    display: flex;
    align-items: center;
    overflow: hidden;
    padding: 58px clamp(22px, 11vw, 160px) 72px;
    background-color: var(--deep-burgundy);
    background-image: url('https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=2200&q=85');
    background-position: center 52%;
    background-size: cover;
    color: #fff;
}

.hero::before {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(48, 14, 28, 0.82) 0%, rgba(48, 14, 28, 0.62) 48%, rgba(48, 14, 28, 0.2) 100%);
    content: '';
}

.hero-copy {
    position: relative;
    z-index: 1;
    width: min(100%, 650px);
}

.eyebrow {
    margin: 0 0 20px;
    color: #f2c6bd;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

h1 {
    max-width: 620px;
    margin: 0;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: clamp(46px, 6.2vw, 76px);
    font-weight: 400;
    line-height: 1.06;
}

.hero-description {
    max-width: 440px;
    margin: 20px 0 0;
    color: #f6e9e5;
    font-size: 16px;
    line-height: 1.7;
}

.hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 22px;
    margin-top: 28px;
}

.primary-action {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    padding: 14px 19px;
    border-radius: 4px;
    background: #a6445c;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
}

.primary-action span {
    font-size: 19px;
    line-height: 1;
}

.secondary-action {
    color: #fff;
    font-size: 14px;
    text-decoration-color: var(--rose);
    text-underline-offset: 5px;
}

.image-caption {
    position: absolute;
    right: clamp(22px, 7vw, 100px);
    bottom: 20px;
    z-index: 1;
    margin: 0;
    color: #f1e5e2;
    font-size: 10px;
    font-weight: 700;
}

.menu-section {
    display: grid;
    grid-template-columns: minmax(190px, 0.75fr) minmax(0, 1.5fr);
    gap: 46px;
    padding: 34px clamp(22px, 11vw, 160px) 42px;
}

.menu-intro {
    align-self: center;
}

.menu-kicker {
    margin: 0 0 9px;
    color: #a14b5f;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.menu-intro h2 {
    margin: 0;
    color: var(--deep-burgundy);
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 30px;
    font-weight: 400;
}

.menu-list {
    display: grid;
}

.menu-item {
    display: grid;
    grid-template-columns: 28px minmax(0, 1fr) auto;
    align-items: center;
    gap: 14px;
    padding: 13px 0;
    border-bottom: 1px solid #e8ddd8;
}

.menu-item:first-child {
    padding-top: 0;
}

.menu-item:last-child {
    border-bottom: 0;
}

.menu-number {
    color: #a14b5f;
    font-size: 11px;
    font-weight: 700;
}

.menu-item h3 {
    margin: 0;
    color: #39252c;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 17px;
    font-weight: 400;
}

.menu-item p {
    margin: 4px 0 0;
    color: #74666a;
    font-size: 12px;
}

.menu-price {
    color: var(--deep-burgundy);
    font-size: 13px;
    font-weight: 700;
}

.site-footer {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    padding: 20px clamp(22px, 7vw, 100px);
    border-top: 1px solid #e8ddd8;
    color: #74666a;
    font-size: 12px;
}

.site-footer span:first-child {
    color: var(--deep-burgundy);
    font-weight: 700;
    letter-spacing: 1px;
}

@media (max-width: 680px) {
    .site-header {
        min-height: 66px;
    }

    .main-nav {
        gap: 14px;
    }

    .account-button {
        padding: 9px 11px;
    }

    .hero {
        min-height: 570px;
        min-height: min(570px, 70svh);
        padding: 48px 24px 66px;
        background-position: 62% center;
    }

    h1 {
        max-width: 480px;
        font-size: 54px;
    }

    .hero-description {
        max-width: 370px;
        font-size: 14px;
    }

    .menu-section {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 28px 24px 34px;
    }

    .menu-intro h2 {
        font-size: 27px;
    }

    .site-footer {
        flex-direction: column;
        gap: 8px;
        padding: 18px 24px;
    }
}

@media (max-width: 380px) {
    .wordmark {
        font-size: 17px;
    }

    .main-nav {
        gap: 10px;
        font-size: 12px;
    }

    h1 {
        font-size: 46px;
    }

    .menu-item {
        grid-template-columns: 22px minmax(0, 1fr);
    }

    .menu-price {
        grid-column: 2;
    }
}
</style>