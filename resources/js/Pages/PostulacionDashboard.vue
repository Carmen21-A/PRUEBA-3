<template>
  <div class="min-h-screen bg-slate-100">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-6 shadow-lg">
      <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <img src="https://www.ficct.uagrm.edu.bo:3000/uploads/faculty/Escudo_FICCT.png" alt="Escudo FICCT" class="w-16 h-16 rounded-full bg-white p-2" />
          <div>
            <p class="text-sm uppercase tracking-[0.2em]">FACULTAD DE INGENIERÍA EN CIENCIAS DE LA COMPUTACIÓN Y TELECOMUNICACIONES</p>
            <p class="text-2xl font-bold">CURSOS PREUNIVERSITARIOS (CUP)</p>
          </div>
        </div>
        <div class="flex flex-col sm:flex-row items-end gap-6">
          <div class="text-right">
            <p class="text-sm text-blue-200">Rol</p>
            <p class="text-xl font-semibold">{{ role }}</p>
          </div>
          <a href="/postularse/logout" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition-colors">Cerrar Sesión</a>
        </div>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 -mt-6">
      <nav class="bg-transparent flex justify-center overflow-x-auto">
        <div class="flex flex-wrap justify-center items-start gap-2 sm:gap-3 bg-transparent px-2 py-3 rounded-md">
          <template v-for="(label, i) in ['P1','P2','P3','P4','P5']" :key="label">
            <div class="relative" @mouseenter="onButtonEnter(i)" @mouseleave="onButtonLeave(i)">
              <button class="px-3 py-2 sm:px-4 text-sm sm:text-base p-pill bg-white border border-slate-200 rounded-md shadow-sm hover:shadow-md font-semibold whitespace-nowrap">
                {{ label }}
              </button>

              <div v-if="isOpen(i)" @mouseenter="onMenuEnter(i)" @mouseleave="onMenuLeave(i)" class="absolute left-0 mt-2 w-48 sm:w-64 bg-white border border-slate-200 rounded-md shadow-lg z-[9999]">
                <ul>
                  <li v-for="(opt, idx) in filteredMenus[i]" :key="idx" class="px-4 py-2 hover:bg-slate-100">
                    <a 
                      :href="obtenerRuta(i, opt.codigo)"
                      class="block text-sm text-slate-700 font-medium" 
                      tabindex="0"
                    >
                      {{ opt.nombre }}
                    </a>
                  </li>
                  <li v-if="filteredMenus[i].length === 0" class="px-4 py-2 text-sm text-slate-500">(No hay opciones)</li>
                </ul>
              </div>
            </div>
          </template>
        </div>
      </nav>
    </div>

    <div class="max-w-5xl mx-auto px-4 py-12">
      <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <h2 class="text-3xl font-bold text-slate-900 mb-4">Bienvenido {{ displayName }}</h2>
        <p class="text-slate-600 mb-6">Ya puedes continuar con tu proceso según tu rol.</p>

        <div class="grid gap-6 md:grid-cols-2">
          <div class="rounded-3xl border border-slate-200 p-6 bg-slate-50">
            <p class="text-sm text-slate-500">Registro</p>
            <p class="mt-2 text-xl font-semibold text-slate-900">{{ registro }}</p>
          </div>
          <div class="rounded-3xl border border-slate-200 p-6 bg-slate-50">
            <p class="text-sm text-slate-500">Rol</p>
            <p class="mt-2 text-xl font-semibold text-slate-900">{{ role }}</p>
          </div>
        </div>

        <div class="mt-8 rounded-3xl border border-blue-200 bg-blue-50 p-6">
          <p class="font-semibold text-blue-900">Siguiente paso</p>
          <p class="mt-2 text-slate-600">Tu sesión ha sido validada. Aquí puedes agregar luego la lógica para mostrar cursos, documentos o paneles según el rol seleccionado.</p>
        </div>
        
        <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-6">
          <div class="flex items-start justify-between mb-4">
            <h3 class="text-xl font-semibold">Mi perfil</h3>
            <div>
              <button type="button" @click="editMode = !editMode" class="px-3 py-1 bg-blue-600 text-white rounded">
                {{ editMode ? 'Cancelar' : 'Editar' }}
              </button>
            </div>
          </div>
          <form @submit.prevent="guardarPerfil">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm text-slate-600">Nombre</label>
                <input class="w-full mt-1 p-2 border rounded" :value="data?.persona?.nombre || ''" disabled />
              </div>
              <div>
                <label class="text-sm text-slate-600">Apellido</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.apellido" :disabled="!isFieldEnabled('apellido')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">CI</label>
                <input class="w-full mt-1 p-2 border rounded" :value="data?.persona?.ci || ''" disabled />
              </div>
              <div>
                <label class="text-sm text-slate-600">Fecha de nacimiento</label>
                <input class="w-full mt-1 p-2 border rounded" :value="data?.persona?.fecha_nacimiento || ''" disabled />
              </div>

              <div>
                <label class="text-sm text-slate-600">Teléfono</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.telefono" :disabled="!isFieldEnabled('telefono')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Correo electrónico</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.email" :disabled="!isFieldEnabled('email')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Dirección</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.direccion" :disabled="!isFieldEnabled('direccion')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Ciudad</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.ciudad" :disabled="!isFieldEnabled('ciudad')" />
              </div>
            </div>

            <div v-if="role === 'Postulante'" class="mt-4">
              <label class="text-sm text-slate-600">Colegio de procedencia</label>
              <input class="w-full mt-1 p-2 border rounded" v-model="form.colegio_procedencia" :disabled="!isFieldEnabled('colegio_procedencia')" />
            </div>

            <div v-if="role === 'Docente'" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm text-slate-600">Especialidad</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.especialidad" :disabled="!isFieldEnabled('especialidad')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Área</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.area" :disabled="!isFieldEnabled('area')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Maestría</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.maestria" :disabled="!isFieldEnabled('maestria')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Diplomado</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.diplomado" :disabled="!isFieldEnabled('diplomado')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Hora inicio (HH:MM)</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.hora_inicio" :disabled="!isFieldEnabled('hora_inicio')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Hora fin (HH:MM)</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.hora_fin" :disabled="!isFieldEnabled('hora_fin')" />
              </div>
              <div>
                <label class="text-sm text-slate-600">Días</label>
                <input class="w-full mt-1 p-2 border rounded" v-model="form.dias" :disabled="!isFieldEnabled('dias')" />
              </div>
            </div>

            <div v-if="role === 'Administrativo' || role === 'Coordinador'" class="mt-4">
              <label class="text-sm text-slate-600">Horario de trabajo</label>
              <input class="w-full mt-1 p-2 border rounded" v-model="form.horario_trabajo" :disabled="!isFieldEnabled('horario_trabajo')" />
            </div>

            <div class="mt-6">
              <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Guardar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
  role: String,
  registro: String,
  data: Object,
  allowedCus: Array,
});

