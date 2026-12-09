<script setup>
import { ref, computed, onMounted, watch } from 'vue';

const props = defineProps({
    initialArticles: {
        type: Array,
        default: () => [],
    },
    initialCategories: {
        type: Array,
        default: () => [],
    },
    initialArticleSlug: {
        type: String,
        default: null,
    },
    user: {
        type: Object,
        default: null,
    },
    urls: {
        type: Object,
        default: () => ({
            home: '/',
            login: '/login',
            blog: '/blog',
            about: '/about',
            contact: '/contact',
        }),
    },
});

const fallbackArticles = [
    {
        id: 'sample-1',
        slug: 'pemerintah-percepat-transformasi-infrastruktur-hijau',
        title: 'Pemerintah Percepat Transformasi Infrastruktur Hijau di Ibu Kota',
        category: 'Nasional',
        author: 'Rina Putri',
        date: '15 menit lalu',
        readTime: '4 menit baca',
        image: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=80',
        excerpt: 'Proyek infrastruktur berkelanjutan dan moda transportasi ramah lingkungan terus dipercepat guna mempercepat transisi energi di kawasan ibu kota.',
        body: 'Proyek infrastruktur berkelanjutan dan moda transportasi ramah lingkungan terus dipercepat guna mempercepat transisi energi di kawasan ibu kota.\n\nKementerian terkait menegaskan bahwa pembangunan jalur transportasi publik berbasis listrik, ruang terbuka hijau terpadu, serta efisiensi energi pada gedung perkantoran menjadi prioritas utama tahun ini.\n\nSelain menekan emisi karbon harian, integrasi antarmoda diharapkan mampu memangkas waktu perjalanan warga hingga 35 persen dan mendorong pertumbuhan ekonomi lokal di sekitar simpul transit.',
        isBreaking: true,
    },
    {
        id: 'sample-2',
        slug: 'inovasi-ai-lokal-dorong-efisiensi-umkm-digital',
        title: 'Inovasi AI Lokal Dorong Efisiensi UMKM Digital di Berbagai Daerah',
        category: 'Teknologi',
        author: 'Dimas Pratama',
        date: '1 jam lalu',
        readTime: '4 menit baca',
        image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80',
        excerpt: 'Pelaku usaha kecil mulai memanfaatkan perangkat otomasi berbasis kecerdasan buatan untuk pengelolaan stok dan layanan pelanggan.',
        body: 'Pelaku usaha kecil dan menengah di berbagai kota mulai mengadopsi perangkat berbasis kecerdasan buatan buatan pengembang lokal untuk membantu pencatatan stok, prediksi permintaan, hingga respons pelanggan.\n\nDengan biaya langganan yang terjangkau, teknologi ini membantu UMKM mengurangi kesalahan pencatatan manual sekaligus mempercepat pemrosesan pesanan saat puncak promo.',
    },
    {
        id: 'sample-3',
        slug: 'ekspor-manufaktur-tumbuh-di-pasar-asia-tenggara',
        title: 'Ekspor Manufaktur Tumbuh Positif di Pasar Asia Tenggara',
        category: 'Ekonomi',
        author: 'Nadia Kusuma',
        date: '2 jam lalu',
        readTime: '3 menit baca',
        image: 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?auto=format&fit=crop&w=900&q=80',
        excerpt: 'Sektor manufaktur mencatatkan peningkatan permintaan ekspor seiring membaiknya rantai pasok pelabuhan regional.',
        body: 'Kinerja ekspor sektor manufaktur Indonesia menunjukkan tren positif sepanjang kuartal berjalan, didorong oleh peningkatan permintaan komponen industri dan produk olahan di negara-negara Asia Tenggara.\n\nOptimalisasi layanan digital di pelabuhan utama turut mempercepat proses bongkar muat dan menekan biaya logistik bagi pelaku eksportir.',
    },
    {
        id: 'sample-4',
        slug: 'atlet-nasional-raih-emas-kejuaraan-dunia',
        title: 'Atlet Nasional Raih Emas di Kejuaraan Atletik Internasional',
        category: 'Olahraga',
        author: 'Budi Santoso',
        date: '3 jam lalu',
        readTime: '5 menit baca',
        image: 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=900&q=80',
        excerpt: 'Tim atletik Indonesia menorehkan prestasi membanggakan usai mencatatkan waktu terbaik pada nomor lari estafet.',
        body: 'Kontingen atletik Indonesia berhasil mempersembahkan medali emas pada ajang kejuaraan internasional setelah mencatatkan rekor waktu terbaik musim ini.\n\nPelatih kepala menyebut hasil ini merupakan buah dari program pemusatan latihan jangka panjang dan dukungan sport science yang semakin matang.',
    },
    {
        id: 'sample-5',
        slug: 'rupiah-menguat-menjelang-pengumuman-suku-bunga',
        title: 'Rupiah Menguat Menjelang Pengumuman Suku Bunga Bank Indonesia',
        category: 'Ekonomi',
        author: 'Nadia Kusuma',
        date: '4 jam lalu',
        readTime: '3 menit baca',
        image: 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&w=900&q=80',
        excerpt: 'Nilai tukar rupiah bergerak stabil dengan kecenderungan menguat ditopang sentimen positif investor asing.',
        body: 'Nilai tukar rupiah terhadap dolar AS bergerak menguat pada perdagangan hari ini menjelang hasil rapat dewan gubernur Bank Indonesia.\n\nAnalis pasar menilai stabilitas inflasi domestik dan arus masuk modal ke pasar obligasi menjadi faktor penopang utama.',
    },
    {
        id: 'sample-6',
        slug: 'tren-gaya-hidup-slow-living-di-kalangan-pekerja-muda',
        title: 'Tren Gaya Hidup Seimbang Makin Diminati Pekerja Muda Urban',
        category: 'Gaya Hidup',
        author: 'Siti Rahma',
        date: '5 jam lalu',
        readTime: '4 menit baca',
        image: 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80',
        excerpt: 'Kesadaran akan kesehatan mental mendorong generasi muda mengatur ulang ritme kerja dan waktu istirahat.',
        body: 'Semakin banyak pekerja muda di kota besar mulai menerapkan kebiasaan hidup seimbang dengan membatasi paparan layar di luar jam kerja, rutin berolahraga ringan, serta memilih komunitas hobi akhir pekan.\n\nPara psikolog menilai langkah kecil yang konsisten jauh lebih efektif mencegah kelelahan kerja dibandingkan liburan singkat tanpa perubahan rutinitas.',
    },
];

