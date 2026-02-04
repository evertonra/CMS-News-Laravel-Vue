<template>
    <div class="flex min-h-screen bg-gray-100">
        <AppSidebar />
        <div class="flex-1 flex flex-col">
            <AppHeader :pageTitle="currentPageTitle" />
            <main class="flex-1 p-6">
                <router-view />
            </main>
        </div>
    </div>
</template>

<script setup>
import { computed } from "vue";
import { useRoute } from "vue-router";
import AppSidebar from "./AppSidebar.vue";
import AppHeader from "./AppHeader.vue";

const route = useRoute();

const currentPageTitle = computed(() => {
    // Você pode definir um título padrão ou usar a meta da rota, se houver
    return route.meta.title || route.name || "Dashboard";
});
</script>
