<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU06 - Calcular Promedio y Estado</h1>
            <p class="mt-2 text-slate-200">Cálculo automático de promedios y estados (APROBADO/REPROBADO >= 60 puntos)</p>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
      <!-- Estadísticas -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
          <p class="text-slate-500 text-sm font-semibold">Total Calificados</p>
          <p class="text-3xl font-bold text-slate-900">{{ estadisticas.total_calificados }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
          <p class="text-slate-500 text-sm font-semibold">Aprobados</p>
          <p class="text-3xl font-bold text-green-600">{{ estadisticas.total_aprobados }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-red-500">
          <p class="text-slate-500 text-sm font-semibold">Reprobados</p>
          <p class="text-3xl font-bold text-red-600">{{ estadisticas.total_reprobados }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-500">
          <p class="text-slate-500 text-sm font-semibold">Promedio General</p>
          <p class="text-3xl font-bold text-purple-600">{{ estadisticas.promedio_general ? estadisticas.promedio_general.toFixed(2) : 'N/A' }}</p>
        </div>
      </div>

      <!-- Tabla de Calificaciones -->
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="mb-6">
          <h2 class="text-2xl font-bold">Resultados por Estudiante</h2>
          <p class="text-slate-600">Registro de notas, promedios y estados (calculados automáticamente)</p>
        </div>

        <div v-if="calificaciones.length === 0" class="rounded-2xl border border-slate-200 bg-slate-50 p-8 text-slate-600 text-center">
          No hay calificaciones registradas todavía.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Registro</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Materia</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Nota 1</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Nota 2</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Nota 3</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-slate-700">Estado</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr v-for="cal in calificaciones" :key="cal.id" class="hover:bg-slate-50">
                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ cal.registro }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ cal.nombre_materia }}</td>
                <td class="px-4 py-3 text-sm text-center text-slate-700">{{ cal.nota1 }}</td>
                <td class="px-4 py-3 text-sm text-center text-slate-700">{{ cal.nota2 }}</td>
                <td class="px-4 py-3 text-sm text-center text-slate-700">{{ cal.nota3 }}</td>
                <td class="px-4 py-3 text-sm text-center font-bold">
                  <span v-if="cal.estado === 'APROBADO'" class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-green-700">
                    ✓ APROBADO
                  </span>
                  <span v-else class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-red-700">
                    ✗ REPROBADO
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  calificaciones: Array,
  estadisticas: Object,
});

const volver = () => {
  window.history.back();
};
</script>

