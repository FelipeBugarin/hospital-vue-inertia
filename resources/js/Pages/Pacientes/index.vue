<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue'; // Importamos ref e computed
import { router } from '@inertiajs/vue3'; // Importamos o roteador do Inertia
import Swal from 'sweetalert2'; // Importamos o SweetAlert instalado

const props = defineProps({ pacientes: Array });

// Estado reativo para a busca
const busca = ref('');

// Lógica de filtro reativo (Não precisa de rota, o JS faz na hora!)
const pacientesFiltrados = computed(() => {
    return props.pacientes.filter(p => 
        p.nome.toLowerCase().includes(busca.value.toLowerCase())
    );
});

const form = useForm({ nome: '', status: 'Estável' });

const salvar = () => {
    form.post(route('pacientes.store'), {
        onSuccess: () => form.reset(),
    });
};

// Função para deletar com confirmação reativa
const excluir = (id, nome) => {
    Swal.fire({
        title: `Excluir ${nome}?`,
        text: "Esta ação não pode ser desfeita!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5', // Indigo do Tailwind
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Chamada AJAX do Inertia
            router.delete(route('pacientes.destroy', id), {
                onSuccess: () => {
                    Swal.fire('Deletado!', 'Paciente removido com sucesso.', 'success');
                }
            });
        }
    });
};

</script>


<template>
    <Head title="Pacientes" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestão de Pacientes (Vue + Inertia)</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- FORMULÁRIO DE CADASTRO RÁPIDO -->
                <div class="p-6 bg-white shadow sm:rounded-lg">
                    <form @submit.prevent="salvar" class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">Nome do Paciente</label>
                            <input v-model="form.nome" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <div v-if="form.errors.nome" class="text-red-600 text-sm mt-1">{{ form.errors.nome }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select v-model="form.status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Estável">Estável</option>
                                <option value="Observação">Observação</option>
                                <option value="Crítico">Crítico</option>
                            </select>
                        </div>

                        <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition disabled:opacity-50">
                            {{ form.processing ? 'Salvando...' : 'Adicionar' }}
                        </button>
                    </form>
                </div>

                <!-- TABELA DE PACIENTES -->
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <!-- CAMPO DE BUSCA -->
                    <div class="mb-4">
                        <input v-model="busca" type="text" placeholder="Filtrar pacientes por nome..." 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- TABELA (Ajuste o v-for aqui) -->
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b text-gray-600 text-sm uppercase">
                                <th class="py-2">ID</th>
                                <th class="py-2">Nome</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Agora usamos 'pacientesFiltrados' em vez de 'pacientes' -->
                            <tr v-for="p in pacientesFiltrados" :key="p.id" class="border-b hover:bg-gray-50">
                                <td class="py-2">{{ p.id }}</td>
                                <td class="py-2 font-medium">{{ p.nome }}</td>
                                <td class="py-2 text-sm">{{ p.status }}</td>
                                <td class="py-2 text-right">
                                    <button @click="excluir(p.id, p.nome)" class="text-red-600 hover:text-red-800 font-bold text-sm">
                                        Excluir
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
