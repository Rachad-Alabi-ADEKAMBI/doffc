<template>
  <div class="claims-container">
    <!-- En-tête -->
    <div class="page-header no-print">
      <h1 class="page-title">Créances</h1>
      <div class="header-actions">
        <button @click="showForm = true" class="btn-primary">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
          </svg>
          Nouvelle créance
        </button>
        <button @click="printReport" class="btn-secondary">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path
              d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"
            ></path>
            <rect x="6" y="14" width="12" height="8"></rect>
          </svg>
          Imprimer
        </button>
      </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-grid no-print">
      <div class="stat-card">
        <div class="stat-label">Total des créances</div>
        <div class="stat-value">{{ formatCurrency(totalClaims) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Nombre de créances</div>
        <div class="stat-value">{{ filteredClaims.length }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Moyenne</div>
        <div class="stat-value">{{ formatCurrency(averageClaim) }}</div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="filters-container no-print">
      <div class="filters-grid">
        <div class="filter-group">
          <label class="filter-label">Client</label>
          <select v-model="filters.client" class="filter-input">
            <option value="">Tous les clients</option>
            <option
              v-for="client in clients"
              :key="client.id"
              :value="client.id"
            >
              {{ client.name }}
            </option>
          </select>
        </div>

        <div class="filter-group">
          <label class="filter-label">État</label>
          <select v-model="filters.status" class="filter-input">
            <option value="">Tous les états</option>
            <option value="En attente">En attente</option>
            <option value="Payé">Payé</option>
            <option value="Annulé">Annulé</option>
          </select>
        </div>

        <div class="filter-group">
          <label class="filter-label">Date début</label>
          <input type="date" v-model="filters.startDate" class="filter-input" />
        </div>

        <div class="filter-group">
          <label class="filter-label">Date fin</label>
          <input type="date" v-model="filters.endDate" class="filter-input" />
        </div>
      </div>

      <button @click="resetFilters" class="btn-reset">
        Réinitialiser les filtres
      </button>
    </div>

    <!-- Tableau -->
    <div class="table-container no-print">
      <table class="data-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Montant</th>
            <th>État</th>
            <th class="actions-column">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="claim in paginatedClaims" :key="claim.id">
            <td>{{ formatDate(claim.date) }}</td>
            <td>{{ claim.client_name }}</td>
            <td class="amount-cell">{{ formatCurrency(claim.amount) }}</td>
            <td>
              <span class="status-badge" :class="getStatusClass(claim.status)">
                {{ claim.status }}
              </span>
            </td>
            <td class="actions-column">
              <button
                @click="editClaim(claim)"
                class="btn-action btn-edit"
                title="Modifier"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path
                    d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                  ></path>
                  <path
                    d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"
                  ></path>
                </svg>
              </button>
              <button
                @click="deleteClaim(claim.id)"
                class="btn-action btn-delete"
                title="Supprimer"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="white"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <polyline points="3 6 5 6 21 6"></polyline>
                  <path
                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                  ></path>
                  <line x1="10" y1="11" x2="10" y2="17"></line>
                  <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container no-print">
      <div class="pagination-info">
        Affichage {{ startIndex + 1 }}-{{ endIndex }} sur
        {{ filteredClaims.length }}
      </div>
      <div class="pagination-controls">
        <button
          @click="currentPage--"
          :disabled="currentPage === 1"
          class="btn-pagination"
        >
          Précédent
        </button>
        <div class="page-numbers">
          <button
            v-for="page in visiblePages"
            :key="page"
            @click="currentPage = page"
            :class="['btn-page', { active: page === currentPage }]"
          >
            {{ page }}
          </button>
        </div>
        <button
          @click="currentPage++"
          :disabled="currentPage === totalPages"
          class="btn-pagination"
        >
          Suivant
        </button>
      </div>
    </div>

    <!-- Zone d'impression -->
    <div class="print-area">
      <div class="print-header">
        <h1>DOFFOU CORPORATE</h1>
        <p>IFU: 0214578952</p>
        <h2>Rapport des créances</h2>
        <p>Date: {{ new Date().toLocaleDateString("fr-FR") }}</p>
      </div>

      <div class="print-stats">
        <div>Total: {{ formatCurrency(totalClaims) }}</div>
        <div>Nombre: {{ filteredClaims.length }}</div>
        <div>Moyenne: {{ formatCurrency(averageClaim) }}</div>
      </div>

      <table class="print-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Montant</th>
            <th>État</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="claim in filteredClaims" :key="claim.id">
            <td>{{ formatDate(claim.date) }}</td>
            <td>{{ claim.client_name }}</td>
            <td>{{ formatCurrency(claim.amount) }}</td>
            <td>{{ claim.status }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Formulaire modal -->
    <div v-if="showForm" class="modal-overlay" @click.self="cancelForm">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title">
            {{ editingClaim ? "Modifier la créance" : "Nouvelle créance" }}
          </h2>
          <button @click="cancelForm" class="btn-close">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="24"
              height="24"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>

        <form @submit.prevent="submitClaim" class="modal-form">
          <div class="form-group">
            <label class="form-label">Client *</label>
            <select v-model="form.client_id" class="form-input" required>
              <option value="">Sélectionner un client</option>
              <option
                v-for="client in clients"
                :key="client.id"
                :value="client.id"
              >
                {{ client.name }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Date *</label>
            <input
              type="date"
              v-model="form.date"
              class="form-input"
              required
            />
          </div>

          <div class="form-group">
            <label class="form-label">Montant *</label>
            <input
              type="number"
              v-model.number="form.amount"
              class="form-input"
              placeholder="0"
              min="0"
              step="0.01"
              required
            />
          </div>

          <div class="form-group">
            <label class="form-label">État *</label>
            <select v-model="form.status" class="form-input" required>
              <option value="En attente">En attente</option>
              <option value="Payé">Payé</option>
              <option value="Annulé">Annulé</option>
            </select>
          </div>

          <div class="form-actions">
            <button type="button" @click="cancelForm" class="btn-secondary">
              Annuler
            </button>
            <button type="submit" class="btn-primary">
              {{ editingClaim ? "Modifier" : "Ajouter" }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "Claims",
  data() {
    return {
      claims: [],
      clients: [],
      showForm: false,
      editingClaim: null,
      currentPage: 1,
      itemsPerPage: 10,
      filters: {
        client: "",
        status: "",
        startDate: "",
        endDate: "",
      },
      form: {
        client_id: "",
        date: "",
        amount: "",
        status: "En attente",
      },
    };
  },
  computed: {
    filteredClaims() {
      let filtered = [...this.claims];

      if (this.filters.client) {
        filtered = filtered.filter((c) => c.client_id == this.filters.client);
      }

      if (this.filters.status) {
        filtered = filtered.filter((c) => c.status === this.filters.status);
      }

      if (this.filters.startDate) {
        filtered = filtered.filter((c) => c.date >= this.filters.startDate);
      }

      if (this.filters.endDate) {
        filtered = filtered.filter((c) => c.date <= this.filters.endDate);
      }

      return filtered;
    },
    paginatedClaims() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      return this.filteredClaims.slice(start, start + this.itemsPerPage);
    },
    totalPages() {
      return Math.ceil(this.filteredClaims.length / this.itemsPerPage);
    },
    visiblePages() {
      const pages = [];
      const total = this.totalPages;
      const current = this.currentPage;

      if (total <= 7) {
        for (let i = 1; i <= total; i++) pages.push(i);
      } else {
        if (current <= 4) {
          for (let i = 1; i <= 5; i++) pages.push(i);
          pages.push("...");
          pages.push(total);
        } else if (current >= total - 3) {
          pages.push(1);
          pages.push("...");
          for (let i = total - 4; i <= total; i++) pages.push(i);
        } else {
          pages.push(1);
          pages.push("...");
          for (let i = current - 1; i <= current + 1; i++) pages.push(i);
          pages.push("...");
          pages.push(total);
        }
      }

      return pages;
    },
    startIndex() {
      return (this.currentPage - 1) * this.itemsPerPage;
    },
    endIndex() {
      return Math.min(
        this.startIndex + this.itemsPerPage,
        this.filteredClaims.length
      );
    },
    totalClaims() {
      return this.filteredClaims.reduce(
        (sum, c) => sum + parseFloat(c.amount || 0),
        0
      );
    },
    averageClaim() {
      return this.filteredClaims.length > 0
        ? this.totalClaims / this.filteredClaims.length
        : 0;
    },
  },
  mounted() {
    this.loadClaims();
    this.loadClients();
    this.form.date = new Date().toISOString().split("T")[0];
  },
  methods: {
    async loadClaims() {
      try {
        const response = await axios.get("/api/claims.php");
        this.claims = response.data || [];
      } catch (error) {
        console.error("Erreur de chargement des créances:", error);
      }
    },
    async loadClients() {
      try {
        const response = await axios.get("/api/clients.php");
        this.clients = response.data || [];
      } catch (error) {
        console.error("Erreur de chargement des clients:", error);
      }
    },
    async submitClaim() {
      try {
        const action = this.editingClaim ? "update" : "create";
        const data = {
          action,
          ...this.form,
        };

        if (this.editingClaim) {
          data.id = this.editingClaim.id;
        }

        const response = await axios.post("/api/claims.php", data);

        if (response.data.success) {
          await this.loadClaims();
          this.cancelForm();
        } else {
          alert(response.data.message || "Erreur lors de la sauvegarde");
        }
      } catch (error) {
        console.error("Erreur:", error);
        alert("Erreur serveur");
      }
    },
    async deleteClaim(id) {
      if (!confirm("Confirmer la suppression de cette créance ?")) return;

      try {
        const response = await axios.post("/api/claims.php", {
          action: "delete",
          id,
        });

        if (response.data.success) {
          await this.loadClaims();
        } else {
          alert(response.data.message || "Erreur lors de la suppression");
        }
      } catch (error) {
        console.error("Erreur:", error);
        alert("Erreur serveur");
      }
    },
    editClaim(claim) {
      this.editingClaim = claim;
      this.form = {
        client_id: claim.client_id,
        date: claim.date,
        amount: claim.amount,
        status: claim.status,
      };
      this.showForm = true;
    },
    cancelForm() {
      this.showForm = false;
      this.editingClaim = null;
      this.form = {
        client_id: "",
        date: new Date().toISOString().split("T")[0],
        amount: "",
        status: "En attente",
      };
    },
    resetFilters() {
      this.filters = {
        client: "",
        status: "",
        startDate: "",
        endDate: "",
      };
      this.currentPage = 1;
    },
    printReport() {
      window.print();
    },
    formatCurrency(value) {
      return new Intl.NumberFormat("fr-BJ", {
        style: "currency",
        currency: "XOF",
        minimumFractionDigits: 0,
      }).format(value || 0);
    },
    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString("fr-FR");
    },
    getStatusClass(status) {
      const classes = {
        "En attente": "status-pending",
        Payé: "status-paid",
        Annulé: "status-cancelled",
      };
      return classes[status] || "status-pending";
    },
  },
};
</script>

<style scoped>
.claims-container {
  padding: 2rem;
  max-width: 1400px;
  margin: 0 auto;
}

/* En-tête */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.page-title {
  font-size: 2rem;
  font-weight: 700;
  color: #1a1a1a;
  margin: 0;
}

.header-actions {
  display: flex;
  gap: 0.75rem;
}

.btn-primary {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-primary:hover {
  background: #2563eb;
  transform: translateY(-1px);
}

.btn-secondary {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: #fff;
  color: #374151;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-secondary:hover {
  background: #f9fafb;
  border-color: #d1d5db;
}

/* Statistiques */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  border: 1px solid #e5e7eb;
}

.stat-label {
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.5rem;
}

.stat-value {
  font-size: 1.875rem;
  font-weight: 700;
  color: #1a1a1a;
}

/* Filtres */
.filters-container {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  border: 1px solid #e5e7eb;
}

.filters-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 1rem;
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.filter-label {
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
}

.filter-input {
  padding: 0.625rem;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  font-size: 0.875rem;
  transition: all 0.2s;
}

.filter-input:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-reset {
  padding: 0.625rem 1.25rem;
  background: #f3f4f6;
  color: #374151;
  border: none;
  border-radius: 6px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-reset:hover {
  background: #e5e7eb;
}

/* Tableau */
.table-container {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  border: 1px solid #e5e7eb;
  margin-bottom: 1.5rem;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table thead {
  background: #f9fafb;
}

.data-table th {
  padding: 1rem;
  text-align: left;
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
  border-bottom: 1px solid #e5e7eb;
}

.data-table td {
  padding: 1rem;
  border-bottom: 1px solid #f3f4f6;
  font-size: 0.875rem;
  color: #1a1a1a;
}

.data-table tbody tr:hover {
  background: #f9fafb;
}

.amount-cell {
  font-weight: 600;
  color: #f59e0b;
}

.actions-column {
  width: 120px;
  text-align: center;
}

.btn-action {
  padding: 0.5rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s;
  margin: 0 0.25rem;
}

.btn-edit {
  background: #3b82f6;
}

.btn-edit:hover {
  background: #2563eb;
}

.btn-delete {
  background: #ef4444;
}

.btn-delete:hover {
  background: #dc2626;
}

.status-badge {
  display: inline-block;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.75rem;
  font-weight: 600;
}

.status-pending {
  background: #fef3c7;
  color: #92400e;
}

.status-paid {
  background: #d1fae5;
  color: #065f46;
}

.status-cancelled {
  background: #fee2e2;
  color: #991b1b;
}

/* Pagination */
.pagination-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  border: 1px solid #e5e7eb;
}

.pagination-info {
  font-size: 0.875rem;
  color: #6b7280;
}

.pagination-controls {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.page-numbers {
  display: flex;
  gap: 0.25rem;
}

.btn-pagination,
.btn-page {
  padding: 0.5rem 0.75rem;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  font-size: 0.875rem;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-pagination:hover:not(:disabled),
.btn-page:hover {
  background: #f9fafb;
  border-color: #d1d5db;
}

.btn-pagination:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-page.active {
  background: #3b82f6;
  color: white;
  border-color: #3b82f6;
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-content {
  background: #fff;
  border-radius: 12px;
  width: 100%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e5e7eb;
}

.modal-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #1a1a1a;
  margin: 0;
}

.btn-close {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  background: transparent;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  color: #6b7280;
  transition: all 0.2s;
}

.btn-close:hover {
  background: #f3f4f6;
  color: #374151;
}

.modal-form {
  padding: 1.5rem;
}

.form-group {
  margin-bottom: 1.25rem;
}

.form-label {
  display: block;
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
  margin-bottom: 0.5rem;
}

.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-size: 0.875rem;
  transition: all 0.2s;
}

.form-input:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-actions {
  display: flex;
  gap: 0.75rem;
  justify-content: flex-end;
  margin-top: 1.5rem;
}

/* Zone d'impression */
.print-area {
  display: none;
}

@media print {
  body * {
    visibility: hidden;
  }

  .print-area,
  .print-area * {
    visibility: visible;
  }

  .print-area {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    display: block;
    padding: 20px;
  }

  .no-print {
    display: none !important;
  }

  .print-header {
    text-align: center;
    margin-bottom: 30px;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
  }

  .print-header h1 {
    font-size: 24px;
    margin: 0 0 5px 0;
  }

  .print-header h2 {
    font-size: 18px;
    margin: 15px 0 5px 0;
  }

  .print-header p {
    margin: 5px 0;
    font-size: 12px;
  }

  .print-stats {
    display: flex;
    justify-content: space-around;
    margin-bottom: 20px;
    padding: 15px;
    background: #f5f5f5;
    border-radius: 8px;
  }

  .print-stats div {
    font-weight: bold;
    font-size: 14px;
  }

  .print-table {
    width: 100%;
    border-collapse: collapse;
    page-break-inside: auto;
  }

  .print-table thead {
    display: table-header-group;
  }

  .print-table tr {
    page-break-inside: avoid;
    page-break-after: auto;
  }

  .print-table th,
  .print-table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
    font-size: 12px;
  }

  .print-table th {
    background-color: #f5f5f5;
    font-weight: bold;
  }

  @page {
    margin: 1cm;
    size: A4;
  }
}

/* Responsive */
@media (max-width: 768px) {
  .claims-container {
    padding: 1rem;
  }

  .page-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }

  .header-actions {
    width: 100%;
    flex-direction: column;
  }

  .btn-primary,
  .btn-secondary {
    width: 100%;
    justify-content: center;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }

  .filters-grid {
    grid-template-columns: 1fr;
  }

  .table-container {
    overflow-x: auto;
  }

  .pagination-container {
    flex-direction: column;
    gap: 1rem;
  }

  .page-numbers {
    flex-wrap: wrap;
    justify-content: center;
  }
}
</style>
