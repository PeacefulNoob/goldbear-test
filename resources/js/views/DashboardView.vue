<template>
    <HeaderBar />
    <v-main>
        <SidebarNav />
        <v-container>
            <router-view></router-view>
        </v-container>
    </v-main>
    <AppFooter />
</template>

<script>
import HeaderBar from '@/layouts/HeaderBar.vue';
import AppFooter from '@/layouts/AppFooter.vue';
import SidebarNav from '@/layouts/SidebarNav.vue';

export default {
  name: 'DashboardView',
  components: {
    HeaderBar,
    AppFooter,
    SidebarNav,
  },
};
</script>