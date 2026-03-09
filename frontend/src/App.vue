<script setup>
import UrlForm from "./components/UrlForm.vue";
import UrlList from "./components/UrlList.vue";
import { onMounted, ref } from "vue";
import api from "./services/api";

const urls = ref([]);
const loading = ref(false);
const pagination = ref({ total: 0, currentPage: 1, lastPage: 1 });

async function fetchUrls(page = 1) {
    loading.value = true;

    try {
        const { data } = await api.getUrls(page);
        urls.value = data.data;

        pagination.value = {
            total: data.total,
            currentPage: data.current_page,
            lastPage: data.last_page
        };
    } catch (error) {
        // show toast or alert
    } finally {
        loading.value = false;
    }
}

async function deleteUrl(urlId) {
    if (!confirm("Delete this link?")) return;

    // else proceed
    try {
        await api.deleteUrl(urlId);
        // no need to refetch
        urls.value = urls.value.filter(u => u.id != urlId);
    } catch (error) {
        // show toast or alert
    } finally {
        loading.value = false;
    }
}

function urlCreated(newData) {
    urls.value.unshift({ ...newData, clicks: 0 });
    pagination.value.total++;
}

onMounted(() => fetchUrls());
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <header class="bg-white border-b p-6 flex items-end gap-4">
            <span class="text-4xl font-bold">Snipy</span>
            <span class="text-base text-gray-400">Shorten, Share, Track</span>
        </header>

        <main class="max-w-2xl mx-auto px-8 py-4 flex flex-col gap-6">
            <!-- Form -->
            <UrlForm @created="urlCreated" />

            <!-- List -->
            <UrlList
                :urls="urls"
                :loading="loading"
                :total="pagination.total"
                :current-page="pagination.currentPage"
                :last-page="pagination.lastPage"
                @delete="deleteUrl"
            />
        </main>
    </div>
</template>
