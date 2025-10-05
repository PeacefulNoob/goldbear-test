<template>
  <v-main class="d-flex justify-center align-center" style="height: 100vh;">
    <v-row>
        <v-col cols="12" class="text-center">
            <img src="/assets/images/i-logo.png" alt="GoldBear Logo" class="mb-3" style="max-width: 150px;" />
        </v-col>
    </v-row>
    <v-row>
        <v-col cols="12" class="text-center">
                <v-card style="max-width: 400px; margin: auto;">
                    <v-card-title>Login</v-card-title>
                    <v-card-text>
                        <AuthForm
                            :showName="false"
                            :showRepeatPassword="false"
                            buttonText="Login"
                            @submit="handleLogin"
                        />
                        <div class="mt-5">
                            <span>Don't have an account?</span>
                            <v-btn text color="primary" @click="goToRegister" class="ml-3" density="comfortable">Register</v-btn>
                        </div>
                    </v-card-text>
                </v-card>
        </v-col>
    </v-row>
    <v-snackbar v-model="showSnackbar" :color="snackbarColor" :timeout="3000">
      {{ infoMessage }}
    </v-snackbar>
  </v-main>
</template>

<script> 
import axios from '@/libs/axios';
import { defineComponent, ref } from 'vue';
import AuthForm from '@/components/AuthForm.vue';

export default defineComponent({
  name: 'LoginView',
  components: { AuthForm },
  setup() {
    const showSnackbar = ref(false);
    const infoMessage = ref('');
    const snackbarColor = ref('error');

    // Toast like notification
    function showToast(message, color = 'error') {
      infoMessage.value = message;
      snackbarColor.value = color;
      showSnackbar.value = true;
    }

    return {
      showSnackbar,
      infoMessage,
      snackbarColor,
      showToast,
    };
  },
  mounted() {
    // axios.get('/sanctum/csrf-cookie');
  },
  methods: {
    // Handle login form submission
    handleLogin({ email, password }) {
          axios.post('login', {email: email, password: password})
            .then(res => {
              if(res.data) {
                this.$store.commit('authData/setToken', res.data.data.token);
                this.$store.commit('authData/setUser', res.data.data.user);
                this.showToast('Login successful!', 'success');
                this.$router.push({ name: 'dashboard' });
              }
            }).catch(error => {
                if (error.response && error.response.data && error.response.data.message) {
                    this.showToast(error.response.data.message, 'error');
                } else {
                    this.showToast('An unknown error occurred.', 'error');
                }
            });
    },
    // Handle button click to go to register page
    goToRegister() {
      this.$router.push({ name: 'register' });
    },
  },
});
</script>