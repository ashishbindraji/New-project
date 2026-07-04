<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const showPassword = ref(false);
const form = useForm({
    password: '',
});

function submit() {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
}
</script>

<template>
    <GuestLayout title="Confirm your identity before continuing.">
        <Head title="Confirm Password" />

        <div class="auth-heading">
            <v-chip color="primary" variant="tonal" size="small" prepend-icon="mdi-shield-lock-outline">Protected area</v-chip>
            <h2>Confirm password</h2>
            <p>This extra check keeps sensitive scheduling controls protected.</p>
        </div>

        <v-skeleton-loader v-if="form.processing" type="text, text" class="mb-4" />

        <form class="auth-form" @submit.prevent="submit">
            <v-text-field
                id="password"
                v-model="form.password"
                label="Password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                autofocus
                required
                prepend-inner-icon="mdi-lock-outline"
                :append-inner-icon="showPassword ? 'mdi-eye-off-outline' : 'mdi-eye-outline'"
                variant="outlined"
                density="comfortable"
                :error-messages="form.errors.password"
                @click:append-inner="showPassword = !showPassword"
            />

            <v-btn type="submit" block size="large" color="primary" rounded="lg" :loading="form.processing" append-icon="mdi-check">
                Confirm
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
