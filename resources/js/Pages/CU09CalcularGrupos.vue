<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU09 - Calcular Cantidad de Grupos Habilitados</h1>
            <p class="mt-2 text-slate-200">Cálculo automático del número mínimo de grupos según la capacidad y los inscritos por materia.</p>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12 space-y-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
          <p class="text-slate-500 text-sm font-semibold">Total de Inscritos</p>
          <p class="text-3xl font-bold text-slate-900">{{ totalInscritos }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-500">
          <p class="text-slate-500 text-sm font-semibold">Grupos Necesarios</p>
          <p class="text-3xl font-bold text-purple-600">{{ gruposHabilitados }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
          <p class="text-slate-500 text-sm font-semibold">Grupos Existentes</p>
          <p class="text-3xl font-bold text-green-600">{{ gruposExistentes }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-slate-500">
          <p class="text-slate-500 text-sm font-semibold">Capacidad por Grupo</p>
          <p class="text-3xl font-bold text-slate-900">{{ maxPorGrupo }}</p>
        </div>
      </div>

      <section class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <div>
            <h2 class="text-2xl font-bold">Grupos necesarios por materia</h2>
            <p class="text-slate-600">Se muestra el número de inscritos por materia y cuántos grupos son necesarios para cada una en base a {{ maxPorGrupo }} estudiantes por grupo.</p>
          </div>
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-slate-700 text-sm font-medium">
              Total de grupos: {{ grupos.length }}
            </div>
            <div class="flex items-center gap-3">
              <select v-model="selectedMateriaCodigo" class="rounded-2xl border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none">
                <option disabled value="">Seleccionar materia</option>
                <option v-for="materia in materias" :key="materia.codigo" :value="materia.codigo">
                  {{ materia.sigla }} - {{ materia.nombre_materia }}
                </option>
              </select>
              <button @click="editarMateriaSeleccionada" type="button" class="rounded-lg bg-yellow-500 px-4 py-2 text-white hover:bg-yellow-600">
                Editar
              </button>
            </div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 font-semibold text-slate-700">Código</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Sigla</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Materia</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Inscritos</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Grupos Existentes</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Grupos Necesarios</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr v-for="materia in materias" :key="materia.codigo">
                <td class="px-4 py-3 text-slate-700">{{ materia.codigo }}</td>
                <td class="px-4 py-3 text-slate-700">{{ materia.sigla }}</td>
                <td class="px-4 py-3 text-slate-700">{{ materia.nombre_materia }}</td>
                <td class="px-4 py-3 text-slate-700">{{ materia.inscritos }}</td>
                <td class="px-4 py-3 text-slate-700">{{ materia.grupos_existentes }}</td>
                <td class="px-4 py-3 text-slate-700">{{ materia.grupos_necesarios }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <div>
            <h2 class="text-2xl font-bold">Grupos existentes</h2>
            <p class="text-slate-600">Lista de grupos con materia asociada, capacidad máxima e inscritos. Puedes editar o eliminar cualquier grupo.</p>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 text-sm text-left">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 font-semibold text-slate-700">Código</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Nombre Grupo</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Capacidad máxima</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Sigla Materia</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Nombre Materia</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Inscritos</th>
                <th class="px-4 py-3 font-semibold text-slate-700">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr v-for="grupo in grupos" :key="grupo.codigo">
                <td class="px-4 py-3 text-slate-700">{{ grupo.codigo }}</td>
                <td class="px-4 py-3 text-slate-700">{{ grupo.nombre_grupo }}</td>
                <td class="px-4 py-3 text-slate-700">{{ grupo.capacidad_maxima }}</td>
                <td class="px-4 py-3 text-slate-700">{{ grupo.sigla_materia }}</td>
                <td class="px-4 py-3 text-slate-700">{{ grupo.nombre_materia }}</td>
                <td class="px-4 py-3 text-slate-700">{{ grupo.inscritos }}</td>
                <td class="px-4 py-3 text-slate-700">
                  <button @click="editarGrupo(grupo)" class="mr-2 rounded-lg bg-yellow-500 px-3 py-2 text-white hover:bg-yellow-600">Editar</button>
                  <button @click="eliminarGrupo(grupo.codigo)" class="rounded-lg bg-red-600 px-3 py-2 text-white hover:bg-red-700">Eliminar</button>
                </td>
              </tr>
              <tr v-if="grupos.length === 0">
                <td colspan="7" class="px-4 py-6 text-center text-slate-500">No hay grupos registrados actualmente.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>

    <div v-if="editModal" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-900/50 px-4 py-6">
      <div class="w-full max-w-2xl rounded-3xl bg-white p-8 shadow-2xl">
        <div class="flex items-center justify-between gap-4">
          <div>
            <h3 class="text-2xl font-bold" v-if="editModalMode === 'group'">Editar Grupo</h3>
            <h3 class="text-2xl font-bold" v-else>Editar Materia</h3>
            <p class="text-slate-600" v-if="editModalMode === 'group'">Ajusta el nombre y la capacidad máxima antes de guardar.</p>
            <p class="text-slate-600" v-else>Ajusta los grupos existentes y necesarios para la materia seleccionada.</p>
          </div>
          <button @click="cancelarEdicion" class="text-slate-500 hover:text-slate-900">Cerrar</button>
        </div>

        <div class="mt-6 grid gap-6 sm:grid-cols-2">
          <template v-if="editModalMode === 'group'">
            <div>
              <label class="block text-sm font-semibold text-slate-700">Nombre del grupo</label>
              <input v-model="editGrupo.nombre_grupo" type="text" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-blue-500 focus:outline-none" />
              <p v-if="errors.nombre_grupo" class="mt-2 text-sm text-red-600">{{ errors.nombre_grupo }}</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700">Capacidad máxima</label>
              <input v-model.number="editGrupo.capacidad_maxima" type="number" min="1" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-blue-500 focus:outline-none" />
              <p v-if="errors.capacidad_maxima" class="mt-2 text-sm text-red-600">{{ errors.capacidad_maxima }}</p>
            </div>
          </template>

          <template v-else>
            <div>
              <label class="block text-sm font-semibold text-slate-700">Grupos Existentes</label>
              <input v-model.number="editMateria.grupos_existentes" type="number" min="0" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-blue-500 focus:outline-none" />
              <p v-if="errors.grupos_existentes" class="mt-2 text-sm text-red-600">{{ errors.grupos_existentes }}</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700">Grupos Necesarios</label>
              <input v-model.number="editMateria.grupos_necesarios" type="number" min="0" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-blue-500 focus:outline-none" />
              <p v-if="errors.grupos_necesarios" class="mt-2 text-sm text-red-600">{{ errors.grupos_necesarios }}</p>
            </div>
          </template>
        </div>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-end">
          <button @click="cancelarEdicion" type="button" class="rounded-full border border-slate-300 px-5 py-3 text-slate-700 hover:bg-slate-100">Cancelar</button>
          <button @click="guardarEdicion" type="button" class="rounded-full bg-blue-600 px-5 py-3 text-white hover:bg-blue-700">Guardar cambios</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
  totalInscritos: Number,
  gruposHabilitados: Number,
  gruposExistentes: Number,
  maxPorGrupo: Number,
  materias: Array,
  grupos: Array,
});

const { totalInscritos, gruposHabilitados, gruposExistentes, maxPorGrupo, materias, grupos } = props;

const editModal = ref(false);
const editModalMode = ref('group');
const selectedMateriaCodigo = ref(materias.length > 0 ? materias[0].codigo : '');
const editGrupo = reactive({
  codigo: null,
  nombre_grupo: '',
  capacidad_maxima: 70,
});
const editMateria = reactive({
  codigo: null,
  grupos_existentes: 0,
  grupos_necesarios: 0,
});
const errors = reactive({
  nombre_grupo: '',
  capacidad_maxima: '',
  grupos_existentes: '',
  grupos_necesarios: '',
});

const volver = () => {
  window.history.back();
};

const editarGrupo = (grupo) => {
  editModalMode.value = 'group';
  editGrupo.codigo = grupo.codigo;
  editGrupo.nombre_grupo = grupo.nombre_grupo;
  editGrupo.capacidad_maxima = grupo.capacidad_maxima;
  errors.nombre_grupo = '';
  errors.capacidad_maxima = '';
  editModal.value = true;
};

const editarMateriaSeleccionada = () => {
  if (!selectedMateriaCodigo.value) {
    alert('Selecciona una materia antes de editar.');
    return;
  }

  const materia = materias.find((m) => m.codigo === selectedMateriaCodigo.value);
  if (!materia) {
    alert('Materia seleccionada no encontrada.');
    return;
  }

  editModalMode.value = 'materia';
  editMateria.codigo = materia.codigo;
  editMateria.grupos_existentes = materia.grupos_existentes ?? 0;
  editMateria.grupos_necesarios = materia.grupos_necesarios ?? 0;
  errors.grupos_existentes = '';
  errors.grupos_necesarios = '';
  editModal.value = true;
};

const cancelarEdicion = () => {
  editModal.value = false;
};

const guardarEdicion = async () => {
  try {
    if (editModalMode.value === 'materia') {
      const payload = {
        grupos_existentes: editMateria.grupos_existentes,
        grupos_necesarios: editMateria.grupos_necesarios,
      };

      await axios.patch(`/cu09/materia/${editMateria.codigo}`, payload);
      alert('Valores de materia actualizados correctamente.');
    } else {
      const payload = {
        nombre_grupo: editGrupo.nombre_grupo,
        capacidad_maxima: editGrupo.capacidad_maxima,
      };

      await axios.patch(`/cu09/grupo/${editGrupo.codigo}`, payload);
      alert('Grupo actualizado correctamente.');
    }

    window.location.reload();
  } catch (error) {
    if (error.response?.status === 422 && error.response.data.errors) {
      Object.assign(errors, error.response.data.errors);
      return;
    }

    alert('Error al guardar los cambios: ' + (error.response?.data?.message || error.message));
  }
};

const eliminarGrupo = async (codigo) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este grupo?')) {
    return;
  }

  try {
    await axios.delete(`/cu09/grupo/${codigo}`);
    alert('Grupo eliminado correctamente.');
    window.location.reload();
  } catch (error) {
    alert('Error al eliminar el grupo: ' + (error.response?.data?.message || error.message));
  }
};
</script>
