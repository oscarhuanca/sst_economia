<template>
  <router-link :to="to" class="card overflow-hidden relative block group hover:ring-2 hover:ring-orange-500/40 transition-all duration-200">
    <div class="absolute inset-x-0 top-0 h-2 bg-orange"></div>
    <div class="p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-orange-500/10 border border-orange-500/30 flex items-center justify-center text-orange-300 group-hover:bg-orange-500/20 group-hover:scale-105 transition-all duration-200">
          <AppIcon :name="icon" :size="28" />
        </div>
        <div>
          <h2 class="text-lg font-extrabold text-white transition-colors duration-200 group-hover:text-orange-300">
            {{ titulo }} · En Curso
          </h2>
          <p class="text-sm text-slate-400">
            Estado:
            <span class="font-semibold text-orange-300">{{ formatoEstado(estado) }}</span>
          </p>
          <p v-if="nota" class="text-xs text-slate-500 mt-1">{{ nota }}</p>
        </div>
      </div>
      <span class="btn-warm px-5 py-2.5">
        <AppIcon name="arrow-left" :size="15" class="rotate-180" />
        Continuar con el seguimiento
      </span>
    </div>
  </router-link>
</template>

<script setup>
// Banner uniforme del trámite activo en el portal del estudiante. Las cuatro
// modalidades muestran el mismo resumen y el mismo botón de continuar.
import { formatoEstado } from '@/modules/tramites';
import AppIcon from '@/ui/AppIcon.vue';

defineProps({
  titulo: { type: String, required: true },
  estado: { type: String, default: '' },
  icon: { type: String, default: 'graduation' },
  to: { type: [String, Object], required: true },
  nota: { type: String, default: '' },
});
</script>
