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
            class="elevation-1"
            fixed-header
            table-borderless
          >
            <thead>
              <tr>
                <th class="text-left">Title</th>
                <th class="text-left">Count</th>
                <th class="text-left">Created At</th>
                <th class="text-left">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="task in tasks" :key="task.id">
                <td class="">{{ task.title }}</td>
                <td>{{ task.count }}</td>
                <td>{{ task.created_at }}</td>
                <td>
                  <v-btn class="mr-2" density="comfortable" icon @click="goToEdit(task.id)">
                    <v-icon>mdi-pencil</v-icon>
                  </v-btn>
                  <v-btn density="comfortable" icon @click="goToShow(task.id)">
                    <v-icon>mdi-eye</v-icon>
                  </v-btn>
                </td>
              </tr>
            </tbody>
          </v-data-table>
          <v-alert v-else type="info" elevation="2" class="mt-4">
            No tasks available
          </v-alert>
        </v-card-text>
      </v-card>
    </v-col>
  </v-row>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from '@/libs/axios'
import { useRouter } from 'vue-router'

export default {
  name: 'TasksIndex',
  setup() {
    const tasks = ref([])
    const router = useRouter()

    // Table headers configuration
    const headers = [
      { text: 'Title', align: 'start', key: 'title' },
      { text: 'Count', align: 'start', key: 'count' },
      { text: 'Actions', align: 'end', key: 'actions' },
    ]

    // Fetch tasks from the API
    onMounted(async () => {
      try {
        const response = await axios.get('tasks')
        tasks.value = response.data.data
      } catch (error) {
        console.error('Error fetching tasks', error)
      }
    })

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
    }
  },
}
</script>

