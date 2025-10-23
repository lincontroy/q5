<template>
    <AppLayout>
      <div class="section-header">
        <div class="section-title">Market Overview</div>
      </div>
  
      <!-- Market Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="stat-card text-center">
          <div class="stat-label">Total Market Cap</div>
          <div class="stat-value">$2.1T</div>
          <div class="stat-change">+3.2%</div>
        </div>
        <div class="stat-card text-center">
          <div class="stat-label">24h Volume</div>
          <div class="stat-value">$89.5B</div>
          <div class="stat-change">+12.5%</div>
        </div>
        <div class="stat-card text-center">
          <div class="stat-label">BTC Dominance</div>
          <div class="stat-value">48.3%</div>
          <div class="stat-change">+1.2%</div>
        </div>
        <div class="stat-card text-center">
          <div class="stat-label">Fear & Greed</div>
          <div class="stat-value" style="color: #F7A600;">72</div>
          <div class="stat-change" style="color: #F7A600;">Greed</div>
        </div>
      </div>
  
      <!-- Crypto Assets -->
      <div class="portfolio-card">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-lg font-semibold text-white">Top Cryptocurrencies</h3>
          <div class="flex space-x-2">
            <button 
              v-for="tab in marketTabs" 
              :key="tab"
              class="chart-tab"
              :class="{ 'active': activeTab === tab }"
              @click="activeTab = tab"
            >
              {{ tab }}
            </button>
          </div>
        </div>
  
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-gray-700">
                <th class="text-left py-3 text-gray-400 font-semibold">Asset</th>
                <th class="text-right py-3 text-gray-400 font-semibold">Price</th>
                <th class="text-right py-3 text-gray-400 font-semibold">24h Change</th>
                <th class="text-right py-3 text-gray-400 font-semibold">Market Cap</th>
                <th class="text-right py-3 text-gray-400 font-semibold">Trade</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="asset in filteredAssets" :key="asset.symbol" class="border-b border-gray-800 hover:bg-gray-800/50">
                <td class="py-4">
                  <div class="flex items-center">
                    <div class="asset-icon mr-3" :class="asset.symbol.toLowerCase()">
                      {{ asset.icon }}
                    </div>
                    <div>
                      <div class="text-white font-semibold">{{ asset.name }}</div>
                      <div class="text-gray-400 text-sm">{{ asset.symbol }}</div>
                    </div>
                  </div>
                </td>
                <td class="text-right py-4">
                  <div class="text-white font-semibold">{{ formatCurrency(asset.price) }}</div>
                </td>
                <td class="text-right py-4">
                  <div :class="asset.change >= 0 ? 'text-green-500' : 'text-red-500'" class="font-semibold">
                    {{ asset.change >= 0 ? '+' : '' }}{{ asset.change.toFixed(2) }}%
                  </div>
                </td>
                <td class="text-right py-4">
                  <div class="text-white font-semibold">{{ formatMarketCap(asset.marketCap) }}</div>
                </td>
                <td class="text-right py-4">
                  <button class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-lg font-semibold text-sm transition">
                    Trade
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
  
      <!-- Market News -->
      <div class="section-header mt-8">
        <div class="section-title">Market News</div>
      </div>
  
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div v-for="news in marketNews" :key="news.id" class="asset-card">
          <div class="flex items-start space-x-4">
            <div class="news-image bg-gray-700 rounded-lg w-16 h-16 flex items-center justify-center flex-shrink-0">
              <i class="fas fa-newspaper text-2xl text-gray-400"></i>
            </div>
            <div class="flex-1">
              <div class="text-white font-semibold mb-1">{{ news.title }}</div>
              <div class="text-gray-400 text-sm mb-2">{{ news.excerpt }}</div>
              <div class="flex justify-between items-center">
                <div class="text-gray-500 text-xs">{{ news.time }}</div>
                <div class="text-yellow-500 text-xs font-semibold">{{ news.source }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const activeTab = ref('All');
  
  const marketTabs = ['All', 'Metaverse', 'DeFi', 'NFT', 'Gaming'];
  
  const cryptoAssets = ref([
    {
      symbol: 'BTC',
      name: 'Bitcoin',
      icon: '₿',
      price: 65234.56,
      change: 3.45,
      marketCap: 1.28e12,
    },
    {
      symbol: 'ETH',
      name: 'Ethereum',
      icon: 'Ξ',
      price: 3456.78,
      change: 5.12,
      marketCap: 415.6e9,
    },
    {
      symbol: 'USDT',
      name: 'Tether',
      icon: '₮',
      price: 1.00,
      change: 0.01,
      marketCap: 110.2e9,
    },
    {
      symbol: 'BNB',
      name: 'Binance Coin',
      icon: 'B',
      price: 585.34,
      change: -1.28,
      marketCap: 89.4e9,
    },
    {
      symbol: 'SOL',
      name: 'Solana',
      icon: 'S',
      price: 128.45,
      change: 8.76,
      marketCap: 56.3e9,
    },
    {
      symbol: 'XRP',
      name: 'Ripple',
      icon: 'X',
      price: 0.6234,
      change: 2.34,
      marketCap: 33.8e9,
    }
  ]);
  
  const marketNews = ref([
    {
      id: 1,
      title: 'Bitcoin ETF Approval Expected This Week',
      excerpt: 'Major financial institutions await SEC decision on spot Bitcoin ETF...',
      time: '2 hours ago',
      source: 'CoinDesk'
    },
    {
      id: 2,
      title: 'Ethereum Shanghai Upgrade Completed',
      excerpt: 'Successful upgrade enables staking withdrawals on Ethereum network...',
      time: '5 hours ago',
      source: 'CryptoNews'
    },
    {
      id: 3,
      title: 'DeFi Summer 2.0 Begins',
      excerpt: 'New protocols launch with innovative yield farming opportunities...',
      time: '1 day ago',
      source: 'DeFi Pulse'
    },
    {
      id: 4,
      title: 'NFT Market Shows Recovery Signs',
      excerpt: 'Blue-chip NFT collections see increased trading volume and floor prices...',
      time: '1 day ago',
      source: 'NFT Now'
    }
  ]);
  
  const filteredAssets = computed(() => {
    if (activeTab.value === 'All') {
      return cryptoAssets.value;
    }
    // In a real app, you would filter based on categories
    return cryptoAssets.value;
  });
  
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: amount < 1 ? 4 : 2,
      maximumFractionDigits: amount < 1 ? 4 : 2
    }).format(amount);
  };
  
  const formatMarketCap = (marketCap) => {
    if (marketCap >= 1e12) {
      return '$' + (marketCap / 1e12).toFixed(2) + 'T';
    } else if (marketCap >= 1e9) {
      return '$' + (marketCap / 1e9).toFixed(2) + 'B';
    } else {
      return '$' + (marketCap / 1e6).toFixed(2) + 'M';
    }
  };
  </script>
  
  <style scoped>
  .news-image {
    min-width: 64px;
  }
  </style>