<template>
    <div class="bg-white border border-cyan-400 rounded-xl p-4 flex flex-col gap-2.5 mb-4">
        <!-- origal url -->
        <div class="flex items-center gap-2 text-sm">
            <span
                class="text-xs bg-gray-600 text-gray-100 p-0.5 px-2 rounded font-medium shrink-0"
            >Original:</span>
            <a
                :href="url.original_url"
                target="_blank"
                class="truncate hover:underline text-gray-600"
            >{{ url.original_url }}</a>
        </div>

        <!-- Short Url -->
        <div class="flex items-center gap-2 text-sm">
            <span
                class="text-xs bg-indigo-600 text-indigo-100 p-0.5 px-2 rounded font-medium shrink-0"
            >Short:</span>
            <a
                :href="url.short_url"
                target="_blank"
                class="truncate hover:underline text-gray-600"
            >{{ url.short_url }}</a>
        </div>

        <!-- Expire Data -->
        <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center">
                <span>{{ url.clicks }} clicks</span>

                <span>{{ url.is_expired ? 'Expired' : 'Expired at ' + url.expire_at }}</span>
            </div>

            <div>
                <span>{{ url.created_at }}</span>
            </div>

            <button
                @click="$emit('delete', url.id)"
                class="bg-gray-100 p-2 rounded text-red-600 cursor-pointer"
            >X</button>
        </div>
    </div>
</template>

<script setup>
defineProps({
    url: { type: Object, default: {} }
});
</script>
