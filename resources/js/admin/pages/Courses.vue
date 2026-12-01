<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({ courses: Object, search: String, status: String, navigation: Array, userName: String, logoutUrl: String });
const search = ref(props.search);
const status = ref(props.status);
const menuOpen = ref(false);
const labels = { draft: 'Rascunho', published: 'Publicado', archived: 'Arquivado' };
function filter() {
    router.get(props.navigation[0].url, { search: search.value, status: status.value }, { preserveState: true, replace: true });
}
function remove(course) {
    if (window.confirm('Excluir este curso permanentemente?')) router.delete(course.delete_url);
}
</script>

<template>
    <Head title="Cursos | Super Admin" />
    <div class="min-h-screen bg-gray-50 text-gray-900 md:flex">
        <aside :class="menuOpen ? 'block' : 'hidden'" class="w-full border-r border-gray-200 bg-white p-5 md:block md:min-h-screen md:w-60 md:shrink-0">
            <div class="mb-7 text-lg font-semibold">EduX <span class="text-sm font-normal text-gray-500">Super Admin</span></div>
            <nav class="space-y-1" aria-label="Menu administrativo">
                <a v-for="(item, index) in navigation" :key="item.url" :href="item.url" :class="index === 0 ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50'" class="block rounded-md px-3 py-2 text-sm font-medium">{{ item.label }}</a>
            </nav>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="flex items-center justify-between border-b border-gray-200 bg-white px-4 py-4 sm:px-8">
                <button class="rounded border border-gray-300 px-3 py-1 text-sm md:hidden" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen">Menu</button>
                <span class="text-sm text-gray-600">{{ userName }}</span>
                <form :action="logoutUrl" method="post"><input type="hidden" name="_token" :value="($page.props.csrf_token || '')"><button type="button" @click="router.post(logoutUrl)" class="text-sm text-gray-600 hover:text-gray-900">Sair</button></form>
            </header>
            <main class="mx-auto max-w-7xl p-4 sm:p-8">
                <h1 class="text-2xl font-semibold text-gray-900">Cursos</h1>
                <p class="mt-1 text-sm text-gray-500">Cursos de todas as escolas</p>
                <div v-if="$page.props.flash?.status" class="mt-4 rounded-md bg-green-50 p-3 text-sm text-green-800">{{ $page.props.flash.status }}</div>
                <section class="mt-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <form class="flex flex-wrap gap-3" @submit.prevent="filter">
                        <input v-model="search" type="search" aria-label="Buscar cursos" placeholder="Título, responsável, escola ou ID" class="min-w-48 flex-1 rounded-md border-gray-300 text-sm shadow-sm">
                        <select v-model="status" aria-label="Status" class="rounded-md border-gray-300 text-sm shadow-sm"><option value="all">Todos os status</option><option value="draft">Rascunho</option><option value="published">Publicado</option><option value="archived">Arquivado</option></select>
                        <button class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">Buscar</button>
                    </form>
                    <div class="mt-5 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-gray-200 text-xs uppercase text-gray-500"><tr><th class="px-3 py-3">Curso</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Responsável</th><th class="px-3 py-3">Escola</th><th class="px-3 py-3 text-right">Ações</th></tr></thead>
                            <tbody class="divide-y divide-gray-100"><tr v-for="course in courses.data" :key="course.id"><td class="px-3 py-3"><div class="font-medium">{{ course.title }}</div><div class="text-xs text-gray-500">#{{ course.id }} · {{ course.slug }}</div></td><td class="px-3 py-3">{{ labels[course.status] || course.status }}</td><td class="px-3 py-3">{{ course.owner || '—' }}</td><td class="px-3 py-3">{{ course.school || 'Sem escola' }}</td><td class="whitespace-nowrap px-3 py-3 text-right"><a :href="course.edit_url" class="text-indigo-700 hover:underline">Editar</a><button @click="remove(course)" class="ml-4 text-red-700 hover:underline">Excluir</button></td></tr><tr v-if="!courses.data.length"><td colspan="5" class="px-3 py-8 text-center text-gray-500">Nenhum curso encontrado.</td></tr></tbody>
                        </table>
                    </div>
                    <nav class="mt-4 flex flex-wrap gap-2" aria-label="Paginação"><template v-for="(link, index) in courses.links" :key="index"><a v-if="link.url" :href="link.url" class="rounded border px-3 py-1 text-sm" :class="link.active ? 'bg-gray-800 text-white' : 'text-gray-600'" v-html="link.label"></a><span v-else class="rounded border px-3 py-1 text-sm text-gray-400" v-html="link.label"></span></template></nav>
                </section>
            </main>
        </div>
    </div>
</template>
