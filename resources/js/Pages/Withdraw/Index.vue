<template>
    <AppLayout>
      <!-- Header -->
      <div class="page-header">
        <div class="header-left">
          <div class="header-badge">
            <i class="fas fa-wallet"></i>
            Withdraw
          </div>
          <h1>Withdraw USDT</h1>
        </div>
      </div>

      <div class="withdraw-layout">
        <!-- Main Form Section -->
        <div class="main-section">
          <!-- Balance Card -->
          <div class="balance-card">
            <div class="balance-header">
              <div class="balance-icon">
                <i class="fas fa-coins"></i>
              </div>
              <div>
                <div class="balance-label">Available Balance</div>
                <div class="balance-amount">{{ formatCurrency(balance) }}</div>
              </div>
            </div>
            <div class="balance-info">
              <div class="info-item">
                <span class="info-label">Min. Withdrawal</span>
                <span class="info-value">$20.00</span>
              </div>
              <div class="info-divider"></div>
              <div class="info-item">
                <span class="info-label">Fee</span>
                <span class="info-value">2%</span>
              </div>
            </div>
          </div>

          <!-- Withdrawal Form -->
          <div class="form-card">
            <div class="form-title">
              <i class="fas fa-paper-plane"></i>
              Withdrawal Details
            </div>

            <form @submit.prevent="submitWithdrawal">
              <!-- Wallet Address -->
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-wallet"></i>
                  USDT Wallet Address (TRC20)
                </label>
                <input
                  v-model="walletAddress"
                  type="text"
                  class="form-input"
                  placeholder="Enter your TRC20 wallet address"
                  required
                />
                <div class="form-hint">
                  <i class="fas fa-info-circle"></i>
                  Ensure this is a valid TRC20 USDT address
                </div>
              </div>

              <!-- Amount Input -->
              <div class="form-group">
                <label class="form-label">
                  <i class="fas fa-money-bill-wave"></i>
                  Withdrawal Amount
                </label>
                <div class="amount-input-wrapper">
                  <span class="currency-symbol">$</span>
                  <input
                    v-model="withdrawalAmount"
                    type="number"
                    min="20"
                    :max="balance"
                    step="10"
                    class="amount-input"
                    placeholder="0.00"
                    required
                  />
                  <button 
                    type="button" 
                    class="max-btn"
                    @click="withdrawalAmount = balance"
                  >
                    MAX
                  </button>
                </div>
                <div class="form-hint">
                  Min: $20.00 • Max: {{ formatCurrency(balance) }}
                </div>
              </div>

              <!-- Breakdown -->
              <div class="breakdown-card">
                <div class="breakdown-row">
                  <span>Withdrawal Amount</span>
                  <span class="breakdown-value">{{ formatCurrency(parseFloat(withdrawalAmount) || 0) }}</span>
                </div>
                <div class="breakdown-row">
                  <span>Network Fee (2%)</span>
                  <span class="breakdown-value fee">-{{ formatCurrency(withdrawalFee) }}</span>
                </div>
                <div class="breakdown-divider"></div>
                <div class="breakdown-row total">
                  <span>You'll Receive</span>
                  <span class="breakdown-total">{{ formatCurrency(netAmount) }}</span>
                </div>
              </div>

              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="!isValidWithdrawal"
                class="submit-btn"
                :class="{ 'disabled': !isValidWithdrawal }"
              >
                <i class="fas fa-check-circle"></i>
                Request Withdrawal
              </button>
            </form>
          </div>
        </div>

        <!-- Sidebar - History -->
        <div class="sidebar-section">
          <div class="history-card">
            <div class="history-header">
              <div class="history-title">
                <i class="fas fa-clock-rotate-left"></i>
                Recent Withdrawals
              </div>
              <span class="history-count">{{ withdrawalHistory.length }}</span>
            </div>

            <div v-if="withdrawalHistory.length > 0" class="history-list">
              <div v-for="withdrawal in withdrawalHistory" :key="withdrawal.id" class="history-item">
                <div class="history-icon" :class="getStatusIconClass(withdrawal.status)">
                  <i :class="getStatusIcon(withdrawal.status)"></i>
                </div>
                <div class="history-details">
                  <div class="history-ref">#{{ withdrawal.reference }}</div>
                  <div class="history-date">{{ formatDate(withdrawal.created_at) }}</div>
                </div>
                <div class="history-right">
                  <div class="history-amount">{{ formatCurrency(withdrawal.amount) }}</div>
                  <div class="status-badge" :class="getStatusClass(withdrawal.status)">
                    {{ withdrawal.status }}
                  </div>
                </div>
              </div>
            </div>

            <div v-else class="empty-history">
              <div class="empty-icon">
                <i class="fas fa-inbox"></i>
              </div>
              <div class="empty-text">No withdrawals yet</div>
              <div class="empty-sub">Your withdrawal history will appear here</div>
            </div>
          </div>

          <!-- Info Card -->
          <div class="info-card">
            <div class="info-card-title">
              <i class="fas fa-lightbulb"></i>
              Important Info
            </div>
            <div class="info-list">
              <div class="info-point">
                <i class="fas fa-check"></i>
                <span>Withdrawals are processed within 24 hours</span>
              </div>
              <div class="info-point">
                <i class="fas fa-check"></i>
                <span>Minimum withdrawal amount is $20</span>
              </div>
              <div class="info-point">
                <i class="fas fa-check"></i>
                <span>2% network fee applies to all withdrawals</span>
              </div>
              <div class="info-point">
                <i class="fas fa-check"></i>
                <span>Only TRC20 USDT addresses supported</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  import { router } from '@inertiajs/vue3';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    balance: Number,
    withdrawalHistory: Array,
  });
  
  const walletAddress = ref('');
  const withdrawalAmount = ref('');
  
  const withdrawalFee = computed(() => {
    const amount = parseFloat(withdrawalAmount.value) || 0;
    return amount * 0.02;
  });
  
  const netAmount = computed(() => {
    const amount = parseFloat(withdrawalAmount.value) || 0;
    return amount - withdrawalFee.value;
  });
  
  const isValidWithdrawal = computed(() => {
    const amount = parseFloat(withdrawalAmount.value) || 0;
    return amount >= 20 && amount <= props.balance && walletAddress.value.trim().length > 0;
  });
  
  const submitWithdrawal = () => {
    router.post(route('withdraw.store'), {
      amount: withdrawalAmount.value,
      wallet_address: walletAddress.value,
      fee: withdrawalFee.value,
      net_amount: netAmount.value,
    }, {
      onSuccess: () => {
        withdrawalAmount.value = '';
        walletAddress.value = '';
      }
    });
  };
  
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 2
    }).format(amount);
  };
  
  const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
  };
  
  const getStatusClass = (status) => {
    const classes = {
      pending: 'pending',
      completed: 'completed',
      failed: 'failed',
      cancelled: 'cancelled',
    };
    return classes[status] || 'pending';
  };

  const getStatusIcon = (status) => {
    const icons = {
      pending: 'fas fa-clock',
      completed: 'fas fa-check',
      failed: 'fas fa-times',
      cancelled: 'fas fa-ban',
    };
    return icons[status] || 'fas fa-clock';
  };

  const getStatusIconClass = (status) => {
    const classes = {
      pending: 'pending',
      completed: 'completed',
      failed: 'failed',
      cancelled: 'cancelled',
    };
    return classes[status] || 'pending';
  };
  </script>
  
  <style scoped>
  /* Page Header */
  .page-header {
    margin-bottom: 24px;
  }

  .header-left {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    width: fit-content;
  }

  .page-header h1 {
    font-size: 32px;
    font-weight: 800;
    color: #EAECEF;
    letter-spacing: -0.5px;
  }

  /* Layout */
  .withdraw-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 24px;
  }

  @media (max-width: 1200px) {
    .withdraw-layout {
      grid-template-columns: 1fr;
    }
  }

  .main-section {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .sidebar-section {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  /* Balance Card */
  .balance-card {
    background: linear-gradient(135deg, rgba(14, 203, 129, 0.1) 0%, rgba(14, 203, 129, 0.05) 100%);
    border: 1px solid rgba(14, 203, 129, 0.3);
    border-radius: 16px;
    padding: 24px;
  }

  .balance-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
  }

  .balance-icon {
    width: 56px;
    height: 56px;
    background: rgba(14, 203, 129, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #0ECB81;
  }

  .balance-label {
    font-size: 13px;
    color: #848E9C;
    margin-bottom: 4px;
    font-weight: 500;
  }

  .balance-amount {
    font-size: 36px;
    font-weight: 800;
    color: #0ECB81;
    letter-spacing: -1px;
  }

  .balance-info {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-top: 20px;
    border-top: 1px solid rgba(14, 203, 129, 0.2);
  }

  .info-item {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .info-label {
    font-size: 12px;
    color: #848E9C;
  }

  .info-value {
    font-size: 16px;
    font-weight: 700;
    color: #EAECEF;
  }

  .info-divider {
    width: 1px;
    height: 32px;
    background: rgba(14, 203, 129, 0.2);
  }

  /* Form Card */
  .form-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 24px;
  }

  .form-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 18px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 24px;
  }

  .form-title i {
    color: #0ECB81;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #848E9C;
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .form-label i {
    font-size: 12px;
  }

  .form-input {
    width: 100%;
    background: #0B0E11;
    border: 2px solid #2B3139;
    border-radius: 10px;
    padding: 14px 16px;
    color: #EAECEF;
    font-size: 15px;
    transition: border-color 0.2s;
  }

  .form-input:focus {
    border-color: #0ECB81;
    outline: none;
  }

  .form-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #848E9C;
    margin-top: 6px;
  }

  .form-hint i {
    font-size: 11px;
  }

  /* Amount Input */
  .amount-input-wrapper {
    display: flex;
    align-items: center;
    background: #0B0E11;
    border: 2px solid #2B3139;
    border-radius: 10px;
    padding: 0 16px;
    transition: border-color 0.2s;
  }

  .amount-input-wrapper:focus-within {
    border-color: #0ECB81;
  }

  .currency-symbol {
    color: #848E9C;
    font-size: 18px;
    font-weight: 700;
    margin-right: 8px;
  }

  .amount-input {
    flex: 1;
    background: transparent;
    border: none;
    color: #EAECEF;
    font-size: 20px;
    font-weight: 700;
    padding: 14px 0;
    outline: none;
  }

  .max-btn {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
  }

  .max-btn:hover {
    background: rgba(14, 203, 129, 0.25);
  }

  /* Breakdown Card */
  .breakdown-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 20px;
  }

  .breakdown-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    font-size: 14px;
    color: #848E9C;
  }

  .breakdown-value {
    color: #EAECEF;
    font-weight: 600;
  }

  .breakdown-value.fee {
    color: #F6465D;
  }

  .breakdown-divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.06);
    margin: 8px 0;
  }

  .breakdown-row.total {
    font-size: 16px;
    font-weight: 700;
    color: #EAECEF;
    padding-top: 12px;
  }

  .breakdown-total {
    color: #0ECB81;
    font-size: 20px;
  }

  /* Submit Button */
  .submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #0ECB81 0%, #0BA76D 100%);
    color: #fff;
    border: none;
    padding: 16px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .submit-btn:hover:not(.disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(14, 203, 129, 0.4);
  }

  .submit-btn.disabled {
    background: #2B3139;
    color: #848E9C;
    cursor: not-allowed;
    transform: none;
  }

  /* History Card */
  .history-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 24px;
  }

  .history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .history-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 700;
    color: #EAECEF;
  }

  .history-title i {
    color: #848E9C;
  }

  .history-count {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
  }

  .history-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 500px;
    overflow-y: auto;
  }

  .history-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 10px;
    transition: all 0.2s;
  }

  .history-item:hover {
    background: rgba(255, 255, 255, 0.04);
  }

  .history-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }

  .history-icon.pending {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }

  .history-icon.completed {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }

  .history-icon.failed {
    background: rgba(246, 70, 93, 0.15);
    color: #F6465D;
  }

  .history-icon.cancelled {
    background: rgba(132, 142, 156, 0.15);
    color: #848E9C;
  }

  .history-details {
    flex: 1;
    min-width: 0;
  }

  .history-ref {
    font-size: 13px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 2px;
    font-family: 'Courier New', monospace;
  }

  .history-date {
    font-size: 11px;
    color: #848E9C;
  }

  .history-right {
    text-align: right;
  }

  .history-amount {
    font-size: 14px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 4px;
  }

  .status-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .status-badge.pending {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }

  .status-badge.completed {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }

  .status-badge.failed {
    background: rgba(246, 70, 93, 0.15);
    color: #F6465D;
  }

  .status-badge.cancelled {
    background: rgba(132, 142, 156, 0.15);
    color: #848E9C;
  }

  /* Empty History */
  .empty-history {
    text-align: center;
    padding: 40px 20px;
  }

  .empty-icon {
    width: 80px;
    height: 80px;
    background: rgba(14, 203, 129, 0.1);
    color: #0ECB81;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin: 0 auto 16px;
  }

  .empty-text {
    font-size: 15px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 4px;
  }

  .empty-sub {
    font-size: 12px;
    color: #848E9C;
  }

  /* Info Card */
  .info-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 20px;
  }

  .info-card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 16px;
  }

  .info-card-title i {
    color: #F7A600;
  }

  .info-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .info-point {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12px;
    color: #848E9C;
    line-height: 1.5;
  }

  .info-point i {
    color: #0ECB81;
    font-size: 11px;
    margin-top: 2px;
    flex-shrink: 0;
  }

  @media (max-width: 768px) {
    .withdraw-layout {
      grid-template-columns: 1fr;
    }

    .page-header h1 {
      font-size: 24px;
    }

    .balance-amount {
      font-size: 28px;
    }
  }
  </style>