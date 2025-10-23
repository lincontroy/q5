<template>
    <div v-if="$page.props.flash" class="flash-messages">
      <div 
        v-if="$page.props.flash.success" 
        class="flash-message success"
        @click="removeFlash('success')"
      >
        <i class="fas fa-check-circle mr-2"></i>
        {{ $page.props.flash.success }}
        <button class="ml-auto text-white hover:text-gray-200">
          <i class="fas fa-times"></i>
        </button>
      </div>
      
      <div 
        v-if="$page.props.flash.error" 
        class="flash-message error"
        @click="removeFlash('error')"
      >
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ $page.props.flash.error }}
        <button class="ml-auto text-white hover:text-gray-200">
          <i class="fas fa-times"></i>
        </button>
      </div>
  
      <div 
        v-if="$page.props.flash.warning" 
        class="flash-message warning"
        @click="removeFlash('warning')"
      >
        <i class="fas fa-exclamation-triangle mr-2"></i>
        {{ $page.props.flash.warning }}
        <button class="ml-auto text-white hover:text-gray-200">
          <i class="fas fa-times"></i>
        </button>
      </div>
  
      <div 
        v-if="$page.props.flash.info" 
        class="flash-message info"
        @click="removeFlash('info')"
      >
        <i class="fas fa-info-circle mr-2"></i>
        {{ $page.props.flash.info }}
        <button class="ml-auto text-white hover:text-gray-200">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </div>
  </template>
  
  <script setup>
  import { usePage } from '@inertiajs/vue3';
  
  const removeFlash = (type) => {
    // This will clear the flash message from the page props
    usePage().props.flash[type] = null;
  };
  </script>
  
  <style scoped>
  .flash-messages {
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 1001;
    max-width: 400px;
  }
  
  .flash-message {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    border-radius: 8px;
    font-weight: 600;
    margin-bottom: 10px;
    cursor: pointer;
    animation: slideIn 0.3s ease-out;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    min-width: 300px;
  }
  
  .flash-message.success {
    background: #10b981;
    color: white;
    border-left: 4px solid #059669;
  }
  
  .flash-message.error {
    background: #ef4444;
    color: white;
    border-left: 4px solid #dc2626;
  }
  
  .flash-message.warning {
    background: #f59e0b;
    color: white;
    border-left: 4px solid #d97706;
  }
  
  .flash-message.info {
    background: #3b82f6;
    color: white;
    border-left: 4px solid #2563eb;
  }
  
  @keyframes slideIn {
    from {
      transform: translateX(100%);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  </style>