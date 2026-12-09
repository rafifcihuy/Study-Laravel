import { createApp } from 'vue';
import NewsPortal from './components/NewsPortal.vue';

const mountEl = document.getElementById('news-app');

if (mountEl) {
    const data = window.__NEWS_DATA__ || {};
    createApp(NewsPortal, {
        initialArticles: data.articles || [],
        initialCategories: data.categories || [],
        initialArticleSlug: data.activeSlug || null,
        user: data.user || null,
        urls: data.urls || {},
    }).mount(mountEl);
}
