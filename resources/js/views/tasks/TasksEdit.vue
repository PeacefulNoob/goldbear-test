<template>
    <v-row justify="center">
      <v-col cols="12">
        <v-breadcrumbs class="pl-0 pt-0">
          <v-breadcrumbs-item to="/dashboard">Dashboard</v-breadcrumbs-item>/
          <v-breadcrumbs-item to="/tasks">Tasks</v-breadcrumbs-item>/
          <v-breadcrumbs-item>{{ task.title }}</v-breadcrumbs-item>
        </v-breadcrumbs>
        <v-card>
          <v-card-title class="d-flex align-center">
            <span class="text-h5">Edit Task</span>
          </v-card-title>
          <v-card-text>
            <TasksForm :task="task" @submit="handleSubmit" />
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
import { useRouter, useRoute } from 'vue-router'
import TasksForm from '@/views/tasks/TasksForm.vue'
import axios from '@/libs/axios'

export default {
  name: 'TasksEdit',
  components: {
    TasksForm,
  },
  setup() {
    const route = useRoute()
    const router = useRouter()
    const task = ref({
      title: '',
      count: 0,
    })
    const showSnackbar = ref(false);
    const infoMessage = ref('');
    const snackbarColor = ref('error');

    function showToast(message, color = 'error') {
      infoMessage.value = message;
      snackbarColor.value = color;
      showSnackbar.value = true;
    }

    onMounted(async () => {
      try {
        const response = await axios.get(`tasks/${route.params.id}`)
        task.value = response.data.data
      } catch (error) {
        showToast('Error fetching task data: ' + error.response.data.message, 'error')
      }
    })

    const handleSubmit = async (formData) => {
      try {
        const response = await axios.put(`tasks/${route.params.id}`, formData)
        if (response.data) {
          router.push({ name: 'tasks.index' })
        }
      } catch (error) {
        showToast('Error updating task: ' + error.response.data.message, 'error')
      }
    }

    return { 
      task, 
      handleSubmit, 
      showSnackbar,
      infoMessage,
      snackbarColor,
      showToast, 
    }
  },
}
</script>
