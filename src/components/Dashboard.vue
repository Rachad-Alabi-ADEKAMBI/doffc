<template>
  <div class="dashboard-container">
    <!-- En-tête -->
    <div class="page-header">
      <h1 class="page-title">Tableau de bord</h1>
      <div class="header-actions">
        <button @click="refreshData" class="btn-icon" title="Actualiser">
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
            <path
              d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"
            />
          </svg>
        </button>
      </div>
    </div>

    <!-- Statistiques principales -->
    <div class="stats-grid">
      <div class="stat-card stat-primary">
        <div class="stat-icon">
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
            <line x1="12" y1="1" x2="12" y2="23"></line>
            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
          </svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">Total des ventes</div>
          <div class="stat-value">{{ formatCurrency(stats.totalSales) }}</div>
          <div class="stat-change positive">
            +{{ stats.salesGrowth }}% ce mois
          </div>
        </div>
      </div>

      <div class="stat-card stat-danger">
        <div class="stat-icon">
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
            <path d="M19 5H5v14h14V5z"></path>
            <path d="M3 5v14"></path>
          </svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">Total des dépenses</div>
          <div class="stat-value">
            {{ formatCurrency(stats.totalExpenses) }}
          </div>
          <div class="stat-change negative">
            +{{ stats.expensesGrowth }}% ce mois
          </div>
        </div>
      </div>

      <div class="stat-card stat-warning">
        <div class="stat-icon">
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
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
          </svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">Créances en cours</div>
          <div class="stat-value">{{ formatCurrency(stats.totalClaims) }}</div>
          <div class="stat-info">{{ stats.claimsCount }} créances</div>
        </div>
      </div>

      <div class="stat-card stat-success">
        <div class="stat-icon">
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
            <path
              d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
            ></path>
          </svg>
        </div>
        <div class="stat-content">
          <div class="stat-label">Bénéfice net</div>
          <div class="stat-value">{{ formatCurrency(stats.netProfit) }}</div>
          <div
            class="stat-change"
            :class="stats.netProfit >= 0 ? 'positive' : 'negative'"
          >
            {{ stats.profitMargin }}% marge
          </div>
        </div>
      </div>
    </div>

    <!-- Graphique et activités récentes -->
    <div class="dashboard-grid">
      <!-- Graphique des tendances -->
      <div class="card chart-card">
        <div class="card-header">
          <h2 class="card-title">Évolution mensuelle</h2>
          <select v-model="chartPeriod" class="select-period">
            <option value="6">6 derniers mois</option>
            <option value="12">12 derniers mois</option>
          </select>
        </div>
        <div class="chart-container">
          <div class="chart-placeholder">
            <div class="chart-bars">
              <div
                v-for="(item, index) in chartData"
                :key="index"
                class="chart-bar-group"
              >
                <div
                  class="chart-bar sales"
                  :style="{ height: item.salesHeight + '%' }"
                ></div>
                <div
                  class="chart-bar expenses"
                  :style="{ height: item.expensesHeight + '%' }"
                ></div>
                <div class="chart-label">{{ item.month }}</div>
              </div>
            </div>
            <div class="chart-legend">
              <div class="legend-item">
                <span class="legend-color sales"></span>
                <span>Ventes</span>
              </div>
              <div class="legend-item">
                <span class="legend-color expenses"></span>
                <span>Dépenses</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Activités récentes -->
      <div class="card activity-card">
        <div class="card-header">
          <h2 class="card-title">Activités récentes</h2>
        </div>
        <div class="activity-list">
          <div
            v-for="activity in recentActivities"
            :key="activity.id"
            class="activity-item"
          >
            <div class="activity-icon" :class="activity.type">
              <svg
                v-if="activity.type === 'sale'"
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path
                  d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6M2 7h20M10 11v6M14 11v6"
                />
              </svg>
              <svg
                v-else-if="activity.type === 'expense'"
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path d="M19 5H5v14h14V5z"></path>
              </svg>
              <svg
                v-else
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
              </svg>
            </div>
            <div class="activity-content">
              <div class="activity-title">{{ activity.description }}</div>
              <div class="activity-time">
                {{ formatRelativeTime(activity.date) }}
              </div>
            </div>
            <div class="activity-amount" :class="activity.type">
              {{ formatCurrency(activity.amount) }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Top clients et catégories -->
    <div class="dashboard-grid">
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Top 5 clients</h2>
        </div>
        <div class="top-list">
          <div
            v-for="(client, index) in topClients"
            :key="client.id"
            class="top-item"
          >
            <div class="top-rank">{{ index + 1 }}</div>
            <div class="top-content">
              <div class="top-name">{{ client.name }}</div>
              <div class="top-bar">
                <div
                  class="top-bar-fill"
                  :style="{ width: client.percentage + '%' }"
                ></div>
              </div>
            </div>
            <div class="top-value">{{ formatCurrency(client.total) }}</div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Dépenses par catégorie</h2>
        </div>
        <div class="category-list">
          <div
            v-for="category in expensesByCategory"
            :key="category.id"
            class="category-item"
          >
            <div class="category-info">
              <div class="category-name">{{ category.name }}</div>
              <div class="category-amount">
                {{ formatCurrency(category.amount) }}
              </div>
            </div>
            <div class="category-bar">
              <div
                class="category-bar-fill"
                :style="{ width: category.percentage + '%' }"
              ></div>
            </div>
            <div class="category-percentage">{{ category.percentage }}%</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "Dashboard",
  data() {
    return {
      loading: false,
      chartPeriod: "6",
      stats: {
        totalSales: 0,
        totalExpenses: 0,
        totalClaims: 0,
        netProfit: 0,
        salesGrowth: 0,
        expensesGrowth: 0,
        claimsCount: 0,
        profitMargin: 0,
      },
      chartData: [],
      recentActivities: [],
      topClients: [],
      expensesByCategory: [],
    };
  },
  mounted() {
    this.loadDashboardData();
  },
  methods: {
    async loadDashboardData() {
      this.loading = true;
      try {
        const [salesRes, expensesRes, claimsRes] = await Promise.all([
          axios.get("/api/dashboard.php?action=stats"),
          axios.get("/api/sales.php"),
          axios.get("/api/expenses.php"),
          axios.get("/api/claims.php"),
        ]);

        // Calculer les statistiques
        const sales = salesRes.data.data || [];
        const expenses = expensesRes.data.data || [];
        const claims = claimsRes.data || [];

        this.stats.totalSales = sales.reduce(
          (sum, s) => sum + parseFloat(s.amount || 0),
          0
        );
        this.stats.totalExpenses = expenses.reduce(
          (sum, e) => sum + parseFloat(e.amount || 0),
          0
        );
        this.stats.totalClaims = claims.reduce(
          (sum, c) => sum + parseFloat(c.amount || 0),
          0
        );
        this.stats.netProfit = this.stats.totalSales - this.stats.totalExpenses;
        this.stats.claimsCount = claims.length;
        this.stats.profitMargin =
          this.stats.totalSales > 0
            ? ((this.stats.netProfit / this.stats.totalSales) * 100).toFixed(1)
            : 0;
        this.stats.salesGrowth = 12.5;
        this.stats.expensesGrowth = 8.3;

        // Générer les données du graphique
        this.generateChartData(sales, expenses);

        // Activités récentes
        this.generateRecentActivities(sales, expenses, claims);

        // Top clients
        this.generateTopClients(sales);

        // Dépenses par catégorie
        this.generateExpensesByCategory(expenses);
      } catch (error) {
        console.error("Erreur de chargement:", error);
      } finally {
        this.loading = false;
      }
    },
    generateChartData() {
      const months = ["Jan", "Fév", "Mar", "Avr", "Mai", "Jun"];

      this.chartData = months.map((month) => ({
        month,
        salesHeight: Math.random() * 80 + 20,
        expensesHeight: Math.random() * 60 + 20,
      }));
    },
    generateRecentActivities(sales, expenses, claims) {
      const activities = [];

      sales.slice(0, 3).forEach((sale) => {
        activities.push({
          id: `sale-${sale.id}`,
          type: "sale",
          description: `Vente - ${sale.client_name || "Client"}`,
          amount: parseFloat(sale.amount || 0),
          date: sale.date,
        });
      });

      expenses.slice(0, 3).forEach((expense) => {
        activities.push({
          id: `expense-${expense.id}`,
          type: "expense",
          description: `Dépense - ${expense.comment || "N/A"}`,
          amount: parseFloat(expense.amount || 0),
          date: expense.date,
        });
      });

      claims.slice(0, 2).forEach((claim) => {
        activities.push({
          id: `claim-${claim.id}`,
          type: "claim",
          description: `Créance - ${claim.client_name || "Client"}`,
          amount: parseFloat(claim.amount || 0),
          date: claim.date,
        });
      });

      this.recentActivities = activities
        .sort((a, b) => new Date(b.date) - new Date(a.date))
        .slice(0, 8);
    },
    generateTopClients(sales) {
      const clientTotals = {};
      sales.forEach((sale) => {
        const clientName = sale.client_name || "Inconnu";
        clientTotals[clientName] =
          (clientTotals[clientName] || 0) + parseFloat(sale.amount || 0);
      });

      const maxTotal = Math.max(...Object.values(clientTotals));
      this.topClients = Object.entries(clientTotals)
        .map(([name, total]) => ({
          id: name,
          name,
          total,
          percentage: (total / maxTotal) * 100,
        }))
        .sort((a, b) => b.total - a.total)
        .slice(0, 5);
    },
    generateExpensesByCategory(expenses) {
      const categories = {
        1: "Textes complets",
        2: "Achats de marchandises",
        3: "Matériel et fournitures",
        4: "Salaire du personnel",
        5: "Loyers et charges",
        6: "Frais de transport",
        7: "Internet / Eau / Électricité",
        8: "Entretien et réparations",
        9: "Services extérieurs",
        10: "Autres",
      };

      const categoryTotals = {};
      expenses.forEach((expense) => {
        const catId = expense.type_id || 10;
        categoryTotals[catId] =
          (categoryTotals[catId] || 0) + parseFloat(expense.amount || 0);
      });

      const total = Object.values(categoryTotals).reduce(
        (sum, val) => sum + val,
        0
      );
      this.expensesByCategory = Object.entries(categoryTotals)
        .map(([id, amount]) => ({
          id,
          name: categories[id] || "Autres",
          amount,
          percentage: total > 0 ? ((amount / total) * 100).toFixed(1) : 0,
        }))
        .sort((a, b) => b.amount - a.amount)
        .slice(0, 6);
    },
    formatCurrency(value) {
      return new Intl.NumberFormat("fr-BJ", {
        style: "currency",
        currency: "XOF",
        minimumFractionDigits: 0,
      }).format(value || 0);
    },
    formatRelativeTime(dateString) {
      const date = new Date(dateString);
      const now = new Date();
      const diffMs = now - date;
      const diffMins = Math.floor(diffMs / 60000);
      const diffHours = Math.floor(diffMs / 3600000);
      const diffDays = Math.floor(diffMs / 86400000);

      if (diffMins < 60) return `Il y a ${diffMins} min`;
      if (diffHours < 24) return `Il y a ${diffHours}h`;
      if (diffDays < 7) return `Il y a ${diffDays}j`;
      return date.toLocaleDateString("fr-FR");
    },
    refreshData() {
      this.loadDashboardData();
    },
  },
};
</script>

