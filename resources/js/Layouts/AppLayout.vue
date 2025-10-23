<template>
    <div class="app-container">
      <!-- Notification Slider -->
      <div class="notification-slider">
        <div class="slider-content">
          <div class="notification-item">
            <i class="fas fa-fire"></i>
            Hot: Q5Vault Investment Platform Launch! Get 1% daily rewards at 13:00 & 16:00
          </div>
          <div class="notification-item">
            <i class="fas fa-gift"></i>
            New user bonus: Join Bronze Vault with $150 minimum
          </div>
          <div class="notification-item">
            <i class="fas fa-trophy"></i>
            Refer friends and earn up to $40 per referral
          </div>
          <div class="notification-item">
            <i class="fas fa-fire"></i>
            Hot: Q5Vault Investment Platform Launch! Get 1% daily rewards at 13:00 & 16:00
          </div>
          <div class="notification-item">
            <i class="fas fa-gift"></i>
            New user bonus: Join Bronze Vault with $150 minimum
          </div>
        </div>
      </div>
  
      <!-- Header -->
      <div class="header">
        <div class="header-top">
          <div class="logo">Q5VAULT</div>
          <div class="header-icons">
            <button class="header-icon" @click="toggleNotifications">
              <i class="fas fa-bell"></i>
            </button>
            <Link :href="route('profile.edit')" class="header-icon">
              <i class="fas fa-user-circle"></i>
            </Link>
          </div>
        </div>
  
        <!-- Quick Actions -->
        <div class="quick-actions">
          <Link :href="route('deposit')" class="action-card">
            <i class="fas fa-exchange-alt"></i>
            <span>Deposit</span>
          </Link>
          <Link :href="route('withdraw')" class="action-card">
            <i class="fas fa-money-bill-wave"></i>
            <span>Withdraw</span>
          </Link>
          <Link :href="route('investments.index')" class="action-card">
            <i class="fas fa-random"></i>
            <span>Invest</span>
          </Link>
          <Link :href="route('rewards.index')" class="action-card">
            <i class="fas fa-headset"></i>
            <span>Rewards</span>
          </Link>
        </div>
      </div>
  
      <!-- Main Content -->
      <div class="main-content">
        <slot />
      </div>
  
      <!-- Bottom Navigation -->
      <div class="bottom-nav">
        <Link :href="route('dashboard')" class="nav-item" :class="{ 'active': $page.url === '/dashboard' }">
          <i class="fas fa-home"></i>
          Home
        </Link>
        <Link :href="route('market')" class="nav-item" :class="{ 'active': $page.url === '/market' }">
          <i class="fas fa-chart-line"></i>
          Markets
        </Link>
        <Link :href="route('investments.index')" class="nav-item" :class="{ 'active': $page.url.startsWith('/investments') }">
          <i class="fas fa-fire"></i>
          Invest
        </Link>
        <Link :href="route('affiliate')" class="nav-item" :class="{ 'active': $page.url === '/affiliate' }">
          <i class="fas fa-infinity"></i>
          Affiliate
        </Link>
        <Link :href="route('rewards.index')" class="nav-item" :class="{ 'active': $page.url.startsWith('/rewards') }">
          <i class="fas fa-wallet"></i>
          Rewards
        </Link>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import { Link } from '@inertiajs/vue3';
  
  const showNotifications = ref(false);
  
  const toggleNotifications = () => {
    showNotifications.value = !showNotifications.value;
  };
  </script>
  
  <style scoped>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  
  .app-container {
    background: #0B0E11;
    color: #EAECEF;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    padding-bottom: 70px;
    min-height: 100vh;
  }
  
  /* Notification Slider */
  .notification-slider {
    background: linear-gradient(90deg, #F7A600 0%, #FFBA00 100%);
    padding: 10px 0;
    overflow: hidden;
    position: relative;
  }
  
  .slider-content {
    display: flex;
    animation: slide 25s linear infinite;
    white-space: nowrap;
  }
  
  .notification-item {
    padding: 0 60px;
    color: #000;
    font-weight: 600;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
  }
  
  .notification-item i {
    margin-right: 10px;
    font-size: 14px;
  }
  
  @keyframes slide {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }
  
  /* Header */
  .header {
    padding: 20px 15px 15px;
    background: #0B0E11;
  }
  
  .header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }
  
  .logo {
    font-size: 24px;
    font-weight: 700;
    color: #F7A600;
  }
  
  .header-icons {
    display: flex;
    gap: 15px;
  }
  
  .header-icon {
    background: #1E2329;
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
  
  .header-icon:hover {
    background: #2B3139;
    color: #F7A600;
  }
  
  /* Quick Actions */
  .quick-actions {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 20px;
  }
  
  .action-card {
    background: #1E2329;
    border-radius: 12px;
    padding: 18px 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    color: #EAECEF;
    border: 1px solid transparent;
  }
  
  .action-card:hover {
    background: #2B3139;
    border-color: #F7A600;
    transform: translateY(-3px);
    color: #EAECEF;
  }
  
  .action-card i {
    font-size: 26px;
    color: #F7A600;
    margin-bottom: 8px;
    display: block;
  }
  
  .action-card span {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #848E9C;
  }
  
  /* Main Content */
  .main-content {
    padding: 0 15px;
  }
  
  /* Portfolio Card */
  .portfolio-card {
    background: #1E2329;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 15px;
  }
  
  .portfolio-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }
  
  .portfolio-label {
    color: #848E9C;
    font-size: 13px;
    font-weight: 500;
  }
  
  .visibility-btn {
    background: transparent;
    border: none;
    color: #848E9C;
    cursor: pointer;
    padding: 5px;
    font-size: 16px;
  }
  
  .portfolio-amount {
    font-size: 36px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 8px;
  }
  
  .portfolio-change {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #0ECB81;
    font-size: 14px;
    font-weight: 600;
  }
  
  .portfolio-change.negative {
    color: #F6465D;
  }
  
  .portfolio-change i {
    font-size: 12px;
  }
  
  /* Chart Area */
  .chart-section {
    margin: 20px 0;
    position: relative;
    height: 180px;
  }
  
  .chart-tabs {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
  }
  
  .chart-tab {
    background: transparent;
    border: none;
    color: #848E9C;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .chart-tab.active {
    background: #2B3139;
    color: #F7A600;
  }
  
  .chart-canvas {
    width: 100%;
    height: 140px;
    background: linear-gradient(180deg, rgba(247, 166, 0, 0.1) 0%, transparent 100%);
    border-radius: 8px;
    position: relative;
    overflow: hidden;
  }
  
  .chart-line {
    position: absolute;
    width: 100%;
    height: 100%;
    background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 140" preserveAspectRatio="none"><path d="M0,100 L50,85 L100,90 L150,70 L200,75 L250,55 L300,60 L350,40 L400,35" fill="none" stroke="%23F7A600" stroke-width="2.5"/></svg>');
    background-size: 100% 100%;
    background-repeat: no-repeat;
  }
  
  /* Stats Grid */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 15px;
  }
  
  .stat-card {
    background: #1E2329;
    border-radius: 12px;
    padding: 16px;
  }
  
  .stat-label {
    color: #848E9C;
    font-size: 12px;
    margin-bottom: 6px;
  }
  
  .stat-value {
    font-size: 20px;
    font-weight: 700;
    color: #EAECEF;
    margin-bottom: 4px;
  }
  
  .stat-change {
    font-size: 12px;
    color: #0ECB81;
    font-weight: 600;
  }
  
  /* Assets Section */
  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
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
  
  .asset-card {
    background: #1E2329;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .asset-card:hover {
    background: #2B3139;
  }
  
  .asset-info {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  
  .asset-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
  }
  
  .asset-icon.btc {
    background: linear-gradient(135deg, #F7931A 0%, #FFBA00 100%);
    color: #fff;
  }
  
  .asset-icon.eth {
    background: linear-gradient(135deg, #627EEA 0%, #8A9FF5 100%);
    color: #fff;
  }
  
  .asset-icon.usdt {
    background: linear-gradient(135deg, #26A17B 0%, #2ECC71 100%);
    color: #fff;
  }
  
  .asset-icon.bnb {
    background: linear-gradient(135deg, #F3BA2F 0%, #F8D12F 100%);
    color: #000;
  }
  
  .asset-details {
    flex: 1;
  }
  
  .asset-name {
    font-size: 15px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 2px;
  }
  
  .asset-symbol {
    font-size: 12px;
    color: #848E9C;
  }
  
  .asset-values {
    text-align: right;
  }
  
  .asset-amount {
    font-size: 15px;
    font-weight: 600;
    color: #EAECEF;
    margin-bottom: 2px;
  }
  
  .asset-price {
    font-size: 12px;
    font-weight: 600;
  }
  
  .asset-price.up {
    color: #0ECB81;
  }
  
  .asset-price.down {
    color: #F6465D;
  }
  
  /* Bottom Navigation */
  .bottom-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: #1E2329;
    border-top: 1px solid #2B3139;
    display: flex;
    justify-content: space-around;
    padding: 10px 0 8px;
    z-index: 1000;
  }
  
  .nav-item {
    text-align: center;
    color: #848E9C;
    text-decoration: none;
    font-size: 11px;
    font-weight: 500;
    transition: all 0.2s;
    flex: 1;
    padding: 5px;
  }
  
  .nav-item.active {
    color: #F7A600;
  }
  
  .nav-item i {
    display: block;
    font-size: 22px;
    margin-bottom: 3px;
  }
  
  .nav-item:hover {
    color: #F7A600;
  }
  </style>