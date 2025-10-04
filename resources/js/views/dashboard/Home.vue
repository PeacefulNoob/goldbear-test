<template>
    <div>
        <h1 class="mb-5">Welcome to the Dashboard!</h1>
        <p>
            Go to <router-link :to="{ name: 'tasks.index' }">Tasks</router-link>
        </p>
    </div>
</template>

<script>

export default {
  name: 'Home',
  components: {
  },
};
</script>