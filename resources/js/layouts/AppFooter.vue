<template>
  <v-footer color="primary" app padless>
    <v-col class="text-center white--text">
      &copy; {{ new Date().getFullYear() }} GoldBear TestApp
    </v-col>
  </v-footer>
</template>

<script>
export default {
  name: 'AppFooter',
};
</script>