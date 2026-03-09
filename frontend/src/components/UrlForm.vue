<template>
    <div class="bg-white border rounded-lg p-6 flex flex-col gap-4">
        <h2>Shorten a url</h2>

        <div class="flex flex-col gap-4">
            <div class="gap-1">
                <label for="url" class="text-sm font-bold">Original Url</label>
                <input
                    v-model="form.original_url"
                    type="url"
                    id="url"
                    placeholder="https://google.com/"
                    class="border rounded-sm p-3 text-sm outline-none w-full focus:border-cyan"
                />
            </div>

            <div>
                <label for="url" class="text-sm font-bold">Custom Url</label>
                <input
                    v-model="form.custom_alias"
                    type="text"
                    placeholder="Custom-alias (optional)"
                    class="border rounded-sm p-3 text-sm outline-none w-full focus:border-cyan"
                />
            </div>

            <div>
                <label for="url" class="text-sm font-bold">Expire At</label>
                <input
                    v-model="form.expire_at"
                    type="date"
                    class="border rounded-sm p-3 text-sm outline-none w-full focus:border-cyan"
                />
            </div>

            <button
                @click="handleSubmit"
                :disabled="loading"
                class="bg-cyan-600 hover:bg-cyan-800 w-full p-4 rounded-sm text-white font-bold disabled:opacity-50"
            >{{ loading ? 'Shortening...' : 'Short Url' }}</button>

            <!-- Alert -->
            <div v-if="lastCreated">
                <a :href="lastCreated" target="_blank">{{ lastCreated }}</a>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import api from "../services/api";

const emit = defineEmits(["created"]);
const form = ref({ original_url: "", custom_alias: "", expire_at: "" });
const loading = ref(false);
const errors = ref({});
const lastCreated = ref("");

async function handleSubmit() {
    loading.value = true;

    const payload = {
        original_url: form.value.original_url,
        ...(form.value.custom_alias && {
            custom_alias: form.value.custom_alias
        }),
        ...(form.value.expire_at && { expire_at: form.value.expire_at })
    };

    try {
        const { data } = await api.createUrl(payload);
        emit("created", data.data);
        lastCreated.value = data.data.short_url;
        // clear form
        form.value = { original_url: "", custom_alias: "", expire_at: "" };
    } catch (err) {
        errors.value = err.response?.data?.errors;
    } finally {
        loading.value = false;
    }
}
</script>
