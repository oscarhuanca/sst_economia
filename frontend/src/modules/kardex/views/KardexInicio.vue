<template>
  <div class="space-y-6">
    <!-- Encabezado del panel general -->
    <div class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-orange text-white flex items-center justify-center shadow-lg shadow-orange-900/30">
        <AppIcon name="dash-grid" :size="24" />
      </div>
      <div>
        <h2 class="text-2xl font-bold text-slate-900 uppercase">Panel General</h2>
        <p class="text-sm text-slate-500 mt-0.5">
          Resumen de estadísticas de modalidades, estudiantes y tutores.
        </p>
      </div>
    </div>

    <!-- Carga del resumen -->
    <div v-if="cargando && !resumen" class="kardex-light-card p-8 flex items-center justify-center gap-2 text-slate-500">
      <AppIcon name="loader" :size="20" class="animate-spin" />
      Cargando estadísticas...
    </div>

    <div v-else-if="!resumen" class="kardex-light-card p-8 text-center">
      <AppIcon name="alert-triangle" :size="28" class="mx-auto text-orange-500 mb-3" />
      <p class="text-slate-900 font-semibold">No se pudieron cargar las estadísticas</p>
      <p class="text-sm text-slate-500 mt-1">
        {{ kardexStore.errorMessage || 'Verifica tu sesión o intenta de nuevo.' }}
      </p>
      <button class="kardex-btn-ghost mt-4" @click="recargar">
        <AppIcon name="loader" :size="16" />
        Reintentar
      </button>
    </div>

    <template v-else>
      <!-- Alerta de postulantes en espera de credenciales -->
      <div
        v-if="pendientes > 0"
        class="rounded-xl border border-[#E2E8F0] border-l-4 border-l-orange-500 bg-orange-50 px-4 py-3"
      >
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 shrink-0 rounded-lg bg-[#FFF1E7] text-[#F36F16] flex items-center justify-center">
            <AppIcon name="alert-triangle" :size="18" />
          </div>
          <div class="min-w-0 flex-1">
            <p class="text-sm font-bold text-slate-800">
              {{ pendientes }} {{ pendientes === 1 ? 'postulante está' : 'postulantes están' }} en espera de credenciales
            </p>
            <p class="text-xs text-slate-600 mt-0.5">
              Seleccione un postulante para generar sus credenciales en el módulo de registro.
            </p>
            <div v-if="listaPendientes.length" class="flex flex-wrap gap-2 mt-2.5">
              <button
                v-for="p in listaPendientes"
                :key="p.id_estudiante || p.ci"
                type="button"
                class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-sm hover:border-[#F8C79E] hover:bg-[#FFF1E7] transition"
                @click="abrirRegistro(p)"
              >
                <AppIcon name="user-plus" :size="13" />
                {{ p.nombres }} {{ p.apellidos }}
                <span class="text-slate-500">CI {{ p.ci }}</span>
              </button>
            </div>
          </div>
          <button class="kardex-btn-ghost shrink-0" type="button" @click="irARegistro">
            <AppIcon name="user-plus" :size="16" />
            Ir al registro
          </button>
        </div>
      </div>

      <!-- Alerta de solicitudes nuevas de modalidad de titulación -->
      <div
        v-if="conModalidad > 0"
        class="rounded-xl border border-[#E2E8F0] border-l-4 border-l-sky-500 bg-sky-50 px-4 py-3"
      >
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 shrink-0 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center">
            <AppIcon name="file-text" :size="18" />
          </div>
          <div class="min-w-0 flex-1">
            <p class="text-sm font-bold text-slate-800">
              {{ conModalidad }} {{ conModalidad === 1 ? 'estudiante optó recientemente' : 'estudiantes optaron recientemente' }} por una modalidad de titulación
            </p>
            <p class="text-xs text-slate-600 mt-0.5">
              Solicitudes nuevas pendientes de verificación. Seleccione un estudiante para continuar el flujo en el módulo de su modalidad.
            </p>
            <div v-if="listaTitulaciones.length" class="flex flex-wrap gap-2 mt-2.5 max-h-32 overflow-y-auto pr-1">
              <button
                v-for="t in listaOtrasTitulaciones"
                :key="t.id_tramite || t.id_estudiante"
                type="button"
                class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-sm hover:border-sky-300 hover:bg-sky-100 transition"
                @click="abrirModalidad(t)"
              >
                <AppIcon name="user" :size="13" />
                {{ t.nombres }} {{ t.apellidos }}
                <span class="text-slate-500">{{ t.modalidad }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Alerta de solicitudes nuevas de Excelencia Académica -->
      <div
        v-if="conExcelencia > 0"
        class="rounded-xl border border-[#E2E8F0] border-l-4 border-l-emerald-500 bg-emerald-50 px-4 py-3"
      >
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 shrink-0 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
            <AppIcon name="award" :size="18" />
          </div>
          <div class="min-w-0 flex-1">
            <p class="text-sm font-bold text-slate-800">
              {{ conExcelencia }} {{ conExcelencia === 1 ? 'estudiante solicitó' : 'estudiantes solicitaron' }}
              la modalidad de Excelencia Académica
            </p>
            <p class="text-xs text-slate-600 mt-0.5">
              Seleccione al estudiante para verificar en Registro de Postulante la documentación que presentó.
            </p>
            <div v-if="listaExcelencia.length" class="flex flex-wrap gap-2 mt-2.5 max-h-32 overflow-y-auto pr-1">
              <button
                v-for="t in listaExcelencia"
                :key="t.id_tramite || t.id_estudiante"
                type="button"
                class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-sm hover:border-emerald-300 hover:bg-emerald-100 transition"
                @click="abrirRegistroExcelencia(t)"
              >
                <AppIcon name="user" :size="13" />
                {{ t.nombres }} {{ t.apellidos }}
                <span class="text-slate-500">CI {{ t.ci }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- KPIs principales protegidos con optional chaining -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <StatCard variant="light" label="Estudiantes" :value="resumen?.estudiantes?.total || 0" sublabel="Postulantes registrados" icon="users" tone="indigo" />
        <StatCard variant="light" label="Trámites" :value="resumen?.totales?.tramites || 0" sublabel="Solicitudes de titulación" icon="file-text" tone="sky" />
        <StatCard variant="light" label="Aprobados" :value="resumen?.totales?.aprobados || 0" sublabel="Titulaciones concluidas" icon="award" tone="emerald" />
        <StatCard variant="light" label="Tutores" :value="resumen?.tutores?.total || 0" sublabel="Docentes disponibles" icon="user-check" tone="orange" />
      </div>

      <div class="grid lg:grid-cols-2 gap-6">
        <!-- Estadísticas de modalidades -->
        <div class="kardex-light-card p-6">
          <h3 class="font-bold text-slate-900 uppercase flex items-center gap-2 mb-5">
            <AppIcon name="chart" :size="18" class="text-orange-500" />
            Estadísticas de Modalidades
          </h3>

          <div v-if="!resumen?.modalidades || resumen.modalidades.length === 0">
            <div class="text-center py-10">
              <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center text-[#F36F16] bg-[#FFF4EC] ring-1 ring-[#FCE3D1]">
                <AppIcon name="folder" :size="30" />
              </div>
              <h3 class="mt-4 text-lg font-bold text-slate-900">Sin modalidades</h3>
              <p class="mt-1 text-sm text-slate-500 max-w-sm mx-auto">Aún no hay modalidades registradas.</p>
            </div>
          </div>

          <div v-else class="space-y-5">
            <div v-for="m in resumen.modalidades" :key="m.id_modalidad || m.nombre">
              <div class="flex items-center justify-between mb-2 text-sm">
                <span class="font-semibold text-slate-800">{{ m.nombre }}</span>
                <span class="text-xs text-slate-500 tabular-nums">{{ m.total || 0 }} {{ m.total === 1 ? 'trámite' : 'trámites' }}</span>
              </div>

              <div class="flex items-center gap-3">
                <div class="flex-1 h-2.5 rounded-full bg-slate-100 overflow-hidden flex">
                  <div
                    v-if="(m.en_curso || 0) > 0"
                    class="h-full bg-orange-500 transition-all duration-500"
                    :style="{ width: porcentaje(m.en_curso, m.total) + '%' }"
                  ></div>
                  <div
                    v-if="(m.aprobados || 0) > 0"
                    class="h-full bg-emerald-500 transition-all duration-500"
                    :style="{ width: porcentaje(m.aprobados, m.total) + '%' }"
                  ></div>
                </div>
                <div class="flex items-center gap-3 text-xs font-bold shrink-0 tabular-nums">
                  <span class="inline-flex items-center gap-1.5 text-orange-600">
                    <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    {{ m.en_curso || 0 }}
                  </span>
                  <span class="inline-flex items-center gap-1.5 text-emerald-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    {{ m.aprobados || 0 }}
                  </span>
                </div>
              </div>
            </div>
          </div>

          <p class="text-xs text-slate-500 mt-5">
            El segmento naranja indica trámites en curso y el verde los que finalizaron de forma aprobatoria.
          </p>
        </div>

        <!-- Estadísticas de estudiantes y tutores -->
        <div class="space-y-6">
          <div class="kardex-light-card p-6">
            <h3 class="font-bold text-slate-900 uppercase flex items-center gap-2 mb-5">
              <AppIcon name="users" :size="18" class="text-orange-500" />
              Estadísticas de Estudiantes
            </h3>

            <div class="grid grid-cols-3 gap-3 text-center">
              <div class="rounded-xl bg-slate-50 border border-[#E2E8F0] px-3 py-4">
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ resumen?.estudiantes?.total || 0 }}</p>
                <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold mt-1">Registrados</p>
              </div>
              <div class="rounded-xl bg-slate-50 border border-[#E2E8F0] px-3 py-4">
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ resumen?.estudiantes?.con_cuenta || 0 }}</p>
                <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold mt-1">Con cuenta</p>
              </div>
              <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-4">
                <p class="text-2xl font-bold text-emerald-700 tabular-nums">{{ resumen?.estudiantes?.con_tramite || 0 }}</p>
                <p class="text-[11px] uppercase tracking-wider text-emerald-600 font-semibold mt-1">Con trámite</p>
              </div>
            </div>
          </div>

          <div class="kardex-light-card p-6">
            <h3 class="font-bold text-slate-900 uppercase flex items-center gap-2 mb-5">
              <AppIcon name="user-check" :size="18" class="text-orange-500" />
              Estadísticas de Tutores
            </h3>

            <div class="grid grid-cols-2 gap-3">
              <div class="rounded-xl bg-slate-50 border border-[#E2E8F0] px-3 py-4">
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ resumen?.tutores?.total || 0 }}</p>
                <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold mt-1">Docentes</p>
              </div>
              <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-4">
                <p class="text-2xl font-bold text-emerald-700 tabular-nums">{{ resumen?.tutores?.activos || 0 }}</p>
                <p class="text-[11px] uppercase tracking-wider text-emerald-600 font-semibold mt-1">Con trámites</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { rutaKardexDeModalidad, useKardexStore } from '@/modules/kardex';
