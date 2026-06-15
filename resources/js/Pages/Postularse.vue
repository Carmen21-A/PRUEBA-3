<template>
  <div class="min-h-screen bg-cover bg-center" style="background-image: url('https://static.vecteezy.com/system/resources/thumbnails/009/871/929/small/abstract-wave-blue-background-free-vector.jpg')">
    <div class="backdrop-blur-sm bg-white/80 min-h-screen">
      <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
          <div class="flex items-center gap-4">
            <img src="https://www.ficct.uagrm.edu.bo:3000/uploads/faculty/Escudo_FICCT.png" alt="Escudo FICCT" class="w-20 h-20 rounded-full bg-white p-2 shadow" />
            <div>
              <h1 class="text-2xl sm:text-3xl font-bold text-blue-900">FACULTAD DE INGENIERÍA EN CIENCIAS DE LA COMPUTACIÓN Y TELECOMUNICACIONES</h1>
              <p class="text-sm text-blue-700">Formulario de postulación a cursos preuniversitarios</p>
            </div>
          </div>

          <Link href="/" class="px-4 py-2 bg-blue-900 text-white rounded-lg shadow hover:bg-blue-700 transition">
            Retroceder
          </Link>
        </div>

        <div class="bg-white/95 shadow-2xl rounded-3xl border border-slate-200 p-8">
          <h2 class="text-3xl font-bold text-blue-900 mb-4">Postúlate a CUP</h2>
          <p class="text-sm text-slate-600 mb-6">Completa tus datos para inscribirte en los cursos preuniversitarios. El pago es automático y no puedes modificar el monto.</p>

          <form @submit.prevent="submit" class="space-y-6">
            <div class="grid gap-6 lg:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-slate-700">Nombre</label>
                <input v-model="form.nombre" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.nombre" class="text-red-600 text-sm">{{ errors.nombre }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Apellido</label>
                <input v-model="form.apellido" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.apellido" class="text-red-600 text-sm">{{ errors.apellido }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">CI</label>
                <input v-model="form.ci" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.ci" class="text-red-600 text-sm">{{ errors.ci }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Fecha de Nacimiento</label>
                <input v-model="form.fecha_nacimiento" type="date" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.fecha_nacimiento" class="text-red-600 text-sm">{{ errors.fecha_nacimiento }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Sexo</label>
                <select v-model="form.sexo" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300">
                  <option value="">Selecciona</option>
                  <option value="M">M</option>
                  <option value="F">F</option>
                </select>
                <span v-if="errors.sexo" class="text-red-600 text-sm">{{ errors.sexo }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Dirección</label>
                <input v-model="form.direccion" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.direccion" class="text-red-600 text-sm">{{ errors.direccion }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Teléfono</label>
                <input v-model="form.telefono" type="text" placeholder="Opcional" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.telefono" class="text-red-600 text-sm">{{ errors.telefono }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input v-model="form.correo_electronico" type="email" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.correo_electronico" class="text-red-600 text-sm">{{ errors.correo_electronico }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Ciudad</label>
                <input v-model="form.ciudad" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.ciudad" class="text-red-600 text-sm">{{ errors.ciudad }}</span>
              </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-slate-700">Colegio</label>
                <input v-model="form.colegio_procedencia" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.colegio_procedencia" class="text-red-600 text-sm">{{ errors.colegio_procedencia }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Título Bachiller</label>
                <input v-model="form.titulo_bachiller" type="text" placeholder="Ej. 1234A" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300" />
                <span v-if="errors.titulo_bachiller" class="text-red-600 text-sm">{{ errors.titulo_bachiller }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Carrera Primera Opción</label>
                <select v-model="form.carrera_primera_opcion_id" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300">
                  <option value="">Selecciona una carrera</option>
                  <option v-for="carrera in carreras" :key="carrera.codigo" :value="carrera.codigo">{{ carrera.nombre_carrera }}</option>
                </select>
                <span v-if="errors.carrera_primera_opcion_id" class="text-red-600 text-sm">{{ errors.carrera_primera_opcion_id }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Carrera Segunda Opción</label>
                <select v-model="form.carrera_segunda_opcion_id" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-300">
                  <option value="">No aplica / vacío</option>
                  <option v-for="carrera in carreras" :key="`sec-${carrera.codigo}`" :value="carrera.codigo">{{ carrera.nombre_carrera }}</option>
                </select>
                <span v-if="errors.carrera_segunda_opcion_id" class="text-red-600 text-sm">{{ errors.carrera_segunda_opcion_id }}</span>
              </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3 items-end">
              <div>
                <label class="block text-sm font-medium text-slate-700">Pago</label>
                <input value="150.00 BS" disabled class="mt-2 w-full rounded-xl border border-slate-300 bg-slate-100 px-4 py-3" />
              </div>
              <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-slate-700">Método de Pago</label>
                <div class="mt-2 flex flex-wrap gap-3">
                  <button type="button" @click="form.payment_method = 'virtual'" :class="form.payment_method === 'virtual' ? activeButton : defaultButton">Pago Virtual</button>
                  <button type="button" @click="form.payment_method = 'physical'" :class="form.payment_method === 'physical' ? activeButton : defaultButton">Pago Físico</button>
                </div>
                <span v-if="errors.payment_method" class="text-red-600 text-sm">{{ errors.payment_method }}</span>
              </div>
            </div>

            <div v-if="form.payment_method === 'virtual'" class="rounded-3xl border border-blue-200 bg-blue-50 p-6">
              <div class="flex flex-col items-center gap-4 text-center">
                <p class="text-blue-900 font-semibold">Escanea el código QR de Yape para pagar</p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=YAPE+FACULTAD+FICCT" alt="QR de Yape" class="mx-auto rounded-xl shadow-lg" />
                <p class="text-sm text-slate-700">También puede aproximarse a la ventanilla de la facultad para hacer su pago correspondiente.</p>
              </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
              <p class="font-semibold text-slate-800">Estado</p>
              <p class="mt-2 text-lg font-bold" :class="form.payment_method === 'virtual' ? 'text-emerald-700' : 'text-orange-700'">{{ form.payment_method === 'virtual' ? 'Pagado' : 'Pendiente' }}</p>
            </div>

            <div class="flex justify-end">
              <button type="submit" class="px-8 py-4 bg-yellow-400 text-blue-900 rounded-xl font-bold shadow hover:bg-yellow-300 transition">Finalizar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
  carreras: Array,
  errors: Object,
});

const form = useForm({
  nombre: '',
  apellido: '',
  ci: '',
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
  payment_method: 'virtual',
});

const defaultButton = 'px-5 py-3 rounded-full border border-blue-300 text-blue-700 bg-white hover:bg-blue-50 transition';
const activeButton = 'px-5 py-3 rounded-full border border-blue-600 bg-blue-700 text-white transition';

const submit = () => {
  form.post(route('postulacion.store'));
};
</script>

<style scoped>
body {
  margin: 0;
}
</style>
