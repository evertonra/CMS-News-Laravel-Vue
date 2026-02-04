import { createRouter, createWebHistory } from "vue-router";
import Login from "../components/Login.vue";
import AuthenticatedLayout from "../components/AuthenticatedLayout.vue";
import Dashboard from "../components/Dashboard.vue";
import Pages from "../components/Pages.vue";
import Contents from "../components/Contents.vue";
import ContentForm from "../components/ContentForm.vue";

const routes = [
    {
        path: "/",
        name: "login",
        component: Login,
    },
    {
        path: "/",
        component: AuthenticatedLayout,
        children: [
            {
                path: "dashboard",
                name: "dashboard",
                component: Dashboard,
                meta: { requiresAuth: true, title: "Dashboard" },
            },
            {
                path: "pages",
                name: "pages",
                component: Pages,
                meta: { requiresAuth: true, title: "Gerenciador de Páginas" },
            },
            {
                path: "conteudos",
                name: "conteudos",
                component: Contents,
                meta: { requiresAuth: true, title: "Gerenciador de Conteúdos" },
            },
            {
                path: "conteudos/novo",
                name: "conteudo-create",
                component: ContentForm,
                meta: { requiresAuth: true, title: "Cadastrar Conteúdo" },
            },
            {
                path: "conteudos/:id/editar",
                name: "conteudo-edit",
                component: ContentForm,
                meta: { requiresAuth: true, title: "Editar Conteúdo" },
            },
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Guard de navegação para proteger rotas
router.beforeEach((to, from, next) => {
    const token = localStorage.getItem("token");
    const requiresAuth = to.matched.some((record) => record.meta.requiresAuth);

    if (requiresAuth && !token) {
        // Se a rota requer autenticação e não há token, redireciona para login
        next("/");
    } else if (!requiresAuth && token && to.path === "/") {
        // Se está logado e tenta acessar o login, redireciona para pages
        next("/pages");
    } else {
        next();
    }
});

export default router;