<style scoped>
.dashboard-container {
  padding: 2rem;
  max-width: 1400px;
  margin: 0 auto;
}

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

.btn-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s;
  color: #6b7280;
}

.btn-icon:hover {
  background: #f9fafb;
  border-color: #d1d5db;
  color: #374151;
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
  display: flex;
  gap: 1rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  border: 1px solid #e5e7eb;
  transition: all 0.2s;
}

.stat-card:hover {
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.stat-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  border-radius: 10px;
  flex-shrink: 0;
}

.stat-primary .stat-icon {
  background: #dbeafe;
  color: #2563eb;
}

.stat-danger .stat-icon {
  background: #fee2e2;
  color: #dc2626;
}

.stat-warning .stat-icon {
  background: #fef3c7;
  color: #f59e0b;
}

.stat-success .stat-icon {
  background: #d1fae5;
  color: #10b981;
}

.stat-content {
  flex: 1;
}

.stat-label {
  font-size: 0.875rem;
  color: #6b7280;
  margin-bottom: 0.25rem;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 0.25rem;
}

.stat-change {
  font-size: 0.875rem;
  font-weight: 500;
}

.stat-change.positive {
  color: #10b981;
}

.stat-change.negative {
  color: #ef4444;
}

.stat-info {
  font-size: 0.875rem;
  color: #6b7280;
}

