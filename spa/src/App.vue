<script setup>
import { ref, onMounted } from 'vue'
import { fetchTickets, closeTicket } from './api'

const tickets = ref([])
const loading = ref(true)
const error = ref('')
const closingId = ref(null)

async function loadTickets() {
  loading.value = true
  error.value = ''
  try {
    tickets.value = await fetchTickets()
  } catch (e) {
    error.value = `Errore nel caricamento dei ticket: ${e.message}`
  } finally {
    loading.value = false
  }
}

async function handleClose(id) {
  if (!confirm('Sei sicuro di voler chiudere questo ticket?')) return
  closingId.value = id
  error.value = ''
  try {
    await closeTicket(id)
    await loadTickets()
  } catch (e) {
    error.value = `Errore nella chiusura del ticket: ${e.message}`
  } finally {
    closingId.value = null
  }
}

onMounted(loadTickets)
</script>

<template>
  <div class="app">
    <h1>🎫 Ticket Manager</h1>

    <div v-if="error" class="error" role="alert">{{ error }}</div>

    <div v-if="loading" class="loading">Caricamento...</div>

    <template v-else-if="tickets.length">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Titolo</th>
            <th>Priorità</th>
            <th>Stato</th>
            <th>Risolto</th>
            <th>Creato il</th>
            <th>Azioni</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ticket in tickets" :key="ticket.id">
            <td>{{ ticket.id }}</td>
            <td>{{ ticket.title }}</td>
            <td>
              <span :class="['badge', `badge--${ticket.priority}`]">
                {{ ticket.priority }}
              </span>
            </td>
            <td>
              <span :class="['badge', `badge--${ticket.status}`]">
                {{ ticket.status }}
              </span>
            </td>
            <td>{{ ticket.is_resolved ? 'Sì' : 'No' }}</td>
            <td>{{ new Date(ticket.created_at).toLocaleDateString('it-IT') }}</td>
            <td>
              <button
                v-if="ticket.status !== 'closed'"
                class="btn btn--close"
                :disabled="closingId === ticket.id"
                @click="handleClose(ticket.id)"
              >
                {{ closingId === ticket.id ? 'Chiusura...' : 'Chiudi' }}
              </button>
              <span v-else class="badge badge--closed">Chiuso</span>
            </td>
          </tr>
        </tbody>
      </table>
    </template>

    <div v-else class="empty">Nessun ticket trovato.</div>
  </div>
</template>
