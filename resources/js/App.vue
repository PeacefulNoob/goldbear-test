<template>
    <v-container>
      <router-view />
    </v-container>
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