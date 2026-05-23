<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import AppHero from '@/components/landing/AppHero.vue'
import AppServicios from '@/components/landing/AppServicios.vue'
import AppNosotros from '@/components/landing/AppNosotros.vue'
import AppProceso from '@/components/landing/AppProceso.vue'
import AppPortafolio from '@/components/landing/AppPortafolio.vue'
import AppTestimonios from '@/components/landing/AppTestimonios.vue'
import AppTecnologias from '@/components/landing/AppTecnologias.vue'
import AppContacto from '@/components/landing/AppContacto.vue'
</script>

<template>
  <AppLayout title="Desarrollo de Software Personalizado">
    <Head>
      <title>Desarrollo de Software Personalizado | Lambda Software</title>
      <meta name="description" content="Lambda Software - Desarrollo de software personalizado, aplicaciones web y móviles. Transformamos ideas en soluciones digitales innovadoras." />
    </Head>
    
    <AppHero />
    <AppServicios />
    <AppNosotros />
    <AppProceso />
    <AppPortafolio />
    <AppTestimonios />
    <AppTecnologias />
    <AppContacto />
  </AppLayout>
</template>