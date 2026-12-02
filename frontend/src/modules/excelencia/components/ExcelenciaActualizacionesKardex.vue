<template>
  <FlujoKardex
    v-if="actualizaciones.length"
    :actualizaciones="actualizaciones"
    icon="clipboard"
  />
</template>

<script setup>
// Adaptador de Excelencia Académica sobre la tarjeta compartida de Kardex.
import { computed } from 'vue';
import FlujoKardex from '@/modules/tramites/components/FlujoKardex.vue';
import { actualizacionesExcelencia } from '../utils/flujoExcelencia';

const props = defineProps({
  tramite: { type: Object, default: null },
});

const actualizaciones = computed(() => actualizacionesExcelencia(props.tramite));
</script>