/* Grille du dashboard */
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.card {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  border: 1px solid #e5e7eb;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.card-title {
  font-size: 1.125rem;
  font-weight: 600;
  color: #1a1a1a;
  margin: 0;
}

.select-period {
  padding: 0.5rem 0.75rem;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
  font-size: 0.875rem;
  background: #fff;
  cursor: pointer;
}

/* Graphique */
.chart-container {
  height: 300px;
}

.chart-placeholder {
  height: 100%;
  display: flex;
  flex-direction: column;
}

.chart-bars {
  flex: 1;
  display: flex;
  align-items: flex-end;
  justify-content: space-around;
  gap: 1rem;
  padding: 1rem 0;
}

.chart-bar-group {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
  gap: 0.25rem;
}

.chart-bar {
  width: 100%;
  max-width: 40px;
  border-radius: 4px 4px 0 0;
  transition: all 0.3s;
}

.chart-bar.sales {
  background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
}

.chart-bar.expenses {
  background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);
}

.chart-label {
  font-size: 0.75rem;
  color: #6b7280;
  margin-top: 0.5rem;
}

.chart-legend {
  display: flex;
  justify-content: center;
  gap: 2rem;
  padding-top: 1rem;
  border-top: 1px solid #e5e7eb;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-size: 0.875rem;
  color: #6b7280;
}

