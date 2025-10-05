<template>
    <v-row justify="center">
      <v-col cols="12" v-if="task">
        <v-breadcrumbs class="pl-0 pt-0">
          <v-breadcrumbs-item to="/dashboard">Dashboard</v-breadcrumbs-item>/
          <v-breadcrumbs-item to="/tasks">Tasks</v-breadcrumbs-item>/
          <v-breadcrumbs-item>{{ task.title }}</v-breadcrumbs-item>
        </v-breadcrumbs>
        <v-card>
          <v-card-title>
            <span class="text-h5">Details</span>
          </v-card-title>
          <v-card-text>
            <div><strong>Title:</strong> {{ task.title }}</div>
            <div><strong>Count:</strong> {{ task.count }}</div>
            <div><strong>Owner:</strong> {{ task.user_name }}</div>
            <div><strong>Created At:</strong> {{ task.created_at }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    <v-snackbar v-model="showSnackbar" :color="snackbarColor" :timeout="3000">
      {{ infoMessage }}
    </v-snackbar>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from '@/libs/axios'

export default {
  name: 'TasksView',
  setup() {
    const route = useRoute()
    const task = ref(null)
    const showSnackbar = ref(false);
    const infoMessage = ref('');
    const snackbarColor = ref('error');

    // Toast like notification
    function showToast(message, color = 'error') {
      infoMessage.value = message;
      snackbarColor.value = color;
      showSnackbar.value = true;
    }

    // Fetch task from the API
    onMounted(async () => {
      try {
        const response = await axios.get(`tasks/${route.params.id}`)
        task.value = response.data.data
      } catch (error) {
        showToast('Error fetching task details: ' + error.response.data.message, 'error')
      }
    })

    return {
      task, 
      showSnackbar,
      infoMessage,
      snackbarColor,
      showToast, 
    }
  },
}
</script>
