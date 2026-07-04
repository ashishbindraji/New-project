<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: String,
});

const form = useForm({});
const verificationLinkSent = computed(() => props.status === 'verification-link-sent');

function submit() {
    form.post(route('verification.send'));
}
</script>

<template>
    <GuestLayout title="Verify your school workspace email.">
        <Head title="Email Verification" />

        <div class="auth-heading">
            <v-chip color="secondary" variant="tonal" size="small" prepend-icon="mdi-email-check-outline">Verification</v-chip>
            <h2>Check your inbox</h2>
            <p>Verify your email address before entering the Office Hours workspace.</p>
        </div>

        <v-alert v-if="verificationLinkSent" class="mb-5" color="success" variant="tonal" density="comfortable">
            A new verification link has been sent to your email address.
        </v-alert>

        <v-skeleton-loader v-if="form.processing" type="text, button" class="mb-4" />

        <form class="auth-form" @submit.prevent="submit">
            <v-btn type="submit" block size="large" color="primary" rounded="lg" :loading="form.processing" append-icon="mdi-send-outline">
                Resend verification email
            </v-btn>

            <Link :href="route('logout')" method="post" as="button" class="logout-link">
                Log out
            </Link>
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

.logout-link {
    color: rgb(var(--v-theme-primary));
    font-weight: 700;
    text-decoration: none;
    text-align: center;
    background: transparent;
    border: 0;
}
</style>