import { useToastStore } from '@/core/stores/toast';
import AppIcon from '@/ui/AppIcon.vue';
import StatCard from '@/ui/StatCard.vue';

const kardexStore = useKardexStore();
const router = useRouter();
const toastStore = useToastStore();

const cargando = ref(true);
const resumen = computed(() => kardexStore.resumen);
const pendientes = computed(() => resumen.value?.estudiantes?.pendientes_credenciales || 0);
const listaPendientes = computed(() =>
  Array.isArray(resumen.value?.estudiantes?.pendientes) ? resumen.value.estudiantes.pendientes : [],
);
const listaTitulaciones = computed(() => {
  const titulaciones = resumen.value?.estudiantes?.titulaciones;
  return Array.isArray(titulaciones)
    ? titulaciones.filter((t) => t.estado_actual === 'solicitud_presentada')
    : [];
});
const listaExcelencia = computed(() =>
  listaTitulaciones.value.filter((t) => t.modalidad === 'Excelencia Académica'),
);
const listaOtrasTitulaciones = computed(() =>
  listaTitulaciones.value.filter((t) => t.modalidad !== 'Excelencia Académica'),
);
const conExcelencia = computed(() => listaExcelencia.value.length);
const conModalidad = computed(() => listaOtrasTitulaciones.value.length);