const displayName = computed(() => {
  if (props.data?.persona) {
    return `${props.data.persona.nombre} ${props.data.persona.apellido}`;
  }

  return props.role === 'Docente' ? `Docente ${props.registro}` : 'Usuario registrado';
});

// Menus for P1..P5 (indexes 0..4)
const menus = [
  [
    { codigo: 'CU01', nombre: 'CU01-Gestionar Inicio y Cierre de Sesión' },
    { codigo: 'CU02', nombre: 'CU02-Gestionar Usuarios y Roles' },
    { codigo: 'CU20', nombre: 'CU20-Auditoría de Operaciones mediante Bitácora' },
  ],
  [
    { codigo: 'CU03', nombre: 'CU03-Gestionar Postulantes' },
  ],
  [
    { codigo: 'CU05', nombre: 'CU05-Registrar Calificaciones por Materia' },
    { codigo: 'CU06', nombre: 'CU06-Calcular Promedio y Estado' },
    { codigo: 'CU07', nombre: 'CU07-Configurar Cupos por Carrera' },
    { codigo: 'CU08', nombre: 'CU08-Asignar Cupos por Primera y Segunda Opción' },
  ],
  [
    { codigo: 'CU09', nombre: 'CU09-Calcular Cantidad de Grupos Habilitados' },
    { codigo: 'CU10', nombre: 'CU10-Asignar Postulantes a Grupos' },
  ],
  [],
];

const filteredMenus = computed(() => {
  if (props.allowedCus === undefined || props.allowedCus === null) {
    return menus;
  }

  return menus.map(panel => panel.filter(item => props.allowedCus.includes(item.codigo)));
});

