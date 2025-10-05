<template>
  <v-row justify="center">
    <v-col cols="12">
      <v-breadcrumbs class="pl-0 pt-0">
        <v-breadcrumbs-item to="/dashboard">Dashboard</v-breadcrumbs-item>/
          <v-breadcrumbs-item>Tasks</v-breadcrumbs-item>
      </v-breadcrumbs>
      <v-card class="py-4">
        <v-card-title class="d-flex align-center mb-4">
          <span class="text-h5">Tasks List</span>
          <v-spacer />
          <v-btn color="primary" @click="goToCreate">Create Task</v-btn>
        </v-card-title>

        <v-card-text>
          <!-- Table -->
          <v-data-table
           v-if="tasks.length"
            :headers="headers"
            :items="tasks"
            :search="search"
            :items-per-page="6"
            class="elevation-1"
            fixed-header
            table-borderless
          >
            <template #top>
              <v-text-field
                v-model="search"
                label="Search"
                class="mx-4 mt-1"
                clearable
              ></v-text-field>
            </template>

            <template #item.actions="{ item }">
                <v-btn v-if="isOwner(item)" class="mr-2" density="comfortable" icon @click="goToEdit(item.id)">
                  <v-icon>mdi-pencil</v-icon>
                </v-btn>
                <v-btn density="comfortable" class="mr-2" icon @click="goToShow(item.id)">
                  <v-icon>mdi-eye</v-icon>
                </v-btn>
                <v-btn
                  v-if="isOwner(item)"
                  density="comfortable"
                  icon
                  color="error"
                  @click="confirmDeleteTask(item)"
                >
                  <v-icon>mdi-delete</v-icon>
                </v-btn>
            </template>

          </v-data-table>
          <v-alert v-else type="info" elevation="2" class="mt-4">
            No tasks available
          </v-alert>
        </v-card-text>
      </v-card>
    </v-col>
    <v-dialog v-model="showDeleteDialog" max-width="500">
      <v-card>
        <v-card-title class="text-h6">Confirm Deletion</v-card-title>
        <v-card-text>
          Are you sure you want to delete the task:
          <strong>{{ taskToDelete?.title }}</strong>?
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn text @click="showDeleteDialog = false">Cancel</v-btn>
          <v-btn color="red" text @click="deleteTask">Delete</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
  <v-snackbar v-model="showSnackbar" :color="snackbarColor" :timeout="3000">
    {{ infoMessage }}
  </v-snackbar>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import axios from '@/libs/axios'
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';

export default {
  name: 'TasksIndex',
  setup() {
    const tasks = ref([])
    const router = useRouter()
    const store = useStore();
    const search = ref('')
    const currentUser = computed(() => store.getters['authData/getUser']);
    const showDeleteDialog = ref(false);
    const taskToDelete = ref(null);
    const showSnackbar = ref(false);
    const infoMessage = ref('');
    const snackbarColor = ref('error');

    // Table headers configuration
    const headers = [
      { title: 'Title', value: 'title', sortable: true },
      { title: 'Count', value: 'count', sortable: true },
      { title: 'User', value: 'user_name', sortable: true },
      { title: 'Created At', value: 'created_at', sortable: true },
      { title: 'Actions', value: 'actions', sortable: false },
    ];
   
    // Fetch tasks from the API
    onMounted(async () => {
      try {
        const response = await axios.get('tasks')
        tasks.value = response.data.data
      } catch (error) {
        showToast('Error fetching tasks', 'error')
      }
    })
    
    // Toast like notification
    function showToast(message, color = 'error') {
      infoMessage.value = message;
      snackbarColor.value = color;
      showSnackbar.value = true;
    }

    // Check if user is owner
    const isOwner = (task) => {
      return currentUser.value && task.user_id === currentUser.value.id;
    };

    // Dialog for confirm
    const confirmDeleteTask = (task) => {
      taskToDelete.value = task;
      showDeleteDialog.value = true;
    };

    // Deletetask
    const deleteTask = async () => {
      if (!taskToDelete.value) return;
      try {
        await axios.delete(`tasks/${taskToDelete.value.id}`);
        tasks.value = tasks.value.filter(task => task.id !== taskToDelete.value.id);
      } catch (error) {
        showToast('Failed to delete task', 'error')
      } finally {
        showDeleteDialog.value = false;
        taskToDelete.value = null;
        showToast('Task deleted successfully!', 'success');
      }
    };

    // Navigation methods
    const goToCreate = () => {
      router.push({ name: 'tasks.create' })
    }

    const goToEdit = (id) => {
      router.push({ name: 'tasks.edit', params: { id } })
    }

    const goToShow = (id) => {
      router.push({ name: 'tasks.view', params: { id } })
    }

    return {
      tasks,
      headers,
      goToCreate,
      goToEdit,
      goToShow,
      search,
      isOwner,
      deleteTask,
      confirmDeleteTask,
      taskToDelete,
      showDeleteDialog,
      showSnackbar,
      infoMessage,
      snackbarColor,
      showToast, 
    }
  },
}
</script>

