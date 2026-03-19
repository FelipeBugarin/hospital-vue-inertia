<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue'; // Importamos ref e computed
import { router } from '@inertiajs/vue3'; // Importamos o roteador do Inertia
import Swal from 'sweetalert2'; // Importamos o SweetAlert instalado
import StatusChart from '@/Components/StatusChart.vue';
import Modal from '@/Components/Modal.vue';

const exibindoModalEdicao = ref(false);
const pacienteSelecionado = ref(null);

const editar = (paciente) => {
    pacienteSelecionado.value = paciente;
    form.nome = paciente.nome;
    form.status = paciente.status;
    exibindoModalEdicao.value = true;
};

const atualizar = () => {
    form.put(route('pacientes.update', pacienteSelecionado.value.id), {
        onSuccess: () => {
            exibindoModalEdicao.value = false;
            Swal.fire('Sucesso!', 'Paciente atualizado.', 'success');
        },
    });
};

const props = defineProps({ pacientes: Array });

// Estados reativos para os filtros
const busca = ref('');
const filtroStatus = ref(''); 

// Lógica de filtro unificada (CORRIGIDO: Declarado apenas uma vez)
const pacientesFiltrados = computed(() => {
    return props.pacientes.filter(p => {
        const bateNome = p.nome.toLowerCase().includes(busca.value.toLowerCase());
        const bateStatus = filtroStatus.value === '' || p.status === filtroStatus.value;
        return bateNome && bateStatus;
    });
});

// Contadores dinâmicos baseados no filtro
const totalFiltrados = computed(() => pacientesFiltrados.value.length);
const criticosFiltrados = computed(() => pacientesFiltrados.value.filter(p => p.status === 'Crítico').length);
const estaveisFiltrados = computed(() => pacientesFiltrados.value.filter(p => p.status === 'Estável').length);
const observacaoFiltrados = computed(() => pacientesFiltrados.value.filter(p => p.status === 'Observação').length);

const form = useForm({ nome: '', status: 'Estável' });

const salvar = () => {
    form.post(route('pacientes.store'), {
        onSuccess: () => form.reset(),
    });
};

const excluir = (id, nome) => {
    Swal.fire({
        title: `Excluir ${nome}?`,
        text: "Esta ação não pode ser desfeita!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('pacientes.destroy', id), {
                onSuccess: () => Swal.fire('Deletado!', 'Removido com sucesso.', 'success')
            });
        }
    });
};
</script>

<template>
    <Head title="Pacientes" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestão de Pacientes (Vue 3 SPA)</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- GRID PARA CARDS E GRÁFICO -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 items-stretch">
                    <!-- Cards à esquerda (2 colunas) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:col-span-2">
                        <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100 shadow-sm flex flex-col justify-center">
                            <p class="text-[10px] text-indigo-600 font-bold uppercase">Encontrados</p>
                            <p class="text-xl font-black text-indigo-900">{{ totalFiltrados }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg border border-red-100 shadow-sm flex flex-col justify-center">
                            <p class="text-[10px] text-red-600 font-bold uppercase">🚨 Críticos</p>
                            <p class="text-xl font-black text-red-900">{{ criticosFiltrados }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border border-green-100 shadow-sm flex flex-col justify-center">
                            <p class="text-[10px] text-green-600 font-bold uppercase">✅ Estáveis</p>
                            <p class="text-xl font-black text-green-900">{{ estaveisFiltrados }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100 shadow-sm flex flex-col justify-center">
                            <p class="text-[10px] text-yellow-600 font-bold uppercase">⚠️ Observação</p>
                            <p class="text-xl font-black text-yellow-900">{{ observacaoFiltrados }}</p>
                        </div>
                    </div>
                    <!-- Gráfico à direita (2 colunas) -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center md:col-span-2 justify-center">
                        <h3 class="text-xs font-black uppercase text-gray-400 mb-4 tracking-widest">Distribuição de Saúde</h3>
                        <div class="w-full flex justify-center">
                            <StatusChart 
                                :estaveis="estaveisFiltrados" 
                                :observacao="observacaoFiltrados" 
                                :criticos="criticosFiltrados" 
                            />
                        </div>
                    </div>
                </div>

                <!-- FILTROS -->
                <div class="flex gap-4 p-4 bg-gray-50 rounded-lg border">
                    <div class="flex-1">
                        <input v-model="busca" type="text" placeholder="Filtrar por nome..." 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 text-sm">
                    </div>
                    <div class="w-48">
                        <select v-model="filtroStatus" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Todos os Status</option>
                            <option value="Estável">Estável</option>
                            <option value="Observação">Observação</option>
                            <option value="Crítico">Crítico</option>
                        </select>
                    </div>
                </div>

                <!-- FORMULÁRIO DE CADASTRO -->
                <div class="p-6 bg-white shadow sm:rounded-lg">
                    <form @submit.prevent="salvar" class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Nome do Paciente</label>
                            <input v-model="form.nome" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div class="w-44">
                            <label class="block text-xs font-bold text-gray-600 uppercase">Status</label>
                            <select v-model="form.status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Estável">Estável</option>
                                <option value="Observação">Observação</option>
                                <option value="Crítico">Crítico</option>
                            </select>
                        </div>
                        <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 font-bold text-sm">
                            Adicionar
                        </button>
                    </form>
                </div>

                <!-- TABELA -->
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b text-gray-400 text-[10px] uppercase font-black tracking-widest">
                                <th class="py-2 px-2">ID</th>
                                <th class="py-2 px-2">Nome do Paciente</th>
                                <th class="py-2 px-2">Status</th>
                                <th class="py-2 px-2 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr v-for="p in pacientesFiltrados" :key="p.id" class="border-b hover:bg-gray-50 transition">
                                <td class="py-3 px-2 font-bold text-gray-400">{{ p.id }}</td>
                                <td class="py-3 px-2 font-bold text-gray-700">{{ p.nome }}</td>
                                <td class="py-3 px-2">
                                    <span :class="{'text-red-600': p.status === 'Crítico', 'text-green-600': p.status === 'Estável'}" class="font-bold uppercase text-[10px]">
                                        {{ p.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-2 text-right">
                                    <button @click="editar(p)" class="text-indigo-600 hover:text-indigo-800 font-black uppercase text-[10px] mr-3">
                                        Editar
                                    </button>
                                </td>
                                <td class="py-3 px-2 text-right">
                                    <button @click="excluir(p.id, p.nome)" class="text-red-500 hover:text-red-700 font-black uppercase text-[10px] tracking-tighter">
                                        Excluir
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <Modal :show="exibindoModalEdicao" @close="exibindoModalEdicao = false">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Editar Paciente</h2>
        <form @submit.prevent="atualizar" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nome</label>
                <input v-model="form.nome" type="text" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select v-model="form.status" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="Estável">Estável</option>
                    <option value="Observação">Observação</option>
                    <option value="Crítico">Crítico</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 mt-6">
                <button type="button" @click="exibindoModalEdicao = false" class="text-gray-500">Cancelar</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md">Salvar Alterações</button>
            </div>
        </form>
    </div>
</Modal>

    </AuthenticatedLayout>
</template>

