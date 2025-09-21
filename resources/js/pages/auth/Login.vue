<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue'; // Pastikan path ini
import { Form, Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

defineProps<{
    status?: string;
}>();

const form = useForm({
    username: '',
    password: '',
});

const submit = () => {
    form.post('/login', {
        onSuccess: () => console.log('Login successful'),
        onError: (errors) => console.log('Errors:', errors),
    });
};
</script>

<template>
    <AuthBase title="Log in to your account" description="Enter your username and password below to log in">
        <Head title="Log in" />
        <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">{{ status }}</div>
        <Form :model="form" :processing="form.processing" @submit="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="username">username</Label>
                    <Input id="username" v-model="form.username" type="text" name="username" required autofocus tabindex="1" autocomplete="username" placeholder="2022xxxxxx" />
                    <InputError :message="form.errors.username" />
                </div>
                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input id="password" v-model="form.password" type="password" name="password" required tabindex="2" autocomplete="current-password" placeholder="Password" />
                    <InputError :message="form.errors.password" />
                </div>

                <Button type="submit" class="mt-4 w-full" tabindex="4" :disabled="form.processing" data-test="login-button">
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 ausernameate-spin" />
                    Log in
                </Button>
            </div>

        </Form>


    </AuthBase>
</template>
