<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="register-container">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-wrapper">
                    <div class="logo-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="logo-text">
                        <span class="logo-name">Q5VAULT</span>
                        <span class="logo-tagline">Smart Investments</span>
                    </div>
                </div>
            </div>

            <!-- Header -->
            <div class="register-header">
                <h1>Create Your Account</h1>
                <p>Start your journey to financial growth</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="register-form">
                <!-- Name Input -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-user"></i>
                        Full Name
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        <input
                            id="name"
                            type="text"
                            class="form-input"
                            v-model="form.name"
                            placeholder="Enter your full name"
                            required
                            autofocus
                            autocomplete="name"
                        />
                    </div>
                    <InputError class="input-error" :message="form.errors.name" />
                </div>

                <!-- Email Input -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-envelope"></i>
                        Email Address
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input
                            id="email"
                            type="email"
                            class="form-input"
                            v-model="form.email"
                            placeholder="your@email.com"
                            required
                            autocomplete="username"
                        />
                    </div>
                    <InputError class="input-error" :message="form.errors.email" />
                </div>

                <!-- Password Input -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input
                            id="password"
                            type="password"
                            class="form-input"
                            v-model="form.password"
                            placeholder="Create a strong password"
                            required
                            autocomplete="new-password"
                        />
                    </div>
                    <InputError class="input-error" :message="form.errors.password" />
                </div>

                <!-- Confirm Password Input -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-lock-keyhole"></i>
                        Confirm Password
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fas fa-shield-check"></i>
                        </span>
                        <input
                            id="password_confirmation"
                            type="password"
                            class="form-input"
                            v-model="form.password_confirmation"
                            placeholder="Confirm your password"
                            required
                            autocomplete="new-password"
                        />
                    </div>
                    <InputError class="input-error" :message="form.errors.password_confirmation" />
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="submit-btn"
                    :class="{ 'processing': form.processing }"
                    :disabled="form.processing"
                >
                    <span v-if="form.processing">
                        <i class="fas fa-spinner fa-spin"></i>
                        Creating Account...
                    </span>
                    <span v-else>
                        Create Account
                        <i class="fas fa-arrow-right"></i>
                    </span>
                </button>

                <!-- Login Link -->
                <div class="form-footer">
                    <span class="footer-text">Already have an account?</span>
                    <Link :href="route('login')" class="footer-link">
                        Sign In
                    </Link>
                </div>
            </form>

            <!-- Trust Indicators -->
            <div class="trust-section">
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <div class="trust-text">
                        <strong>Bank-Level Security</strong>
                        <span>256-bit encryption</span>
                    </div>
                </div>
                <div class="trust-divider"></div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="trust-text">
                        <strong>10K+ Users</strong>
                        <span>Join our community</span>
                    </div>
                </div>
                <div class="trust-divider"></div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="trust-text">
                        <strong>24/7 Support</strong>
                        <span>We're here to help</span>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
.register-container {
    width: 100%;
    max-width: 480px;
    margin: 0 auto;
    padding: 20px 16px;
}

/* Logo Section */
.logo-section {
    display: flex;
    justify-content: center;
    margin-bottom: 40px;
}

.logo-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #A855F7 0%, #9333EA 100%);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    color: #fff;
    box-shadow: 0 4px 16px rgba(168, 85, 247, 0.3);
}

.logo-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.logo-name {
    font-size: 24px;
    font-weight: 800;
    color: #EAECEF;
    letter-spacing: -0.5px;
}

.logo-tagline {
    font-size: 12px;
    color: #848E9C;
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Header */
.register-header {
    text-align: center;
    margin-bottom: 32px;
}

.register-header h1 {
    font-size: 28px;
    font-weight: 800;
    color: #EAECEF;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.register-header p {
    font-size: 15px;
    color: #848E9C;
}

/* Form */
.register-form {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.input-group {
    margin-bottom: 20px;
}

.input-group:last-of-type {
    margin-bottom: 24px;
}

.input-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #EAECEF;
    font-weight: 600;
    margin-bottom: 8px;
}

.input-label i {
    font-size: 12px;
    color: #A855F7;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 16px;
    color: #848E9C;
    font-size: 14px;
    pointer-events: none;
    z-index: 1;
}

.form-input {
    width: 100%;
    background: #0B0E11;
    border: 2px solid #2B3139;
    border-radius: 12px;
    padding: 14px 16px 14px 44px;
    color: #EAECEF;
    font-size: 15px;
    transition: all 0.2s;
}

.form-input:focus {
    border-color: #A855F7;
    outline: none;
    background: #0F1419;
}

.form-input:focus + .input-icon,
.form-input:focus ~ .input-icon {
    color: #A855F7;
}

.input-wrapper:focus-within .input-icon {
    color: #A855F7;
}

.form-input::placeholder {
    color: #474D57;
}

.input-error {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    font-size: 12px;
    color: #F6465D;
}

.input-error::before {
    content: '\f06a';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    font-size: 11px;
}

/* Submit Button */
.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #A855F7 0%, #9333EA 100%);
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
    margin-bottom: 20px;
    box-shadow: 0 4px 16px rgba(168, 85, 247, 0.3);
}

.submit-btn:hover:not(.processing) {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(168, 85, 247, 0.5);
}

.submit-btn.processing {
    opacity: 0.7;
    cursor: not-allowed;
}

/* Form Footer */
.form-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
}

.footer-text {
    font-size: 14px;
    color: #848E9C;
}

.footer-link {
    font-size: 14px;
    font-weight: 700;
    color: #A855F7;
    text-decoration: none;
    transition: all 0.2s;
}

.footer-link:hover {
    color: #9333EA;
}

/* Trust Section */
.trust-section {
    display: flex;
    align-items: stretch;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 16px;
    padding: 20px;
}

.trust-item {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    text-align: center;
}

.trust-icon {
    width: 44px;
    height: 44px;
    background: rgba(168, 85, 247, 0.15);
    color: #A855F7;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.trust-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.trust-text strong {
    font-size: 13px;
    font-weight: 700;
    color: #EAECEF;
}

.trust-text span {
    font-size: 11px;
    color: #848E9C;
}

.trust-divider {
    width: 1px;
    background: rgba(255, 255, 255, 0.06);
    margin: 0 16px;
}

/* Responsive */
@media (max-width: 640px) {
    .register-header h1 {
        font-size: 24px;
    }

    .register-form {
        padding: 24px;
    }

    .trust-section {
        flex-direction: column;
        gap: 20px;
    }

    .trust-divider {
        width: 100%;
        height: 1px;
        margin: 0;
    }

    .trust-item {
        width: 100%;
    }

    .logo-icon {
        width: 48px;
        height: 48px;
        font-size: 24px;
    }

    .logo-name {
        font-size: 20px;
    }
}

/* Dark theme adjustments */
@media (prefers-color-scheme: dark) {
    .form-input {
        color-scheme: dark;
    }
}
</style>