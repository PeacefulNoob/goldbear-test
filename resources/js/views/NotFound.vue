<template>
  <v-container class="d-flex justify-center align-center" style="height: 100vh;">
    <v-row>
      <v-col cols="12" class="text-center">
        <h1 class="display-1 mb-4">404</h1>
        <p class="headline">Page Not Found</p>
        <v-btn color="primary" @click="goHome" class="mt-4">Go to Home</v-btn>
      </v-col>
    </v-row>
  </v-container>
</template>

<script>
export default {
  name: "NotFound",
  methods: {
    goHome() {
      this.$router.push({ name: "dashboard" });
    },
  },
};
</script>

<style scoped>
.v-container {
  text-align: center;
}
</style>
