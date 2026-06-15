<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU05 - Registrar Calificaciones por Materia</h1>
            <p class="mt-2 text-slate-200">Selecciona grupo, estudiante y registra las tres notas parciales con validación estricta.</p>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-12">
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="grid gap-6 lg:grid-cols-3 mb-8">
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Grupo</label>
            <select v-model="grupoSeleccionado" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
              <option value="">-- Selecciona un grupo --</option>
              <option v-for="grupo in grupos" :key="grupo.codigo" :value="grupo.codigo">
                {{ grupo.nombre_grupo }} - {{ grupo.nombre_materia }}
              </option>
            </select>
            <p v-if="errors.grupoSeleccionado" class="mt-2 text-sm text-red-600">{{ errors.grupoSeleccionado }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Estudiante</label>
            <select v-model="postulanteSeleccionado" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none" :disabled="!grupoSeleccionado">
              <option value="">-- Selecciona un estudiante --</option>
              <option v-for="postulante in estudiantesFiltrados" :key="postulante.id" :value="postulante.id">
                {{ postulante.registro }} - {{ postulante.nombre }} {{ postulante.apellido }}
              </option>
            </select>
            <p v-if="errors.postulanteSeleccionado" class="mt-2 text-sm text-red-600">{{ errors.postulanteSeleccionado }}</p>
            <p v-if="grupoSeleccionado && estudiantesFiltrados.length === 0" class="mt-2 text-sm text-slate-500">No hay estudiantes registrados en este grupo.</p>
          </div>

          <div class="space-y-4">
            <div>
              <p class="text-sm font-semibold text-slate-900 mb-2">Materia asignada</p>
              <p class="rounded-2xl bg-slate-50 px-4 py-3 text-slate-700">{{ grupoSeleccionadoObj?.nombre_materia ?? 'Seleccione un grupo' }}</p>
            </div>
            <div>
              <p class="text-sm font-semibold text-slate-900 mb-2">Docente asignado</p>
              <p class="rounded-2xl bg-slate-50 px-4 py-3 text-slate-700">{{ grupoSeleccionadoObj ? grupoSeleccionadoObj.docente_codigo + ' - ' + grupoSeleccionadoObj.docente_especialidad : 'Seleccione un grupo' }}</p>
            </div>
          </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3 mb-8">
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Nota parcial 1</label>
            <input v-model.number="notas.nota1" type="number" min="0" max="100" placeholder="0 - 100" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none" />
            <p v-if="errors.nota1" class="mt-2 text-sm text-red-600">{{ errors.nota1 }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Nota parcial 2</label>
            <input v-model.number="notas.nota2" type="number" min="0" max="100" placeholder="0 - 100" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none" />
            <p v-if="errors.nota2" class="mt-2 text-sm text-red-600">{{ errors.nota2 }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Nota parcial 3</label>
            <input v-model.number="notas.nota3" type="number" min="0" max="100" placeholder="0 - 100" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none" />
            <p v-if="errors.nota3" class="mt-2 text-sm text-red-600">{{ errors.nota3 }}</p>
          </div>
        </div>

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <p class="text-sm text-slate-600">Las notas deben estar entre 0 y 100. Solo se guardarán para el estudiante del grupo seleccionado.</p>
          <button @click="guardarCalificaciones" type="button" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
            Guardar calificaciones
          </button>
        </div>

        <div v-if="successMessage" class="mt-6 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-900">
          {{ successMessage }}
        </div>
      </div>

      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8 mt-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
          <div>
            <h2 class="text-2xl font-bold">Calificaciones Registradas</h2>
            <p class="text-slate-600">Registros de calificaciones guardadas por grupo y estudiante.</p>
          </div>
        </div>

        <div v-if="calificaciones.length === 0" class="rounded-2xl border border-slate-200 bg-slate-50 p-8 text-slate-600">
          No hay calificaciones registradas todavía.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50 text-slate-700">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold">Grupo</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Materia</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Estudiante</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Nota 1</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Nota 2</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Nota 3</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Promedio</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Estado</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Fecha</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr v-for="fila in calificaciones" :key="fila.id" class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.nombre_grupo }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.nombre_materia }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.registro }} - {{ fila.nombre }} {{ fila.apellido }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.nota1 }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.nota2 }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.nota3 }}</td>
                <td class="px-4 py-3 text-sm font-bold text-slate-900">{{ fila.promedio ? fila.promedio.toFixed(2) : 'N/A' }}</td>
                <td class="px-4 py-3 text-sm font-bold">
                  <span v-if="fila.estado === 'APROBADO'" class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs text-green-700">
                    ✓ {{ fila.estado }}
                  </span>
                  <span v-else-if="fila.estado === 'REPROBADO'" class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs text-red-700">
                    ✗ {{ fila.estado }}
                  </span>
                  <span v-else class="text-slate-500">Pendiente</span>
                </td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ fila.fecha_examen }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
  grupos: Array,
  postulantes: Array,
  calificaciones: Array,
});

