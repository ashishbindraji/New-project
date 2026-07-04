<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const showPassword = ref(false);
const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="auth-heading">
            <v-chip color="primary" variant="tonal" size="small" prepend-icon="mdi-lock-check-outline">Secure access</v-chip>
            <h2>Welcome back</h2>
            <p>Sign in to manage office hours, event slots, and school-day timelines.</p>
        </div>

        <v-alert v-if="status" class="mb-5" color="success" variant="tonal" density="comfortable">
            {{ status }}
        </v-alert>

        <v-skeleton-loader v-if="form.processing" type="text, text" class="mb-4" />

        <form class="auth-form" @submit.prevent="submit">
            <v-text-field
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="username"
                autofocus
                required
                prepend-inner-icon="mdi-email-outline"
                variant="outlined"
                density="comfortable"
                :error-messages="form.errors.email"
            />

            <v-text-field
                id="password"
                v-model="form.password"
                label="Password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                required
                prepend-inner-icon="mdi-lock-outline"
                :append-inner-icon="showPassword ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                variant="outlined"
                density="comfortable"
                :error-messages="form.errors.password"
                @click:append-inner="showPassword = !showPassword"
            />

            <div class="d-flex align-center justify-space-between auth-row">
                <v-checkbox v-model="form.remember" label="Remember me" density="compact" hide-details />
                <Link v-if="canResetPassword" :href="route('password.request')" class="auth-link">Forgot password?</Link>
            </div>

            <v-btn
                type="submit"
                block
                size="large"
                color="primary"
                variant="flat"
                rounded="lg"
                :loading="form.processing"
                append-icon="mdi-arrow-right"
            >
                Log in
            </v-btn>

            <div class="auth-footer">
                <span>New to Office Hours?</span>
                <Link :href="route('register')" class="auth-link">Create an account</Link>
            </div>
        </form>
    </GuestLayout>
</template>

<style scoped>
.auth-heading {
    margin-bottom: 28px;
}

h2 {
    margin-top: 18px;
    font-size: 2rem;
    line-height: 1.1;
    font-weight: 850;
    letter-spacing: 0;
}

p {
    margin-top: 10px;
    color: rgba(var(--v-theme-on-surface), 0.68);
    line-height: 1.65;
}

.auth-form {
    display: grid;
    gap: 14px;
}

.auth-row,
.auth-footer {
    gap: 12px;
    flex-wrap: wrap;
}

.auth-footer {
    display: flex;
    justify-content: center;
    margin-top: 6px;
    color: rgba(var(--v-theme-on-surface), 0.68);
}

.auth-link {
    color: rgb(var(--v-theme-primary));
    font-weight: 700;
    text-decoration: none;
}
</style>
