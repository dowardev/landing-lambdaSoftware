<!--
  Vortinext Labs — Landing website
  Copyright (C) 2026 Vortinext Labs

  This program is free software: you can redistribute it and/or modify
  it under the terms of the GNU General Public License as published by
  the Free Software Foundation, either version 3 of the License, or
  (at your option) any later version.

  This program is distributed in the hope that it will be useful,
  but WITHOUT ANY WARRANTY; without even the implied warranty of
  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
  GNU General Public License for more details.

  You should have received a copy of the GNU General Public License
  along with this program.  If not, see <https://www.gnu.org/licenses/>.
-->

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
