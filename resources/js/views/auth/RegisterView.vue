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
          <v-card-title>Register</v-card-title>
          <v-card-text>
            <AuthForm
                :showName="true"
                :showRepeatPassword="true"
                buttonText="Register"
                @submit="handleRegister"
            />
            <div class="mt-4">
                <span>Already have an account?</span>
                <v-btn text color="primary" @click="goToLogin" class="ml-3" density="comfortable">Login</v-btn>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-snackbar v-model="showSnackbar" :color="snackbarColor" :timeout="3000">
      {{ snackbarMessage }}
    </v-snackbar>
  </v-main>
</template>

<script>
import { defineComponent, ref } from 'vue';
import axios from '@/libs/axios';
import AuthForm from '@/components/AuthForm.vue';

export default defineComponent({
  name: 'RegisterView',
  components: { AuthForm },
  setup() {
    const showSnackbar = ref(false);
    const snackbarMessage = ref('');
    const snackbarColor = ref('error');

    // Toast like notification
    function showToast(message, color = 'error') {
      snackbarMessage.value = message;
      snackbarColor.value = color;
      showSnackbar.value = true;
    }

    return {
      showSnackbar,
      snackbarMessage,
      snackbarColor,
      showToast,
    };
  },
  methods: {
    // Handle register form submission
    handleRegister({ email, password, name, repeatPassword }) {
          axios.post('register', {
            name: name, 
            email: email, 
            password: password,
            password_confirmation: repeatPassword,
          })
            .then(res => {
              if(res.data) {
                this.$store.commit('authData/setToken', res.data.data.token);
                this.$store.commit('authData/setUser', res.data.data.user);
                this.showToast('Registration successful!', 'success');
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
    // Handle button click to go to login page
    goToLogin() {
      this.$router.push({ name: 'login' });
    },
  },
});
</script>