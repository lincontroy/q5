<template>
    <AppLayout>
      <!-- Hero Section -->
      <div class="hero-section">
        <div class="hero-content">
          <div class="hero-badge">
            <i class="fas fa-gift"></i>
            Daily Rewards
          </div>
          <h1 class="hero-title">{{ currentSession }}</h1>
          <div class="hero-timer">
            <span class="timer-label">Next session in</span>
            <span class="timer-value">{{ nextSessionCountdown }}</span>
          </div>
        </div>
      </div>

      <!-- Stats Overview -->
      <div class="stats-overview">
        <div class="stat-item">
          <div class="stat-icon-wrapper gold">
            <i class="fas fa-gift"></i>
          </div>
          <div class="stat-data">
            <span class="stat-label">Today</span>
            <span class="stat-value">{{ formatCurrency(todayRewards) }}</span>
          </div>
        </div>
        <div class="stat-item">
          <div class="stat-icon-wrapper green">
            <i class="fas fa-chart-line"></i>
          </div>
          <div class="stat-data">
            <span class="stat-label">Total Earned</span>
            <span class="stat-value">{{ formatCurrency(totalRewards) }}</span>
          </div>
        </div>
        <div class="stat-item">
          <div class="stat-icon-wrapper blue">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="stat-data">
            <span class="stat-label">This Month</span>
            <span class="stat-value">{{ monthlyClaims }} claims</span>
          </div>
        </div>
        <div class="stat-item">
          <div class="stat-icon-wrapper purple">
            <i class="fas fa-coins"></i>
          </div>
          <div class="stat-data">
            <span class="stat-label">Active Investment</span>
            <span class="stat-value">{{ activeInvestment ? formatCurrency(activeInvestment.amount) : '--' }}</span>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="content-grid">
        <!-- Reward Code Section -->
        <div class="main-column">
          <div v-if="currentCode" class="reward-card">
            <!-- Success Message -->
            <div v-if="$page.props.flash.success" class="alert-success">
              <i class="fas fa-check-circle"></i>
              <span>{{ $page.props.flash.success }}</span>
            </div>

            <!-- Code Display -->
            <div class="code-section">
              <div class="code-header">
                <i class="fas fa-sparkles"></i>
                <span>Today's Reward Code</span>
              </div>
              
              <div class="code-box">
                <div class="code-text">{{ currentCode.code }}</div>
                <div class="code-validity">
                  Valid: {{ formatTime(currentCode.valid_from) }} - {{ formatTime(currentCode.valid_until) }}
                </div>
                <div class="code-expiry">
                  <i class="fas fa-hourglass-half"></i>
                  {{ timeUntilExpiry }}
                </div>
              </div>

              <!-- Reward Preview -->
              <div v-if="activeInvestment" class="reward-preview">
                <div class="preview-row">
                  <span>Investment Amount</span>
                  <span class="preview-value">{{ formatCurrency(activeInvestment.amount) }}</span>
                </div>
                <div class="preview-divider"></div>
                <div class="preview-row highlight">
                  <span>You'll Receive (1%)</span>
                  <span class="preview-reward">{{ formatCurrency(potentialReward) }}</span>
                </div>
              </div>

              <!-- Claim Form -->
              <form @submit.prevent="claimReward" class="claim-section">
                <div class="input-group">
                  <input
                    v-model="enteredCode"
                    type="text"
                    class="code-input"
                    :class="{ 'has-error': errors.code }"
                    placeholder="Enter code here"
                    required
                  />
                  <div v-if="errors.code" class="input-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ errors.code }}
                  </div>
                </div>

                <button
                  type="submit"
                  :disabled="!canClaim || claiming"
                  class="claim-btn"
                  :class="{ 'disabled': !canClaim || claiming }"
                >
                  <span v-if="claiming">
                    <i class="fas fa-spinner fa-spin"></i>
                    Processing...
                  </span>
                  <span v-else>
                    <i class="fas fa-gift"></i>
                    {{ claimButtonText }}
                  </span>
                </button>
              </form>
            </div>
          </div>

          <!-- No Code Available -->
          <div v-else class="no-code-card">
            <div class="no-code-content">
              <div class="no-code-icon">
                <i class="fas fa-clock"></i>
              </div>
              <h3>No Active Session</h3>
              <p>Reward codes are available daily at <strong>13:00</strong> and <strong>16:00</strong> server time.</p>
              <div class="next-session-info">
                Next session starts in: <strong>{{ nextSessionCountdown }}</strong>
              </div>
            </div>
          </div>

          <!-- How It Works -->
          <div class="info-card">
            <h3 class="info-title">How It Works</h3>
            <div class="steps-grid">
              <div class="step-card">
                <div class="step-number">1</div>
                <h4>Wait for Session</h4>
                <p>Codes available twice daily at designated times</p>
              </div>
              <div class="step-card">
                <div class="step-number">2</div>
                <h4>Enter Code</h4>
                <p>Submit the code within the valid time window</p>
              </div>
              <div class="step-card">
                <div class="step-number">3</div>
                <h4>Get Rewarded</h4>
                <p>Receive 1% of your active investment instantly</p>
              </div>
            </div>
          </div>
        </div>

        <!-- History Sidebar -->
        <div class="sidebar-column">
          <div class="history-card">
            <div class="history-header">
              <h3>Recent Claims</h3>
              <span class="history-count">{{ userClaims.length }}</span>
            </div>

            <div v-if="userClaims.length > 0" class="history-list">
              <div v-for="claim in userClaims.slice(0, 10)" :key="claim.id" class="history-item">
                <div class="history-icon">
                  <i class="fas fa-check"></i>
                </div>
                <div class="history-details">
                  <div class="history-amount">{{ formatCurrency(claim.amount) }}</div>
                  <div class="history-meta">
                    <span class="history-code">{{ claim.reward_code.code }}</span>
                    <span class="history-date">{{ formatDate(claim.created_at) }}</span>
                  </div>
                </div>
              </div>
            </div>

            <div v-else class="history-empty">
              <i class="fas fa-inbox"></i>
              <p>No claims yet</p>
              <span>Claim your first reward to see it here</span>
            </div>
          </div>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref, computed, onMounted, onUnmounted } from 'vue';
  import { router, usePage } from '@inertiajs/vue3';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    currentCode: Object,
    userClaims: Array,
    activeInvestment: Object,
    canClaim: Boolean,
    nextSession: Object,
  });
  
  const enteredCode = ref('');
  const claiming = ref(false);
  const errors = ref({});
  const timeUntilExpiry = ref('');
  
  let countdownInterval = null;
  
  const currentSession = computed(() => {
    if (!props.currentCode) return 'Waiting for Next Session';
    const hour = new Date(props.currentCode.valid_from).getHours();
    return hour === 13 ? 'Afternoon Session Active' : 'Evening Session Active';
  });
  
  const nextSessionCountdown = computed(() => {
    if (!props.nextSession) return '--:--:--';
    
    const now = new Date();
    const next = new Date(props.nextSession.datetime);
    const diff = Math.floor((next - now) / 1000);
    
    if (diff <= 0) return 'Starting Now';
    
    const hours = Math.floor(diff / 3600);
    const minutes = Math.floor((diff % 3600) / 60);
    const seconds = diff % 60;
    
    return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
  });
  
  const potentialReward = computed(() => {
    return props.activeInvestment ? props.activeInvestment.amount * 0.01 : 0;
  });
  
  const claimButtonText = computed(() => {
    if (!props.canClaim) return 'Already Claimed';
    if (!props.activeInvestment) return 'No Investment';
    return 'Claim Reward';
  });
  
  const todayRewards = computed(() => {
    return props.userClaims
      .filter(claim => new Date(claim.created_at).toDateString() === new Date().toDateString())
      .reduce((sum, claim) => sum + parseFloat(claim.amount), 0);
  });
  
  const totalRewards = computed(() => {
    return props.userClaims.reduce((sum, claim) => sum + parseFloat(claim.amount), 0);
  });
  
  const monthlyClaims = computed(() => {
    const now = new Date();
    return props.userClaims.filter(claim => {
      const claimDate = new Date(claim.created_at);
      return claimDate.getMonth() === now.getMonth() && claimDate.getFullYear() === now.getFullYear();
    }).length;
  });
  
  const claimReward = () => {
    claiming.value = true;
    errors.value = {};
  
    router.post(route('rewards.claim'), {
      code: enteredCode.value,
    }, {
      onSuccess: () => {
        enteredCode.value = '';
        claiming.value = false;
      },
      onError: (err) => {
        errors.value = err;
        claiming.value = false;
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
    return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
  };
  
  const formatTime = (date) => {
    return new Date(date).toLocaleTimeString('en-US', {
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    });
  };
  
  const updateCountdown = () => {
    if (!props.currentCode) return;
    
    const now = new Date();
    const expiry = new Date(props.currentCode.valid_until);
    const diff = Math.floor((expiry - now) / 1000);
    
    if (diff <= 0) {
      timeUntilExpiry.value = 'Expired';
      return;
    }
    
    const hours = Math.floor(diff / 3600);
    const minutes = Math.floor((diff % 3600) / 60);
    const seconds = diff % 60;
    
    timeUntilExpiry.value = `${hours}h ${minutes}m ${seconds}s`;
  };
  
  onMounted(() => {
    updateCountdown();
    countdownInterval = setInterval(updateCountdown, 1000);
  });
  
  onUnmounted(() => {
    if (countdownInterval) {
      clearInterval(countdownInterval);
    }
  });
  </script>
  
  <style scoped>
  /* Hero Section */
  .hero-section {
    background: linear-gradient(135deg, #1a1f28 0%, #0f1419 100%);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 40px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
  }

  .hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(247, 166, 0, 0.15) 0%, transparent 70%);
    pointer-events: none;
  }

  .hero-content {
    position: relative;
    z-index: 1;
  }

  .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
    padding: 8px 16px;
    border-radius: 100px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 16px;
  }

  .hero-title {
    font-size: 32px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 16px;
  }

  .hero-timer {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .timer-label {
    color: #848E9C;
    font-size: 14px;
  }

  .timer-value {
    font-size: 24px;
    font-weight: 700;
    color: #F7A600;
    font-family: 'Courier New', monospace;
  }

  /* Stats Overview */
  .stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin-bottom: 32px;
  }

  .stat-item {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s, border-color 0.2s;
  }

  .stat-item:hover {
    transform: translateY(-2px);
    border-color: rgba(255, 255, 255, 0.1);
  }

  .stat-icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }

  .stat-icon-wrapper.gold {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }

  .stat-icon-wrapper.green {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }

  .stat-icon-wrapper.blue {
    background: rgba(59, 130, 246, 0.15);
    color: #3B82F6;
  }

  .stat-icon-wrapper.purple {
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
  }

  .stat-data {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .stat-label {
    color: #848E9C;
    font-size: 13px;
  }

  .stat-value {
    color: #EAECEF;
    font-size: 18px;
    font-weight: 700;
  }

  /* Content Grid */
  .content-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 24px;
  }

  @media (max-width: 1200px) {
    .content-grid {
      grid-template-columns: 1fr;
    }
  }

  .main-column {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .sidebar-column {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  /* Reward Card */
  .reward-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 32px;
  }

  .alert-success {
    background: rgba(14, 203, 129, 0.15);
    border: 1px solid rgba(14, 203, 129, 0.3);
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: #0ECB81;
    font-weight: 600;
    margin-bottom: 24px;
  }

  .code-section {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .code-header {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #EAECEF;
    font-size: 18px;
    font-weight: 600;
  }

  .code-header i {
    color: #F7A600;
  }

  .code-box {
    background: linear-gradient(135deg, rgba(247, 166, 0, 0.1) 0%, rgba(247, 166, 0, 0.05) 100%);
    border: 2px solid rgba(247, 166, 0, 0.3);
    border-radius: 16px;
    padding: 32px;
    text-align: center;
  }

  .code-text {
    font-size: 48px;
    font-weight: 700;
    color: #F7A600;
    font-family: 'Courier New', monospace;
    letter-spacing: 4px;
    margin-bottom: 12px;
  }

  .code-validity {
    color: #848E9C;
    font-size: 14px;
    margin-bottom: 8px;
  }

  .code-expiry {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(0, 0, 0, 0.3);
    padding: 6px 12px;
    border-radius: 100px;
    color: #F7A600;
    font-size: 13px;
    font-weight: 600;
  }

  .reward-preview {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 12px;
    padding: 20px;
  }

  .preview-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #EAECEF;
    font-size: 14px;
  }

  .preview-row.highlight {
    font-size: 16px;
    font-weight: 700;
  }

  .preview-value {
    color: #848E9C;
  }

  .preview-reward {
    color: #0ECB81;
  }

  .preview-divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.1);
    margin: 12px 0;
  }

  .claim-section {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .code-input {
    width: 100%;
    background: #0B0E11;
    border: 2px solid #2B3139;
    border-radius: 12px;
    padding: 16px 20px;
    color: #EAECEF;
    font-size: 18px;
    font-family: 'Courier New', monospace;
    text-align: center;
    letter-spacing: 2px;
    text-transform: uppercase;
    transition: border-color 0.2s;
  }

  .code-input:focus {
    border-color: #F7A600;
    outline: none;
  }

  .code-input.has-error {
    border-color: #F6465D;
  }

  .input-error {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #F6465D;
    font-size: 13px;
  }

  .claim-btn {
    width: 100%;
    background: linear-gradient(135deg, #F7A600 0%, #FFBA00 100%);
    color: #000;
    border: none;
    border-radius: 12px;
    padding: 18px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .claim-btn:hover:not(.disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(247, 166, 0, 0.4);
  }

  .claim-btn.disabled {
    background: #2B3139;
    color: #848E9C;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
  }

  /* No Code Card */
  .no-code-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 60px 32px;
  }

  .no-code-content {
    text-align: center;
  }

  .no-code-icon {
    font-size: 64px;
    color: #2B3139;
    margin-bottom: 24px;
  }

  .no-code-content h3 {
    font-size: 24px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 12px;
  }

  .no-code-content p {
    color: #848E9C;
    font-size: 15px;
    line-height: 1.6;
    margin-bottom: 16px;
  }

  .next-session-info {
    background: rgba(247, 166, 0, 0.1);
    border: 1px solid rgba(247, 166, 0, 0.3);
    border-radius: 12px;
    padding: 12px 20px;
    color: #EAECEF;
    font-size: 14px;
    display: inline-block;
  }

  .next-session-info strong {
    color: #F7A600;
    font-family: 'Courier New', monospace;
  }

  /* Info Card */
  .info-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 32px;
  }

  .info-title {
    font-size: 20px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 24px;
  }

  .steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }

  .step-card {
    text-align: center;
  }

  .step-number {
    width: 48px;
    height: 48px;
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: 700;
    margin: 0 auto 16px;
  }

  .step-card h4 {
    font-size: 16px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 8px;
  }

  .step-card p {
    font-size: 13px;
    color: #848E9C;
    line-height: 1.5;
  }

  /* History Card */
  .history-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 24px;
    max-height: 600px;
    display: flex;
    flex-direction: column;
  }

  .history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .history-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #EAECEF;
  }

  .history-count {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
    padding: 4px 12px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 600;
  }

  .history-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    overflow-y: auto;
  }

  .history-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 12px;
    transition: background 0.2s;
  }

  .history-item:hover {
    background: rgba(255, 255, 255, 0.06);
  }

  .history-icon {
    width: 36px;
    height: 36px;
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .history-details {
    flex: 1;
    min-width: 0;
  }

  .history-amount {
    font-size: 16px;
    font-weight: 700;
    color: #0ECB81;
    margin-bottom: 4px;
  }

  .history-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
  }

  .history-code {
    color: #848E9C;
    font-family: 'Courier New', monospace;
  }

  .history-date {
    color: #848E9C;
  }

  .history-empty {
    text-align: center;
    padding: 40px 20px;
    color: #848E9C;
  }

  .history-empty i {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
  }

  .history-empty p {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 4px;
  }

  .history-empty span {
    font-size: 13px;
  }
  </style>