const porcentaje = (valor, total) => (total > 0 ? Math.round(((valor || 0) / total) * 100) : 0);

/** Abre el módulo de registro en la etapa de generación de credenciales. */
const abrirRegistro = (postulante) => {
  router.push({
    name: 'KardexRegistroPostulante',
    query: {
      identificador: postulante.ci || postulante.registro_universitario,
      etapa: 'credenciales',
    },
  });
};

/** Abre Registro de Postulante en la verificación documental de Excelencia. */
const abrirRegistroExcelencia = (titulacion) => {
  router.push({
    name: 'KardexRegistroPostulante',
    query: {
      identificador: titulacion.ci || titulacion.registro_universitario,
      etapa: 'verificacion',
    },
  });
};

const irARegistro = () => {
  router.push({ name: 'KardexRegistroPostulante', query: { etapa: 'credenciales' } });
};

/** Abre el módulo de la modalidad elegida con el estudiante ya filtrado. */
const abrirModalidad = (titulacion) => {
  const nombreRuta = rutaKardexDeModalidad(titulacion.modalidad);
  if (!nombreRuta) return;
  router.push({
    name: nombreRuta,
    query: { identificador: titulacion.ci || titulacion.registro_universitario },
  });
};

/** Muestra la alerta visual cuando hay postulantes en espera. */
const avisarPendientes = () => {
  if (pendientes.value === 0) return;
  toastStore.warning(
    `${pendientes.value} ${pendientes.value === 1 ? 'postulante está' : 'postulantes están'} en espera de credenciales.`,
  );
};