const rutasCU = {
  CU01: '#cerrar-sesion',
  CU02: '/cu02/usuarios-roles',
  CU03: '/cu03/gestionar-postulantes',
  CU05: '/cu05/registrar-calificaciones',
  CU06: '/cu06/calcular-promedio',
  CU07: '/cu07/configurar-cupos',
  CU08: '/cu08/asignar-cupos',
  CU09: '/cu09/calcular-grupos',
  CU10: '/cu10/asignar-postulantes',
  CU20: '/cu20/auditoria',
};

function obtenerRuta(indexPanel, codigoCU) {
  if (codigoCU === 'CU01') {
    // CU01 abre modal de cerrar sesión o redirige a logout
    return '/postularse/logout';
  }
  return rutasCU[codigoCU] || '#';
}

const hover = reactive({
  button: [false, false, false, false, false],
  menu: [false, false, false, false, false],
});

const closeTimers = [null, null, null, null, null];

function clearClose(i) {
  if (closeTimers[i]) {
    clearTimeout(closeTimers[i]);
    closeTimers[i] = null;
  }
}

function scheduleClose(i) {
  clearClose(i);
  closeTimers[i] = setTimeout(() => {
    hover.button[i] = false;
    hover.menu[i] = false;
    closeTimers[i] = null;
  }, 180);
}

function onButtonEnter(i) {
  clearClose(i);
  // close others
  for (let k = 0; k < hover.button.length; k++) {
    if (k !== i) {
      hover.button[k] = false;
      hover.menu[k] = false;
    }
  }
  hover.button[i] = true;
}

function onButtonLeave(i) {
  scheduleClose(i);
}

function onMenuEnter(i) {
  clearClose(i);
  hover.menu[i] = true;
}

function onMenuLeave(i) {
  scheduleClose(i);
}

function isOpen(i) {
  return hover.button[i] || hover.menu[i];
}

// Profile form state
const editMode = ref(false);
const nonEditableByRole = {
  Postulante: ['nombre', 'apellido', 'ci', 'fecha_nacimiento', 'titulo_bachiller'],
  Administrativo: ['nombre', 'apellido', 'ci', 'fecha_nacimiento', 'titulo_bachiller', 'hora_inicio', 'hora_fin'],
  Coordinador: ['nombre', 'apellido', 'ci', 'fecha_nacimiento', 'titulo_bachiller', 'hora_inicio', 'hora_fin'],
  Docente: ['nombre', 'apellido', 'ci', 'fecha_nacimiento', 'titulo_bachiller', 'especialidad', 'area', 'maestria', 'diplomado', 'grupos_asignados', 'hora_inicio', 'hora_fin', 'dias'],
  Decano: ['nombre', 'apellido', 'ci', 'fecha_nacimiento', 'titulo_bachiller', 'especialidad', 'area', 'maestria', 'diplomado', 'grupos_asignados', 'hora_inicio', 'hora_fin', 'dias'],
};

const form = reactive({
  apellido: props.data?.persona?.apellido || '',
  telefono: props.data?.persona?.telefono || '',
  email: props.data?.persona?.correo_electronico || '',
  direccion: props.data?.persona?.direccion || '',
  ciudad: props.data?.persona?.ciudad || '',
  colegio_procedencia: props.data?.colegio_procedencia || '',
  especialidad: props.data?.especialidad || '',
  area: props.data?.area || '',
  maestria: props.data?.maestria || '',
  diplomado: props.data?.diplomado || '',
  hora_inicio: props.data?.hora_inicio || '',
  hora_fin: props.data?.hora_fin || '',
  dias: props.data?.dias || '',
  horario_trabajo: props.data?.horario_trabajo || '',
});

function isFieldEnabled(field) {
  const roleKey = props.role || '';
  // role labels in this page are title-cased (e.g., 'Postulante', 'Docente')
  const nonEditable = nonEditableByRole[roleKey] || [];
  if (!editMode.value) return false;
  return !nonEditable.includes(field);
}

async function guardarPerfil() {
  try {
    // build payload with only the fields that are allowed to be edited
    const payload = {};
    for (const key in form) {
      if (isFieldEnabled(key)) {
        payload[key] = form[key];
      }
    }

    const resp = await axios.post('/postularse/actualizar-perfil', payload);
    alert(resp.data.message || 'Guardado');
    window.location.reload();
  } catch (e) {
    console.error(e);
    alert('Error al guardar perfil');
  }
}
</script>
