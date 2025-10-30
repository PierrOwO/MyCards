import { createApp } from 'vue'
import CardList from './Components/CardList.vue'
import CardDetail from './Components/CardDetail.vue'
import HistoryList from './Components/HistoryList.vue'
import CardForm from './Components/CardForm.vue'

const app = createApp({})

app.component('card-list', CardList)
app.component('card-detail', CardDetail)
app.component('card-form', CardForm)
app.component('history-list', HistoryList)

app.mount('#app')
