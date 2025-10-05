<template>
  <v-form ref="form" v-model="valid" @submit.prevent="onSubmit">
    <v-text-field
      v-model="task.title"
      label="Title"
      :rules="[rules.required]"
      required
    >
    </v-text-field>

    <v-text-field
      v-model="task.count"
      label="Count"
      type="number"
      :rules="[rules.required, rules.numeric]"
      required
    >
    </v-text-field>

    <v-btn
      color="primary"
      :disabled="!valid"
      type="submit"
    >
      Submit
    </v-btn>
  </v-form>
</template>

<script>
export default {
  name: 'TasksForm',
  props: {
    task: {
      type: Object,
      required: true,
    },
  },
  emits: ['submit'],
  data() {
    return {
      valid: false,
      rules: {
        required: value => !!value || 'This field is required',
        numeric: value => !isNaN(value) || 'Must be a number',
      },
    }
  },
  methods: {
    // Handle form submission, send data to parent component
    onSubmit() {
      this.$emit('submit', this.task)
    }
  },
}
</script>
