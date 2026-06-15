<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-800 text-white py-16 px-4">
    <div class="max-w-3xl mx-auto bg-white/95 rounded-3xl shadow-2xl overflow-hidden">
      <div class="grid grid-cols-1 lg:grid-cols-2">
        <div class="p-10 bg-blue-900 text-white">
          <img src="https://www.ficct.uagrm.edu.bo:3000/uploads/faculty/Escudo_FICCT.png" alt="Escudo FICCT" class="w-24 h-24 rounded-full border border-white/20 mb-8" />
          <h1 class="text-3xl font-bold mb-3">Ingreso de usuario</h1>
          <p class="text-slate-200">Selecciona tu rol y completa los datos. Los postulantes ingresan con registro + CI, los demás roles ingresan con CI + contraseña.</p>
        </div>

        <div class="p-10 bg-white text-slate-900">
          <div class="flex justify-between items-center mb-8">
            <div>
              <h2 class="text-xl font-bold">Login CUP</h2>
              <p class="text-sm text-slate-500">Registra tu ingreso por rol</p>
            </div>
            <Link href="/" class="text-sm text-blue-700 hover:underline">Volver</Link>
          </div>

          <form @submit.prevent="submit" class="space-y-5">
            <div>
              <label class="block text-sm font-medium">{{ isPostulante ? 'Registro' : 'CI' }}</label>
              <input
                v-if="isPostulante"
                v-model="form.registro"
                type="text"
                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500"
              />
              <input
                v-else
                v-model="form.ci"
                type="text"
                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500"
              />
              <span v-if="errors.registro && isPostulante" class="text-red-600 text-sm">{{ errors.registro }}</span>
              <span v-if="errors.ci && !isPostulante" class="text-red-600 text-sm">{{ errors.ci }}</span>
            </div>

            <div>
              <label class="block text-sm font-medium">{{ isPostulante ? 'CI (contraseña)' : 'Contraseña' }}</label>
              <input
                v-if="isPostulante"
                v-model="form.ci"
                type="password"
                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500"
              />
              <input
                v-else
                v-model="form.password"
                type="password"
                class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500"
              />
              <span v-if="errors.ci && isPostulante" class="text-red-600 text-sm">{{ errors.ci }}</span>
              <span v-if="errors.password && !isPostulante" class="text-red-600 text-sm">{{ errors.password }}</span>
              <p v-if="!isPostulante" class="mt-2 text-xs text-slate-500">La contraseña inicial es tu mismo CI.</p>
            </div>

            <div>
              <label class="block text-sm font-medium">Seleccione su rol</label>
              <select v-model="form.role" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500">
                <option value="">Selecciona un rol</option>
                <option v-for="(label, key) in roles" :key="key" :value="key">{{ label }}</option>
              </select>
              <span v-if="errors.role" class="text-red-600 text-sm">{{ errors.role }}</span>
            </div>

            <div v-if="!isPostulante && form.role" class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <p class="font-semibold text-slate-900">¿Deseas cambiar tu contraseña?</p>
                  <p class="text-sm text-slate-500">Puedes actualizarla aquí con letras y números.</p>
                </div>
                <button type="button" @click="togglePasswordChange" class="px-4 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-600 transition">
                  {{ showPasswordChange ? 'Ocultar' : 'Cambiar contraseña' }}
                </button>
              </div>

              <div v-if="showPasswordChange" class="mt-4 space-y-4">
                <div>
                  <label class="block text-sm font-medium">Nueva contraseña</label>
                  <input
                    v-model="form.new_password"
                    type="password"
                    class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-blue-500"
                    placeholder="Ej: ABC123def"
                  />
                  <span v-if="errors.new_password" class="text-red-600 text-sm">{{ errors.new_password }}</span>
                </div>
              </div>
            </div>

            <div class="flex justify-end gap-3">
              <button type="submit" class="px-6 py-3 bg-yellow-400 text-blue-900 rounded-xl font-semibold">Ingresar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

defineProps({
  roles: Object,
  errors: Object,
});

const form = useForm({
  registro: '',
  ci: '',
  password: '',
  new_password: '',
  role: '',
});

const showPasswordChange = ref(false);
const isPostulante = computed(() => form.role === 'postulante');

watch(
  () => form.role,
  (role) => {
    showPasswordChange.value = false;
    if (role === 'postulante') {
      form.password = '';
      form.new_password = '';
    } else {
      form.registro = '';
    }
  }
);

const togglePasswordChange = () => {
  showPasswordChange.value = !showPasswordChange.value;
};

const submit = () => {
  form.post(route('postulacion.login.submit'));
};
</script>
