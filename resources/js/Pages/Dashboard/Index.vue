<template>
    <AppLayout>
      <!-- Portfolio Overview Card -->
      <div class="balance-card">
        <div class="balance-top">
          <div>
            <div class="balance-label">Total Portfolio Value</div>
            <div class="balance-amount">{{ isVisible ? formatCurrency(portfolioData.totalBalance) : '••••••••' }}</div>
          </div>
          <button class="eye-toggle" @click="toggleVisibility">
            <i class="fas" :class="isVisible ? 'fa-eye' : 'fa-eye-slash'"></i>
          </button>
        </div>
        
        <div class="balance-change-row" :class="{ 'negative': portfolioData.change24h < 0 }">
          <i class="fas" :class="portfolioData.change24h >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
          {{ formatCurrency(Math.abs(portfolioData.changeAmount)) }} ({{ Math.abs(portfolioData.change24h).toFixed(2) }}%)
        </div>
  
        <div class="mini-chart">
          <svg viewBox="0 0 300 60" preserveAspectRatio="none">
            <defs>
              <linearGradient id="chartGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" style="stop-color:#F7A600;stop-opacity:0.3" />
                <stop offset="100%" style="stop-color:#F7A600;stop-opacity:0" />
              </linearGradient>
            </defs>
            <path d="M0,45 L30,40 L60,42 L90,35 L120,38 L150,28 L180,32 L210,22 L240,25 L270,18 L300,15" 
                  fill="url(#chartGradient)" stroke="#F7A600" stroke-width="2"/>
          </svg>
        </div>
  
        <div class="balance-periods">
          <button 
            v-for="period in ['24H', '7D', '30D', '1Y']" 
            :key="period"
            class="period-btn" 
            :class="{ 'active': selectedPeriod === period }"
            @click="selectedPeriod = period"
          >
            {{ period }}
          </button>
        </div>
      </div>
  
      <!-- Quick Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon" style="background: rgba(247, 166, 0, 0.15); color: #F7A600;">
            <i class="fas fa-coins"></i>
          </div>
          <div class="stat-content">
            <div class="stat-label">Active Investments</div>
            <div class="stat-value">{{ portfolioData.activeInvestments }}</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background: rgba(14, 203, 129, 0.15); color: #0ECB81;">
            <i class="fas fa-chart-line"></i>
          </div>
          <div class="stat-content">
            <div class="stat-label">Total Profit</div>
            <div class="stat-value" style="color: #0ECB81;">+{{ formatCurrency(portfolioData.totalProfitLoss) }}</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #3B82F6;">
            <i class="fas fa-gift"></i>
          </div>
          <div class="stat-content">
            <div class="stat-label">Today's Rewards</div>
            <div class="stat-value">{{ formatCurrency(portfolioData.todayRewards) }}</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background: rgba(168, 85, 247, 0.15); color: #A855F7;">
            <i class="fas fa-users"></i>
          </div>
          <div class="stat-content">
            <div class="stat-label">Referral Earnings</div>
            <div class="stat-value">{{ formatCurrency(portfolioData.referralEarnings) }}</div>
          </div>
        </div>
      </div>
  
      <!-- Investment Plans Section -->
      <div class="section-header">
        <h3 class="section-title">Investment Plans</h3>
        <Link :href="route('investments.index')" class="view-all">
          View All <i class="fas fa-chevron-right"></i>
        </Link>
      </div>
  
      <div class="plans-container">
        <div 
          v-for="plan in investmentPlans" 
          :key="plan.id" 
          class="plan-card"
        >
          <div class="plan-header">
            <div class="plan-icon-wrapper">
              <div class="plan-icon" :style="{ background: plan.color }">
                <i :class="plan.icon"></i>
              </div>
            </div>
            <div class="plan-badge" v-if="getPlanBadge(plan.name)">{{ getPlanBadge(plan.name) }}</div>
          </div>
          
          <h4 class="plan-name">{{ plan.name }}</h4>
          <p class="plan-description">{{ plan.description }}</p>
          
          <div class="plan-stats">
            <div class="plan-stat">
              <div class="plan-stat-label">Daily Return</div>
              <div class="plan-stat-value">{{ plan.daily_return }}%</div>
            </div>
            <div class="plan-divider"></div>
            <div class="plan-stat">
              <div class="plan-stat-label">Duration</div>
              <div class="plan-stat-value">{{ plan.duration }}d</div>
            </div>
          </div>
          
          <div class="plan-min">
            Min. Investment: <strong>{{ formatCurrency(plan.min_amount) }}</strong>
          </div>
          
          <Link :href="route('investments.index')" class="plan-btn">
            Start Investing
          </Link>
        </div>
      </div>
  
      <!-- Active Investments Section -->
      <div class="section-header">
        <h3 class="section-title">Active Investments</h3>
        <Link :href="route('investments.index')" class="view-all">
          View All <i class="fas fa-chevron-right"></i>
        </Link>
      </div>
  
      <div v-if="activeInvestments.length > 0">
        <div v-for="investment in activeInvestments" :key="investment.id" class="investment-item">
          <div class="investment-top">
            <div class="investment-left">
              <div class="investment-icon" :style="{ background: investment.planColor }">
                <i :class="investment.planIcon"></i>
              </div>
              <div>
                <div class="investment-title">{{ investment.planName }}</div>
                <div class="investment-subtitle">{{ formatDate(investment.startDate) }}</div>
              </div>
            </div>
            <div class="investment-status-badge">
              <span class="status-dot"></span>
              Active
            </div>
          </div>
  
          <div class="investment-progress-section">
            <div class="progress-info">
              <span>Progress</span>
              <span>{{ investment.daysCompleted }}/{{ investment.totalDays }} days</span>
            </div>
            <div class="progress-bar-container">
              <div class="progress-bar-fill" :style="{ width: investment.progress + '%' }"></div>
            </div>
          </div>
  
          <div class="investment-amounts">
            <div class="amount-box">
              <div class="amount-label">Invested</div>
              <div class="amount-value">{{ formatCurrency(investment.amount) }}</div>
            </div>
            <div class="amount-box">
              <div class="amount-label">Earned</div>
              <div class="amount-value earned">+{{ formatCurrency(investment.earned) }}</div>
            </div>
            <div class="amount-box">
              <div class="amount-label">Total Est.</div>
              <div class="amount-value">{{ formatCurrency(investment.estimatedTotal) }}</div>
            </div>
          </div>
        </div>
      </div>
  
      <div v-else class="empty-box">
        <i class="fas fa-chart-line empty-icon"></i>
        <h4 class="empty-title">No Active Investments</h4>
        <p class="empty-text">Start investing today to earn daily rewards</p>
        <Link :href="route('investments.index')" class="empty-btn">
          <i class="fas fa-plus-circle"></i>
          Start Investing
        </Link>
      </div>
  
      <!-- Recent Activity -->
      <div class="section-header">
        <h3 class="section-title">Recent Activity</h3>
      </div>
  
      <div class="activity-container">
        <div v-for="activity in recentActivity" :key="activity.id" class="activity-row">
          <div class="activity-icon-box" :class="'activity-' + activity.type">
            <i :class="activity.icon"></i>
          </div>
          <div class="activity-content">
            <div class="activity-name">{{ activity.title }}</div>
            <div class="activity-time">{{ formatDateTime(activity.timestamp) }}</div>
          </div>
          <div class="activity-value" :class="activity.amountClass">
            {{ activity.amount }}
          </div>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import { Link } from '@inertiajs/vue3';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    portfolioData: Object,
    activeInvestments: Array,
    recentActivity: Array,
    investmentPlans: Array,
  });
  
  const isVisible = ref(true);
  const selectedPeriod = ref('24H');
  
  const getPlanBadge = (planName) => {
    const badges = {
      'Silver Vault': 'Popular',
      'Gold Vault': 'Best',
      'Platinum Vault': 'Elite'
    };
    return badges[planName] || null;
  };
  
  const toggleVisibility = () => {
    isVisible.value = !isVisible.value;
  };
  
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 2
    }).format(amount);
  };
  
  const formatDate = (date) => {
    const d = new Date(date);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  };
  
  const formatDateTime = (timestamp) => {
    const date = new Date(timestamp);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);
    
    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins}m ago`;
    if (diffHours < 24) return `${diffHours}h ago`;
    if (diffDays < 7) return `${diffDays}d ago`;
    return formatDate(timestamp);
  };
  </script>
  
  <style scoped>
  /* Your existing CSS styles remain exactly the same */
  .balance-card {
    background: linear-gradient(135deg, #1E2329 0%, #1a1f28 100%);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #2B3139;
  }
  
  .balance-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
  }
  
  .balance-label {
    color: #848E9C;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 8px;
  }
  
  .balance-amount {
    font-size: 32px;
    font-weight: 700;
    color: #EAECEF;
    line-height: 1;
  }
  
  .eye-toggle {
    background: rgba(43, 49, 57, 0.6);
    border: none;
    color: #848E9C;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .eye-toggle:hover {
    background: #2B3139;
    color: #F7A600;
  }
  
  .balance-change-row {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
  }
  
  .balance-change-row.negative {
    background: rgba(246, 70, 93, 0.15);
    color: #F6465D;
  }
  
  .balance-change-row i {
    font-size: 12px;
  }
  
  .mini-chart {
    height: 80px;
    margin-bottom: 16px;
  }
  
  .mini-chart svg {
    width: 100%;
    height: 100%;
  }
  
  .balance-periods {
    display: flex;
    gap: 8px;
  }
  
  .period-btn {
    flex: 1;
    background: transparent;
    border: 1px solid #2B3139;
    color: #848E9C;
    padding: 8px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .period-btn:hover {
    border-color: #F7A600;
    color: #F7A600;
  }
  
  .period-btn.active {
    background: #F7A600;
    border-color: #F7A600;
    color: #000;
  }
  
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 20px;
  }
  
  .stat-card {
    background: #1E2329;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  
  .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  
  .stat-content {
    flex: 1;
  }
  
  .stat-label {
    color: #848E9C;
    font-size: 12px;
    margin-bottom: 4px;
  }
  
  .stat-value {
    font-size: 20px;
    font-weight: 700;
    color: #EAECEF;
  }
  
  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
  }
  
  .section-title {
    font-size: 18px;
    font-weight: 700;
    color: #EAECEF;
  }
  
  .view-all {
    color: #F7A600;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
  }
  
  .plans-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 24px;
  }
  
  .plan-card {
    background: #1E2329;
    border: 1px solid #2B3139;
    border-radius: 12px;
    padding: 16px;
    transition: all 0.2s;
    cursor: pointer;
  }
  
  .plan-card:hover {
    border-color: #F7A600;
    transform: translateY(-2px);
  }
  
  .plan-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
  }
  
  .plan-icon-wrapper {
    width: 48px;
    height: 48px;
  }
  
  .plan-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
  }
  
  .plan-badge {
    background: #F7A600;
    color: #000;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
  }
  
  .plan-name {
    font-size: 16px;
    font-weight: 700;
    color: #EAECEF;
    margin: 0 0 4px 0;
  }
  
  .plan-description {
    font-size: 12px;
    color: #848E9C;
    margin: 0 0 16px 0;
    line-height: 1.4;
  }
  
  .plan-stats {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 12px;
  }
  
  .plan-stat {
    flex: 1;
  }
  
  .plan-stat-label {
    font-size: 11px;
    color: #848E9C;
    margin-bottom: 4px;
  }
  
  .plan-stat-value {
    font-size: 18px;
    font-weight: 700;
    color: #F7A600;
  }
  
  .plan-divider {
    width: 1px;
    height: 30px;
    background: #2B3139;
  }
  
  .plan-min {
    font-size: 12px;
    color: #848E9C;
    margin-bottom: 12px;
  }
  
  .plan-min strong {
    color: #EAECEF;
  }
  
  .plan-btn {
    display: block;
    width: 100%;
    background: #F7A600;
    color: #000;
    text-align: center;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
  }
  
  .plan-btn:hover {
    background: #FFBA00;
  }
  
  .investment-item {
    background: #1E2329;
    border: 1px solid #2B3139;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 12px;
  }
  
  .investment-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
  }
  
  .investment-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  
  .investment-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
  }
  
  .investment-title {
    font-size: 15px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 2px;
  }
  
  .investment-subtitle {
    font-size: 12px;
    color: #848E9C;
  }
  
  .investment-status-badge {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  
  .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #0ECB81;
  }
  
  .investment-progress-section {
    margin-bottom: 16px;
  }
  
  .progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #848E9C;
    margin-bottom: 8px;
  }
  
  .progress-bar-container {
    height: 6px;
    background: #0B0E11;
    border-radius: 3px;
    overflow: hidden;
  }
  
  .progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #F7A600 0%, #FFBA00 100%);
    transition: width 0.3s;
  }
  
  .investment-amounts {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
  }
  
  .amount-box {
    background: #0B0E11;
    border-radius: 8px;
    padding: 10px;
    text-align: center;
  }
  
  .amount-label {
    font-size: 11px;
    color: #848E9C;
    margin-bottom: 4px;
  }
  
  .amount-value {
    font-size: 13px;
    font-weight: 700;
    color: #EAECEF;
  }
  
  .amount-value.earned {
    color: #0ECB81;
  }
  
  .empty-box {
    background: #1E2329;
    border: 1px dashed #2B3139;
    border-radius: 12px;
    padding: 40px 20px;
    text-align: center;
    margin-bottom: 24px;
  }
  
  .empty-icon {
    font-size: 48px;
    color: #2B3139;
    margin-bottom: 16px;
  }
  
  .empty-title {
    font-size: 16px;
    font-weight: 700;
    color: #EAECEF;
    margin: 0 0 8px 0;
  }
  
  .empty-text {
    font-size: 13px;
    color: #848E9C;
    margin: 0 0 20px 0;
  }
  
  .empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #F7A600;
    color: #000;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
  }
  
  .empty-btn:hover {
    background: #FFBA00;
  }
  
  .activity-container {
    background: #1E2329;
    border-radius: 12px;
    padding: 12px;
  }
  
  .activity-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-bottom: 1px solid #2B3139;
  }
  
  .activity-row:last-child {
    border-bottom: none;
  }
  
  .activity-icon-box {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }
  
  .activity-reward {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }
  
  .activity-deposit {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }
  
  .activity-investment {
    background: rgba(59, 130, 246, 0.15);
    color: #3B82F6;
  }
  
  .activity-referral {
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
  }
  
  .activity-content {
    flex: 1;
  }
  
  .activity-name {
    font-size: 14px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 2px;
  }
  
  .activity-time {
    font-size: 12px;
    color: #848E9C;
  }
  
  .activity-value {
    font-size: 14px;
    font-weight: 700;
  }
  
  .activity-value.positive {
    color: #0ECB81;
  }
  
  .activity-value.neutral {
    color: #848E9C;
  }
  
  @media (max-width: 480px) {
    .plans-container {
      grid-template-columns: 1fr;
    }
    
    .stats-grid {
      grid-template-columns: 1fr;
    }
  }
  </style>