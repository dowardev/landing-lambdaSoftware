<script setup lang="ts">
import LandingEditorial from './views/LandingEditorial.vue'
</script>

<template>
  <LandingEditorial />
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Work+Sans:wght@300;400;500;600;700&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: 'Work Sans', sans-serif;
  background-color: var(--ctp-bg);
  color: var(--ctp-text);
  line-height: 1.6;
  transition: background-color 0.3s ease, color 0.3s ease;
}
</style>