const grupoSeleccionado = ref('');
const postulanteSeleccionado = ref('');
const successMessage = ref('');
const calificaciones = ref(props.calificaciones || []);

const notas = reactive({
  nota1: null,
  nota2: null,
  nota3: null,
});

const errors = reactive({
  grupoSeleccionado: '',
  postulanteSeleccionado: '',
  nota1: '',
  nota2: '',
  nota3: '',
});

const grupoSeleccionadoObj = computed(() => {
  return props.grupos.find((grupo) => grupo.codigo === Number(grupoSeleccionado.value)) || null;
});

const estudiantesFiltrados = computed(() => {
  if (!grupoSeleccionado.value) {
    return [];
  }
  return props.postulantes.filter(
    (postulante) => Number(postulante.codigo_grupo) === Number(grupoSeleccionado.value)
  );
});

watch(grupoSeleccionado, () => {
  postulanteSeleccionado.value = '';
  successMessage.value = '';
  errors.postulanteSeleccionado = '';
});

const limpiarErrores = () => {
  errors.grupoSeleccionado = '';
  errors.postulanteSeleccionado = '';
  errors.nota1 = '';
  errors.nota2 = '';
  errors.nota3 = '';
};

const validarCalificaciones = () => {
  limpiarErrores();
  let valid = true;

  if (!grupoSeleccionado.value) {
    errors.grupoSeleccionado = 'Debes seleccionar un grupo.';
    valid = false;
  }

  if (!postulanteSeleccionado.value) {
    errors.postulanteSeleccionado = 'Debes seleccionar un estudiante.';
    valid = false;
  }

  const validarNota = (valor, campo) => {
    if (valor === null || valor === '' || valor === undefined) {
      errors[campo] = 'La nota es obligatoria.';
      valid = false;
      return;
    }

    if (!Number.isInteger(valor)) {
      errors[campo] = 'La nota debe ser un número entero.';
      valid = false;
      return;
    }

    if (valor < 0 || valor > 100) {
      errors[campo] = 'La nota debe estar entre 0 y 100.';
      valid = false;
    }
  };

  validarNota(notas.nota1, 'nota1');
  validarNota(notas.nota2, 'nota2');
  validarNota(notas.nota3, 'nota3');

  return valid;
};

const guardarCalificaciones = async () => {
  successMessage.value = '';

  if (!validarCalificaciones()) {
    return;
  }

  try {
    await axios.post('/cu05/registrar-calificaciones', {
      grupo_codigo: Number(grupoSeleccionado.value),
      postulante_id: Number(postulanteSeleccionado.value),
      notas: [notas.nota1, notas.nota2, notas.nota3],
    });

    successMessage.value = 'Calificaciones guardadas correctamente.';
    
    // Calcular promedio y estado automáticamente
    const promedio = (notas.nota1 + notas.nota2 + notas.nota3) / 3;
    const estado = promedio >= 60 ? 'APROBADO' : 'REPROBADO';
    
    calificaciones.value.push({
      id: Date.now(),
      registro: props.postulantes.find((p) => p.id === Number(postulanteSeleccionado.value))?.registro || '',
      nombre: props.postulantes.find((p) => p.id === Number(postulanteSeleccionado.value))?.nombre || '',
      apellido: props.postulantes.find((p) => p.id === Number(postulanteSeleccionado.value))?.apellido || '',
      nombre_grupo: grupoSeleccionadoObj.value?.nombre_grupo || '',
      nombre_materia: grupoSeleccionadoObj.value?.nombre_materia || '',
      nota1: notas.nota1,
      nota2: notas.nota2,
      nota3: notas.nota3,
      promedio: promedio,
      estado: estado,
      fecha_examen: new Date().toISOString().slice(0, 10),
    });
    notas.nota1 = null;
    notas.nota2 = null;
    notas.nota3 = null;
  } catch (error) {
    if (error.response?.status === 422 && error.response.data.errors) {
      const responseErrors = error.response.data.errors;
      if (responseErrors.grupo_codigo) {
        errors.grupoSeleccionado = responseErrors.grupo_codigo[0];
      }
      if (responseErrors.postulante_id) {
        errors.postulanteSeleccionado = responseErrors.postulante_id[0];
      }
      if (responseErrors['notas.0']) {
        errors.nota1 = responseErrors['notas.0'][0];
      }
      if (responseErrors['notas.1']) {
        errors.nota2 = responseErrors['notas.1'][0];
      }
      if (responseErrors['notas.2']) {
        errors.nota3 = responseErrors['notas.2'][0];
      }
      return;
    }

    alert('Error guardando las calificaciones: ' + (error.response?.data?.message || error.message));
  }
};

const volver = () => {
  window.history.back();
};
</script>
