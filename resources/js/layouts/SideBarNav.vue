<template>
  <v-navigation-drawer permanent>
    <v-list>
        <v-list-item prepend-icon="mdi-format-list-bulleted" title="Tasks" value="tasks" :to="{ name: 'tasks.index' }" link></v-list-item>
        <v-divider></v-divider>
    </v-list>
  </v-navigation-drawer>
</template>

<script>
export default {
  name: 'SidebarNav',
  data() {
    return {
    };
  },
};
</script>

<style scoped>
.v-navigation-drawer {
  max-width: 250px;
}
</style>
