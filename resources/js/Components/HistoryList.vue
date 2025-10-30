<template>
    <div>
      <h1>All History</h1>
      <ul v-if="history.length > 0">
        <li v-for="row in history" :key="row.id">
          Card {{ row.card_id }} - {{ row.value }} - {{ row.created_at }}
        </li>
      </ul>
      <p v-else>No history records.</p>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const history = ref([])
const currentUserId = ref(null)

function fetchUser() {
  axios.get('/get/user')
    .then(res => {
      currentUserId.value = res.data.id
      fetchHistory()
    })
    .catch(err => console.error(err))
}

function fetchHistory() {
  if (!currentUserId.value) return
  axios.get('/api/history', { params: { user_id: currentUserId.value } })
    .then(res => { history.value = res.data.data || [] })
    .catch(err => {
      console.error(err)
      history.value = []
    })
}

onMounted(fetchUser)
</script>
