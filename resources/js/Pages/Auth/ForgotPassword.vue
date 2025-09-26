<script setup>
defineOptions({ layout: null })
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";

defineProps({
    status: { type: String },
});

const form = useForm({
    email: "",
});

const submit = () => {
    form.post(route("password.email"), {
        preserveScroll: true,
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Recuperar senha" />

        <div
            class="min-h-screen grid place-items-center bg-gradient-to-br from-slate-50 via-indigo-50 to-sky-50 px-4 py-10"
        >
            <div
                class="w-full max-w-md rounded-2xl border border-white/60 bg-white/85 backdrop-blur shadow-xl p-7 md:p-9"
            >
                <div class="flex items-center gap-3 mb-4">
                    <div
                        class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-indigo-600 to-sky-500 text-white shadow-lg"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path d="M3 8l9 6 9-6" />
                            <path d="M21 8v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-semibold text-slate-900">
                            Esqueci minha senha
                        </h1>
                        <p class="text-sm text-slate-500">
                            Informe seu e-mail para receber o link de
                            redefinição de senha.
                        </p>
                    </div>
                </div>
                <div
                    v-if="status"
                    class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-emerald-800"
                >
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <InputLabel for="email" value="E-mail" />

                        <div class="relative mt-1">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400"
                            >
                                @
                            </span>
                            <TextInput
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="pl-10 w-full"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="seu@email.com"
                            />
                        </div>

                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="pt-2 flex items-center justify-between">
                        <Link
                            href="/"
                            class="text-sm text-slate-600 hover:text-indigo-600"
                        >
                            Voltar ao login
                        </Link>

                        <PrimaryButton
                            :class="{
                                'opacity-50 cursor-not-allowed':
                                    form.processing,
                            }"
                            :disabled="form.processing"
                        >
                            Enviar link de redefinição
                        </PrimaryButton>
                    </div>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Verifique sua caixa de entrada e também a pasta de spam.
                </p>
            </div>
        </div>
    </GuestLayout>
</template>
