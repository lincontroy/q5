<template>
    <AppLayout>
      <div class="section-header">
        <div class="section-title">Transaction History</div>
      </div>
  
      <!-- Filters -->
      <div class="portfolio-card mb-6">
        <div class="flex flex-wrap gap-4 mb-4">
          <select v-model="filters.type" class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-yellow-500 focus:outline-none">
            <option value="">All Types</option>
            <option value="deposit">Deposits</option>
            <option value="withdrawal">Withdrawals</option>
            <option value="bonus">Bonuses</option>
            <option value="referral">Referrals</option>
            <option value="investment">Investments</option>
          </select>
  
          <select v-model="filters.status" class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-yellow-500 focus:outline-none">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
            <option value="failed">Failed</option>
            <option value="cancelled">Cancelled</option>
          </select>
  
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search by reference..."
            class="bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-white focus:border-yellow-500 focus:outline-none"
          />
        </div>
  
        <div class="flex justify-between items-center text-sm text-gray-400">
          <div>Showing {{ filteredTransactions.length }} of {{ transactions.length }} transactions</div>
          <button @click="resetFilters" class="text-yellow-500 hover:text-yellow-400">
            Reset Filters
          </button>
        </div>
      </div>
  
      <!-- Transactions List -->
      <div v-if="filteredTransactions.length > 0">
        <div v-for="transaction in filteredTransactions" :key="transaction.id" class="asset-card">
          <div class="asset-info">
            <div class="asset-icon" :class="getTransactionIcon(transaction.type)">
              {{ getTransactionSymbol(transaction.type) }}
            </div>
            <div class="asset-details">
              <div class="asset-name">{{ getTransactionType(transaction.type) }}</div>
              <div class="asset-symbol">{{ transaction.reference }}</div>
              <div class="text-gray-500 text-xs mt-1">{{ formatDateTime(transaction.created_at) }}</div>
            </div>
          </div>
          <div class="asset-values">
            <div class="asset-amount" :class="getAmountColor(transaction.type, transaction.amount)">
              {{ formatAmount(transaction.type, transaction.amount) }}
            </div>
            <div class="asset-symbol" :class="getStatusColor(transaction.status)">
              {{ transaction.status }}
            </div>
          </div>
        </div>
      </div>
  
      <div v-else class="portfolio-card text-center py-8">
        <i class="fas fa-exchange-alt text-4xl text-gray-600 mb-4"></i>
        <div class="text-gray-500">No transactions found</div>
        <div class="text-gray-400 text-sm mt-2" v-if="hasActiveFilters">
          Try adjusting your filters
        </div>
        <div class="text-gray-400 text-sm mt-2" v-else>
          Your transaction history will appear here
        </div>
      </div>
  
      <!-- Load More -->
      <div v-if="hasMore" class="text-center mt-6">
        <button 
          @click="loadMore"
          class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-lg font-semibold transition"
        >
          Load More Transactions
        </button>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    transactions: Array,
    hasMore: Boolean,
  });
  
  const filters = ref({
    type: '',
    status: '',
    search: '',
  });
  
  const filteredTransactions = computed(() => {
    return props.transactions.filter(transaction => {
      const matchesType = !filters.value.type || transaction.type === filters.value.type;
      const matchesStatus = !filters.value.status || transaction.status === filters.value.status;
      const matchesSearch = !filters.value.search || 
        transaction.reference.toLowerCase().includes(filters.value.search.toLowerCase());
  
      return matchesType && matchesStatus && matchesSearch;
    });
  });
  
  const hasActiveFilters = computed(() => {
    return filters.value.type || filters.value.status || filters.value.search;
  });
  
  const resetFilters = () => {
    filters.value = {
      type: '',
      status: '',
      search: '',
    };
  };
  
  const loadMore = () => {
    // Implement load more functionality
  };
  
  const getTransactionType = (type) => {
    const types = {
      deposit: 'Deposit',
      withdrawal: 'Withdrawal',
      bonus: 'Bonus Reward',
      referral: 'Referral Bonus',
      investment: 'Investment',
    };
    return types[type] || type;
  };
  
  const getTransactionIcon = (type) => {
    const icons = {
      deposit: 'usdt',
      withdrawal: 'usdt',
      bonus: 'eth',
      referral: 'bnb',
      investment: 'btc',
    };
    return icons[type] || 'usdt';
  };
  
  const getTransactionSymbol = (type) => {
    const symbols = {
      deposit: 'D',
      withdrawal: 'W',
      bonus: 'B',
      referral: 'R',
      investment: 'I',
    };
    return symbols[type] || 'T';
  };
  
  const getAmountColor = (type, amount) => {
    if (type === 'withdrawal' || (type === 'investment' && amount < 0)) {
      return 'text-red-500';
    }
    if (amount > 0) {
      return 'text-green-500';
    }
    return 'text-white';
  };
  
  const formatAmount = (type, amount) => {
    const sign = amount > 0 ? '+' : '';
    return `${sign}${formatCurrency(Math.abs(amount))}`;
  };
  
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 2
    }).format(amount);
  };
  
  const formatDateTime = (date) => {
    return new Date(date).toLocaleString();
  };
  
  const getStatusColor = (status) => {
    const colors = {
      pending: 'text-yellow-500',
      completed: 'text-green-500',
      failed: 'text-red-500',
      cancelled: 'text-gray-500',
    };
    return colors[status] || 'text-gray-500';
  };
  </script>