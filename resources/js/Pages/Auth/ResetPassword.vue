<script setup>
import PasswordStrength from '@/Components/Auth/PasswordStrength.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const showPassword = ref(false);
const showConfirmation = ref(false);
const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <GuestLayout title="Choose a stronger key for your scheduling workspace.">
        <Head title="Reset Password" />

        <div class="auth-heading">
            <v-chip color="secondary" variant="tonal" size="small" prepend-icon="mdi-lock-reset">Secure reset</v-chip>
            <h2>New password</h2>
            <p>Create a new password for your Office Hours account.</p>
        </div>

        <v-skeleton-loader v-if="form.processing" type="text, text, text" class="mb-4" />

        <form class="auth-form" @submit.prevent="submit">
            <v-text-field
                id="email"
                v-model="form.email"
                label="Email"
                type="email"
                autocomplete="username"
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
                autocomplete="new-password"
                required
                prepend-inner-icon="mdi-lock-outline"
                :append-inner-icon="showPassword ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                variant="outlined"
                density="comfortable"
                :error-messages="form.errors.password"
                @click:append-inner="showPassword = !showPassword"
            />
            <PasswordStrength :password="form.password" />
            <v-text-field
                id="password_confirmation"
                v-model="form.password_confirmation"
                label="Confirm password"
                :type="showConfirmation ? 'text' : 'password'"
                autocomplete="new-password"
                required
                prepend-inner-icon="mdi-lock-check-outline"
                :append-inner-icon="showConfirmation ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                variant="outlined"
                density="comfortable"
                :error-messages="form.errors.password_confirmation"
                @click:append-inner="showConfirmation = !showConfirmation"
            />

            <v-btn type="submit" block size="large" color="primary" rounded="lg" :loading="form.processing" append-icon="mdi-check">
                Reset password
            </v-btn>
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
</style>
