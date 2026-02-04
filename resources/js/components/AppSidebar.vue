<template>
    <aside class="w-64 bg-gray-800 text-white flex flex-col p-4">
        <div class="text-2xl font-bold mb-6">Admin Panel</div>
        <Tree
            :value="nodes"
            selectionMode="single"
            v-model:selectionKeys="selectedKey"
            @node-select="onNodeSelect"
            class="w-full custom-tree text-white"
        />
    </aside>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import Tree from "primevue/tree";

const router = useRouter();

const nodes = ref([
    {
        key: "0",
        label: "Dashboard",
        data: "Dashboard",
        icon: "pi pi-home",
        to: "/dashboard",
    },
    {
        key: "1",
        label: "Cadastros",
        data: "Cadastros",
        icon: "pi pi-folder",
        children: [
            {
                key: "1-0",
                label: "Páginas",
                icon: "pi pi-file",
                to: "/pages",
            },
            {
                key: "1-1",
                label: "Conteúdos",
                icon: "pi pi-folder",
                to: "/conteudos",
            },
        ],
    },
]);
const selectedKey = ref(null);

const onNodeSelect = (node) => {
    if (node.to) {
        router.push(node.to);
    }
};
</script>

<style>
/* Fundo do Tree igual à sidebar (ignora tema claro/escuro do PrimeVue) */
.custom-tree.p-tree,
.custom-tree .p-tree-container {
    background-color: transparent !important;
}

/* Sobrescreve variáveis do PrimeVue na sidebar para texto branco e hover */
.custom-tree {
    --p-text-color: #ffffff !important;
    --p-text-muted-color: #e5e7eb !important;
    --p-tree-node-hover-background: #e5e7eb !important;
    --p-tree-node-hover-color: #000000 !important;
    --p-tree-node-selected-background: #e5e7eb !important;
    --p-tree-node-selected-color: #000000 !important;
}

/* Textos e ícones brancos em todo o Tree */
.custom-tree,
.custom-tree .p-tree-container .p-treenode .p-treenode-content,
.custom-tree .p-tree-node-content,
.custom-tree .p-treenode-label,
.custom-tree .p-tree-node-label,
.custom-tree .p-tree-node-icon,
.custom-tree .p-tree-toggler,
.custom-tree .p-treenode-content .p-icon,
.custom-tree .pi,
.custom-tree [data-pc-section="label"],
.custom-tree [data-pc-section="toggler"],
.custom-tree [data-pc-section="icon"],
.custom-tree .p-tree-node-toggle-icon {
    color: white !important;
}

/* No hover: texto e ícones pretos – classes novas do PrimeVue (.p-tree-node-content) */
.custom-tree .p-tree-node-content:hover {
    background-color: #e5e7eb !important;
    color: #000000 !important;
}

.custom-tree .p-tree-node-content:hover * {
    color: #000000 !important;
}

.custom-tree .p-tree-node-content:hover svg {
    fill: #000000 !important;
}

/* Compatibilidade com classes antigas (.p-treenode-content) */
.custom-tree .p-tree-container .p-treenode .p-treenode-content:hover,
.custom-tree .p-tree-container .p-treenode .p-treenode-content:hover * {
    color: #000000 !important;
}

.custom-tree .p-tree-container .p-treenode .p-treenode-content:hover svg {
    fill: #000000 !important;
}

/* Item selecionado: fundo claro e texto preto – classes novas */
.custom-tree .p-tree-node-content.p-tree-node-selected {
    background-color: #e5e7eb !important;
    color: #000000 !important;
}

.custom-tree .p-tree-node-content.p-tree-node-selected * {
    color: #000000 !important;
}

.custom-tree .p-tree-node-content.p-tree-node-selected svg {
    fill: #000000 !important;
}

/* Item selecionado – classes antigas (.p-highlight) */
.custom-tree .p-treenode-content.p-highlight,
.custom-tree .p-treenode-content.p-highlight * {
    color: #000000 !important;
}

.custom-tree .p-treenode-content.p-highlight svg {
    fill: #000000 !important;
}

/* Ícone de expandir/recolher (SVG) – fill para o desenho ficar branco */
.custom-tree .p-tree-node-toggle-icon,
.custom-tree .p-tree-node-toggle-icon svg,
.custom-tree svg.p-icon {
    fill: currentColor !important;
}

.custom-tree .p-tree-container .p-treenode .p-treenode-content {
    padding: 0.5rem;
}

.custom-tree .p-treenode-content.p-highlight {
    background-color: #e5e7eb !important;
}

.custom-tree .p-tree-container .p-treenode .p-treenode-content:hover {
    background-color: #e5e7eb !important;
}
</style>
