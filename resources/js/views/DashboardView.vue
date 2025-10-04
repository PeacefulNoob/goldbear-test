<template>
  <v-app>
    <HeaderBar />
    <v-main>
      <v-container>
        <h1>Welcome to the Dashboard!</h1>
      </v-container>
    </v-main>
    <AppFooter />
  </v-app>
</template>

<script>
import HeaderBar from '@/layouts/HeaderBar.vue';
import AppFooter from '@/layouts/AppFooter.vue';

export default {
  name: 'DashboardView',
  components: {
    HeaderBar,
    AppFooter,
  },
};
</script>