<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="login-container">
            <!-- Logo Section -->
            
            <!-- Header -->
            <div class="login-header">
                <div class="welcome-badge">
                    <i class="fas fa-shield-check"></i>
                    Secure Login
                </div>
                <h1>Welcome Back</h1>
                <p>Sign in to continue to your account</p>
            </div>

            <!-- Status Message -->
            <div v-if="status" class="status-message">
                <i class="fas fa-check-circle"></i>
                {{ status }}
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="login-form">
                <!-- Email Input -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-envelope"></i>
                        Email Address
                    </label>
                    <div class="input-wrapper">
                        <input
                            id="email"
                            type="email"
                            class="form-input"
                            v-model="form.email"
                            placeholder="Enter your email"
                            required
                            autofocus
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
                        <input
                            id="password"
                            type="password"
                            class="form-input"
                            v-model="form.password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        />
                    </div>
                    <InputError class="input-error" :message="form.errors.password" />
                </div>

                <!-- Remember & Forgot -->
                <div class="form-options">
                    <label class="remember-label">
                        <Checkbox name="remember" v-model:checked="form.remember" />
                        <span>Remember me</span>
                    </label>
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="forgot-link"
                    >
                        Forgot password?
                    </Link>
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
                        Signing In...
                    </span>
                    <span v-else>
                        <i class="fas fa-right-to-bracket"></i>
                        Sign In
                    </span>
                </button>

                <!-- Register Link -->
                <div class="form-footer">
                    <span class="footer-text">Don't have an account?</span>
                    <Link :href="route('register')" class="footer-link">
                        Create Account
                        <i class="fas fa-arrow-right"></i>
                    </Link>
                </div>
            </form>

            <!-- Security Features -->
            <div class="security-banner">
                <div class="security-item">
                    <i class="fas fa-lock"></i>
                    <span>256-bit SSL Encryption</span>
                </div>
                <div class="security-divider"></div>
                <div class="security-item">
                    <i class="fas fa-shield-halved"></i>
                    <span>2FA Protected</span>
                </div>
                <div class="security-divider"></div>
                <div class="security-item">
                    <i class="fas fa-user-shield"></i>
                    <span>Privacy Guaranteed</span>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
.login-container {
    width: 100%;
    max-width: 460px;
    margin: 0 auto;
}

/* Header */
.login-header {
    text-align: center;
    margin-bottom: 32px;
}

.welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(14, 203, 129, 0.15);
    color: #0ECB81;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 16px;
}

.login-header h1 {
    font-size: 32px;
    font-weight: 800;
    color: #EAECEF;
    margin-bottom: 8px;
    letter-spacing: -0.5px;
}

.login-header p {
    font-size: 15px;
    color: #848E9C;
}

/* Status Message */
.status-message {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(14, 203, 129, 0.15);
    border: 1px solid rgba(14, 203, 129, 0.3);
    color: #0ECB81;
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 20px;
}

.status-message i {
    font-size: 16px;
}

/* Form */
.login-form {
    background: #1E2329;
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 24px;
}

.input-group {
    margin-bottom: 20px;
}

.input-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #848E9C;
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-label i {
    font-size: 12px;
}

.input-wrapper {
    position: relative;
}

.form-input {
    width: 100%;
    background: #0B0E11;
    border: 2px solid #2B3139;
    border-radius: 12px;
    padding: 14px 16px;
    color: #EAECEF;
    font-size: 15px;
    transition: all 0.2s;
}

.form-input:focus {
    border-color: #0ECB81;
    outline: none;
    background: #0F1419;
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

/* Form Options */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 14px;
    color: #EAECEF;
}

.forgot-link {
    font-size: 14px;
    font-weight: 600;
    color: #0ECB81;
    text-decoration: none;
    transition: color 0.2s;
}

.forgot-link:hover {
    color: #0BA76D;
}

/* Submit Button */
.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #0ECB81 0%, #0BA76D 100%);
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
}

.submit-btn:hover:not(.processing) {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(14, 203, 129, 0.4);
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
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #0ECB81;
    text-decoration: none;
    transition: all 0.2s;
}

.footer-link:hover {
    gap: 8px;
}

.footer-link i {
    font-size: 12px;
}

/* Security Banner */
.security-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 12px;
    padding: 16px;
}

.security-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    flex: 1;
}

.security-item i {
    font-size: 20px;
    color: #0ECB81;
}

.security-item span {
    font-size: 11px;
    font-weight: 600;
    color: #848E9C;
    text-align: center;
}

.security-divider {
    width: 1px;
    height: 32px;
    background: rgba(255, 255, 255, 0.06);
}

/* Responsive */
@media (max-width: 640px) {
    .login-container {
        padding: 0 16px;
    }

    .login-header h1 {
        font-size: 28px;
    }

    .login-form {
        padding: 24px;
    }

    .form-options {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
    }

    .security-banner {
        flex-direction: column;
        gap: 16px;
    }

    .security-divider {
        width: 100%;
        height: 1px;
    }

    .security-item {
        width: 100%;
    }
}

/* Dark theme adjustments */
@media (prefers-color-scheme: dark) {
    .form-input {
        color-scheme: dark;
    }
}
</style>