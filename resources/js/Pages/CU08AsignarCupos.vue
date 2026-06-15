<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU08 - Asignar Cupos por Primera y Segunda Opción</h1>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-12">
      <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="flex items-center gap-4">
          <p class="text-slate-600">El algoritmo asigna cupos por primera opción, luego segunda opción y finalmente a cualquier carrera con cupo disponible.</p>
          <button @click="ejecutarAsignacion" :disabled="loading" class="ml-auto px-4 py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700">
            {{ loading ? 'Ejecutando...' : 'Ejecutar asignación' }}
          </button>
        </div>

        <div v-if="results" class="mt-6">
          <div class="rounded-md bg-slate-50 p-4">
            <p><strong>Total procesados:</strong> {{ results.summary.procesados }}</p>
            <p><strong>Asignados:</strong> {{ results.summary.asignados }}</p>
            <p><strong>Rechazados (no cumple requisitos):</strong> {{ results.summary.rechazados }}</p>
            <p><strong>Sin cupo:</strong> {{ results.summary.sin_cupo }}</p>
          </div>

          <div class="mt-4 bg-white rounded-md shadow p-4">
            <h3 class="font-bold mb-2">Detalles</h3>
            <div v-if="results.details.length === 0" class="text-slate-600">No hay detalles.</div>
            <table v-else class="min-w-full">
              <thead>
                <tr class="text-left text-sm text-slate-700">
                  <th class="pr-4">Registro</th>
                  <th>Resultado</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="d in results.details" :key="d.registro" class="border-t">
                  <td class="py-2">{{ d.registro }}</td>
                  <td class="py-2">{{ d.resultado }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    
    <div class="max-w-6xl mx-auto px-4 pb-12">
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8 mb-6">
        <h2 class="text-2xl font-bold mb-4">Cupos por Carrera</h2>

        <!-- Formulario rápido para añadir cupos -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
          <select v-model="form.gestion_codigo" class="rounded-xl border p-2">
            <option value="">-- Gestión --</option>
            <option v-for="g in gestiones" :key="g.codigo" :value="g.codigo">{{ g.gestion }} - {{ g.anio }}</option>
          </select>
          <select v-model="form.carrera_codigo" class="rounded-xl border p-2">
            <option value="">-- Carrera --</option>
            <option v-for="c in carreras" :key="c.codigo" :value="c.codigo">{{ c.sigla }} - {{ c.nombre_carrera }}</option>
          </select>
          <input type="number" v-model.number="form.cupo_maximo" placeholder="Cupo máximo" class="rounded-xl border p-2" />
          <input type="number" v-model.number="form.cupos_disponibles" placeholder="Cupos disponibles" class="rounded-xl border p-2" />
        </div>
        <div class="flex gap-2 mb-6">
          <button @click="guardarCupo" class="px-4 py-2 bg-blue-600 text-white rounded">Añadir cupo</button>
          <button @click="limpiarFormulario" class="px-4 py-2 bg-slate-400 text-white rounded">Limpiar</button>
        </div>

        <div v-if="cuposLocal.length === 0" class="text-slate-600">No hay cupos configurados.</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold">Código</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Sigla</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Nombre</th>
                <th class="px-4 py-3 text-center text-sm font-semibold">Cupo Máximo</th>
                <th class="px-4 py-3 text-center text-sm font-semibold">Cupos Disponibles</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Año</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Gestión</th>
                <th class="px-4 py-3 text-center text-sm font-semibold">Acciones</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
              <tr v-for="c in cuposLocal" :key="c.cupo_codigo" class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm font-semibold">{{ c.codigo }}</td>
                <td class="px-4 py-3 text-sm">{{ c.sigla }}</td>
                <td class="px-4 py-3 text-sm">{{ c.nombre_carrera }}</td>
                <td class="px-4 py-3 text-sm text-center font-semibold">{{ c.cupo_maximo }}</td>
                <td class="px-4 py-3 text-sm text-center font-semibold">{{ c.cupos_disponibles }}</td>
                <td class="px-4 py-3 text-sm">{{ c.anio }}</td>
                <td class="px-4 py-3 text-sm">{{ c.gestion }}</td>
                <td class="px-4 py-3 text-center text-sm">
                  <button @click="confirmDelete(c)" class="text-red-600 hover:text-red-900 font-semibold">Eliminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <h2 class="text-2xl font-bold mb-4">Estudiantes ingresados (solo los asignados)</h2>
        <div v-if="ingresados && ingresados.length === 0" class="text-slate-600">No hay estudiantes ingresados.</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold">Registro</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">1ra Opción</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">2da Opción</th>
                <th class="px-4 py-3 text-center text-sm font-semibold">Cupos Restantes</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Año</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">Gestión</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
              <tr v-for="p in ingresados" :key="p.registro" class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm font-semibold">{{ p.registro }}</td>
                <td class="px-4 py-3 text-sm">{{ p.primera_sigla || '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ p.segunda_sigla || '-' }}</td>
                <td class="px-4 py-3 text-sm text-center font-semibold">{{ p.cupos_disponibles ?? '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ p.anio || '-' }}</td>
                <td class="px-4 py-3 text-sm">{{ p.gestion || '-' }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
  cupos: Array,
  carreras: Array,
  gestiones: Array,
  ingresados: Array,
});

const cuposLocal = ref(props.cupos || []);
const carreras = ref(props.carreras || []);
const gestiones = ref(props.gestiones || []);
const ingresados = ref(props.ingresados || []);
const results = ref(null);
const loading = ref(false);

const form = ref({
  gestion_codigo: '',
  carrera_codigo: '',
  cupo_maximo: null,
  cupos_disponibles: null,
});
const errors = ref({});
const deleteTarget = ref(null);

const ejecutarAsignacion = async () => {
  if (loading.value) return;
  if (!confirm('¿Ejecutar asignación de cupos ahora? Esto actualizará los cupos y asignará postulantes.')) return;
  loading.value = true;
  try {
    const resp = await axios.post('/cu08/asignar-cupos');
    results.value = resp.data;
    cuposLocal.value = resp.data.cupos || cuposLocal.value;
    alert(resp.data.message || 'Asignación completada');
  } catch (err) {
    alert('Error: ' + (err.response?.data?.message || err.message));
  } finally {
    loading.value = false;
  }
};

const guardarCupo = async () => {
  errors.value = {};
  if (!form.value.gestion_codigo) { alert('Selecciona una gestión'); return; }
  if (!form.value.carrera_codigo) { alert('Selecciona una carrera'); return; }
  try {
    await axios.post('/cu07/configurar-cupos', {
      gestion_codigo: Number(form.value.gestion_codigo),
      anio: new Date().getFullYear(),
      carrera_id: form.value.carrera_codigo,
      cupo_maximo: form.value.cupo_maximo,
      cupos_disponibles: form.value.cupos_disponibles,
    });
    window.location.reload();
  } catch (err) {
    alert('Error: ' + (err.response?.data?.message || err.message));
  }
};

const limpiarFormulario = () => {
  form.value.gestion_codigo = '';
  form.value.carrera_codigo = '';
  form.value.cupo_maximo = null;
  form.value.cupos_disponibles = null;
};

const confirmDelete = (c) => {
  if (!confirm('Confirmar eliminar este cupo?')) return;
  eliminarCupo(c);
};

const eliminarCupo = async (c) => {
  try {
    await axios.delete(`/cu07/configurar-cupos/${c.cupo_codigo}`);
    window.location.reload();
  } catch (err) {
    alert('Error: ' + (err.response?.data?.message || err.message));
  }
};

const volver = () => {
  window.history.back();
};
</script>
