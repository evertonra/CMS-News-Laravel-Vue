<template>
    <div
        class="min-h-screen bg-linear-to-br from-blue-500 to-purple-600 flex items-center justify-center p-4"
    >
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Bem-vindo</h1>
                <p class="text-gray-600">Faça login para continuar</p>
            </div>

            <form @submit.prevent="handleLogin" class="space-y-6">
                <div>
                    <label
                        for="usuario"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Usuário
                    </label>
                    <input
                        v-model="credentials.usuario"
                        type="text"
                        id="usuario"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Digite seu usuário"
                        required
                    />
                </div>

                <div>
                    <label
                        for="senha"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Senha
                    </label>
                    <input
                        v-model="credentials.senha"
                        type="password"
                        id="senha"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Digite sua senha"
                        required
                    />
                </div>

                <div
                    v-if="errorMessage"
                    class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg"
                >
                    {{ errorMessage }}
                </div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed"
                >
                    <span v-if="loading">Entrando...</span>
                    <span v-else>Entrar</span>
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                <p>Credenciais padrão:</p>
                <p class="font-mono bg-gray-100 px-3 py-2 rounded mt-2">
                    Usuário: <strong>admin</strong> | Senha:
                    <strong>admin</strong>
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";

const credentials = ref({
    usuario: "",
    senha: "",
});
const loading = ref(false);
const errorMessage = ref("");

const router = useRouter();

const handleLogin = async () => {
    loading.value = true;
    errorMessage.value = "";

    try {
        const response = await axios.post("/api/auth/login", credentials.value);

        localStorage.setItem("token", response.data.access_token);
        localStorage.setItem("user", JSON.stringify(response.data.user));

        axios.defaults.headers.common[
            "Authorization"
        ] = `Bearer ${response.data.access_token}`;

        router.push("/dashboard");
    } catch (error) {
        console.error("Erro ao fazer login:", error);
        errorMessage.value =
            error.response?.data?.message ||
            "Erro ao fazer login. Tente novamente.";
    } finally {
        loading.value = false;
    }
};
</script>
