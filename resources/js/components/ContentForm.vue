<template>
    <div class="min-h-screen">
        <div class="mx-auto">
            <div class="rounded-lg shadow-lg p-6">
                <!-- Cabeçalho -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">
                        {{
                            isEdit
                                ? "Editar Conteúdo"
                                : "Cadastrar Novo Conteúdo"
                        }}
                    </h2>
                    <button
                        @click="goBack"
                        class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600 transition duration-200"
                    >
                        Voltar
                    </button>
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

                <!-- Formulário -->
                <form
                    @submit.prevent="submitForm"
                    class="grid grid-cols-1 md:grid-cols-3 gap-4"
                >
                    <!-- Página Pai -->
                    <div>
                        <label
                            for="page_id"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Página Pai <span class="text-red-500">*</span>
                        </label>
                        <Select
                            id="page_id"
                            v-model="form.page_id"
                            :options="pages"
                            optionLabel="nome"
                            optionValue="id"
                            placeholder="Selecione a página pai"
                            class="w-full"
                            :class="{ 'p-invalid': errors.page_id }"
                            :disabled="loading"
                        />
                        <small v-if="errors.page_id" class="p-error">{{
                            errors.page_id
                        }}</small>
                    </div>

                    <!-- Título -->
                    <div>
                        <label
                            for="titulo"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Título <span class="text-red-500">*</span>
                        </label>
                        <InputText
                            id="titulo"
                            v-model="form.titulo"
                            placeholder="Digite o título do conteúdo"
                            class="w-full"
                            :class="{ 'p-invalid': errors.titulo }"
                            :disabled="loading"
                        />
                        <small v-if="errors.titulo" class="p-error">{{
                            errors.titulo
                        }}</small>
                    </div>

                    <!-- Subtítulo -->
                    <div>
                        <label
                            for="subtitulo"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Subtítulo
                        </label>
                        <InputText
                            id="subtitulo"
                            v-model="form.subtitulo"
                            placeholder="Digite o subtítulo do conteúdo"
                            class="w-full"
                            :disabled="loading"
                        />
                    </div>

                    <!-- Texto da Notícia -->
                    <div class="col-span-3">
                        <label
                            for="texto"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Texto da Notícia <span class="text-red-500">*</span>
                        </label>
                        <Textarea
                            id="texto"
                            v-model="form.texto"
                            placeholder="Digite o texto da notícia"
                            class="w-full"
                            rows="10"
                            :class="{ 'p-invalid': errors.texto }"
                            :disabled="loading"
                        />
                        <small v-if="errors.texto" class="p-error">{{
                            errors.texto
                        }}</small>
                    </div>

                    <!-- Imagem -->
                    <div class="col-span-2 w-full">
                        <label
                            for="imagem"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Imagem
                        </label>
                        <input
                            id="imagem"
                            type="file"
                            accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                            :disabled="loading"
                            @change="onImageSelect"
                        />
                        <small class="text-gray-500 block mt-1"
                            >Apenas imagens (JPEG, PNG, GIF, WebP). Máx.
                            2MB.</small
                        >
                        <!-- Preview da imagem (nova seleção ou já cadastrada) -->
                        <div
                            v-if="imagePreview"
                            class="mt-4 rounded-lg overflow-hidden border border-gray-200 bg-gray-50 inline-block"
                        >
                            <img
                                :src="imagePreview"
                                alt="Preview"
                                class="max-h-64 object-contain"
                            />
                            <button
                                v-if="imageFile"
                                type="button"
                                class="block w-full py-2 text-sm text-red-600 hover:bg-red-50"
                                @click="clearImage"
                            >
                                Remover imagem selecionada
                            </button>
                        </div>
                    </div>

                    <div class="col-span-1 flex flex-col gap-2">
                        <!-- Legenda da Imagem -->
                        <div>
                            <label
                                for="legenda_imagem"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Legenda da Imagem
                            </label>
                            <InputText
                                id="legenda_imagem"
                                v-model="form.legenda_imagem"
                                placeholder="Digite a legenda da imagem"
                                class="w-full"
                                :disabled="loading"
                            />
                        </div>
                        <!-- Rodapé da Notícia -->
                        <div>
                            <label
                                for="rodape"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Rodapé da Notícia
                            </label>
                            <Textarea
                                id="rodape"
                                v-model="form.rodape"
                                placeholder="Digite o rodapé da notícia"
                                class="w-full"
                                rows="4"
                                :disabled="loading"
                            />
                        </div>
                    </div>

                    <!-- Publicado -->
                    <div>
                        <label class="flex items-center space-x-3">
                            <Checkbox
                                v-model="form.publicado"
                                :binary="true"
                                :disabled="loading"
                            />
                            <span class="text-sm font-medium text-gray-700"
                                >Publicado</span
                            >
                        </label>
                    </div>

                    <!-- Botões de ação -->
                    <div class="flex gap-4 justify-end">
                        <Button
                            type="button"
                            label="Cancelar"
                            severity="secondary"
                            @click="goBack"
                            :disabled="loading"
                        />
                        <Button
                            type="submit"
                            :label="isEdit ? 'Atualizar' : 'Cadastrar'"
                            :disabled="loading"
                        >
                            <span v-if="loading" class="mr-2">
                                <i
                                    class="pi pi-spin pi-spinner"
                                    style="font-size: 1rem"
                                ></i>
                            </span>
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from "vue";
import { useRouter, useRoute } from "vue-router";
import axios from "axios";
import InputText from "primevue/inputtext";
import Textarea from "primevue/textarea";
import Select from "primevue/select";
import Checkbox from "primevue/checkbox";
import Button from "primevue/button";

