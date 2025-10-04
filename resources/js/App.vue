<template>
    <v-app>
      <router-view />
    </v-app>
</template>
<script>
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'App',
    mounted() {
      axios.get('/sanctum/csrf-cookie').then(() => {
      });
    },
});
</script>