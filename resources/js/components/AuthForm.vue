<template>
  <v-form @submit.prevent="onSubmit">
    <v-text-field
      v-if="showName"
      v-model="name"
      label="Name"
      type="text"
      required
    />
    <v-text-field
      v-model="email"
      label="Email"
      type="email"
      required
    />
    <v-text-field
      v-model="password"
      label="Password"
      type="password"
      required
    />
    <v-text-field
      v-if="showRepeatPassword"
      v-model="repeatPassword"
      label="Repeat Password"
      type="password"
      :error="repeatPassword && password !== repeatPassword"
      :error-messages="repeatPassword && password !== repeatPassword ? ['Passwords do not match'] : []"
      required
    />
    <v-btn type="submit" color="primary" block>{{ buttonText }}</v-btn>
  </v-form>
</template>

<script>
import { defineComponent, ref } from 'vue';

export default defineComponent({
  name: 'AuthForm',
  props: {
    showName: { type: Boolean, default: false },
    showRepeatPassword: { type: Boolean, default: false },
    buttonText: { type: String, default: 'Login' },
  },
  emits: ['submit'],
  setup(props, { emit }) {
    const email = ref('');
    const password = ref('');
    const name = ref('');
    const repeatPassword = ref('');

    const onSubmit = () => {
      if (props.showRepeatPassword && password.value !== repeatPassword.value) {
        return;
      }
      emit('submit', {
        email: email.value,
        password: password.value,
        name: props.showName ? name.value : undefined,
        repeatPassword: repeatPassword ? repeatPassword.value : undefined,
      });
    };

    return { email, password, name, repeatPassword, onSubmit };
  },
});
</script>