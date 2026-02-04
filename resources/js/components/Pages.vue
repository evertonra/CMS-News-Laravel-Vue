<template>
    <div class="min-h-screen">
        <div class="mx-auto">
            <div class="rounded-lg shadow-lg p-6">
                <!-- Formulário para adicionar nova página -->
                <div class="p-6 rounded-lg mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">
                        Adicionar Nova Página
                    </h2>
                    <form
                        @submit.prevent="addPage"
                        class="items-center justify-center flex flex-col gap-4 md:flex-row"
                    >
                        <div class="w-3/4 flex flex-col gap-2">
                            <div>
                                <label
                                    for="nome"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >
                                    Nome da Página
                                </label>
                                <input
                                    v-model="newPage.nome"
                                    type="text"
                                    id="nome"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Digite o nome da página"
                                    required
                                />
                            </div>
                            <div>
                                <label class="flex items-center space-x-3">
                                    <input
                                        v-model="newPage.status"
                                        type="checkbox"
                                        class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                    />
                                    <span
                                        class="text-sm font-medium text-gray-700"
                                        >Página Ativa</span
                                    >
                                </label>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="w-1/4 h-10 bg-blue-600 text-white px-6 py-1 rounded-lg font-semibold hover:bg-blue-700 transition duration-200"
                        >
                            Adicionar Página
                        </button>
                    </form>
                </div>

                <!-- Mensagens de feedback -->
                <div
                    v-if="message.text"
                    :class="[
                        'p-4 rounded-lg mb-6',
                        message.type === 'success'
                            ? 'bg-green-100 text-green-800'
                            : 'bg-red-100 text-red-800',
                    ]"
                >
                    {{ message.text }}
                </div>

                <!-- Lista de páginas -->
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">
                        Lista de páginas
                    </h2>

                    <div v-if="loading" class="text-center py-8">
                        <div
                            class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"
                        ></div>
                        <p class="text-gray-600 mt-2">Carregando...</p>
                    </div>

                    <div
                        v-else-if="pages.length === 0"
                        class="text-center py-8 text-gray-500"
                    >
                        Nenhuma página cadastrada ainda.
                    </div>

                    <div v-else class="grid gap-4">
                        <DataTable :value="pages" tableStyle="min-width: 50rem">
                            <!-- <p>aqui :{{ page }}</p> -->
                            <Column :field="'id'" header="ID"></Column>
                            <Column :field="'nome'" header="Nome"></Column>
                            <Column :field="'status'" header="Status">
                                <template #body="slotProps">
                                    <!-- <Tag
                                        :value="
                                            slotProps.data.status
                                                ? 'Ativo'
                                                : 'Inativo'
                                        "
                                        :severity="
                                            slotProps.data.status
                                                ? 'success'
                                                : 'danger'
                                        "
                                    ></Tag> -->
                                    <ToggleButton
                                        v-model="slotProps.data.status"
                                        @change="
                                            updatePageStatus(slotProps.data)
                                        "
                                        class="w-24 page-status-toggle"
                                        onLabel="Ativo"
                                        offLabel="Inativo"
                                    />
                                </template>
                            </Column>
                            <Column
                                :field="'updated_at'"
                                header="Atualizado em"
                            >
                                <template #body="slotProps">
                                    {{
                                        new Date(
                                            slotProps.data.updated_at
                                        ).toLocaleDateString()
                                    }}
                                </template>
                            </Column>
                            <Column header="Ações">
                                <template #body="slotProps">
                                    <Button
                                        icon="pi pi-trash"
                                        severity="danger"
                                        text
                                        @click="deletePage(slotProps.data.id)"
                                    />
                                </template>
                            </Column>
                        </DataTable>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";
import ToggleButton from "primevue/togglebutton";
import DataTable from "primevue/DataTable";
import Column from "primevue/column";
import { VueDraggableNext as draggable } from "vue-draggable-next";
import Tag from "primevue/tag";
import Button from "primevue/button";

const pages = ref([]);
const newPage = ref({
    nome: "",
    status: true,
});
const loading = ref(false);
const message = ref({
    text: "",
    type: "",
});

const router = useRouter();

const fetchPages = async () => {
    loading.value = true;
    try {
        const response = await axios.get("/api/pages");
        pages.value = response.data.map((page) => ({
            ...page,
            status: !!page.status, // Converte 1 ou 0 para true ou false
        }));
    } catch (error) {
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao carregar páginas", "error");
        console.error("Erro ao buscar páginas:", error);
    } finally {
        loading.value = false;
    }
};

const addPage = async () => {
    try {
        const response = await axios.post("/api/pages", {
            nome: newPage.value.nome,
            status: newPage.value.status ? 1 : 0,
        });

        pages.value.push(response.data);
        newPage.value.nome = "";
        newPage.value.status = true;
        showMessage("Página adicionada com sucesso!", "success");
    } catch (error) {
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao adicionar página", "error");
        console.error("Erro ao adicionar página:", error);
    }
};

const updatePageStatus = async (page) => {
    console.log("aqui", page);
    try {
        await axios.put(`/api/pages/${page.id}`, {
            status: page.status ? 1 : 0,
        });
        showMessage("Status da página atualizado com sucesso!", "success");
    } catch (error) {
        console.error("Erro ao atualizar o status da página:", error);
        // Reverter o status localmente se a API falhar
        page.status = !page.status; // Garante que o status revertido seja um booleano
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao atualizar o status da página.", "error");
    }
};

const onDragEnd = async () => {
    try {
        // Envia a nova ordem para o backend
        const pageOrder = pages.value.map((page, index) => ({
            id: page.id,
            order: index + 1,
        }));
        await axios.put("/api/pages/reorder", { pages: pageOrder });
        showMessage("Ordem das páginas atualizada com sucesso!", "success");
    } catch (error) {
        console.error("Erro ao reordenar páginas:", error);
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao reordenar páginas.", "error");
        // Opcional: recarregar as páginas para reverter a ordem se a API falhar
        // fetchPages();
    }
};

const deletePage = async (id) => {
    try {
        await axios.delete(`/api/pages/${id}`);
        pages.value = pages.value.filter((page) => page.id !== id);
        showMessage("Página removida com sucesso!", "success");
    } catch (error) {
        console.error("Erro ao remover página:", error);
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao remover página.", "error");
    }
};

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

const showMessage = (text, type) => {
    message.value = { text, type };
    setTimeout(() => {
        message.value = { text: "", type: "" };
    }, 3000);
};

onMounted(() => {
    fetchPages();
});
</script>

<style scoped>
.page-status-toggle.p-togglebutton-checked {
    background-color: #10b981 !important; /* Verde */
    border-color: #10b981 !important;
    border-radius: 8px;
    color: #000 !important;
}

.page-status-toggle:not(.p-togglebutton-checked) {
    background-color: #ef4444 !important; /* Vermelho */
    border-color: #ef4444 !important;
    border-radius: 8px;
    color: #ffffff !important;
}
</style>
