<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppContacto from '@/components/landing/AppContacto.vue'
import AppHero from '@/components/landing/AppHero.vue'
import AppNosotros from '@/components/landing/AppNosotros.vue'
import AppPlanes from '@/components/landing/AppPlanes.vue'
import AppPortafolio from '@/components/landing/AppPortafolio.vue'
import AppProceso from '@/components/landing/AppProceso.vue'
import AppServicios from '@/components/landing/AppServicios.vue'
import AppTecnologias from '@/components/landing/AppTecnologias.vue'
import AppTestimonios from '@/components/landing/AppTestimonios.vue'
import AppLayout from '@/layouts/AppLayout.vue'
</script>

<template>
  <AppLayout :title="$t('home.title')">
    <Head>
      <title>{{ $t('home.title') }}</title>
      <meta name="description" :content="$t('home.meta_description')" />
    </Head>
    
    <AppHero />
    <AppServicios />
    <AppNosotros />
    <AppProceso />
    <AppPortafolio />
    <AppTestimonios />
    <AppTecnologias />
    <AppPlanes />
    <AppContacto />
  </AppLayout>
</template>
