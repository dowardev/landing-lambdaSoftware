<script setup lang="ts">
// imports
// end

// composables
// end composables

// components
// end components

// interface and types imports
// end interface and types imports

// main
// end main

// vars and const
// end vars and const

// watch
// end watch

// computed
// end computed

// onmounted
// end onmounted

// functions
// NOTE: functions must follow the structure of named parameters
// The parameters of the function must be accessed using object destructuring
// Example
// function prueba(params:{nombre:string,apellido:string,edad:number}) {
//   const {nombre,apellido,edad}=params
// }
// end functions
</script>

<template>
  <AppLayout :title="$t('page.title')">
    <Head>
      <title>{{ $t('page.title') }}</title>
      <meta name="description" :content="$t('page.meta_description')" />
    </Head>

    <!-- content -->
    <!-- end content -->
  </AppLayout>
</template>