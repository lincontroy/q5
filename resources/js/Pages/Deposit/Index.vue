<template>
    <AppLayout>
      <!-- Page Header -->
      <div class="page-header">
        <div class="header-content">
          <button class="back-btn" @click="$inertia.visit(route('dashboard'))">
            <i class="fas fa-arrow-left"></i>
          </button>
          <div>
            <div class="page-title">Deposit USDT</div>
            <div class="page-subtitle">TRC20 Network</div>
          </div>
        </div>
      </div>
  
      <div class="container-main">
        <!-- Info Banner -->
        <div class="info-banner">
          <div class="info-content">
            <div class="info-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <div class="info-text">
              <h3>Secure Deposit</h3>
              <p>Send only USDT (TRC20) to this address. Minimum deposit: <strong>$50</strong></p>
              <p class="mt-1">⚡ Average confirmation time: <strong>2-5 minutes</strong></p>
            </div>
          </div>
        </div>
  
        <!-- Wallet Address Card -->
        <div class="wallet-card">
          <div class="card-header">
            <div class="network-badge">
              <i class="fas fa-network-wired"></i>
              TRC20 Network
            </div>
            <div class="verified-badge">
              <i class="fas fa-check-circle"></i>
              Verified
            </div>
          </div>
  
          <div class="wallet-section">
            <label class="input-label">Deposit Address</label>
            <div class="address-container">
              <div class="address-box">
                <span class="address-text">{{ walletAddress }}</span>
                <button @click="copyToClipboard" class="copy-btn">
                  <i class="fas" :class="copied ? 'fa-check' : 'fa-copy'"></i>
                  {{ copied ? 'Copied!' : 'Copy' }}
                </button>
              </div>
            </div>
          </div>
  
          <!-- QR Code Section -->
          <div class="qr-section">
            <div class="qr-container">
              <div class="qr-code">
                <canvas id="qrCanvas" ref="qrCanvas"></canvas>
              </div>
              <div class="qr-label">
                <i class="fas fa-qrcode"></i>
                Scan to deposit
              </div>
            </div>
          </div>
        </div>
  
        <!-- Deposit Form -->
        <div class="deposit-form-card">
          <div class="form-header">
            <h3>Confirm Your Deposit</h3>
            <p>Fill in the details to track your deposit</p>
          </div>
  
          <form @submit.prevent="submitDeposit">
            <div class="form-group">
              <label class="input-label">
                <i class="fas fa-dollar-sign"></i>
                Deposit Amount (USDT)
              </label>
              <div class="input-wrapper">
                <input
                  v-model="depositAmount"
                  type="number"
                  min="50"
                  step="0.01"
                  class="form-input"
                  placeholder="Enter amount"
                  required
                />
                <div class="input-suffix">USDT</div>
              </div>
              <div class="input-help" v-if="depositAmount && depositAmount < 50">
                <i class="fas fa-exclamation-triangle"></i>
                Minimum deposit is $50
              </div>
              <div class="quick-amounts">
                <button type="button" @click="depositAmount = 100" class="quick-btn">$100</button>
                <button type="button" @click="depositAmount = 500" class="quick-btn">$500</button>
                <button type="button" @click="depositAmount = 1000" class="quick-btn">$1000</button>
                <button type="button" @click="depositAmount = 5000" class="quick-btn">$5000</button>
              </div>
            </div>
  
            <div class="form-group">
              <label class="input-label">
                <i class="fas fa-hashtag"></i>
                Transaction Hash <span class="optional-tag">Optional</span>
              </label>
              <input
                v-model="transactionHash"
                type="text"
                class="form-input"
                placeholder="Enter TxHash for faster verification"
              />
              <div class="input-help success">
                <i class="fas fa-info-circle"></i>
                Adding TxHash speeds up verification process
              </div>
            </div>
  
            <button
              type="submit"
              class="submit-btn"
              :disabled="!depositAmount || depositAmount < 50 || isSubmitting"
            >
              <span v-if="!isSubmitting">
                <i class="fas fa-paper-plane"></i>
                Submit Deposit Request
              </span>
              <span v-else>
                <i class="fas fa-spinner fa-spin"></i>
                Processing...
              </span>
            </button>
          </form>
        </div>
  
        <!-- Recent Deposits -->
        <div class="deposits-section">
          <div class="section-header">
            <h3 class="section-title">
              <i class="fas fa-history"></i>
              Recent Deposits
            </h3>
            <a href="#" class="view-all-link">
              View All <i class="fas fa-chevron-right"></i>
            </a>
          </div>
  
          <div v-if="recentDeposits.length > 0" class="deposits-list">
            <div v-for="deposit in recentDeposits" :key="deposit.id" class="deposit-item">
              <div class="deposit-icon-wrapper">
                <div class="deposit-icon">
                  <i class="fas fa-coins"></i>
                </div>
                <div class="status-indicator" :class="getStatusColor(deposit.status)"></div>
              </div>
              
              <div class="deposit-info">
                <div class="deposit-ref">#{{ deposit.reference }}</div>
                <div class="deposit-date">
                  <i class="far fa-clock"></i>
                  {{ formatDate(deposit.created_at) }}
                </div>
              </div>
  
              <div class="deposit-right">
                <div class="deposit-amount">{{ formatCurrency(deposit.amount) }}</div>
                <div class="deposit-status" :class="getStatusClass(deposit.status)">
                  <span class="status-dot"></span>
                  {{ deposit.status }}
                </div>
              </div>
            </div>
          </div>
  
          <div v-else class="empty-state">
            <div class="empty-icon">
              <i class="fas fa-inbox"></i>
            </div>
            <h4>No deposits yet</h4>
            <p>Your deposit history will appear here</p>
          </div>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref, onMounted } from 'vue';
  import { router } from '@inertiajs/vue3';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    walletAddress: {
      type: String,
      default: 'TXYZ1234567890abcdefghijklmnopqrstuvw'
    },
    recentDeposits: {
      type: Array,
      default: () => []
    },
  });
  
  const depositAmount = ref('');
  const transactionHash = ref('');
  const copied = ref(false);
  const isSubmitting = ref(false);
  const qrCanvas = ref(null);
  
  const copyToClipboard = async () => {
    try {
      await navigator.clipboard.writeText(props.walletAddress);
      copied.value = true;
      setTimeout(() => {
        copied.value = false;
      }, 2000);
    } catch (err) {
      console.error('Failed to copy: ', err);
      alert('Failed to copy address');
    }
  };
  
  const submitDeposit = () => {
    isSubmitting.value = true;
    
    router.post(route('deposit.store'), {
      amount: depositAmount.value,
      transaction_hash: transactionHash.value,
      method: 'usdt',
    }, {
      onSuccess: () => {
        depositAmount.value = '';
        transactionHash.value = '';
        isSubmitting.value = false;
      },
      onError: () => {
        isSubmitting.value = false;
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
    const d = new Date(date);
    return d.toLocaleDateString('en-US', { 
      month: 'short', 
      day: 'numeric',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  };
  
  const getStatusClass = (status) => {
    const classes = {
      pending: 'status-pending',
      completed: 'status-completed',
      failed: 'status-failed',
      cancelled: 'status-cancelled',
    };
    return classes[status] || 'status-pending';
  };
  
  const getStatusColor = (status) => {
    const colors = {
      pending: 'status-yellow',
      completed: 'status-green',
      failed: 'status-red',
      cancelled: 'status-gray',
    };
    return colors[status] || 'status-gray';
  };
  
  onMounted(() => {
    // Generate simple QR code placeholder
    if (qrCanvas.value) {
      const ctx = qrCanvas.value.getContext('2d');
      qrCanvas.value.width = 160;
      qrCanvas.value.height = 160;
      
      // Draw simple QR pattern
      ctx.fillStyle = '#000';
      ctx.fillRect(0, 0, 160, 160);
      ctx.fillStyle = '#fff';
      
      // Simple pattern simulation
      for (let i = 0; i < 8; i++) {
        for (let j = 0; j < 8; j++) {
          if ((i + j) % 2 === 0) {
            ctx.fillRect(i * 20, j * 20, 20, 20);
          }
        }
      }
    }
  });
  </script>
  
  <style scoped>
  .page-header {
    padding: 20px 15px;
    background: #0B0E11;
    position: sticky;
    top: 0;
    z-index: 100;
    border-bottom: 1px solid #1E2329;
  }
  
  .header-content {
    display: flex;
    align-items: center;
    gap: 15px;
  }
  
  .back-btn {
    background: #1E2329;
    border: none;
    color: #848E9C;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .back-btn:hover {
    background: #2B3139;
    color: #F7A600;
  }
  
  .page-title {
    font-size: 22px;
    font-weight: 700;
    color: #EAECEF;
    line-height: 1.2;
  }
  
  .page-subtitle {
    font-size: 13px;
    color: #848E9C;
    margin-top: 2px;
  }
  
  .container-main {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px 15px;
  }
  
  /* Info Banner */
  .info-banner {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0.05) 100%);
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
  }
  
  .info-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: #3B82F6;
  }
  
  .info-content {
    display: flex;
    gap: 15px;
  }
  
  .info-icon {
    width: 44px;
    height: 44px;
    background: rgba(59, 130, 246, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  
  .info-icon i {
    color: #3B82F6;
    font-size: 20px;
  }
  
  .info-text h3 {
    color: #EAECEF;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 6px;
  }
  
  .info-text p {
    color: #848E9C;
    font-size: 13px;
    line-height: 1.5;
    margin: 0;
  }
  
  .info-text strong {
    color: #EAECEF;
  }
  
  /* Wallet Card */
  .wallet-card {
    background: #1E2329;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #2B3139;
  }
  
  .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }
  
  .network-badge {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  
  .verified-badge {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  
  .wallet-section {
    margin-bottom: 20px;
  }
  
  .input-label {
    display: block;
    color: #848E9C;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 10px;
  }
  
  .input-label i {
    margin-right: 6px;
  }
  
  .address-container {
    position: relative;
  }
  
  .address-box {
    background: #0B0E11;
    border: 1px solid #2B3139;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  
  .address-text {
    flex: 1;
    color: #EAECEF;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    word-break: break-all;
    line-height: 1.4;
  }
  
  .copy-btn {
    background: #F7A600;
    color: #000;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  
  .copy-btn:hover {
    background: #FFBA00;
    transform: translateY(-1px);
  }
  
  /* QR Section */
  .qr-section {
    padding-top: 20px;
    border-top: 1px solid #2B3139;
  }
  
  .qr-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
  }
  
  .qr-code {
    background: white;
    padding: 16px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
  }
  
  .qr-label {
    color: #848E9C;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  
  /* Deposit Form */
  .deposit-form-card {
    background: #1E2329;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 20px;
    border: 1px solid #2B3139;
  }
  
  .form-header {
    margin-bottom: 24px;
  }
  
  .form-header h3 {
    color: #EAECEF;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 4px;
  }
  
  .form-header p {
    color: #848E9C;
    font-size: 13px;
    margin: 0;
  }
  
  .form-group {
    margin-bottom: 20px;
  }
  
  .input-wrapper {
    position: relative;
  }
  
  .form-input {
    width: 100%;
    background: #0B0E11;
    border: 1px solid #2B3139;
    border-radius: 12px;
    padding: 14px 16px;
    color: #EAECEF;
    font-size: 15px;
    transition: all 0.2s;
  }
  
  .form-input:focus {
    outline: none;
    border-color: #F7A600;
    box-shadow: 0 0 0 3px rgba(247, 166, 0, 0.1);
  }
  
  .input-suffix {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #848E9C;
    font-weight: 600;
    font-size: 13px;
  }
  
  .input-help {
    margin-top: 8px;
    font-size: 12px;
    color: #F6465D;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  
  .input-help.success {
    color: #848E9C;
  }
  
  .optional-tag {
    color: #848E9C;
    font-size: 11px;
    font-weight: 500;
    background: #2B3139;
    padding: 2px 8px;
    border-radius: 4px;
    margin-left: 6px;
  }
  
  .quick-amounts {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-top: 12px;
  }
  
  .quick-btn {
    background: #0B0E11;
    border: 1px solid #2B3139;
    color: #848E9C;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .quick-btn:hover {
    border-color: #F7A600;
    color: #F7A600;
    background: rgba(247, 166, 0, 0.1);
  }
  
  .submit-btn {
    width: 100%;
    background: #F7A600;
    color: #000;
    border: none;
    padding: 16px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  
  .submit-btn:hover:not(:disabled) {
    background: #FFBA00;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(247, 166, 0, 0.3);
  }
  
  .submit-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }
  
  /* Deposits Section */
  .deposits-section {
    margin-top: 32px;
  }
  
  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
  }
  
  .section-title {
    color: #EAECEF;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
  }
  
  .view-all-link {
    color: #F7A600;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
  }
  
  .deposits-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  
  .deposit-item {
    background: #1E2329;
    border: 1px solid #2B3139;
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.2s;
    cursor: pointer;
  }
  
  .deposit-item:hover {
    background: #2B3139;
    border-color: #F7A600;
  }
  
  .deposit-icon-wrapper {
    position: relative;
  }
  
  .deposit-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #26A17B 0%, #2ECC71 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
  }
  
  .status-indicator {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid #1E2329;
  }
  
  .status-yellow { background: #F7A600; }
  .status-green { background: #0ECB81; }
  .status-red { background: #F6465D; }
  .status-gray { background: #848E9C; }
  
  .deposit-info {
    flex: 1;
  }
  
  .deposit-ref {
    color: #EAECEF;
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 4px;
  }
  
  .deposit-date {
    color: #848E9C;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 4px;
  }
  
  .deposit-right {
    text-align: right;
  }
  
  .deposit-amount {
    color: #0ECB81;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
  }
  
  .deposit-status {
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-transform: capitalize;
  }
  
  .status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
  }
  
  .status-pending {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }
  
  .status-pending .status-dot {
    background: #F7A600;
  }
  
  .status-completed {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }
  
  .status-completed .status-dot {
    background: #0ECB81;
  }
  
  .status-failed {
    background: rgba(246, 70, 93, 0.15);
    color: #F6465D;
  }
  
  .status-failed .status-dot {
    background: #F6465D;
  }
  
  .status-cancelled {
    background: rgba(132, 142, 156, 0.15);
    color: #848E9C;
  }
  
  .status-cancelled .status-dot {
    background: #848E9C;
  }
  
  /* Empty State */
  .empty-state {
    background: #1E2329;
    border: 1px dashed #2B3139;
    border-radius: 12px;
    padding: 48px 20px;
    text-align: center;
  }
  
  .empty-icon {
    width: 64px;
    height: 64px;
    background: #2B3139;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
  }
  
  .empty-icon i {
    font-size: 28px;
    color: #848E9C;
  }
  
  .empty-state h4 {
    color: #EAECEF;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 6px;
  }
  
  .empty-state p {
    color: #848E9C;
    font-size: 13px;
    margin: 0;
  }
  </style>