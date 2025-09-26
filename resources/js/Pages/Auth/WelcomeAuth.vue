<script setup>
defineOptions({ layout: null })
import { ref } from "vue";
import { Head, useForm, router } from "@inertiajs/vue3";

const props = defineProps({ mode: { type: String, default: "login" } });
const tab = ref(props.mode === "register" ? "register" : "login");

const loginForm = useForm({ email: "", password: "", remember: false });
const registerForm = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const showLoginPass = ref(false);
const showRegPass1 = ref(false);
const showRegPass2 = ref(false);

const submitLogin = () => {
    loginForm.post(route("login"), {
        onSuccess: () => router.visit(route("wallet.index")),
    });
};
const submitRegister = () => {
    registerForm.post(route("register"), {
        onSuccess: () => router.visit(route("wallet.index")),
    });
};

const hasErrors = (form, key) => form.errors && form.errors[key];
</script>

<template>
    <Head title="Login" />
    <div
        class="relative min-h-screen overflow-hidden bg-gradient-to-br from-sky-50 via-violet-50 to-indigo-50"
    >
        <div
            class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-sky-300/30 blur-3xl"
        ></div>
        <div
            class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-indigo-300/30 blur-3xl"
        ></div>

        <div class="relative grid min-h-screen place-items-center px-6 py-10">
            
            <div
                class="w-full max-w-5xl rounded-3xl border border-white/60 bg-white/80 shadow-2xl backdrop-blur-xl"
            >
                
                <div
                    class="flex items-center justify-between gap-4 border-b border-white/60 p-6 md:p-8"
                >
                    <div class="flex items-center gap-4">
                        <div
                            class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-indigo-600 to-sky-500 text-white shadow-lg"
                        >
                            
                            <svg
                                viewBox="0 0 24 24"
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M3 10v10a2 2 0 0 0 2 2h14" />
                                <path d="M7 10V6a5 5 0 0 1 10 0v4" />
                                <rect
                                    x="7"
                                    y="10"
                                    width="10"
                                    height="8"
                                    rx="2"
                                />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-semibold text-slate-900">
                                Carteira Financeira
                            </h1>
                        </div>
                    </div>

                    <div
                        class="inline-flex overflow-hidden rounded-xl border border-slate-200 bg-white/70 shadow-sm"
                    >
                        <button
                            class="px-4 py-2 text-sm transition"
                            :class="
                                tab === 'login'
                                    ? 'bg-gradient-to-r from-indigo-600 to-sky-500 text-white'
                                    : 'text-slate-700 hover:bg-slate-50'
                            "
                            @click="tab = 'login'"
                        >
                            Entrar
                        </button>
                        <button
                            class="px-4 py-2 text-sm transition"
                            :class="
                                tab === 'register'
                                    ? 'bg-gradient-to-r from-indigo-600 to-sky-500 text-white'
                                    : 'text-slate-700 hover:bg-slate-50'
                            "
                            @click="tab = 'register'"
                        >
                            Registrar
                        </button>
                    </div>
                </div>

                <div class="grid gap-10 p-6 md:grid-cols-2 md:p-10">
                    
                    <form
                        v-if="tab === 'login'"
                        @submit.prevent="submitLogin"
                        class="space-y-5"
                    >
                        <div>
                            <label class="label">E-mail</label>
                            <div class="input-wrap">
                                <span class="i">
                                    <svg
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path d="M4 4h16v16H4z" stroke="none" />
                                        <path d="M4 8l8 5 8-5" />
                                    </svg>
                                </span>
                                <input
                                    v-model="loginForm.email"
                                    type="email"
                                    autocomplete="email"
                                    class="input"
                                    placeholder="seu@email.com"
                                />
                            </div>
                            <p v-if="hasErrors(loginForm, 'email')" class="err">
                                {{ loginForm.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label class="label">Senha</label>
                            <div class="input-wrap">
                                <span class="i">
                                    <svg
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <rect
                                            x="4"
                                            y="11"
                                            width="16"
                                            height="9"
                                            rx="2"
                                        />
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                                    </svg>
                                </span>
                                <input
                                    v-model="loginForm.password"
                                    :type="showLoginPass ? 'text' : 'password'"
                                    autocomplete="current-password"
                                    class="input pr-10"
                                    placeholder="••••••••"
                                />
                                <button
                                    type="button"
                                    class="eye"
                                    @click="showLoginPass = !showLoginPass"
                                    aria-label="mostrar senha"
                                >
                                    <svg
                                        v-if="!showLoginPass"
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"
                                        />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg
                                        v-else
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a20.3 20.3 0 0 1 5.06-5.94m3.2-1.66A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a20.3 20.3 0 0 1-3.06 4.04"
                                        />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                            <p
                                v-if="hasErrors(loginForm, 'password')"
                                class="err"
                            >
                                {{ loginForm.errors.password }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <label
                                class="inline-flex items-center gap-2 text-sm text-slate-600"
                            >
                                <input
                                    v-model="loginForm.remember"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                />
                                Lembrar de mim
                            </label>
                            <a
                                href="/forgot-password"
                                class="text-sm text-indigo-700 hover:underline"
                                >Esqueci minha senha</a
                            >
                        </div>

                        <button
                            :disabled="loginForm.processing"
                            class="btn w-full"
                        >
                            Entrar
                        </button>
                    </form>


                    <form
                        v-else
                        @submit.prevent="submitRegister"
                        class="space-y-5"
                    >
                        <div>
                            <label class="label">Nome</label>
                            <div class="input-wrap">
                                <span class="i">
                                    <svg
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"
                                        />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </span>
                                <input
                                    v-model="registerForm.name"
                                    type="text"
                                    autocomplete="name"
                                    class="input"
                                    placeholder="Seu nome"
                                />
                            </div>
                            <p
                                v-if="hasErrors(registerForm, 'name')"
                                class="err"
                            >
                                {{ registerForm.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label class="label">E-mail</label>
                            <div class="input-wrap">
                                <span class="i">
                                    <svg
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path d="M4 8l8 5 8-5" />
                                        <rect
                                            x="4"
                                            y="4"
                                            width="16"
                                            height="16"
                                            rx="2"
                                        />
                                    </svg>
                                </span>
                                <input
                                    v-model="registerForm.email"
                                    type="email"
                                    autocomplete="email"
                                    class="input"
                                    placeholder="seu@email.com"
                                />
                            </div>
                            <p
                                v-if="hasErrors(registerForm, 'email')"
                                class="err"
                            >
                                {{ registerForm.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label class="label">Senha</label>
                            <div class="input-wrap">
                                <span class="i">
                                    <svg
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <rect
                                            x="4"
                                            y="11"
                                            width="16"
                                            height="9"
                                            rx="2"
                                        />
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                                    </svg>
                                </span>
                                <input
                                    v-model="registerForm.password"
                                    :type="showRegPass1 ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    class="input pr-10"
                                    placeholder="Mín. 8 caracteres"
                                />
                                <button
                                    type="button"
                                    class="eye"
                                    @click="showRegPass1 = !showRegPass1"
                                    aria-label="mostrar senha"
                                >
                                    <svg
                                        v-if="!showRegPass1"
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"
                                        />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg
                                        v-else
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a20.3 20.3 0 0 1 5.06-5.94m3.2-1.66A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a20.3 20.3 0 0 1-3.06 4.04"
                                        />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                            <p
                                v-if="hasErrors(registerForm, 'password')"
                                class="err"
                            >
                                {{ registerForm.errors.password }}
                            </p>
                        </div>

                        <div>
                            <label class="label">Confirmar senha</label>
                            <div class="input-wrap">
                                <span class="i">
                                    <svg
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <rect
                                            x="4"
                                            y="11"
                                            width="16"
                                            height="9"
                                            rx="2"
                                        />
                                        <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                                    </svg>
                                </span>
                                <input
                                    v-model="registerForm.password_confirmation"
                                    :type="showRegPass2 ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    class="input pr-10"
                                    placeholder="Repita a senha"
                                />
                                <button
                                    type="button"
                                    class="eye"
                                    @click="showRegPass2 = !showRegPass2"
                                    aria-label="mostrar senha"
                                >
                                    <svg
                                        v-if="!showRegPass2"
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"
                                        />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg
                                        v-else
                                        viewBox="0 0 24 24"
                                        class="h-5 w-5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a20.3 20.3 0 0 1 5.06-5.94m3.2-1.66A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a20.3 20.3 0 0 1-3.06 4.04"
                                        />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button
                            :disabled="registerForm.processing"
                            class="btn w-full"
                        >
                            Criar conta
                        </button>
                    </form>

                    <div>
                        <div
                            class="rounded-2xl border border-indigo-200 bg-white/60 p-6 shadow-sm"
                        >
                            <h2
                                class="mb-3 text-lg font-semibold text-slate-900"
                            >
                                O que você pode fazer
                            </h2>
                            <ul
                                class="list-disc list-inside space-y-1 text-sm text-slate-700"
                            >
                                <li>Depositar e transferir saldo</li>
                                <li>Ver transações recentes</li>
                                <li>Reverter operações</li>
                            </ul>

                            <div
                                class="my-6 h-px bg-gradient-to-r from-transparent via-indigo-300 to-transparent"
                            ></div>

                            <p class="text-xs text-slate-500">
                                Prova de conceito com regras de negócio,
                                idempotência e transações atômicas.
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="border-t border-white/60 px-6 py-5 text-center text-xs text-slate-500 md:px-8"
                >
                    Ao continuar, você concorda com os termos desta
                    demonstração.
                </div>
            </div>
        </div>
    </div>
</template>

<style>
.input-wrap {
    @apply relative;
}
.i {
    @apply absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400;
}
.input {
    @apply w-full rounded-xl border border-slate-200 bg-white/70 pl-10 pr-3 py-2.5 text-slate-800 placeholder-slate-400 shadow-sm focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100;
}
.eye {
    @apply absolute inset-y-0 right-0 grid w-10 place-items-center text-slate-400 hover:text-slate-600;
}

.label {
    @apply mb-1 block text-sm font-medium text-slate-700;
}
.err {
    @apply mt-1 text-xs text-red-600;
}
.btn {
    @apply inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 px-4 py-2.5 font-medium text-white shadow hover:from-indigo-700 hover:to-sky-600 disabled:opacity-50;
}
</style>
