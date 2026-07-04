<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: String,
});

const form = useForm({
    email: '',
});

function submit() {
    form.post(route('password.email'));
}
</script>

<template>
    <GuestLayout title="Reset access without slowing down the school day.">
        <Head title="Forgot Password" />

        <div class="auth-heading">
            <v-chip color="primary" variant="tonal" size="small" prepend-icon="mdi-key-outline">Account recovery</v-chip>
            <h2>Reset password</h2>
            <p>Enter your email and we will send a secure reset link to your inbox.</p>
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

            <v-btn type="submit" block size="large" color="primary" rounded="lg" :loading="form.processing" append-icon="mdi-send-outline">
                Send reset link
            </v-btn>

            <div class="auth-footer">
                <Link :href="route('login')" class="auth-link">Return to login</Link>
            </div>
        </form>
    </GuestLayout>
</template>

<style scoped>
.auth-heading {
    margin-bottom: 26px;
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

.auth-footer {
    display: flex;
    justify-content: center;
    margin-top: 6px;
}

.auth-link {
    color: rgb(var(--v-theme-primary));
    font-weight: 700;
    text-decoration: none;
}
</style>
