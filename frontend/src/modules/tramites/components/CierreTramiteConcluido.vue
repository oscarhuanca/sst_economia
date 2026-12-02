<template>
  <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 p-6 sm:p-8 text-center" role="status">
    <div class="mx-auto w-16 h-16 rounded-2xl bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-300 mb-4">
      <AppIcon name="award" :size="34" />
    </div>
    <h2 class="text-2xl font-extrabold text-emerald-300">{{ tituloVisible }}</h2>
    <p class="mt-2 text-sm font-medium text-emerald-400 max-w-md mx-auto">
      {{ mensajeVisible }}
    </p>
    <p v-if="detalleVisible" class="mt-1 text-xs text-emerald-500">
      {{ detalleVisible }}
    </p>
  </div>
</template>

<script setup>
// Bloque de cierre compartido por las cuatro modalidades. Con `concluido`
// muestra el cierre definitivo del trámite; sin él conserva el estado de
// aprobación previo a la publicación del documento final.
import { computed } from 'vue';
import AppIcon from '@/ui/AppIcon.vue';

const props = defineProps({
  concluido: { type: Boolean, default: false },
  mensaje: { type: String, default: '' },
  detalle: { type: String, default: '' },
});

const tituloVisible = computed(() => (
  props.concluido ? 'TRÁMITE CONCLUIDO' : '¡FELICIDADES! APROBADO'
));

const mensajeVisible = computed(() => {
  if (props.mensaje) return props.mensaje;
  return props.concluido
    ? 'Tu trámite de titulación concluyó con éxito, Ya no puedes realizar más solicitudes de trámite.'
    : 'Tu modalidad de titulación fue aprobada. Has culminado tu proceso y ya no puedes realizar más solicitudes de trámite.';
});

const detalleVisible = computed(() => {
  if (props.detalle) return props.detalle;
  return props.concluido ? 'Titulación aprobada.' : '';
});
</script>
