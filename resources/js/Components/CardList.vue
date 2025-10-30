<template>
    <div>
      <h1>My Cards</h1>
      <button @click="showAddCard = true">Add Card</button>

      <CardForm v-if="showAddCard" @card-added="fetchCards" @close="showAddCard=false" />

      <ul v-if="cards.length > 0">
        <li v-for="card in cards" :key="card.id">
          <a :href="`/cards/${card.id}`">{{ card.number }} - Balance: {{ card.balance.toFixed(2) }}</a>
        </li>
      </ul>
      <p v-else>No cards available.</p>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import CardForm from './CardForm.vue'

const cards = ref([])
const showAddCard = ref(false)
const currentUserId = ref(null)

function fetchUser() {
  axios.get('/get/user')
    .then(res => {
      currentUserId.value = res.data.id
      fetchCards()
    })
    .catch(err => console.error(err))
}

function fetchCards() {
  if (!currentUserId.value) return
  axios.get('/api/card', { params: { user_id: currentUserId.value } })
    .then(res => { cards.value = res.data.cards || [] })
    .catch(err => {
        console.error(err)
        cards.value = []
  })
}

onMounted(fetchUser)
</script>
