<!-- resources/js/components/Tickets.vue -->
<template>
  <div class="tickets">
    <div class="tickets__header">
      <h1 class="tickets__title">Support Tickets</h1>
      <button class="btn btn-primary" @click="showNewTicketModal = true">New Ticket</button>
    </div>

    <div class="filter-bar">
      <div class="filter-group">
        <label class="filter-label">Status</label>
        <select class="form-select" v-model="filters.status">
          <option value="all">All Statuses</option>
          <option value="open">Open</option>
          <option value="pending">Pending</option>
          <option value="resolved">Resolved</option>
        </select>
      </div>
      
      <div class="filter-group">
        <label class="filter-label">Category</label>
        <select class="form-select" v-model="filters.category">
          <option value="all">All Categories</option>
          <option value="billing">Billing</option>
          <option value="technical">Technical</option>
          <option value="sales">Sales</option>
          <option value="general">General</option>
        </select>
      </div>
      
      <div class="filter-group" style="flex-grow: 1;">
        <label class="filter-label">Search</label>
        <input 
          type="text" 
          class="form-input" 
          placeholder="Search subject or body..." 
          v-model="filters.search"
        >
      </div>
    </div>

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Category</th>
            <th>Confidence</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ticket in tickets.data" :key="ticket.id">
            <td>{{ ticket.id.slice(-8) }}</td>
            <td>{{ ticket.subject }}</td>
            <td>
              <span class="badge" :class="`badge-${ticket.status}`">
                {{ ticket.status }}
              </span>
            </td>
            <td>{{ ticket.category || 'Not classified' }}</td>
            <td>
              <span v-if="ticket.confidence !== null">
                {{ (ticket.confidence * 100).toFixed(1) }}%
                <span class="tooltip" v-if="ticket.explanation">
                  ℹ️
                  <span class="tooltip__text">{{ ticket.explanation }}</span>
                </span>
              </span>
              <span v-else>-</span>
            </td>
            <td>
              <div class="actions">
                <button 
                  class="btn btn-secondary btn-sm" 
                  @click="openTicketDetail(ticket)"
                  title="View details"
                >
                  View
                </button>
                <button 
                  class="btn btn-primary btn-sm" 
                  @click="classifyTicket(ticket)"
                  :disabled="classifyingTicketId === ticket.id"
                  title="Classify with AI"
                >
                  <span v-if="classifyingTicketId === ticket.id" class="spinner"></span>
                  <span v-else>Classify</span>
                </button>
                <span v-if="ticket.note" class="badge badge-note" title="Has note">📝</span>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="pagination" v-if="tickets.meta">
      <button 
        class="btn btn-secondary" 
        :disabled="!tickets.links.prev" 
        @click="changePage(tickets.meta.current_page - 1)"
      >
        Previous
      </button>
      <span>Page {{ tickets.meta.current_page }} of {{ tickets.meta.last_page }}</span>
      <button 
        class="btn btn-secondary" 
        :disabled="!tickets.links.next" 
        @click="changePage(tickets.meta.current_page + 1)"
      >
        Next
      </button>
    </div>

    <!-- New Ticket Modal -->
    <div class="modal-overlay" v-if="showNewTicketModal">
      <div class="modal">
        <div class="modal__header">
          <h2 class="modal__title">Create New Ticket</h2>
          <button class="modal__close" @click="showNewTicketModal = false">&times;</button>
        </div>
        <div class="modal__body">
          <form @submit.prevent="createTicket">
            <div class="form-group">
              <label class="form-label">Subject</label>
              <input type="text" class="form-input" v-model="newTicket.subject" required>
            </div>
            <div class="form-group">
              <label class="form-label">Description</label>
              <textarea class="form-textarea" v-model="newTicket.body" required></textarea>
            </div>
          </form>
        </div>
        <div class="modal__footer">
          <button class="btn btn-secondary" @click="showNewTicketModal = false">Cancel</button>
          <button class="btn btn-primary" @click="createTicket">Create</button>
        </div>
      </div>
    </div>

    <!-- Ticket Detail Modal -->
    <div class="modal-overlay" v-if="selectedTicket">
      <div class="modal">
        <div class="modal__header">
          <h2 class="modal__title">Ticket Details</h2>
          <button class="modal__close" @click="selectedTicket = null">&times;</button>
        </div>
        <div class="modal__body">
          <div class="form-group">
            <label class="form-label">Subject</label>
            <p class="form-static">{{ selectedTicket.subject }}</p>
          </div>
          <div class="form-group">
            <label class="form-label">Description</label>
            <p class="form-static">{{ selectedTicket.body }}</p>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-select" v-model="selectedTicket.status">
              <option value="open">Open</option>
              <option value="pending">Pending</option>
              <option value="resolved">Resolved</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Category</label>
            <select class="form-select" v-model="selectedTicket.category">
              <option value="">Not classified</option>
              <option value="billing">Billing</option>
              <option value="technical">Technical</option>
              <option value="sales">Sales</option>
              <option value="general">General</option>
            </select>
          </div>
          <div class="form-group" v-if="selectedTicket.explanation">
            <label class="form-label">AI Explanation</label>
            <p class="form-static">{{ selectedTicket.explanation }}</p>
          </div>
          <div class="form-group" v-if="selectedTicket.confidence !== null">
            <label class="form-label">Confidence</label>
            <p class="form-static">{{ (selectedTicket.confidence * 100).toFixed(1) }}%</p>
          </div>
          <div class="form-group">
            <label class="form-label">Internal Note</label>
            <textarea class="form-textarea" v-model="selectedTicket.note" placeholder="Add internal notes here..."></textarea>
          </div>
        </div>
        <div class="modal__footer">
          <button class="btn btn-secondary" @click="classifyTicket(selectedTicket)">
            <span v-if="classifyingTicketId === selectedTicket.id" class="spinner"></span>
            <span v-else>Run Classification</span>
          </button>
          <button class="btn btn-primary" @click="updateTicket">Save Changes</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import axios from 'axios';

