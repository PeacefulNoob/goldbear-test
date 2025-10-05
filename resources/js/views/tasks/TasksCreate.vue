<template>
    <v-row justify="center">
      <v-col cols="12">
        <v-breadcrumbs class="pl-0 pt-0">
          <v-breadcrumbs-item to="/dashboard">Dashboard</v-breadcrumbs-item>/
          <v-breadcrumbs-item to="/tasks">Tasks</v-breadcrumbs-item>/
        </v-breadcrumbs>
        <v-card>
          <v-card-title>
            <span class="text-h5">Create Task</span>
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
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import TasksForm from '@/views/tasks/TasksForm.vue'
import axios from '@/libs/axios'

export default {
  name: 'TasksCreate',
  components: {
    TasksForm,
  },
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

    const task = ref({
      title: '',
      count: 1,
    })
    const router = useRouter()

    const handleSubmit = async (formData) => {
      try {
        const response = await axios.post('tasks', formData)
        if (response.data) {
          router.push({ name: 'tasks.index' })
        }
      } catch (error) {
        showToast('Error creating task: ' + error.response.data.message, 'error')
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
