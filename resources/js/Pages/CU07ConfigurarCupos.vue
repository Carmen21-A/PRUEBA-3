<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU07 - Configurar Cupos por Carrera</h1>
            <p class="mt-2 text-slate-200">Establece los cupos máximos de admisión para cada carrera en cada gestión académica</p>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-12">
      <!-- Formulario -->
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8 mb-8">
        <h2 class="text-2xl font-bold mb-6">Formulario de Configuración</h2>

        <!-- Gestión y Año -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Gestión Académica</label>
            <select v-model="formulario.gestion_codigo" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
              <option value="">-- Selecciona gestión --</option>
              <option value="1">Gestión 1</option>
              <option value="2">Gestión 2</option>
            </select>
            <p v-if="errors.gestion_codigo" class="mt-2 text-sm text-red-600">{{ errors.gestion_codigo }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Año</label>
            <input 
              v-model.number="formulario.anio" 
              type="number" 
              placeholder="2026"
              class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
            />
            <p v-if="errors.anio" class="mt-2 text-sm text-red-600">{{ errors.anio }}</p>
          </div>
        </div>

        <!-- Carrera y Datos -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Carrera</label>
            <select v-model="formulario.carrera_codigo" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
              <option value="">-- Selecciona carrera --</option>
              <option v-for="carrera in carreras" :key="carrera.codigo" :value="carrera.codigo">
                {{ carrera.sigla }} - {{ carrera.nombre_carrera }}
              </option>
            </select>
            <p v-if="errors.carrera_codigo" class="mt-2 text-sm text-red-600">{{ errors.carrera_codigo }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Cupo Máximo</label>
            <input 
              v-model.number="formulario.cupo_maximo" 
              type="number" 
              min="1"
              placeholder="Ej: 70"
              class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
            />
            <p v-if="errors.cupo_maximo" class="mt-2 text-sm text-red-600">{{ errors.cupo_maximo }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Cupos Disponibles</label>
            <input 
              v-model.number="formulario.cupos_disponibles" 
              type="number" 
              min="0"
              placeholder="Ej: 70"
              class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
            />
            <p v-if="errors.cupos_disponibles" class="mt-2 text-sm text-red-600">{{ errors.cupos_disponibles }}</p>
          </div>
        </div>

        <!-- Botones -->
        <div class="flex gap-4">
          <button @click="guardarCupo" type="button" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
            Guardar
          </button>
          <button @click="limpiarFormulario" type="button" class="inline-flex items-center justify-center rounded-full bg-slate-400 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-500">
            Limpiar
          </button>
        </div>

        <!-- Mensaje de éxito -->
        <div v-if="successMessage" class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-900">
          {{ successMessage }}
        </div>
      </div>

      <!-- Tabla de Cupos -->
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="mb-6">
          <h2 class="text-2xl font-bold">Cupos Configurados</h2>
          <p class="text-slate-600">Tabla de cupos por carrera, gestión y año</p>
        </div>

        <div v-if="cupos.length === 0" class="rounded-2xl border border-slate-200 bg-slate-50 p-8 text-slate-600 text-center">
          No hay cupos configurados todavía.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Código</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Sigla</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Nombre Carrera</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Facultad</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Cupo Máximo</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Cupos Disponibles</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Gestión</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Año</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr v-for="cupo in cupos" :key="cupo.cupo_codigo" class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ cupo.codigo }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ cupo.sigla }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ cupo.nombre_carrera }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ cupo.facultad_sigla }}</td>
                <td class="px-4 py-3 text-sm text-center text-slate-700 font-semibold">{{ cupo.cupo_maximo }}</td>
                <td class="px-4 py-3 text-sm text-center text-slate-700 font-semibold">{{ cupo.cupos_disponibles }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ cupo.gestion }}</td>
                <td class="px-4 py-3 text-sm text-center text-slate-700">{{ cupo.anio }}</td>
                <td class="px-4 py-3 text-center text-sm">
                  <button @click="editarCupo(cupo)" class="text-blue-600 hover:text-blue-900 font-semibold mr-2">Editar</button>
                  <button @click="confirmDelete(cupo)" class="text-red-600 hover:text-red-900 font-semibold">Eliminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal de Edición -->
      <div v-if="showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full mx-4 p-8">
          <h3 class="text-2xl font-bold mb-6">Editar Cupo</h3>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Gestión</label>
              <select v-model="editFormulario.gestion_codigo" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
                <option value="1">Gestión 1</option>
                <option value="2">Gestión 2</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Año</label>
              <input 
                v-model.number="editFormulario.anio" 
                type="number" 
                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
              />
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Cupo Máximo</label>
              <input 
                v-model.number="editFormulario.cupo_maximo" 
                type="number" 
                min="1"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Cupos Disponibles</label>
              <input 
                v-model.number="editFormulario.cupos_disponibles" 
                type="number" 
                min="0"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
              />
            </div>
          </div>

          <div class="flex gap-4">
            <button @click="actualizarCupo" class="flex-1 rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
              Guardar cambios
            </button>
            <button @click="showEditModal = false" class="flex-1 rounded-full bg-slate-400 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-500 transition">
              Cancelar
            </button>
          </div>
        </div>
      </div>

      <!-- Modal de Confirmación de Eliminar -->
      <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 p-8">
          <h3 class="text-2xl font-bold mb-4">Confirmar eliminación</h3>
          <p class="text-slate-600 mb-6">¿Estás seguro de que deseas eliminar el cupo para <strong>{{ deleteTarget?.sigla }} ({{ deleteTarget?.nombre_carrera }})</strong>?</p>
          
          <div class="flex gap-4">
            <button @click="eliminarCupo" class="flex-1 rounded-full bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700 transition">
              Eliminar
            </button>
            <button @click="showDeleteModal = false" class="flex-1 rounded-full bg-slate-400 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-500 transition">
              Cancelar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
  carreras: Array,
  cupos: Array,
});

