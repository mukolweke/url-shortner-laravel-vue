<template>
    <div class="flex flex-col gap-4">
        <div>
            <h2 class="font-bold">Your links {{ total }}</h2>
        </div>

        <div v-if="loading">Loading data...</div>

        <div v-if="urls.length === 0">no links yet. Shorten your first one above form...</div>

        <div v-else>
            <UrlCard v-for="url in urls" :key="url.id" :url="url" @delete="$emit('delete',$event)" />
        </div>
    </div>
</template>

<script setup>
import UrlCard from "./UrlCard.vue";
defineProps({
    total: { type: Number, default: 0 },
    loading: { type: Boolean, default: false },
    urls: { type: Array, required: true }
});
</script>
