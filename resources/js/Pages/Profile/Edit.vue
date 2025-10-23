<template>
    <AppLayout>
      <div class="section-header">
        <div class="section-title">Profile Settings</div>
      </div>
  
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile Info -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Personal Information -->
          <div class="portfolio-card">
            <h3 class="text-lg font-semibold text-white mb-4">Personal Information</h3>
            
            <form @submit.prevent="updateProfile">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                  <label class="block text-gray-400 text-sm mb-2">Full Name</label>
                  <input
                    v-model="form.name"
                    type="text"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                    required
                  />
                </div>
                <div>
                  <label class="block text-gray-400 text-sm mb-2">Email Address</label>
                  <input
                    v-model="form.email"
                    type="email"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                    required
                  />
                </div>
              </div>
  
              <div class="mb-4">
                <label class="block text-gray-400 text-sm mb-2">Phone Number</label>
                <input
                  v-model="form.phone"
                  type="tel"
                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                  placeholder="+1 (555) 123-4567"
                />
              </div>
  
              <button
                type="submit"
                :disabled="form.processing"
                class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-6 rounded-lg transition duration-200 disabled:opacity-50"
              >
                <span v-if="form.processing">Updating...</span>
                <span v-else>Update Profile</span>
              </button>
            </form>
          </div>
  
          <!-- Security Settings -->
          <div class="portfolio-card">
            <h3 class="text-lg font-semibold text-white mb-4">Security Settings</h3>
            
            <div class="space-y-4">
              <div class="flex justify-between items-center p-4 bg-gray-800 rounded-lg">
                <div>
                  <div class="text-white font-semibold">Two-Factor Authentication</div>
                  <div class="text-gray-400 text-sm">Add an extra layer of security to your account</div>
                </div>
                <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                  Enable
                </button>
              </div>
  
              <div class="flex justify-between items-center p-4 bg-gray-800 rounded-lg">
                <div>
                  <div class="text-white font-semibold">Change Password</div>
                  <div class="text-gray-400 text-sm">Update your account password</div>
                </div>
                <button 
                  @click="showPasswordModal = true"
                  class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-lg font-semibold transition"
                >
                  Change
                </button>
              </div>
  
              <div class="flex justify-between items-center p-4 bg-gray-800 rounded-lg">
                <div>
                  <div class="text-white font-semibold">Login Activity</div>
                  <div class="text-gray-400 text-sm">View your recent login history</div>
                </div>
                <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                  View
                </button>
              </div>
            </div>
          </div>
        </div>
  
        <!-- Right Column - Wallet & Preferences -->
        <div class="space-y-6">
          <!-- USDT Wallet -->
          <div class="portfolio-card">
            <h3 class="text-lg font-semibold text-white mb-4">USDT Wallet Address</h3>
            
            <div class="mb-4">
              <label class="block text-gray-400 text-sm mb-2">Your USDT Wallet (TRC20)</label>
              <input
                v-model="form.usdt_wallet"
                type="text"
                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                placeholder="Enter your USDT wallet address"
              />
              <div class="text-gray-500 text-xs mt-1">
                This address will be used for withdrawals
              </div>
            </div>
  
            <button
              @click="updateWallet"
              :disabled="form.processing"
              class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-4 rounded-lg transition duration-200 disabled:opacity-50"
            >
              Update Wallet Address
            </button>
          </div>
  
          <!-- Notification Preferences -->
          <div class="portfolio-card">
            <h3 class="text-lg font-semibold text-white mb-4">Notifications</h3>
            
            <div class="space-y-3">
              <div class="flex justify-between items-center">
                <div class="text-white text-sm">Email Notifications</div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" checked>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                </label>
              </div>
              
              <div class="flex justify-between items-center">
                <div class="text-white text-sm">Reward Code Alerts</div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" checked>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                </label>
              </div>
              
              <div class="flex justify-between items-center">
                <div class="text-white text-sm">Deposit/Withdrawal Alerts</div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer" checked>
                  <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                </label>
              </div>
            </div>
          </div>
  
          <!-- Account Stats -->
          <div class="portfolio-card">
            <h3 class="text-lg font-semibold text-white mb-4">Account Overview</h3>
            
            <div class="space-y-3">
              <div class="flex justify-between">
                <div class="text-gray-400">Member Since</div>
                <div class="text-white">{{ formatDate(user.created_at) }}</div>
              </div>
              <div class="flex justify-between">
                <div class="text-gray-400">Account Status</div>
                <div class="text-green-500 font-semibold">Verified</div>
              </div>
              <div class="flex justify-between">
                <div class="text-gray-400">Last Login</div>
                <div class="text-white">{{ formatDateTime(user.last_login_at) }}</div>
              </div>
              <div class="flex justify-between">
                <div class="text-gray-400">Investment Tier</div>
                <div class="text-yellow-500 font-semibold">{{ user.current_tier || 'Starter' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
  
      <!-- Password Change Modal -->
      <div v-if="showPasswordModal" class="modal-overlay">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="text-lg font-semibold text-white">Change Password</h3>
            <button @click="showPasswordModal = false" class="text-gray-400 hover:text-white">
              <i class="fas fa-times"></i>
            </button>
          </div>
          
          <form @submit.prevent="updatePassword" class="modal-body">
            <div class="space-y-4">
              <div>
                <label class="block text-gray-400 text-sm mb-2">Current Password</label>
                <input
                  v-model="passwordForm.current_password"
                  type="password"
                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                  required
                />
              </div>
              
              <div>
                <label class="block text-gray-400 text-sm mb-2">New Password</label>
                <input
                  v-model="passwordForm.password"
                  type="password"
                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                  required
                />
              </div>
              
              <div>
                <label class="block text-gray-400 text-sm mb-2">Confirm New Password</label>
                <input
                  v-model="passwordForm.password_confirmation"
                  type="password"
                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-yellow-500 focus:outline-none"
                  required
                />
              </div>
            </div>
            
            <div class="modal-footer">
              <button
                type="button"
                @click="showPasswordModal = false"
                class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="passwordForm.processing"
                class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-lg font-semibold transition disabled:opacity-50"
              >
                Update Password
              </button>
            </div>
          </form>
        </div>
      </div>
    </AppLayout>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import { useForm, router } from '@inertiajs/vue3';
  import AppLayout from '@/Layouts/AppLayout.vue';
  
  const props = defineProps({
    user: Object,
  });
  
  const showPasswordModal = ref(false);
  
  const form = useForm({
    name: props.user.name,
    email: props.user.email,
    phone: props.user.phone,
    usdt_wallet: props.user.usdt_wallet,
  });
  
  const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
  });
  
  const updateProfile = () => {
    form.patch(route('profile.update'), {
      preserveScroll: true,
    });
  };
  
  const updateWallet = () => {
    form.patch(route('profile.update'), {
      preserveScroll: true,
    });
  };
  
  const updatePassword = () => {
    passwordForm.put(route('password.update'), {
      preserveScroll: true,
      onSuccess: () => {
        showPasswordModal.value = false;
        passwordForm.reset();
      },
    });
  };
  
  const formatDate = (date) => {
    return new Date(date).toLocaleDateString();
  };
  
  const formatDateTime = (date) => {
    if (!date) return 'Never';
    return new Date(date).toLocaleString();
  };
  </script>
  
  <style scoped>
  .modal-overlay {
    @apply fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50;
  }
  
  .modal-content {
    @apply bg-gray-800 rounded-xl w-full max-w-md;
  }
  
  .modal-header {
    @apply flex justify-between items-center p-6 border-b border-gray-700;
  }
  
  .modal-body {
    @apply p-6;
  }
  
  .modal-footer {
    @apply flex justify-end space-x-4 mt-6;
  }
  </style>