<template>
    <header class="bg-white shadow p-4 flex items-center justify-between">
        <h1 class="text-xl font-semibold">{{ capitalize(pageTitle) }}</h1>
        <button
            @click="handleLogout"
            class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
        >
            Sair
        </button>
    </header>
</template>

<script setup>
import { defineProps } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";

const props = defineProps({
    pageTitle: {
        type: String,
        required: true,
    },
});

const router = useRouter();

const handleLogout = async () => {
    try {
        await axios.post("/api/auth/logout");
    } catch (error) {
        console.error("Erro ao fazer logout:", error);
    } finally {
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        delete axios.defaults.headers.common["Authorization"];
        router.push("/");
    }
};

const capitalize = (string) => {
    return string.charAt(0).toUpperCase() + string.slice(1);
};
</script>
