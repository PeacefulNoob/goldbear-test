<template>
  <v-app-bar color="primary" dark>
    <v-toolbar-title>GoldBear Dashboard</v-toolbar-title>
    <v-spacer />
    <v-btn icon>
      <v-icon>mdi-account</v-icon>
      <span v-if="userName">{{ userName }}</span>
    </v-btn>
    <v-btn icon @click="handleLogout" title="Logout">
      <v-icon>mdi-logout</v-icon>
    </v-btn>
  </v-app-bar>
</template>

<script>
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import axios from '@/libs/axios';

export default {
  name: 'HeaderBar',
  setup() {
    const router = useRouter();
    const store = useStore();
    
    const userName = JSON.parse(localStorage.getItem('user')).name;

    const handleLogout = async () => {
      try {
        await axios.post('logout');
      } catch (e) {
      }
      store.commit('authData/clearAuthData');
      router.push({ name: 'login' });
    };

    return { userName, handleLogout };
  },
};
</script>