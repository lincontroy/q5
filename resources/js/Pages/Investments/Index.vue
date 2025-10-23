<template>
    <AppLayout>
      <!-- Page Header -->
      <div class="page-header">
        <h2 class="page-title">Investment Packages</h2>
        <p class="page-subtitle">Choose your plan and start earning daily rewards</p>
      </div>
  
      <!-- Current Investment Banner -->
      <div v-if="activeInvestment" class="active-investment-banner">
        <div class="banner-glow"></div>
        <div class="banner-content">
          <div class="banner-left">
            <div class="banner-icon">
              <i class="fas fa-rocket"></i>
            </div>
            <div>
              <div class="banner-label">Active Investment</div>
              <div class="banner-title">{{ activeInvestment.package.name }}</div>
            </div>
          </div>
          <div class="banner-right">
            <div class="banner-amount">{{ formatCurrency(activeInvestment.amount) }}</div>
            <div class="banner-status">
              <span class="status-dot"></span>
              Running
            </div>
          </div>
        </div>
        
        <div class="banner-stats">
          <div class="stat-item">
            <div class="stat-icon">
              <i class="fas fa-calendar"></i>
            </div>
            <div>
              <div class="stat-label">Started</div>
              <div class="stat-value">{{ formatDate(activeInvestment.start_date) }}</div>
            </div>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item">
            <div class="stat-icon">
              <i class="fas fa-coins"></i>
            </div>
            <div>
              <div class="stat-label">Daily Reward</div>
              <div class="stat-value">{{ formatCurrency(activeInvestment.amount * 0.01) }}</div>
            </div>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item">
            <div class="stat-icon">
              <i class="fas fa-chart-line"></i>
            </div>
            <div>
              <div class="stat-label">Total Earned</div>
              <div class="stat-value earned">{{ formatCurrency(activeInvestment.amount * 0.15) }}</div>
            </div>
          </div>
        </div>
      </div>
  
      <!-- Investment Packages Grid -->
      <div class="packages-grid">
        <div 
          v-for="pkg in packages" 
          :key="pkg.id"
          class="package-card"
          :class="{ 
            'recommended': pkg.name === 'Gold Vault',
            'disabled': !!activeInvestment 
          }"
        >
          <div v-if="pkg.name === 'Gold Vault'" class="recommended-badge">
            <i class="fas fa-star"></i>
            Recommended
          </div>
          
          <div class="package-icon-wrapper">
            <div class="package-icon" :class="getPackageClass(pkg.name)">
              <i :class="getPackageIcon(pkg.name)"></i>
            </div>
          </div>
          
          <h3 class="package-name">{{ pkg.name }}</h3>
          <div class="package-min">Min. {{ formatCurrency(pkg.min_amount) }}</div>
          
          <div class="package-features">
            <div class="feature-item">
              <i class="fas fa-check-circle"></i>
              <span>Minimum: {{ formatCurrency(pkg.min_amount) }}</span>
            </div>
            <div class="feature-item">
              <i class="fas fa-check-circle"></i>
              <span>Referral: {{ formatCurrency(pkg.referral_reward) }}</span>
            </div>
            <div class="feature-item">
              <i class="fas fa-check-circle"></i>
              <span>Daily: 1% Returns</span>
            </div>
            <div class="feature-item">
              <i class="fas fa-check-circle"></i>
              <span>24/7 Support</span>
            </div>
          </div>
  
          <form @submit.prevent="invest(pkg.id)" class="package-form">
            <div class="input-group">
              <div class="input-wrapper">
                <span class="input-prefix">$</span>
                <input
                  v-model="investmentAmounts[pkg.id]"
                  type="number"
                  :min="pkg.min_amount"
                  step="10"
                  class="amount-input"
                  :placeholder="pkg.min_amount"
                  :disabled="!!activeInvestment"
                />
                <span class="input-suffix">USDT</span>
              </div>
            </div>
            
            <button
              type="submit"
              :disabled="!canInvest(pkg.id) || !!activeInvestment"
              class="invest-btn"
            >
              <i class="fas" :class="activeInvestment ? 'fa-lock' : 'fa-rocket'"></i>
              {{ activeInvestment ? 'Investment Active' : 'Invest Now' }}
            </button>
          </form>
        </div>
      </div>
  
      <!-- Investment History Section -->
      <div class="section-header">
        <h3 class="section-title">
          <i class="fas fa-history"></i>
          Investment History
        </h3>
      </div>
  
      <div v-if="investments.length > 0" class="history-list">
        <div v-for="investment in investments" :key="investment.id" class="history-item">
          <div class="history-left">
            <div class="history-icon" :class="getPackageClass(investment.package.name)">
              <i :class="getPackageIcon(investment.package.name)"></i>
            </div>
            <div>
              <div class="history-name">{{ investment.package.name }}</div>
              <div class="history-date">
                <i class="far fa-calendar"></i>
                {{ formatDate(investment.start_date) }}
              </div>
            </div>
          </div>
          <div class="history-right">
            <div class="history-amount">{{ formatCurrency(investment.amount) }}</div>
            <div class="history-status" :class="investment.status">
              <span class="status-indicator"></span>
              {{ investment.status }}
            </div>
          </div>
        </div>
      </div>
  
      <div v-else class="empty-history">
        <div class="empty-icon">
          <i class="fas fa-chart-pie"></i>
        </div>
        <h4 class="empty-title">No Investment History</h4>
        <p class="empty-text">Choose a package above to start your investment journey</p>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import { router } from '@inertiajs/vue3';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    packages: {
      type: Array,
      default: () => [
        { id: 1, name: 'Bronze Vault', min_amount: 150, referral_reward: 10 },
        { id: 2, name: 'Silver Vault', min_amount: 500, referral_reward: 20 },
        { id: 3, name: 'Gold Vault', min_amount: 1000, referral_reward: 40 }
      ]
    },
    investments: {
      type: Array,
      default: () => []
    },
    activeInvestment: {
      type: Object,
      default: null
    }
  });
  
  const investmentAmounts = ref({});
  
  const canInvest = (packageId) => {
    const amount = investmentAmounts.value[packageId];
    const pkg = props.packages.find(p => p.id === packageId);
    return amount && amount >= pkg.min_amount;
  };
  
  const invest = (packageId) => {
    const amount = investmentAmounts.value[packageId];
    if (!amount) return;
  
    router.post(route('investments.store'), {
      package_id: packageId,
      amount: parseFloat(amount),
    });
  };
  
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 0,
      maximumFractionDigits: 0
    }).format(amount);
  };
  
  const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', { 
      month: 'short', 
      day: 'numeric', 
      year: 'numeric' 
    });
  };
  
  const getPackageClass = (packageName) => {
    const classes = {
      'Bronze Vault': 'bronze',
      'Silver Vault': 'silver',
      'Gold Vault': 'gold',
    };
    return classes[packageName] || 'default';
  };
  
  const getPackageIcon = (packageName) => {
    const icons = {
      'Bronze Vault': 'fas fa-coins',
      'Silver Vault': 'fas fa-shield-alt',
      'Gold Vault': 'fas fa-gem',
    };
    return icons[packageName] || 'fas fa-wallet';
  };
  </script>
  
  <style scoped>
  .page-header {
    margin-bottom: 24px;
  }

  .page-title {
    font-size: 24px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 4px;
  }

  .page-subtitle {
    font-size: 14px;
    color: #848E9C;
  }

  /* Active Investment Banner */
  .active-investment-banner {
    background: linear-gradient(135deg, #1E2329 0%, #1a1f28 100%);
    border: 1px solid #2B3139;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
  }

  .banner-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #F7A600, #0ECB81, #F7A600);
    animation: glow 3s ease-in-out infinite;
  }

  @keyframes glow {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 1; }
  }

  .banner-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .banner-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .banner-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #F7A600 0%, #FFBA00 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 20px;
  }

  .banner-label {
    font-size: 12px;
    color: #848E9C;
    margin-bottom: 4px;
  }

  .banner-title {
    font-size: 20px;
    font-weight: 700;
    color: #EAECEF;
  }

  .banner-right {
    text-align: right;
  }

  .banner-amount {
    font-size: 24px;
    font-weight: 700;
    color: #F7A600;
    margin-bottom: 4px;
  }

  .banner-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
  }

  .status-dot {
    width: 6px;
    height: 6px;
    background: #0ECB81;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }

  .banner-stats {
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .stat-item {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
  }

  .stat-icon {
    width: 36px;
    height: 36px;
    background: #2B3139;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #F7A600;
    font-size: 14px;
  }

  .stat-label {
    font-size: 11px;
    color: #848E9C;
    margin-bottom: 2px;
  }

  .stat-value {
    font-size: 14px;
    font-weight: 700;
    color: #EAECEF;
  }

  .stat-value.earned {
    color: #0ECB81;
  }

  .stat-divider {
    width: 1px;
    height: 40px;
    background: #2B3139;
  }

  /* Packages Grid */
  .packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
    margin-bottom: 32px;
  }

  .package-card {
    background: #1E2329;
    border: 2px solid #2B3139;
    border-radius: 16px;
    padding: 24px;
    position: relative;
    transition: all 0.3s;
  }

  .package-card:hover:not(.disabled) {
    border-color: #F7A600;
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(247, 166, 0, 0.2);
  }

  .package-card.recommended {
    border-color: #F7A600;
  }

  .package-card.disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }

  .recommended-badge {
    position: absolute;
    top: -12px;
    right: 20px;
    background: linear-gradient(135deg, #F7A600 0%, #FFBA00 100%);
    color: #000;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 12px rgba(247, 166, 0, 0.4);
  }

  .package-icon-wrapper {
    text-align: center;
    margin-bottom: 16px;
  }

  .package-icon {
    width: 72px;
    height: 72px;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #fff;
    margin: 0 auto;
  }

  .package-icon.bronze {
    background: linear-gradient(135deg, #CD7F32 0%, #B87333 100%);
  }

  .package-icon.silver {
    background: linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%);
  }

  .package-icon.gold {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
  }

  .package-name {
    font-size: 22px;
    font-weight: 700;
    color: #EAECEF;
    text-align: center;
    margin-bottom: 8px;
  }

  .package-min {
    font-size: 14px;
    color: #848E9C;
    text-align: center;
    margin-bottom: 20px;
  }

  .package-features {
    margin-bottom: 24px;
  }

  .feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #2B3139;
    font-size: 13px;
    color: #EAECEF;
  }

  .feature-item:last-child {
    border-bottom: none;
  }

  .feature-item i {
    color: #0ECB81;
    font-size: 14px;
  }

  .package-form {
    margin-top: 20px;
  }

  .input-group {
    margin-bottom: 16px;
  }

  .input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: #0B0E11;
    border: 1px solid #2B3139;
    border-radius: 12px;
    padding: 0 16px;
    transition: all 0.2s;
  }

  .input-wrapper:focus-within {
    border-color: #F7A600;
    box-shadow: 0 0 0 3px rgba(247, 166, 0, 0.1);
  }

  .input-prefix {
    color: #848E9C;
    font-weight: 600;
    margin-right: 8px;
  }

  .amount-input {
    flex: 1;
    background: transparent;
    border: none;
    color: #EAECEF;
    font-size: 16px;
    font-weight: 600;
    padding: 14px 8px;
    outline: none;
  }

  .amount-input::placeholder {
    color: #2B3139;
  }

  .amount-input:disabled {
    cursor: not-allowed;
  }

  .input-suffix {
    color: #848E9C;
    font-size: 12px;
    font-weight: 600;
    margin-left: 8px;
  }

  .invest-btn {
    width: 100%;
    background: linear-gradient(135deg, #F7A600 0%, #FFBA00 100%);
    color: #000;
    border: none;
    padding: 14px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .invest-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(247, 166, 0, 0.4);
  }

  .invest-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  /* History Section */
  .section-header {
    margin-bottom: 16px;
  }

  .section-title {
    font-size: 18px;
    font-weight: 700;
    color: #EAECEF;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .history-list {
    background: #1E2329;
    border-radius: 16px;
    padding: 12px;
    border: 1px solid #2B3139;
  }

  .history-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid #2B3139;
  }

  .history-item:last-child {
    border-bottom: none;
  }

  .history-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .history-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #fff;
  }

  .history-name {
    font-size: 15px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 4px;
  }

  .history-date {
    font-size: 12px;
    color: #848E9C;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .history-right {
    text-align: right;
  }

  .history-amount {
    font-size: 16px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 4px;
  }

  .history-status {
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-transform: capitalize;
  }

  .history-status.active {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }

  .history-status.completed {
    background: rgba(132, 142, 156, 0.15);
    color: #848E9C;
  }

  .status-indicator {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
  }

  /* Empty State */
  .empty-history {
    background: #1E2329;
    border: 1px dashed #2B3139;
    border-radius: 16px;
    padding: 48px 20px;
    text-align: center;
  }

  .empty-icon {
    width: 72px;
    height: 72px;
    background: #2B3139;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
  }

  .empty-icon i {
    font-size: 32px;
    color: #848E9C;
  }

  .empty-title {
    font-size: 18px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 8px;
  }

  .empty-text {
    font-size: 14px;
    color: #848E9C;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .packages-grid {
      grid-template-columns: 1fr;
    }

    .banner-stats {
      flex-direction: column;
      gap: 12px;
    }

    .stat-divider {
      width: 100%;
      height: 1px;
    }

    .banner-content {
      flex-direction: column;
      align-items: flex-start;
      gap: 16px;
    }

    .banner-right {
      text-align: left;
    }
  }
  </style>