/** Avisa de las solicitudes nuevas de titulación pendientes de verificación. */
const avisarTitulaciones = () => {
  if (conModalidad.value === 0) return;
  toastStore.info(
    `${conModalidad.value} ${conModalidad.value === 1 ? 'solicitud nueva' : 'solicitudes nuevas'} de titulación pendiente${conModalidad.value === 1 ? '' : 's'} de verificación.`,
  );
};

onMounted(async () => {
  cargando.value = true;
  try {
    await kardexStore.cargarResumen();
    avisarPendientes();
    avisarTitulaciones();
  } catch (e) {
    console.error("Error al cargar resumen:", e);
  } finally {
    cargando.value = false;
  }
});

const recargar = async () => {
  cargando.value = true;
  try {
    await kardexStore.cargarResumen(true);
    avisarPendientes();
    avisarTitulaciones();
  } finally {
    cargando.value = false;
  }
};
</script>

<style scoped>
/* Tarjetas del Panel General sobre el fondo gris claro: blancas, con borde
   sutil y sombra suave para mantener la legibilidad de los textos oscuros. */
.kardex-light-card {
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 1rem;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.04);
}

/* Botón secundario para superficies claras (el btn-ghost global es oscuro). */
.kardex-btn-ghost {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  border-radius: 0.5rem;
  padding: 0.5rem 0.875rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: #334155;
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
  transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
}
.kardex-btn-ghost:hover {
  color: #f36f16;
  border-color: #f8c79e;
  background-color: #fff7f1;
}
.kardex-btn-ghost:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>