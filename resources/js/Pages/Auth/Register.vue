<script setup>
import PasswordStrength from '@/Components/Auth/PasswordStrength.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const showPassword = ref(false);
const showConfirmation = ref(false);
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <GuestLayout
        title="Create a command center for every school schedule."
        subtitle="Give your institution a polished workspace for office hours, event slots, and daily timelines."
    >
        <Head title="Register" />

        <div class="auth-heading">
            <v-chip color="secondary" variant="tonal" size="small" prepend-icon="mdi-sparkles">Start workspace</v-chip>
            <h2>Create account</h2>
            <p>Set up secure access for your school operations team.</p>
        </div>

        <v-skeleton-loader v-if="form.processing" type="text, text, text" class="mb-4" />

        <form class="auth-form" @submit.prevent="submit">
            <v-text-field
                id="name"
                v-model="form.name"
                label="Full name"
                autocomplete="name"
                autofocus
                required
                prepend-inner-icon="mdi-account-outline"
                variant="outlined"
                density="comfortable"
                :error-messages="form.errors.name"
            />
            <v-text-field
                id="email"
                v-model="form.email"
                label="Work email"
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

            <v-btn type="submit" block size="large" color="primary" rounded="lg" :loading="form.processing" append-icon="mdi-arrow-right">
                Create account
            </v-btn>

            <div class="auth-footer">
                <span>Already have access?</span>
                <Link :href="route('login')" class="auth-link">Log in</Link>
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
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-top: 6px;
    color: rgba(var(--v-theme-on-surface), 0.68);
}

.auth-link {
    color: rgb(var(--v-theme-primary));
    font-weight: 700;
    text-decoration: none;
}
</style>