const formulario = reactive({
  gestion_codigo: '',
  anio: new Date().getFullYear(),
  carrera_codigo: '',
  cupo_maximo: null,
  cupos_disponibles: null,
});

const editFormulario = reactive({
  cupo_codigo: null,
  gestion_codigo: '',
  anio: '',
  cupo_maximo: null,
  cupos_disponibles: null,
});

const errors = reactive({});
const successMessage = ref('');
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const deleteTarget = ref(null);

const guardarCupo = async () => {
  successMessage.value = '';
  Object.assign(errors, {});

  if (!formulario.gestion_codigo) {
    errors.gestion_codigo = 'Debes seleccionar una gestión.';
    return;
  }

  if (!formulario.carrera_codigo) {
    errors.carrera_codigo = 'Debes seleccionar una carrera.';
    return;
  }

  if (!formulario.cupo_maximo || formulario.cupo_maximo < 1) {
    errors.cupo_maximo = 'El cupo máximo debe ser mayor a 0.';
    return;
  }

  if (formulario.cupos_disponibles === null || formulario.cupos_disponibles < 0) {
    errors.cupos_disponibles = 'Los cupos disponibles no pueden ser negativos.';
    return;
  }

  try {
    await axios.post('/cu07/configurar-cupos', {
      gestion_codigo: Number(formulario.gestion_codigo),
      anio: formulario.anio,
      carrera_id: formulario.carrera_codigo,
      cupo_maximo: formulario.cupo_maximo,
      cupos_disponibles: formulario.cupos_disponibles,
    });

    successMessage.value = 'Cupo guardado correctamente.';
    limpiarFormulario();

    setTimeout(() => {
      window.location.reload();
    }, 1500);
  } catch (error) {
    if (error.response?.status === 422 && error.response.data.errors) {
      Object.assign(errors, error.response.data.errors);
      return;
    }
    alert('Error: ' + (error.response?.data?.message || error.message));
  }
};

const limpiarFormulario = () => {
  formulario.gestion_codigo = '';
  formulario.anio = new Date().getFullYear();
  formulario.carrera_codigo = '';
  formulario.cupo_maximo = null;
  formulario.cupos_disponibles = null;
  Object.assign(errors, {});
};

const editarCupo = (cupo) => {
  editFormulario.cupo_codigo = cupo.cupo_codigo;
  editFormulario.gestion_codigo = cupo.gestion_codigo;
  editFormulario.anio = cupo.anio;
  editFormulario.cupo_maximo = cupo.cupo_maximo;
  editFormulario.cupos_disponibles = cupo.cupos_disponibles;
  showEditModal.value = true;
};

const actualizarCupo = async () => {
  try {
    await axios.put(`/cu07/configurar-cupos/${editFormulario.cupo_codigo}`, {
      gestion_codigo: Number(editFormulario.gestion_codigo),
      anio: editFormulario.anio,
      cupo_maximo: editFormulario.cupo_maximo,
      cupos_disponibles: editFormulario.cupos_disponibles,
    });

    successMessage.value = 'Cupo actualizado correctamente.';
    showEditModal.value = false;

    setTimeout(() => {
      window.location.reload();
    }, 1500);
  } catch (error) {
    alert('Error: ' + (error.response?.data?.message || error.message));
  }
};

const confirmDelete = (cupo) => {
  deleteTarget.value = cupo;
  showDeleteModal.value = true;
};

const eliminarCupo = async () => {
  try {
    await axios.delete(`/cu07/configurar-cupos/${deleteTarget.value.cupo_codigo}`);

    successMessage.value = 'Cupo eliminado correctamente.';
    showDeleteModal.value = false;

    setTimeout(() => {
      window.location.reload();
    }, 1500);
  } catch (error) {
    alert('Error: ' + (error.response?.data?.message || error.message));
  }
};

const volver = () => {
  window.history.back();
};
</script>