const articles = computed(() => {
    return props.initialArticles.length > 0 ? props.initialArticles : fallbackArticles;
});

const categories = computed(() => {
    const base = props.initialCategories.length > 0
        ? props.initialCategories
        : [...new Set(articles.value.map((item) => item.category))];
    return ['Terkini', ...base.filter((c) => c && c !== 'Terkini')];
});

// UI State
const selectedCategory = ref('Terkini');
const activeTab = ref('beranda'); // beranda | terpopuler | kategori | tersimpan
const searchOpen = ref(false);
const searchQuery = ref('');
const mobileMenuOpen = ref(false);
const darkMode = ref(false);
const fontSize = ref(17);
const savedSlugs = ref([]);
const activeArticle = ref(null);
const toastMessage = ref('');
let toastTimer = null;

function showToast(msg) {
    toastMessage.value = msg;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastMessage.value = '';
    }, 2400);
}

// Theme & Bookmark persistence
onMounted(() => {
    const storedTheme = localStorage.getItem('warta_theme');
    if (storedTheme === 'dark') {
        darkMode.value = true;
        document.documentElement.setAttribute('data-theme', 'dark');
    }

    try {
        const storedSaved = JSON.parse(localStorage.getItem('warta_saved') || '[]');
        if (Array.isArray(storedSaved)) savedSlugs.value = storedSaved;
    } catch {
        savedSlugs.value = [];
    }

    if (props.initialArticleSlug) {
        const found = articles.value.find((a) => a.slug === props.initialArticleSlug);
        if (found) activeArticle.value = found;
    }
});

watch(darkMode, (val) => {
    document.documentElement.setAttribute('data-theme', val ? 'dark' : 'light');
    localStorage.setItem('warta_theme', val ? 'dark' : 'light');
});

