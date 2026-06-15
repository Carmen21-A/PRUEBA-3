<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU10 - Asignar Postulantes a Grupos</h1>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-12">
      <div class="bg-white rounded-lg shadow-lg p-8">
        <p class="text-slate-600">Aquí se mostrará la funcionalidad de CU10: asignar postulantes a grupos.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
const volver = () => {
  window.history.back();
};
</script>
