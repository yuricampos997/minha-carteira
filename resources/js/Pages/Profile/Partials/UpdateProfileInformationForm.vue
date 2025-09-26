<script setup>
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const page = usePage();
const user = computed(() => page.props?.auth?.user ?? { name: "", email: "" });

const nameInput = ref(null);
const emailInput = ref(null);

const form = useForm({
    name: user.value.name,
    email: user.value.email,
});

const submit = () => {
    form.patch(route("profile.update"), {
        preserveScroll: true,
        onError: () => {
            if (form.errors.name) nameInput.value?.focus();
            if (form.errors.email) emailInput.value?.focus();
        },
    });
};
</script>

<template>
    <section
        class="rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur"
    >
        <header class="mb-5">
            <h2 class="text-lg font-semibold text-slate-900">
                Informações pessoais
            </h2>
            <p class="mt-1 text-sm text-slate-600">
                Atualize seu nome e endereço de e-mail.
            </p>
        </header>

        <div
            v-if="mustVerifyEmail && user?.email_verified_at === null"
            class="mb-5 rounded-xl border border-amber-200 bg-amber-50/80 p-4 text-sm text-amber-800"
        >
            Seu e-mail ainda <strong>não foi verificado</strong>.
            <Link
                :href="route('verification.send')"
                method="post"
                as="button"
                class="ml-1 inline-flex items-center rounded-md border border-amber-300 bg-white/60 px-3 py-1 text-xs font-medium text-amber-800 hover:bg-white"
            >
                Reenviar link de verificação
            </Link>

            <div
                v-show="status === 'verification-link-sent'"
                class="mt-2 text-xs font-medium text-emerald-700"
            >
                Um novo link de verificação foi enviado para seu e-mail.
            </div>
        </div>

        <form @submit.prevent="submit" class="mt-2 space-y-6">
            <div>
                <InputLabel for="name" value="Nome" />
                <div class="relative mt-1">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400"
                    >
                        
                        <svg
                            viewBox="0 0 24 24"
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                        </svg>
                    </span>
                    <TextInput
                        id="name"
                        ref="nameInput"
                        v-model="form.name"
                        type="text"
                        class="block w-full pl-10 pr-3"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Seu nome completo"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="E-mail" />
                <div class="relative mt-1">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path d="M16 8a4 4 0 10-1.17 2.83" />
                            <circle cx="12" cy="12" r="9" />
                            <path d="M16 12v1a3 3 0 01-6 0V9" />
                        </svg>
                    </span>
                    <TextInput
                        id="email"
                        ref="emailInput"
                        v-model="form.email"
                        type="email"
                        class="block w-full pl-10 pr-3"
                        required
                        autocomplete="username"
                        placeholder="seuemail@dominio.com"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="flex items-center gap-4 pt-2">
                <PrimaryButton :disabled="form.processing">
                    Salvar alterações
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0 -translate-y-0.5"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0 translate-y-0.5"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-emerald-700"
                    >
                        Dados atualizados com sucesso.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>