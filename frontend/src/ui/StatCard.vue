<template>
  <div :class="contenedorTone">
    <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full blur-2xl opacity-20" :class="blobTone"></div>
    <div class="relative flex items-start justify-between gap-4">
      <div>
        <p :class="[esClaro ? 'font-semibold text-slate-500' : 'font-semibold text-slate-400', tamanoLabel]">{{ label }}</p>
        <p :class="[esClaro ? 'font-bold text-slate-900 tabular-nums' : 'font-bold text-white tabular-nums', 'mt-1 leading-none', tamanoValor]">{{ value }}</p>
        <p v-if="sublabel" :class="[esClaro ? 'mt-2 text-slate-500' : 'mt-2 text-slate-400', tamanoSublabel]">{{ sublabel }}</p>
      </div>
      <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 transition-colors" :class="iconTone">
        <AppIcon :name="icon" :size="24" />
      </div>
    </div>
  </div>
</template>

<script setup>
// Tarjeta de métrica (KPI).
// Muestra un label, un valor grande, un sublabel opcional y un icono en un
// bloque con degradado. El tono de color se define con el prop `tone`.
import { computed } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], required: true },
  sublabel: { type: String, default: '' },
  icon: { type: String, default: 'chart' },
  tone: { type: String, default: 'indigo' }, // Clave en `tones`.
  compact: { type: Boolean, default: false },
  variant: { type: String, default: 'dark' }, // 'dark' (por defecto) o 'light'.
});

const esClaro = computed(() => props.variant === 'light');

const tamanoLabel = computed(() => (props.compact ? 'text-xs' : 'text-sm'));
const tamanoValor = computed(() => (props.compact ? 'text-lg' : 'text-3xl'));
const tamanoSublabel = computed(() => (props.compact ? 'text-[10px]' : 'text-xs'));

// Catálogo de tonos: clases del icono, versión suave para fondos claros y el
// "blob" decorativo del fondo.
const tones = {
  indigo: { icon: 'bg-orange text-white shadow-lg', soft: 'bg-indigo-50 text-indigo-600', blob: 'bg-orange-500' },
  violet: { icon: 'bg-orange text-white shadow-lg', soft: 'bg-violet-50 text-violet-600', blob: 'bg-red-500' },
  sky: { icon: 'bg-orange text-white shadow-lg', soft: 'bg-sky-50 text-sky-600', blob: 'bg-orange-400' },
  emerald: { icon: 'bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg', soft: 'bg-emerald-50 text-emerald-600', blob: 'bg-emerald-400' },
  amber: { icon: 'bg-orange text-white shadow-lg', soft: 'bg-amber-50 text-amber-600', blob: 'bg-amber-400' },
  orange: { icon: 'bg-orange text-white shadow-lg', soft: 'bg-orange-50 text-orange-600', blob: 'bg-orange-400' },
  rose: { icon: 'bg-gradient-to-br from-red-500 to-red-600 text-white shadow-lg', soft: 'bg-red-50 text-red-600', blob: 'bg-red-400' },
};

// Clases resultantes del tono seleccionado (con respaldo a indigo).
const contenedorTone = computed(() => (esClaro.value
  ? 'rounded-2xl border border-[#E2E8F0] bg-white shadow-sm p-5 relative overflow-hidden'
  : 'card p-5 relative overflow-hidden'));
const iconTone = computed(() => {
  const tone = tones[props.tone] || tones.indigo;
  return esClaro.value ? `rounded-2xl ${tone.soft}` : tone.icon;
});
const blobTone = computed(() => tones[props.tone]?.blob || tones.indigo.blob);
</script>