<template>
  <FlujoKardex v-if="actualizaciones.length" :actualizaciones="actualizaciones" />
</template>

<script setup>
// Flujo seguido por Kardex (lado del estudiante) para Trabajo Dirigido.
import { computed } from 'vue';
import FlujoKardex from '@/modules/tramites/components/FlujoKardex.vue';
import { actualizacionesKardex } from '../utils/flujoTitulacion';

const props = defineProps({
  tramite: { type: Object, default: null },
});

const actualizaciones = computed(() => actualizacionesKardex(props.tramite));
</script>