const router = useRouter();
const route = useRoute();

const pages = ref([]);
const loading = ref(false);
const message = ref({
    text: "",
    type: "",
});

const form = ref({
    page_id: null,
    titulo: "",
    subtitulo: "",
    texto: "",
    imagem: "",
    image_url: null,
    legenda_imagem: "",
    rodape: "",
    publicado: false,
});

const imageFile = ref(null);
const imageObjectUrl = ref(null);
const errors = ref({});

const imagePreview = computed(() => {
    if (imageObjectUrl.value) return imageObjectUrl.value;
    if (form.value.image_url) return form.value.image_url;
    return null;
});

const isEdit = computed(() => {
    return route.name === "conteudo-edit";
});

const fetchPages = async () => {
    try {
        const response = await axios.get("/api/pages");
        pages.value = response.data;
    } catch (error) {
        console.error("Erro ao buscar páginas:", error);
        if (error.response?.status === 401) {
            router.push("/");
        }
    }
};

const fetchContent = async (id) => {
    loading.value = true;
    try {
        const response = await axios.get(`/api/contents/${id}`);
        const content = response.data;
        form.value = {
            page_id: content.page_id,
            titulo: content.titulo,
            subtitulo: content.subtitulo || "",
            texto: content.texto,
            imagem: content.imagem || "",
            image_url: content.image_url || null,
            legenda_imagem: content.legenda_imagem || "",
            rodape: content.rodape || "",
            publicado: content.publicado || false,
        };
        imageFile.value = null;
    } catch (error) {
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }
        showMessage("Erro ao carregar conteúdo", "error");
        console.error("Erro ao buscar conteúdo:", error);
    } finally {
        loading.value = false;
    }
};

const onImageSelect = (event) => {
    if (imageObjectUrl.value) {
        URL.revokeObjectURL(imageObjectUrl.value);
        imageObjectUrl.value = null;
    }
    const file = event.target.files?.[0];
    if (file && file.type.startsWith("image/")) {
        imageFile.value = file;
        imageObjectUrl.value = URL.createObjectURL(file);
    } else {
        imageFile.value = null;
    }
};

const clearImage = () => {
    if (imageObjectUrl.value) {
        URL.revokeObjectURL(imageObjectUrl.value);
        imageObjectUrl.value = null;
    }
    imageFile.value = null;
    const input = document.getElementById("imagem");
    if (input) input.value = "";
};

onBeforeUnmount(() => {
    if (imageObjectUrl.value) {
        URL.revokeObjectURL(imageObjectUrl.value);
    }
});

const submitForm = async () => {
    errors.value = {};
    loading.value = true;

    try {
        const formData = new FormData();
        formData.append("page_id", form.value.page_id);
        formData.append("titulo", form.value.titulo);
        formData.append("subtitulo", form.value.subtitulo || "");
        formData.append("texto", form.value.texto);
        formData.append("legenda_imagem", form.value.legenda_imagem || "");
        formData.append("rodape", form.value.rodape || "");
        formData.append("publicado", form.value.publicado ? "1" : "0");
        if (imageFile.value) {
            formData.append("imagem", imageFile.value);
        }

        const config = {
            headers: { "Content-Type": "multipart/form-data" },
        };

        if (isEdit.value) {
            await axios.post(
                `/api/contents/${route.params.id}`,
                formData,
                config
            );
            showMessage("Conteúdo atualizado com sucesso!", "success");
        } else {
            await axios.post("/api/contents", formData, config);
            showMessage("Conteúdo cadastrado com sucesso!", "success");
        }

        setTimeout(() => {
            router.push("/conteudos");
        }, 1500);
    } catch (error) {
        if (error.response?.status === 401) {
            router.push("/");
            return;
        }

        if (error.response?.status === 422) {
            // Erros de validação
            const validationErrors = error.response.data.errors || {};
            errors.value = {};
            Object.keys(validationErrors).forEach((key) => {
                errors.value[key] = validationErrors[key][0];
            });
            showMessage("Por favor, corrija os erros no formulário", "error");
        } else {
            showMessage(
                isEdit.value
                    ? "Erro ao atualizar conteúdo"
                    : "Erro ao cadastrar conteúdo",
                "error"
            );
            console.error("Erro ao salvar conteúdo:", error);
        }
    } finally {
        loading.value = false;
    }
};

const goBack = () => {
    router.push("/conteudos");
};

const showMessage = (text, type) => {
    message.value = { text, type };
    setTimeout(() => {
        message.value = { text: "", type: "" };
    }, 3000);
};

onMounted(() => {
    fetchPages();
    if (isEdit.value && route.params.id) {
        fetchContent(route.params.id);
    }
});
</script>

<style scoped></style>
