<template>
    <AppLayout>
      <!-- Header -->
      <div class="page-header">
        <div class="header-content">
          <div class="header-badge">
            <i class="fas fa-users-line"></i>
            Affiliate Program
          </div>
          <h1>Refer & Earn</h1>
          <p>Share your link and earn up to $40 per referral</p>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="quick-stats">
        <div class="stat-box">
          <div class="stat-header">
            <span class="stat-title">Total Referrals</span>
            <i class="fas fa-users stat-icon purple"></i>
          </div>
          <div class="stat-number">{{ stats.total_referrals }}</div>
        </div>
        <div class="stat-box highlight">
          <div class="stat-header">
            <span class="stat-title">Total Earnings</span>
            <i class="fas fa-dollar-sign stat-icon green"></i>
          </div>
          <div class="stat-number green">{{ formatCurrency(stats.total_earnings) }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-header">
            <span class="stat-title">Active</span>
            <i class="fas fa-user-check stat-icon blue"></i>
          </div>
          <div class="stat-number">{{ stats.active_referrals }}</div>
        </div>
        <div class="stat-box">
          <div class="stat-header">
            <span class="stat-title">This Month</span>
            <i class="fas fa-calendar-days stat-icon gold"></i>
          </div>
          <div class="stat-number gold">{{ formatCurrency(stats.monthly_earnings) }}</div>
        </div>
      </div>

      <!-- Main Content Grid -->
      <div class="content-layout">
        <!-- Left Column -->
        <div class="main-content">
          <!-- Share Section -->
          <div class="share-card">
            <div class="card-title">
              <i class="fas fa-share-nodes"></i>
              Share Your Link
            </div>
            
            <div class="link-box">
              <div class="link-input">
                <i class="fas fa-link"></i>
                <input type="text" :value="referralLink" readonly />
              </div>
              <button @click="copyReferralLink" class="btn-copy">
                <i class="fas fa-copy"></i>
              </button>
            </div>

            <div class="code-box">
              <div class="code-label">Or share code:</div>
              <div class="code-group">
                <span class="code-text">{{ referralCode }}</span>
                <button @click="copyReferralCode" class="btn-copy-small">
                  <i class="fas fa-copy"></i>
                </button>
              </div>
            </div>

            <div class="social-share">
              <button class="social-btn whatsapp">
                <i class="fab fa-whatsapp"></i>
              </button>
              <button class="social-btn telegram">
                <i class="fab fa-telegram-plane"></i>
              </button>
              <button class="social-btn twitter">
                <i class="fab fa-x-twitter"></i>
              </button>
              <button class="social-btn facebook">
                <i class="fab fa-facebook-f"></i>
              </button>
            </div>
          </div>

          <!-- Commission Tiers -->
          <div class="tiers-card">
            <div class="card-title">
              <i class="fas fa-medal"></i>
              Commission Tiers
            </div>
            
            <div class="tiers-list">
              <div class="tier bronze">
                <div class="tier-info">
                  <div class="tier-badge bronze-badge">
                    <i class="fas fa-medal"></i>
                  </div>
                  <div>
                    <div class="tier-name">Bronze Vault</div>
                    <div class="tier-req">$150+ investment</div>
                  </div>
                </div>
                <div class="tier-earn">$5</div>
              </div>

              <div class="tier silver">
                <div class="tier-info">
                  <div class="tier-badge silver-badge">
                    <i class="fas fa-medal"></i>
                  </div>
                  <div>
                    <div class="tier-name">Silver Vault</div>
                    <div class="tier-req">$500+ investment</div>
                  </div>
                </div>
                <div class="tier-earn">$20</div>
              </div>

              <div class="tier gold">
                <div class="tier-info">
                  <div class="tier-badge gold-badge">
                    <i class="fas fa-medal"></i>
                  </div>
                  <div>
                    <div class="tier-name">Gold Vault</div>
                    <div class="tier-req">$1,000+ investment</div>
                  </div>
                </div>
                <div class="tier-earn">$40</div>
              </div>
            </div>
          </div>

          <!-- How It Works -->
          <div class="how-card">
            <div class="card-title">
              <i class="fas fa-circle-info"></i>
              How It Works
            </div>
            
            <div class="steps">
              <div class="step">
                <div class="step-num">1</div>
                <div class="step-text">
                  <strong>Share</strong>
                  <span>Send your link to friends</span>
                </div>
              </div>
              <div class="step">
                <div class="step-num">2</div>
                <div class="step-text">
                  <strong>Sign Up</strong>
                  <span>They register with your link</span>
                </div>
              </div>
              <div class="step">
                <div class="step-num">3</div>
                <div class="step-text">
                  <strong>Invest</strong>
                  <span>They make their first deposit</span>
                </div>
              </div>
              <div class="step">
                <div class="step-num">4</div>
                <div class="step-text">
                  <strong>Earn</strong>
                  <span>You get instant commission</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column - Referrals List -->
        <div class="side-content">
          <div class="referrals-card">
            <div class="card-header">
              <div class="card-title">
                <i class="fas fa-users"></i>
                Your Referrals
              </div>
              <span class="count-badge">{{ referrals.length }}</span>
            </div>

            <div v-if="referrals.length > 0" class="referrals-scroll">
              <div v-for="referral in referrals" :key="referral.id" class="referral-row">
                <div class="referral-avatar">
                  <i class="fas fa-user"></i>
                </div>
                <div class="referral-details">
                  <div class="referral-name">{{ referral.name }}</div>
                  <div class="referral-date">{{ formatDate(referral.created_at) }}</div>
                </div>
                <div class="referral-right">
                  <div class="referral-amount" v-if="referral.total_invested > 0">
                    {{ formatCurrency(referral.total_invested) }}
                  </div>
                  <div class="referral-amount inactive" v-else>
                    $0.00
                  </div>
                  <div class="status-badge" :class="referral.total_invested > 0 ? 'active' : 'pending'">
                    <span class="dot"></span>
                    {{ referral.total_invested > 0 ? 'Active' : 'Pending' }}
                  </div>
                </div>
              </div>
            </div>

            <div v-else class="empty-referrals">
              <div class="empty-icon">
                <i class="fas fa-user-plus"></i>
              </div>
              <div class="empty-text">No referrals yet</div>
              <div class="empty-sub">Share your link to get started</div>
            </div>
          </div>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    stats: Object,
    referrals: Array,
    referralLink: String,
    referralCode: String,
  });
  
  const copyReferralLink = async () => {
    try {
      await navigator.clipboard.writeText(props.referralLink);
      alert('Link copied!');
    } catch (err) {
      console.error('Failed to copy: ', err);
    }
  };
  
  const copyReferralCode = async () => {
    try {
      await navigator.clipboard.writeText(props.referralCode);
      alert('Code copied!');
    } catch (err) {
      console.error('Failed to copy: ', err);
    }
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
      day: 'numeric'
    });
  };
  </script>
  
  <style scoped>
  /* Page Header */
  .page-header {
    margin-bottom: 24px;
  }

  .header-content {
    text-align: center;
  }

  .header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
  }

  .page-header h1 {
    font-size: 36px;
    font-weight: 800;
    color: #EAECEF;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
  }

  .page-header p {
    font-size: 16px;
    color: #848E9C;
  }

  /* Quick Stats */
  .quick-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }

  .stat-box {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 20px;
    transition: all 0.2s;
  }

  .stat-box:hover {
    border-color: rgba(255, 255, 255, 0.12);
    transform: translateY(-2px);
  }

  .stat-box.highlight {
    background: linear-gradient(135deg, rgba(14, 203, 129, 0.08) 0%, rgba(14, 203, 129, 0.02) 100%);
    border-color: rgba(14, 203, 129, 0.2);
  }

  .stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
  }

  .stat-title {
    font-size: 13px;
    color: #848E9C;
    font-weight: 500;
  }

  .stat-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
  }

  .stat-icon.purple {
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
  }

  .stat-icon.green {
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
  }

  .stat-icon.blue {
    background: rgba(59, 130, 246, 0.15);
    color: #3B82F6;
  }

  .stat-icon.gold {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }

  .stat-number {
    font-size: 28px;
    font-weight: 800;
    color: #EAECEF;
    letter-spacing: -0.5px;
  }

  .stat-number.green {
    color: #0ECB81;
  }

  .stat-number.gold {
    color: #F7A600;
  }

  /* Content Layout */
  .content-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 24px;
  }

  @media (max-width: 1200px) {
    .content-layout {
      grid-template-columns: 1fr;
    }
  }

  .main-content {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .side-content {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  /* Card Styles */
  .share-card,
  .tiers-card,
  .how-card,
  .referrals-card {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 24px;
  }

  .card-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 18px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 20px;
  }

  .card-title i {
    color: #A855F7;
    font-size: 16px;
  }

  /* Share Card */
  .link-box {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
  }

  .link-input {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #0B0E11;
    border: 1px solid #2B3139;
    border-radius: 10px;
    padding: 0 16px;
  }

  .link-input i {
    color: #848E9C;
    font-size: 14px;
  }

  .link-input input {
    flex: 1;
    background: transparent;
    border: none;
    color: #EAECEF;
    font-size: 14px;
    padding: 14px 0;
    outline: none;
  }

  .btn-copy {
    width: 48px;
    height: 48px;
    background: #A855F7;
    border: none;
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }

  .btn-copy:hover {
    background: #9333EA;
    transform: scale(1.05);
  }

  .code-box {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 20px;
  }

  .code-label {
    font-size: 12px;
    color: #848E9C;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
  }

  .code-group {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .code-text {
    font-size: 20px;
    font-weight: 700;
    color: #A855F7;
    font-family: 'Courier New', monospace;
    letter-spacing: 2px;
  }

  .btn-copy-small {
    background: #2B3139;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    color: #EAECEF;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 12px;
  }

  .btn-copy-small:hover {
    background: #374151;
  }

  .social-share {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }

  .social-btn {
    height: 44px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .social-btn.whatsapp {
    background: rgba(37, 211, 102, 0.1);
    color: #25D366;
  }

  .social-btn.whatsapp:hover {
    background: rgba(37, 211, 102, 0.2);
  }

  .social-btn.telegram {
    background: rgba(36, 161, 222, 0.1);
    color: #24A1DE;
  }

  .social-btn.telegram:hover {
    background: rgba(36, 161, 222, 0.2);
  }

  .social-btn.twitter {
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
  }

  .social-btn.twitter:hover {
    background: rgba(255, 255, 255, 0.15);
  }

  .social-btn.facebook {
    background: rgba(24, 119, 242, 0.1);
    color: #1877F2;
  }

  .social-btn.facebook:hover {
    background: rgba(24, 119, 242, 0.2);
  }

  /* Tiers */
  .tiers-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .tier {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 12px;
    padding: 16px;
    transition: all 0.2s;
  }

  .tier:hover {
    border-color: rgba(255, 255, 255, 0.1);
    transform: translateX(4px);
  }

  .tier-info {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .tier-badge {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
  }

  .bronze-badge {
    background: rgba(251, 146, 60, 0.15);
    color: #FB923C;
  }

  .silver-badge {
    background: rgba(203, 213, 225, 0.15);
    color: #CBD5E1;
  }

  .gold-badge {
    background: rgba(247, 166, 0, 0.15);
    color: #F7A600;
  }

  .tier-name {
    font-size: 15px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 2px;
  }

  .tier-req {
    font-size: 12px;
    color: #848E9C;
  }

  .tier-earn {
    font-size: 24px;
    font-weight: 800;
    color: #0ECB81;
  }

  /* How It Works */
  .steps {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }

  @media (max-width: 768px) {
    .steps {
      grid-template-columns: 1fr;
    }
  }

  .step {
    display: flex;
    gap: 12px;
    align-items: flex-start;
  }

  .step-num {
    width: 36px;
    height: 36px;
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
    flex-shrink: 0;
  }

  .step-text {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .step-text strong {
    font-size: 14px;
    font-weight: 700;
    color: #EAECEF;
  }

  .step-text span {
    font-size: 13px;
    color: #848E9C;
  }

  /* Referrals Card */
  .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .count-badge {
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
  }

  .referrals-scroll {
    max-height: 600px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .referral-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 10px;
    transition: all 0.2s;
  }

  .referral-row:hover {
    background: rgba(255, 255, 255, 0.04);
  }

  .referral-avatar {
    width: 40px;
    height: 40px;
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }

  .referral-details {
    flex: 1;
    min-width: 0;
  }

  .referral-name {
    font-size: 14px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 2px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .referral-date {
    font-size: 11px;
    color: #848E9C;
  }

  .referral-right {
    text-align: right;
  }

  .referral-amount {
    font-size: 14px;
    font-weight: 700;
    color: #0ECB81;
    margin-bottom: 4px;
  }

  .referral-amount.inactive {
    color: #848E9C;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 600;
  }

  .status-badge.active {
    background: rgba(14, 203, 129, 0.1);
    color: #0ECB81;
  }

  .status-badge.pending {
    background: rgba(247, 166, 0, 0.1);
    color: #F7A600;
  }

  .dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: currentColor;
  }

  /* Empty State */
  .empty-referrals {
    text-align: center;
    padding: 40px 20px;
  }

  .empty-icon {
    width: 80px;
    height: 80px;
    background: rgba(168, 85, 247, 0.1);
    color: #A855F7;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin: 0 auto 16px;
  }

  .empty-text {
    font-size: 16px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 4px;
  }

  .empty-sub {
    font-size: 13px;
    color: #848E9C;
  }
  </style>