export default {
  name: 'Tickets',
  data() {
    return {
      tickets: {
        data: [],
        meta: null,
        links: null
      },
      filters: {
        status: 'all',
        category: 'all',
        search: '',
        page: 1
      },
      showNewTicketModal: false,
      newTicket: {
        subject: '',
        body: ''
      },
      selectedTicket: null,
      classifyingTicketId: null,
      debounceTimer: null
    }
  },
  watch: {
    filters: {
      handler() {
        clearTimeout(this.debounceTimer)
        this.debounceTimer = setTimeout(() => {
          this.fetchTickets()
        }, 300)
      },
      deep: true
    }
  },
  mounted() {
    this.fetchTickets()
  },
  methods: {
    async fetchTickets() {
      try {
        const params = new URLSearchParams()
        if (this.filters.status !== 'all') params.append('status', this.filters.status)
        if (this.filters.category !== 'all') params.append('category', this.filters.category)
        if (this.filters.search) params.append('search', this.filters.search)
        params.append('page', this.filters.page)
        
        const response = await axios.get(`/tickets?${params}`)
        this.tickets = response.data
      } catch (error) {
        console.error('Error fetching tickets:', error)
        alert('Failed to load tickets')
      }
    },
    changePage(page) {
      this.filters.page = page
      this.fetchTickets()
    },
    async createTicket() {
      try {
        const response = await axios.post('/tickets', this.newTicket)
        this.tickets.data.unshift(response.data)
        this.showNewTicketModal = false
        this.newTicket = { subject: '', body: '' }
        alert('Ticket created successfully!')
      } catch (error) {
        console.error('Error creating ticket:', error)
        alert('Failed to create ticket')
      }
    },
    openTicketDetail(ticket) {
      this.selectedTicket = { ...ticket }
    },
    async updateTicket() {
      try {
        await axios.patch(`/tickets/${this.selectedTicket.id}`, {
          status: this.selectedTicket.status,
          category: this.selectedTicket.category,
          note: this.selectedTicket.note
        })
        
        // Update the ticket in the list
        const index = this.tickets.data.findIndex(t => t.id === this.selectedTicket.id)
        if (index !== -1) {
          this.tickets.data.splice(index, 1, this.selectedTicket)
        }
        
        this.selectedTicket = null
        alert('Ticket updated successfully!')
      } catch (error) {
        console.error('Error updating ticket:', error)
        alert('Failed to update ticket')
      }
    },
    async classifyTicket(ticket) {
      this.classifyingTicketId = ticket.id
      try {
        await axios.post(`/tickets/${ticket.id}/classify`)
        
        // Refresh the ticket data
        const response = await axios.get(`/api/tickets/${ticket.id}`)
        const updatedTicket = response.data
        
        // Update the ticket in the list
        const index = this.tickets.data.findIndex(t => t.id === ticket.id)
        if (index !== -1) {
          this.tickets.data.splice(index, 1, updatedTicket)
        }
        
        // If this is the selected ticket, update it too
        if (this.selectedTicket && this.selectedTicket.id === ticket.id) {
          this.selectedTicket = { ...updatedTicket }
        }
        
        alert('Ticket classification completed!')
      } catch (error) {
        console.error('Error classifying ticket:', error)
        alert('Failed to classify ticket')
      } finally {
        this.classifyingTicketId = null
      }
    }
  }
}
</script>

<style scoped>
.tickets__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.tickets__title {
  margin: 0;
}

.actions {
  display: flex;
  gap: 0.5rem;
  align-items: center;
}

.btn-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 1.5rem;
}

.form-static {
  padding: 0.5rem;
  background-color: #f8f9fa;
  border-radius: 4px;
  min-height: 2.25rem;
}

.table-responsive {
  overflow-x: auto;
}
</style>