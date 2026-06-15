<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold">CU03 - Gestionar Postulantes</h1>
            <p class="text-blue-200 mt-2">Gestiona postulantes con CRUD completo y validación de campos.</p>
          </div>
          <button @click="volver" type="button" class="px-4 py-2 bg-white text-blue-800 font-semibold rounded-lg shadow hover:bg-slate-100 transition">
            Volver
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-10 space-y-10">
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
          <h2 class="text-2xl font-bold">Registrar Nuevo Postulante</h2>
          <button @click="cargarPostulantes" class="rounded-full border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100 transition">
            Actualizar lista
          </button>
        </div>

        <form @submit.prevent="guardarPostulante" class="grid gap-6 lg:grid-cols-2">
          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">CI *</label>
            <input v-model="nuevo.ci" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.ci" class="mt-1 text-sm text-red-600">{{ errors.ci }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Nombre *</label>
            <input v-model="nuevo.nombre" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.nombre" class="mt-1 text-sm text-red-600">{{ errors.nombre }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Apellido *</label>
            <input v-model="nuevo.apellido" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.apellido" class="mt-1 text-sm text-red-600">{{ errors.apellido }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Fecha de Nacimiento *</label>
            <input v-model="nuevo.fecha_nacimiento" type="date" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.fecha_nacimiento" class="mt-1 text-sm text-red-600">{{ errors.fecha_nacimiento }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Sexo *</label>
            <select v-model="nuevo.sexo" class="w-full px-4 py-3 border border-slate-300 rounded-xl">
              <option value="">-- Seleccione --</option>
              <option value="M">Masculino</option>
              <option value="F">Femenino</option>
            </select>
            <p v-if="errors.sexo" class="mt-1 text-sm text-red-600">{{ errors.sexo }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Teléfono</label>
            <input v-model="nuevo.telefono" type="tel" class="w-full px-4 py-3 border border-slate-300 rounded-xl" placeholder="Solo dígitos" />
            <p v-if="errors.telefono" class="mt-1 text-sm text-red-600">{{ errors.telefono }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Email *</label>
            <input v-model="nuevo.correo_electronico" type="email" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.correo_electronico" class="mt-1 text-sm text-red-600">{{ errors.correo_electronico }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Ciudad *</label>
            <input v-model="nuevo.ciudad" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.ciudad" class="mt-1 text-sm text-red-600">{{ errors.ciudad }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Dirección *</label>
            <input v-model="nuevo.direccion" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.direccion" class="mt-1 text-sm text-red-600">{{ errors.direccion }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Colegio de Procedencia *</label>
            <input v-model="nuevo.colegio_procedencia" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
            <p v-if="errors.colegio_procedencia" class="mt-1 text-sm text-red-600">{{ errors.colegio_procedencia }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">Título Bachiller *</label>
            <input v-model="nuevo.titulo_bachiller" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" placeholder="Ej: Sí / No" />
            <p v-if="errors.titulo_bachiller" class="mt-1 text-sm text-red-600">{{ errors.titulo_bachiller }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">1ra Opción de Carrera *</label>
            <select v-model="nuevo.carrera_primera_opcion_id" class="w-full px-4 py-3 border border-slate-300 rounded-xl">
              <option value="">-- Seleccione --</option>
              <option v-for="carrera in carreras" :key="carrera.codigo" :value="carrera.codigo">{{ carrera.nombre_carrera }}</option>
            </select>
            <p v-if="errors.carrera_primera_opcion_id" class="mt-1 text-sm text-red-600">{{ errors.carrera_primera_opcion_id }}</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-900 mb-2">2da Opción de Carrera</label>
            <select v-model="nuevo.carrera_segunda_opcion_id" class="w-full px-4 py-3 border border-slate-300 rounded-xl">
              <option value="">-- Ninguna --</option>
              <option v-for="carrera in carreras" :key="`segunda-${carrera.codigo}`" :value="carrera.codigo">{{ carrera.nombre_carrera }}</option>
            </select>
            <p v-if="errors.carrera_segunda_opcion_id" class="mt-1 text-sm text-red-600">{{ errors.carrera_segunda_opcion_id }}</p>
          </div>

          <div class="lg:col-span-2 flex justify-end gap-3 pt-3">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition">Registrar Postulante</button>
          </div>
        </form>
      </div>

      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
          <div>
            <h2 class="text-2xl font-bold">Postulantes Registrados</h2>
            <p class="text-slate-600">Aquí aparecen todos los postulantes activos del grupo Postulante.</p>
          </div>
          <button @click="cargarPostulantes" class="px-5 py-2 bg-slate-100 text-slate-900 rounded-xl hover:bg-slate-200 transition">Actualizar Lista</button>
        </div>

        <div v-if="postulantes.length === 0" class="rounded-2xl border border-slate-200 bg-slate-50 p-8 text-slate-600">
          No hay postulantes registrados en este momento.
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-100 text-slate-700">
                <th class="px-4 py-3 border">Registro</th>
                <th class="px-4 py-3 border">CI</th>
                <th class="px-4 py-3 border">Nombre Completo</th>
                <th class="px-4 py-3 border">Colegio</th>
                <th class="px-4 py-3 border">1ra Opción</th>
                <th class="px-4 py-3 border">2da Opción</th>
                <th class="px-4 py-3 border">Estado</th>
                <th class="px-4 py-3 border">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="postulante in postulantes" :key="postulante.id" class="border-b hover:bg-slate-50">
                <td class="px-4 py-3 border">{{ postulante.registro }}</td>
                <td class="px-4 py-3 border">{{ postulante.ci }}</td>
                <td class="px-4 py-3 border">{{ postulante.nombre }} {{ postulante.apellido }}</td>
                <td class="px-4 py-3 border">{{ postulante.colegio_procedencia }}</td>
                <td class="px-4 py-3 border">{{ postulante.primera_opcion || '-' }}</td>
                <td class="px-4 py-3 border">{{ postulante.segunda_opcion || '-' }}</td>
                <td class="px-4 py-3 border">{{ postulante.estado_asignacion }}</td>
                <td class="px-4 py-3 border space-x-2">
                  <button @click="editarPostulante(postulante)" class="px-3 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600">Editar</button>
                  <button @click="eliminarPostulante(postulante.id)" class="px-3 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600">Eliminar</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div v-if="editMode" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 px-4 py-6">
      <div class="w-full max-w-3xl rounded-3xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="bg-blue-600 px-6 py-4 text-white">
          <div class="mx-auto mb-4 h-2.5 w-32 rounded-full bg-slate-200"></div>
          <div class="flex items-center justify-between gap-4">
            <div>
              <h2 class="text-2xl font-bold">Editar Postulante</h2>
              <p class="text-slate-100">Solo puedes modificar dirección, teléfono, colegio y segunda opción.</p>
            </div>
            <button @click="cancelarEdicion" class="rounded-full border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/20 transition">Cerrar</button>
          </div>
        </div>
        <div class="max-h-[calc(100vh-6rem)] overflow-y-auto p-8 bg-white">
          <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Registro</label>
              <input type="text" :value="postulanteEdit.registro" readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">CI</label>
              <input type="text" :value="postulanteEdit.ci" readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" />
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Nombre</label>
              <input type="text" :value="postulanteEdit.nombre" readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Apellido</label>
              <input type="text" :value="postulanteEdit.apellido" readonly class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-100" />
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Dirección *</label>
              <input v-model="postulanteEdit.direccion" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
              <p v-if="errors.direccion" class="mt-1 text-sm text-red-600">{{ errors.direccion }}</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Teléfono</label>
              <input v-model="postulanteEdit.telefono" type="tel" class="w-full px-4 py-3 border border-slate-300 rounded-xl" placeholder="Solo dígitos" />
              <p v-if="errors.telefono" class="mt-1 text-sm text-red-600">{{ errors.telefono }}</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Email *</label>
              <input v-model="postulanteEdit.correo_electronico" type="email" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
              <p v-if="errors.correo_electronico" class="mt-1 text-sm text-red-600">{{ errors.correo_electronico }}</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Ciudad *</label>
              <input v-model="postulanteEdit.ciudad" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
              <p v-if="errors.ciudad" class="mt-1 text-sm text-red-600">{{ errors.ciudad }}</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Colegio *</label>
              <input v-model="postulanteEdit.colegio_procedencia" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
              <p v-if="errors.colegio_procedencia" class="mt-1 text-sm text-red-600">{{ errors.colegio_procedencia }}</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-900 mb-2">Título Bachiller *</label>
              <input v-model="postulanteEdit.titulo_bachiller" type="text" class="w-full px-4 py-3 border border-slate-300 rounded-xl" />
              <p v-if="errors.titulo_bachiller" class="mt-1 text-sm text-red-600">{{ errors.titulo_bachiller }}</p>
            </div>

            <div class="lg:col-span-2">
              <label class="block text-sm font-semibold text-slate-900 mb-2">1ra Opción de Carrera *</label>
              <select v-model="postulanteEdit.carrera_primera_opcion_id" class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                <option value="">-- Seleccione --</option>
                <option v-for="carrera in carreras" :key="`edit1-${carrera.codigo}`" :value="carrera.codigo">{{ carrera.nombre_carrera }}</option>
              </select>
              <p v-if="errors.carrera_primera_opcion_id" class="mt-1 text-sm text-red-600">{{ errors.carrera_primera_opcion_id }}</p>
            </div>

            <div class="lg:col-span-2">
              <label class="block text-sm font-semibold text-slate-900 mb-2">2da Opción de Carrera</label>
              <select v-model="postulanteEdit.carrera_segunda_opcion_id" class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                <option value="">-- Ninguna --</option>
                <option v-for="carrera in carreras" :key="`edit2-${carrera.codigo}`" :value="carrera.codigo">{{ carrera.nombre_carrera }}</option>
              </select>
              <p v-if="errors.carrera_segunda_opcion_id" class="mt-1 text-sm text-red-600">{{ errors.carrera_segunda_opcion_id }}</p>
            </div>
          </div>

          <div class="mt-8 flex justify-end gap-3">
            <button @click="cancelarEdicion" type="button" class="px-6 py-3 bg-slate-200 text-slate-900 rounded-xl hover:bg-slate-300">Cancelar</button>
            <button @click="guardarEdicion" type="button" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Guardar Cambios</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';

const props = defineProps({
  carreras: Array,
});

const postulantes = ref([]);
const editMode = ref(false);
const errors = reactive({});

const nuevo = reactive({
  ci: '',
  nombre: '',
  apellido: '',
  fecha_nacimiento: '',
  sexo: '',
  direccion: '',
  telefono: '',
  correo_electronico: '',
  ciudad: '',
  colegio_procedencia: '',
  titulo_bachiller: '',
  carrera_primera_opcion_id: '',
  carrera_segunda_opcion_id: '',
});

const postulanteEdit = reactive({
  id: null,
  registro: '',
  ci: '',
  nombre: '',
  apellido: '',
  direccion: '',
  telefono: '',
  correo_electronico: '',
  ciudad: '',
  colegio_procedencia: '',
  titulo_bachiller: '',
  carrera_primera_opcion_id: '',
  carrera_segunda_opcion_id: '',
});

const limpiarFormulario = () => {
  Object.assign(nuevo, {
    ci: '',
    nombre: '',
    apellido: '',
    fecha_nacimiento: '',
    sexo: '',
    direccion: '',
    telefono: '',
    correo_electronico: '',
    ciudad: '',
    colegio_procedencia: '',
    titulo_bachiller: '',
    carrera_primera_opcion_id: '',
    carrera_segunda_opcion_id: '',
  });
};

const limpiarErrores = () => {
  Object.keys(errors).forEach(key => { errors[key] = ''; });
};

const validarPostulante = (datos, esEdicion = false) => {
  limpiarErrores();

  if (!esEdicion && !datos.ci.trim()) {
    errors.ci = 'El CI es requerido.';
  }
  if (!esEdicion && datos.ci && datos.ci.length > 20) {
    errors.ci = 'El CI no puede exceder 20 caracteres.';
  }
  if (!datos.nombre.trim()) {
    errors.nombre = 'El nombre es requerido.';
  }
  if (!datos.apellido.trim()) {
    errors.apellido = 'El apellido es requerido.';
  }
  if (!esEdicion && !datos.fecha_nacimiento) {
    errors.fecha_nacimiento = 'La fecha de nacimiento es requerida.';
  }
  if (!esEdicion && !datos.sexo) {
    errors.sexo = 'El sexo es requerido.';
  }
  if (!datos.direccion.trim()) {
    errors.direccion = 'La dirección es requerida.';
  }
  if (!datos.correo_electronico.trim()) {
    errors.correo_electronico = 'El correo electrónico es requerido.';
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(datos.correo_electronico)) {
    errors.correo_electronico = 'El correo debe tener un formato válido.';
  }
  if (!datos.ciudad.trim()) {
    errors.ciudad = 'La ciudad es requerida.';
  }
  if (!datos.colegio_procedencia.trim()) {
    errors.colegio_procedencia = 'El colegio de procedencia es requerido.';
  }
  if (!datos.titulo_bachiller.trim()) {
    errors.titulo_bachiller = 'El título de bachiller es requerido.';
  }
  if (!datos.carrera_primera_opcion_id) {
    errors.carrera_primera_opcion_id = 'Debe seleccionar la primera opción de carrera.';
  }
  if (datos.carrera_segunda_opcion_id && !props.carreras.find(c => c.codigo === datos.carrera_segunda_opcion_id)) {
    errors.carrera_segunda_opcion_id = 'La segunda opción de carrera no es válida.';
  }
  if (datos.telefono && !/^\d{7,10}$/.test(datos.telefono)) {
    errors.telefono = 'El teléfono debe tener entre 7 y 10 dígitos.';
  }

  return Object.values(errors).every(value => !value);
};

const cargarPostulantes = async () => {
  try {
    const response = await axios.get('/cu03/postulantes');
    postulantes.value = response.data;
  } catch (error) {
    console.error('Error cargando postulantes:', error);
  }
};

const guardarPostulante = async () => {
  if (!validarPostulante(nuevo)) {
    return;
  }

  try {
    await axios.post('/cu03/postulantes', { ...nuevo });
    alert('Postulante registrado correctamente.');
    limpiarFormulario();
    await cargarPostulantes();
  } catch (error) {
    if (error.response?.status === 422 && error.response.data.errors) {
      Object.assign(errors, error.response.data.errors);
      return;
    }
    alert('Error al registrar postulante: ' + (error.response?.data?.message || error.message));
  }
};

const editarPostulante = (postulante) => {
  limpiarErrores();
  editMode.value = true;
  Object.assign(postulanteEdit, {
    id: postulante.id,
    registro: postulante.registro,
    ci: postulante.ci,
    nombre: postulante.nombre,
    apellido: postulante.apellido,
    direccion: postulante.direccion || '',
    telefono: postulante.telefono || '',
    correo_electronico: postulante.correo_electronico || '',
    ciudad: postulante.ciudad || '',
    colegio_procedencia: postulante.colegio_procedencia || '',
    titulo_bachiller: postulante.titulo_bachiller || '',
    carrera_primera_opcion_id: postulante.carrera_primera_opcion_id || '',
    carrera_segunda_opcion_id: postulante.carrera_segunda_opcion_id || '',
  });
};

const cancelarEdicion = () => {
  editMode.value = false;
  Object.assign(postulanteEdit, {
    id: null,
    registro: '',
    ci: '',
    nombre: '',
    apellido: '',
    direccion: '',
    telefono: '',
    correo_electronico: '',
    ciudad: '',
    colegio_procedencia: '',
    titulo_bachiller: '',
    carrera_primera_opcion_id: '',
    carrera_segunda_opcion_id: '',
  });
  limpiarErrores();
};

const volver = () => {
  window.history.back();
};

const guardarEdicion = async () => {
  if (!validarPostulante(postulanteEdit, true)) {
    return;
  }

  try {
    await axios.patch(`/cu03/postulante/${postulanteEdit.id}`, {
      direccion: postulanteEdit.direccion,
      telefono: postulanteEdit.telefono,
      correo_electronico: postulanteEdit.correo_electronico,
      ciudad: postulanteEdit.ciudad,
      colegio_procedencia: postulanteEdit.colegio_procedencia,
      titulo_bachiller: postulanteEdit.titulo_bachiller,
      carrera_primera_opcion_id: postulanteEdit.carrera_primera_opcion_id,
      carrera_segunda_opcion_id: postulanteEdit.carrera_segunda_opcion_id,
    });
    alert('Postulante actualizado correctamente.');
    cancelarEdicion();
    await cargarPostulantes();
  } catch (error) {
    if (error.response?.status === 422 && error.response.data.errors) {
      Object.assign(errors, error.response.data.errors);
      return;
    }
    alert('Error al actualizar postulante: ' + (error.response?.data?.message || error.message));
  }
};

const eliminarPostulante = async (id) => {
  if (!confirm('¿Estás seguro de que deseas eliminar este postulante?')) {
    return;
  }

  try {
    await axios.delete(`/cu03/postulante/${id}`);
    alert('Postulante eliminado correctamente.');
    await cargarPostulantes();
  } catch (error) {
    alert('Error al eliminar postulante: ' + (error.response?.data?.message || error.message));
  }
};

onMounted(() => {
  cargarPostulantes();
});
</script>
