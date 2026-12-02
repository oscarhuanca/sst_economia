<template>
  <div v-if="actualizaciones.length" class="card overflow-hidden">
    <div class="h-2 bg-orange"></div>
    <div class="p-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h3 class="font-bold text-white inline-flex items-center gap-2">
          <span class="w-8 h-8 rounded-lg bg-orange-500/10 border border-orange-500/30 flex items-center justify-center text-orange-300">
            <AppIcon :name="icon" :size="17" />
          </span>
          Flujo seguido por Kardex
        </h3>
        <span class="text-[11px] font-semibold text-slate-400 inline-flex items-center gap-1.5">
          <AppIcon name="check-square" :size="12" />
          Se actualiza automáticamente
        </span>
      </div>
      <p class="text-sm text-slate-400 mt-1">
        {{ descripcion }}
      </p>

      <ol class="mt-5 space-y-3">
        <li
          v-for="act in actualizaciones"
          :key="act.id"
          class="rounded-xl ring-1 px-4 py-3.5"
          :class="claseTarjeta(act)"
        >
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
              <span
                class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 ring-1"
                :class="claseIcono(act)"
              >
                <AppIcon :name="act.completado ? act.icon : 'clock'" :size="16" />
              </span>
              <div class="min-w-0">
                <p class="text-sm font-bold truncate" :class="act.completado ? 'text-white' : 'text-slate-300'">{{ act.label }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-wide" :class="act.completado ? 'text-orange-300' : 'text-slate-500'">
                  {{ act.completado ? act.badge : 'Pendiente' }}
                </p>
              </div>
            </div>
            <span v-if="act.fecha" class="text-xs text-slate-400 inline-flex items-center gap-1 shrink-0">
              <AppIcon name="calendar" :size="12" />
              {{ fechaLegible(act.fecha) }}
            </span>
          </div>

          <dl v-if="act.campos.length" class="mt-3 grid sm:grid-cols-2 gap-x-6 gap-y-2">
            <div v-for="(campo, index) in act.campos" :key="`${campo.etiqueta}-${index}`" class="min-w-0">
              <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                {{ campo.etiqueta }}
              </dt>
              <dd class="text-sm font-semibold text-slate-100 break-words">
                <a v-if="campo.ruta" :href="assetUrl(campo.ruta)" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 text-orange-300 hover:text-orange-200 hover:underline">
                  <AppIcon name="file-text" :size="13" />
                  {{ campo.valor }} · Ver PDF
                </a>
                <template v-else>{{ campo.valor }}</template>
              </dd>
            </div>
          </dl>
          <p v-else class="mt-2 text-xs text-slate-500">Aún no registrado por Kardex.</p>
        </li>
      </ol>
    </div>
  </div>
</template>

<script setup>
// Tarjeta compartida "Flujo seguido por Kardex".
//
// Recibe la lista de actualizaciones ya traducida por cada modalidad y solo se
// encarga de la presentación: estado, fecha, detalle en dos columnas y enlaces
// a los PDF que Kardex registró. Así Tesis, Trabajo Dirigido, Examen de Grado
// y Excelencia Académica muestran exactamente el mismo bloque.
import { assetUrl } from '@/core/http/storage';
import { fechaLegible } from '@/modules/kardex/utils/formato';
import AppIcon from '@/ui/AppIcon.vue';

defineProps({
  actualizaciones: { type: Array, default: () => [] },
  icon: { type: String, default: 'clipboard' },
  descripcion: {
    type: String,
    default: 'Todo lo que Kardex registró en tu trámite, módulo por módulo.',
  },
});

function esDestacado(act) {
  return act.destacado === true || act.id === 'publicacion';
}

function claseTarjeta(act) {
  if (!act.completado) return 'bg-white/[0.03] ring-white/10 opacity-80';
  return esDestacado(act) ? 'bg-emerald-500/10 ring-emerald-500/30' : 'bg-white/5 ring-white/10';
}

function claseIcono(act) {
  if (!act.completado) return 'bg-slate-500/10 text-slate-400 ring-slate-500/30';
  return esDestacado(act)
    ? 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/40'
    : 'bg-orange-500/10 text-orange-300 ring-orange-500/30';
}
</script>
