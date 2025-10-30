<template>
    <div>
      <h1>Card {{ card.number }}</h1>
      <p>Balance: {{ card.balance.toFixed(2) }}</p>
      <p>Expires: {{ formattedExpires }}</p>

      <button @click="updateBalance">Update Balance</button>
      <button @click="deleteCard">Delete Card</button>

      <h2>History</h2>
      <ul v-if="history.length > 0">
        <li v-for="row in history" :key="row.id">{{ row.value }} - {{ row.created_at }}</li>
      </ul>
      <p v-else>No history records.</p>
    </div>
</template>

<script setup>
    import { ref, onMounted, computed } from 'vue'
    import axios from 'axios'

    const cardId = document.getElementById('card-id').value
    const card = ref({ balance: 0, number: '', expires: '' })
    const history = ref([])
    const currentUserId = ref(null)

    const formattedExpires = computed(() => {
        if (!card.value.expires) return ''
        return new Date(card.value.expires).toISOString().split('T')[0]
    })

    async function fetchCurrentUser() {
        try {
        const res = await axios.get('/get/user')
        currentUserId.value = res.data.id
        } catch (err) {
        console.error(err)
        }
    }

    async function fetchCard() {
        try {
        const res = await axios.get(`/api/card/${cardId}`, { params: { user_id: currentUserId.value } })
        card.value = res.data.card
        } catch (err) {
        console.error(err)
        }
    }

    async function fetchHistory() {
        const res = await axios.get(`/api/history/card/${cardId}`, { params: { user_id: currentUserId.value } })
        history.value = res.data.data || []
    }
    async function addHistory(value) {
        await axios.post(`/api/history/card/${cardId}`, { value, user_id: currentUserId.value })
    }
    async function updateBalance() {
        const randomValue = (Math.random() * (9.99 - 0.01) + 0.01).toFixed(2)
        console.log(randomValue);
        try {
            const res = await axios.put(`/api/card/${cardId}/balance`, { value: randomValue, user_id: currentUserId.value })

            await fetchCard()
            if (res.data.status !== false) {
            await addHistory(randomValue)
            await fetchHistory()
            }
        } catch (err) {
            console.error('Error updating balance:', err)
        }
    }

    async function deleteCard() {
        try {
        await axios.delete(`/api/card/${cardId}`, { data: { user_id: currentUserId.value } })
        window.location.href = '/cards'
        } catch (err) {
        console.error(err)
        }
    }

    onMounted(async () => {
        await fetchCurrentUser()
        await fetchCard()
        await fetchHistory()
    })
</script>
