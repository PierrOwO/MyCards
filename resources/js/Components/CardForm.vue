<template>
    <form @submit.prevent="createCard">
      <input type="number" v-model="balance" placeholder="Start balance">
      <button type="submit">Create Card</button>
      <button type="button" @click="$emit('close')">Cancel</button>
    </form>
  </template>

  <script setup>
  import { ref, onMounted } from 'vue'
  import axios from 'axios'

  const balance = ref(0)
  const currentUserId = ref(null)

  const emit = defineEmits(['close', 'card-added'])

  async function fetchCurrentUser() {
    const res = await axios.get('/get/user')
    currentUserId.value = res.data.id
  }

  function createCard() {
    axios.post('/api/card', { balance: balance.value, user_id: currentUserId.value })
      .then(() => {
        emit('card-added')
        emit('close')
      })
      .catch(err => console.error(err))
  }

  onMounted(() => {
    fetchCurrentUser()
  })
  </script>