function toggleDarkMode() {
    darkMode.value = !darkMode.value;
}

function toggleSave(slug) {
    if (savedSlugs.value.includes(slug)) {
        savedSlugs.value = savedSlugs.value.filter((s) => s !== slug);
        showToast('Dihapus dari daftar tersimpan');
    } else {
        savedSlugs.value = [...savedSlugs.value, slug];
        showToast('Berita disimpan');
    }
    localStorage.setItem('warta_saved', JSON.stringify(savedSlugs.value));
}

function isSaved(slug) {
    return savedSlugs.value.includes(slug);
}

function selectCategory(cat) {
    selectedCategory.value = cat;
    activeTab.value = 'beranda';
    activeArticle.value = null;
    mobileMenuOpen.value = false;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function switchTab(tab) {
    activeTab.value = tab;
    activeArticle.value = null;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function openArticle(article) {
    activeArticle.value = article;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function closeArticle() {
    activeArticle.value = null;
    if (props.initialArticleSlug && window.history.length > 1) {
        window.location.href = props.urls.home;
    }
}

function increaseFont() {
    if (fontSize.value < 22) fontSize.value += 1;
}

function decreaseFont() {
    if (fontSize.value > 14) fontSize.value -= 1;
}

async function shareArticle(article) {
    const url = window.location.origin + '/blog/' + article.slug;
    try {
        if (navigator.share) {
            await navigator.share({ title: article.title, url });
        } else if (navigator.clipboard) {
            await navigator.clipboard.writeText(url);
            showToast('Tautan berita disalin');
        }
    } catch {
        showToast('Tautan siap dibagikan');
    }
}

// Filtered Lists
const filteredArticles = computed(() => {
    let list = articles.value;

    if (activeTab.value === 'tersimpan') {
        list = list.filter((a) => savedSlugs.value.includes(a.slug));
    } else if (selectedCategory.value !== 'Terkini') {
        list = list.filter(
            (a) => a.category.toLowerCase() === selectedCategory.value.toLowerCase()
        );
    }

    if (searchQuery.value.trim()) {
        const q = searchQuery.value.trim().toLowerCase();
        list = list.filter(
            (a) =>
                a.title.toLowerCase().includes(q) ||
                a.excerpt.toLowerCase().includes(q) ||
                a.category.toLowerCase().includes(q)
        );
    }

    return list;
});

const heroArticle = computed(() => filteredArticles.value[0] || null);
const gridArticles = computed(() => {
    if (activeTab.value === 'tersimpan' || activeTab.value === 'terpopuler' || searchQuery.value.trim()) {
        return filteredArticles.value;
    }
    return filteredArticles.value.slice(1);
});

const trendingArticles = computed(() => articles.value.slice(0, 5));
const breakingArticle = computed(() => articles.value[0] || null);

const articleParagraphs = computed(() => {
    if (!activeArticle.value?.body) return [];
    return activeArticle.value.body
        .split(/\n+/)
        .map((p) => p.trim())
        .filter(Boolean);
});
</script>

<template>
    <div class="news-app-shell">
        <!-- Toast Notification -->
        <div v-if="toastMessage" class="toast-notice">{{ toastMessage }}</div>

        <!-- Breaking News Ticker (Desktop) -->
        <div v-if="breakingArticle" class="breaking-bar">
            <div class="news-container breaking-inner">
                <span class="breaking-badge">Breaking</span>
                <span class="breaking-text" @click="openArticle(breakingArticle)">
                    {{ breakingArticle.title }}
                </span>
            </div>
        </div>

        <!-- Sticky Header -->
        <header class="site-header">
            <div class="news-container header-inner">
                <!-- Mobile Hamburger -->
                <button
                    class="icon-btn mobile-only"
                    aria-label="Buka menu"
                    @click="mobileMenuOpen = true"
                >
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>

                <!-- Brand Logo -->
                <a href="#" class="brand-logo" @click.prevent="selectCategory('Terkini')">
                    WARTA <span>KINI</span>
                </a>

                <!-- Desktop Categories -->
                <nav class="desktop-nav" aria-label="Kategori Berita">
                    <button
                        v-for="cat in categories.slice(0, 6)"
                        :key="cat"
                        class="nav-link"
                        :class="{ active: selectedCategory === cat && activeTab === 'beranda' && !activeArticle }"
                        @click="selectCategory(cat)"
                    >
                        {{ cat }}
                    </button>
                </nav>

                <!-- Header Utilities -->
                <div class="header-actions">
                    <button
                        class="icon-btn"
                        aria-label="Cari berita"
                        @click="searchOpen = !searchOpen"
                    >
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                    </button>

                    <button
                        class="icon-btn desktop-only"
                        :aria-label="darkMode ? 'Mode Terang' : 'Mode Gelap'"
                        @click="toggleDarkMode"
                    >
                        <svg v-if="!darkMode" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                        </svg>
                        <svg v-else width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="5" />
                            <line x1="12" y1="1" x2="12" y2="3" />
                            <line x1="12" y1="21" x2="12" y2="23" />
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                            <line x1="1" y1="12" x2="3" y2="12" />
                            <line x1="21" y1="12" x2="23" y2="12" />
                        </svg>
                    </button>

                    <a
                        v-if="!user"
                        :href="urls.login"
                        class="btn-primary-red desktop-only"
                    >
                        Masuk
                    </a>
                    <a
                        v-else
                        :href="urls.blog"
                        class="btn-primary-red desktop-only"
                    >
                        {{ user.name }}
                    </a>
                </div>
            </div>
        </header>

        <!-- Search Drawer -->
        <div v-if="searchOpen" class="search-drawer">
            <div class="news-container">
                <div class="search-input-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari judul, topik, atau kategori berita..."
                        @input="activeArticle = null"
                    />
                    <button v-if="searchQuery" class="icon-btn" @click="searchQuery = ''">✕</button>
                </div>
            </div>
        </div>

        <!-- Mobile Scrollable Category Pills -->
        <div v-if="!activeArticle" class="mobile-pills-bar">
            <div class="news-container">
                <div class="pills-scroll">
                    <button
                        v-for="cat in categories"
                        :key="cat"
                        class="category-pill"
                        :class="{ active: selectedCategory === cat && activeTab === 'beranda' }"
                        @click="selectCategory(cat)"
                    >
                        {{ cat }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Slide Menu Drawer -->
        <div v-if="mobileMenuOpen" class="drawer-backdrop" @click.self="mobileMenuOpen = false">
            <aside class="drawer-panel">
                <div class="drawer-header">
                    <span class="brand-logo">WARTA <span>KINI</span></span>
                    <button class="icon-btn" @click="mobileMenuOpen = false">✕</button>
                </div>
                <div class="drawer-links">
                    <button
                        v-for="cat in categories"
                        :key="cat"
                        :class="{ active: selectedCategory === cat }"
                        @click="selectCategory(cat)"
                    >
                        {{ cat }}
                    </button>
                    <hr style="border: 0; border-top: 1px solid var(--border); margin: 8px 0;" />
                    <button @click="toggleDarkMode">
                        {{ darkMode ? '☀️ Ganti ke Mode Terang' : '🌙 Ganti ke Mode Gelap' }}
                    </button>
                    <a v-if="!user" :href="urls.login">🔐 Masuk / Login</a>
                    <a v-else :href="urls.about">📝 Kelola Artikel ({{ user.name }})</a>
                </div>
            </aside>
        </div>

        <!-- Main Content Area -->
        <main class="news-container news-main">
            <!-- ARTICLE READING VIEW -->
            <article v-if="activeArticle" class="reader-wrapper">
                <div class="reader-topbar">
                    <button class="back-btn" @click="closeArticle">
                        ← Kembali
                    </button>
                    <div class="header-actions">
                        <button
                            class="icon-btn"
                            title="Bagikan berita"
                            @click="shareArticle(activeArticle)"
                        >
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="18" cy="5" r="3" />
                                <circle cx="6" cy="12" r="3" />
                                <circle cx="18" cy="19" r="3" />
                                <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" />
                                <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" />
                            </svg>
                        </button>
                        <button
                            class="icon-btn bookmark-btn"
                            :class="{ saved: isSaved(activeArticle.slug) }"
                            title="Simpan berita"
                            @click="toggleSave(activeArticle.slug)"
                        >
                            <svg width="19" height="19" viewBox="0 0 24 24" :fill="isSaved(activeArticle.slug) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2">
                                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <span class="reader-badge">{{ activeArticle.category }}</span>
                <h1 class="reader-title">{{ activeArticle.title }}</h1>

                <div class="reader-author-row">
                    <div class="author-avatar">{{ activeArticle.author.charAt(0).toUpperCase() }}</div>
                    <div>
                        <div style="font-weight: 700; color: var(--text);">Oleh {{ activeArticle.author }}</div>
                        <div>{{ activeArticle.date }} • {{ activeArticle.readTime }}</div>
                    </div>
                </div>

                <img :src="activeArticle.image" :alt="activeArticle.title" class="reader-hero-img" />
                <p class="reader-caption">Ilustrasi: {{ activeArticle.title }} (Warta Kini)</p>

                <div class="reader-body" :style="{ fontSize: fontSize + 'px' }">
                    <p v-for="(paragraph, idx) in articleParagraphs" :key="idx">
                        {{ paragraph }}
                    </p>
                </div>

                <!-- Floating Font-Size & Dark Mode Controls -->
                <div class="reader-float-controls">
                    <button class="float-ctrl-btn" @click="decreaseFont" title="Perkecil teks">A-</button>
                    <button class="float-ctrl-btn" @click="increaseFont" title="Perbesar teks">A+</button>
                    <button class="float-ctrl-btn" @click="toggleDarkMode" title="Ubah tema">
                        {{ darkMode ? '☀️' : '🌙' }}
                    </button>
                </div>
            </article>

            <!-- FEED VIEW (Beranda / Terpopuler / Kategori / Tersimpan) -->
            <template v-else>
                <!-- Category Directory Tab (Mobile) -->
                <section v-if="activeTab === 'kategori'" style="margin-bottom: 24px;">
                    <h2 class="section-heading">Jelajahi Kategori</h2>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            style="padding: 18px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface-card); font-weight: 700; text-align: left;"
                            @click="selectCategory(cat)"
                        >
                            <div class="cat-label" style="margin-bottom: 4px;">Topik</div>
                            <div>{{ cat }}</div>
                        </button>
                    </div>
                </section>

                <!-- Hero + Trending Layout (Beranda default without search) -->
                <section
                    v-if="activeTab === 'beranda' && !searchQuery.trim() && heroArticle"
                    class="hero-layout"
                >
                    <!-- Featured Hero Card -->
                    <article class="hero-card" @click="openArticle(heroArticle)">
                        <div class="hero-media">
                            <img :src="heroArticle.image" :alt="heroArticle.title" />
                            <span v-if="heroArticle.isBreaking" class="hero-badge-float">Breaking</span>
                        </div>
                        <div class="hero-body">
                            <span class="cat-label">{{ heroArticle.category }}</span>
                            <h1 class="hero-title">{{ heroArticle.title }}</h1>
                            <p class="hero-excerpt">{{ heroArticle.excerpt }}</p>
                            <div class="meta-row">
                                <div class="meta-left">
                                    <span>{{ heroArticle.date }}</span>
                                    <span>•</span>
                                    <span>{{ heroArticle.readTime }}</span>
                                </div>
                                <button
                                    class="bookmark-btn"
                                    :class="{ saved: isSaved(heroArticle.slug) }"
                                    @click.stop="toggleSave(heroArticle.slug)"
                                    aria-label="Simpan berita"
                                >
                                    <svg width="17" height="17" viewBox="0 0 24 24" :fill="isSaved(heroArticle.slug) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2">
                                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </article>

                    <!-- Trending Sidebar -->
                    <aside class="trending-box">
                        <h2 class="section-heading">Terpopuler</h2>
                        <ol class="trending-list">
                            <li
                                v-for="(item, idx) in trendingArticles"
                                :key="item.slug"
                                class="trending-item"
                                @click="openArticle(item)"
                            >
                                <span class="trending-rank">{{ idx + 1 }}</span>
                                <div>
                                    <div class="trending-title">{{ item.title }}</div>
                                    <div class="trending-meta">{{ item.category }} • {{ item.date }}</div>
                                </div>
                            </li>
                        </ol>
                    </aside>
                </section>

                <!-- Articles List / 3-Column Grid -->
                <section v-if="activeTab !== 'kategori'">
                    <div class="articles-section-head">
                        <h2 class="section-heading" style="margin-bottom: 0;">
                            <template v-if="activeTab === 'tersimpan'">Berita Tersimpan</template>
                            <template v-else-if="activeTab === 'terpopuler'">Berita Terpopuler</template>
                            <template v-else-if="searchQuery.trim()">Hasil Pencarian: "{{ searchQuery }}"</template>
                            <template v-else>{{ selectedCategory === 'Terkini' ? 'Berita Terbaru' : selectedCategory }}</template>
                        </h2>
                    </div>

                    <div v-if="gridArticles.length > 0" class="articles-grid">
                        <article
                            v-for="item in gridArticles"
                            :key="item.slug"
                            class="article-card"
                            @click="openArticle(item)"
                        >
                            <div class="article-thumb">
                                <img :src="item.image" :alt="item.title" loading="lazy" />
                            </div>
                            <div class="article-content">
                                <span class="cat-label">{{ item.category }}</span>
                                <h3 class="article-title">{{ item.title }}</h3>
                                <p class="article-excerpt">{{ item.excerpt }}</p>
                                <div class="meta-row">
                                    <div class="meta-left">
                                        <span>{{ item.date }}</span>
                                        <span>•</span>
                                        <span>{{ item.readTime }}</span>
                                    </div>
                                    <button
                                        class="bookmark-btn"
                                        :class="{ saved: isSaved(item.slug) }"
                                        @click.stop="toggleSave(item.slug)"
                                        aria-label="Simpan berita"
                                    >
                                        <svg width="16" height="16" viewBox="0 0 24 24" :fill="isSaved(item.slug) ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2">
                                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div v-else class="empty-state">
                        <p style="font-weight: 700; color: var(--text); margin-bottom: 6px;">
                            {{ activeTab === 'tersimpan' ? 'Belum ada berita tersimpan' : 'Berita tidak ditemukan' }}
                        </p>
                        <p style="font-size: 0.88rem;">
                            {{ activeTab === 'tersimpan' ? 'Klik ikon bookmark pada berita untuk menyimpannya di sini.' : 'Coba pilih kategori lain atau ubah kata kunci pencarian.' }}
                        </p>
                    </div>
                </section>
            </template>
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="news-container footer-inner">
                <div>
                    <strong class="brand-logo" style="font-size: 1.1rem;">WARTA <span>KINI</span></strong>
                    <p style="margin-top: 4px;">Portal berita responsif — nyaman dibaca di laptop maupun mobile.</p>
                </div>
                <div>© {{ new Date().getFullYear() }} Warta Kini. Dibangun dengan Laravel & Vue 3.</div>
            </div>
        </footer>

        <!-- Mobile Sticky Bottom Navigation -->
        <nav class="mobile-bottom-nav" aria-label="Navigasi Mobile">
            <button
                class="bottom-nav-item"
                :class="{ active: activeTab === 'beranda' && !activeArticle }"
                @click="switchTab('beranda')"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                </svg>
                <span>Beranda</span>
            </button>

            <button
                class="bottom-nav-item"
                :class="{ active: activeTab === 'terpopuler' && !activeArticle }"
                @click="switchTab('terpopuler')"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2c.5 4.5-3 6.5-3 10a5 5 0 0 0 10 0c0-3-2-5.5-4-8-1 2-2.5 2.5-3-2z" />
                </svg>
                <span>Terpopuler</span>
            </button>

            <button
                class="bottom-nav-item"
                :class="{ active: activeTab === 'kategori' && !activeArticle }"
                @click="switchTab('kategori')"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                </svg>
                <span>Kategori</span>
            </button>

            <button
                class="bottom-nav-item"
                :class="{ active: activeTab === 'tersimpan' && !activeArticle }"
                @click="switchTab('tersimpan')"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                </svg>
                <span v-if="savedSlugs.length > 0" class="saved-dot">{{ savedSlugs.length }}</span>
                <span>Tersimpan</span>
            </button>
        </nav>
    </div>
</template>
