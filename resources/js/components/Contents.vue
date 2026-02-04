<template>
    <div class="min-h-screen">
        <div class="mx-auto">
            <div class="rounded-lg shadow-lg p-6">
                <!-- Cabeçalho com botão de cadastro -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">
                        Gerenciar Conteúdos
                    </h2>
                    <button
                        @click="goToCreate"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-200"
                    >
                        <i class="pi pi-plus mr-2"></i>
                        Cadastrar Novo Conteúdo
                    </button>
                </div>

                <!-- Filtros -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <h3 class="text-lg font-medium text-gray-700 mb-4">
                        Filtros de Busca
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label
                                for="filtro-titulo"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Título
                            </label>
                            <InputText
                                id="filtro-titulo"
                                v-model="filters.titulo"
                                placeholder="Buscar por título..."
                                class="w-full"
                                @input="applyFilters"
                            />
                        </div>
                        <div>
                            <label
                                for="filtro-pagina"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Página Pai
                            </label>
                            <Select
                                id="filtro-pagina"
                                v-model="filters.page_id"
                                :options="pages"
                                optionLabel="nome"
                                optionValue="id"
                                placeholder="Selecione uma página"
                                class="w-full"
                                @change="applyFilters"
                                showClear
                            />
                        </div>
                        <div>
                            <label
                                for="filtro-data"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Data
                            </label>
                            <input
                                id="filtro-data"
                                v-model="filters.data"
                                type="date"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                @change="applyFilters"
                            />
                        </div>
                    </div>
                    <div class="mt-4">
                        <Button
                            label="Limpar Filtros"
                            severity="secondary"
                            @click="clearFilters"
                            class="w-full md:w-auto"
                        />
                    </div>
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

                <!-- Tabela de conteúdos -->
                <div>
                    <div v-if="loading" class="text-center py-8">
                        <div
                            class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"
                        ></div>
                        <p class="text-gray-600 mt-2">Carregando...</p>
                    </div>

                    <div
                        v-else-if="contents.length === 0"
                        class="text-center py-8 text-gray-500"
                    >
                        Nenhum conteúdo encontrado.
                    </div>

                    <div v-else>
                        <DataTable
                            :value="contents"
                            tableStyle="min-width: 50rem"
                            paginator
                            :rows="10"
                            :rowsPerPageOptions="[10, 20, 50]"
                        >
                            <Column field="titulo" header="Título" sortable>
                            </Column>
                            <Column
                                field="page.nome"
                                header="Página Pai"
                                sortable
                            >
                                <template #body="slotProps">
                                    {{ slotProps.data.page?.nome || "-" }}
                                </template>
                            </Column>
                            <Column field="created_at" header="Data" sortable>
                                <template #body="slotProps">
                                    {{
                                        new Date(
                                            slotProps.data.created_at
                                        ).toLocaleDateString("pt-BR")
                                    }}
                                </template>
                            </Column>
                            <Column field="publicado" header="Publicado">
                                <template #body="slotProps">
                                    <Tag
                                        :value="
                                            slotProps.data.publicado
                                                ? 'Sim'
                                                : 'Não'
                                        "
                                        :severity="
                                            slotProps.data.publicado
                                                ? 'success'
                                                : 'danger'
                                        "
                                    />
                                </template>
                            </Column>
                            <Column header="Ação">
                                <template #body="slotProps">
                                    <div class="flex gap-2">
                                        <Button
                                            icon="pi pi-pencil"
                                            severity="info"
                                            text
                                            @click="
                                                editContent(slotProps.data.id)
                                            "
                                        />
                                        <Button
                                            icon="pi pi-trash"
                                            severity="danger"
                                            text
                                            @click="
                                                deleteContent(slotProps.data.id)
                                            "
                                        />
                                    </div>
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
import DataTable from "primevue/DataTable";
import Column from "primevue/column";
import InputText from "primevue/inputtext";
import Select from "primevue/select";
import Button from "primevue/button";
import Tag from "primevue/tag";

const router = useRouter();

const contents = ref([]);
const pages = ref([]);
const loading = ref(false);
const message = ref({
    text: "",
    type: "",
});

const filters = ref({
    titulo: "",
    page_id: null,
    data: "",
});

const fetchPages = async () => {
    try {
        const response = await axios.get("/api/pages");
        pages.value = response.data;
    } catch (error) {
        console.error("Erro ao buscar páginas:", error);
    }
};

const fetchContents = async () => {
    loading.value = true;
    try {
        const params = {};
        if (filters.value.titulo) {
            params.titulo = filters.value.titulo;
        }
        if (filters.value.page_id) {
            params.page_id = filters.value.page_id;
        }
        if (filters.value.data) {
            // Se já for uma string no formato YYYY-MM-DD, usar diretamente
            params.data = filters.value.data;
        }

        const response = await axios.get("/api/contents", { params });
        contents.value = response.data;
    } catch (error) {
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao carregar conteúdos", "error");
        console.error("Erro ao buscar conteúdos:", error);
    } finally {
        loading.value = false;
    }
};

const applyFilters = () => {
    fetchContents();
};

const clearFilters = () => {
    filters.value = {
        titulo: "",
        page_id: null,
        data: "",
    };
    fetchContents();
};

const goToCreate = () => {
    router.push("/conteudos/novo");
};

const editContent = (id) => {
    router.push(`/conteudos/${id}/editar`);
};

const deleteContent = async (id) => {
    if (!confirm("Tem certeza que deseja excluir este conteúdo?")) {
        return;
    }

    try {
        await axios.delete(`/api/contents/${id}`);
        showMessage("Conteúdo removido com sucesso!", "success");
        fetchContents();
    } catch (error) {
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao remover conteúdo.", "error");
        console.error("Erro ao remover conteúdo:", error);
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
    fetchContents();
});
</script>

<style scoped></style>
