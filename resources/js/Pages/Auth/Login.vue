<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({ email: '', password: '', remember: false})

const entrar = () => form.post('/login', { onFinish: ()=> form.reset('password')})

</script>

<template>
    <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light p-3">
        <form class="card border-0 shadow-sm p-4 w-100" style="max-width:400 px" @submit.prevent="entrar">
            <h1 class="h4 mb-4 text-center">Iniciar Sesión</h1>

            <div class="mb-3">
                <label for = "email" class="form-label">Correo</label>
                <input id="email" v.model="form.email" type="email" class="form-control"
                        :class="{ 'is-invalid': form.errors.email }" autocomplete="username" required autofocus>
                <div class="invalid-feedback">{{ form.errors.email }}</div>
            </div>

            <div class="mb-3">
                <label for ="password" class="form-label">Password</label>
                <input id="password" v-model="form.password" type="password" class="form-control"
                        :class="{ 'is-invalid': form.errors.password }" autocomplete="current-password" required>
                <div class="invalid-feedback">{{ form.errors.password }}</div>
            </div>

            <div class="form-check mb-4">
                <input id="remember" v-model="form.remember" type ="checkbox" class="form-check-input">
                <label for = "remember" class="form-check-label">Recordarme</label>
            </div>

            <button class="btn btn-primary w-100" :disabled="form.processing">Entrar</button>
        </form> 
    </div>
</template>