.legend-color {
  width: 12px;
  height: 12px;
  border-radius: 2px;
}

.legend-color.sales {
  background: #3b82f6;
}

.legend-color.expenses {
  background: #ef4444;
}

/* Activités récentes */
.activity-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.activity-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 0.75rem;
  border-radius: 8px;
  background: #f9fafb;
  transition: all 0.2s;
}

.activity-item:hover {
  background: #f3f4f6;
}

.activity-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 8px;
  flex-shrink: 0;
}

.activity-icon.sale {
  background: #dbeafe;
  color: #2563eb;
}

.activity-icon.expense {
  background: #fee2e2;
  color: #dc2626;
}

.activity-icon.claim {
  background: #fef3c7;
  color: #f59e0b;
}

.activity-content {
  flex: 1;
}

.activity-title {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1a1a1a;
}

.activity-time {
  font-size: 0.75rem;
  color: #9ca3af;
}

.activity-amount {
  font-weight: 600;
  font-size: 0.875rem;
}

.activity-amount.sale {
  color: #10b981;
}

.activity-amount.expense {
  color: #ef4444;
}

.activity-amount.claim {
  color: #f59e0b;
}

/* Top clients */
.top-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.top-item {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.top-rank {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  background: #f3f4f6;
  border-radius: 8px;
  font-weight: 600;
  color: #6b7280;
  flex-shrink: 0;
}

.top-content {
  flex: 1;
}

.top-name {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1a1a1a;
  margin-bottom: 0.25rem;
}

.top-bar {
  height: 6px;
  background: #e5e7eb;
  border-radius: 3px;
  overflow: hidden;
}

.top-bar-fill {
  height: 100%;
  background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
  transition: width 0.3s;
}

.top-value {
  font-size: 0.875rem;
  font-weight: 600;
  color: #1a1a1a;
  white-space: nowrap;
}

/* Catégories */
.category-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.category-item {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.category-info {
  flex: 1;
}

.category-name {
  font-size: 0.875rem;
  font-weight: 500;
  color: #1a1a1a;
  margin-bottom: 0.25rem;
}

.category-amount {
  font-size: 0.75rem;
  color: #6b7280;
}

.category-bar {
  flex: 2;
  height: 8px;
  background: #e5e7eb;
  border-radius: 4px;
  overflow: hidden;
}

.category-bar-fill {
  height: 100%;
  background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
  transition: width 0.3s;
}

.category-percentage {
  font-size: 0.875rem;
  font-weight: 600;
  color: #6b7280;
  min-width: 45px;
  text-align: right;
}

/* Responsive */
@media (max-width: 768px) {
  .dashboard-container {
    padding: 1rem;
  }

  .page-title {
    font-size: 1.5rem;
  }

  .stats-grid {
    grid-template-columns: 1fr;
  }

  .dashboard-grid {
    grid-template-columns: 1fr;
  }

  .stat-card {
    padding: 1rem;
  }

  .stat-value {
    font-size: 1.25rem;
  }
}
</style>
