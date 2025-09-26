<script setup>
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const showCurrent = ref(false);
const showNew = ref(false);
const showConfirm = ref(false);

const form = useForm({
    current_password: "",
    password: "",
    password_confirmation: "",
});

const updatePassword = () => {
    form.put(route("password.update"), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
        onError: () => {
            if (form.errors.password) {
                form.reset("password", "password_confirmation");
                passwordInput.value?.focus();
                showNew.value = false;
                showConfirm.value = false;
            }
            if (form.errors.current_password) {
                form.reset("current_password");
                currentPasswordInput.value?.focus();
                showCurrent.value = false;
            }
        },
    });
};
</script>

<template>
    <section
        class="rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur"
    >
        <header class="mb-5">
            <h2 class="text-lg font-semibold text-slate-900">Alterar senha</h2>
            <p class="mt-1 text-sm text-slate-600">
                Use uma senha longa e aleatória para manter sua conta segura.
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-4 space-y-6">
            <div>
                <InputLabel for="current_password" value="Senha atual" />
                <div class="relative mt-1">
                    <TextInput
                        id="current_password"
                        ref="currentPasswordInput"
                        v-model="form.current_password"
                        :type="showCurrent ? 'text' : 'password'"
                        class="block w-full pr-12"
                        autocomplete="current-password"
                        placeholder="Digite sua senha atual"
                    />
                    <button
                        type="button"
                        @click="showCurrent = !showCurrent"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-700"
                        :aria-label="
                            showCurrent ? 'Ocultar senha' : 'Mostrar senha'
                        "
                    >
                        <svg
                            v-if="!showCurrent"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                        </svg>
                        <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path d="M3 3l18 18" />
                            <path
                                d="M10.73 5.08A9.99 9.99 0 0112 5c4.477 0 8.267 2.943 9.541 7a9.956 9.956 0 01-4.18 5.021M6.11 6.51A9.98 9.98 0 002.46 12C3.732 16.057 7.523 19 12 19c.65 0 1.29-.06 1.91-.175"
                            />
                            <path d="M14.12 14.12A3 3 0 019.88 9.88" />
                        </svg>
                    </button>
                </div>
                <InputError
                    :message="form.errors.current_password"
                    class="mt-2"
                />
            </div>

            <div>
                <InputLabel for="password" value="Nova senha" />
                <div class="relative mt-1">
                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        :type="showNew ? 'text' : 'password'"
                        class="block w-full pr-12"
                        autocomplete="new-password"
                        placeholder="Digite a nova senha"
                    />
                    <button
                        type="button"
                        @click="showNew = !showNew"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-700"
                        :aria-label="
                            showNew ? 'Ocultar senha' : 'Mostrar senha'
                        "
                    >
                        <svg
                            v-if="!showNew"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                        </svg>
                        <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path d="M3 3l18 18" />
                            <path
                                d="M10.73 5.08A9.99 9.99 0 0112 5c4.477 0 8.267 2.943 9.541 7a9.956 9.956 0 01-4.18 5.021M6.11 6.51A9.98 9.98 0 002.46 12C3.732 16.057 7.523 19 12 19c.65 0 1.29-.06 1.91-.175"
                            />
                            <path d="M14.12 14.12A3 3 0 019.88 9.88" />
                        </svg>
                    </button>
                </div>
                <InputError :message="form.errors.password" class="mt-2" />
            </div>
            <div>
                <InputLabel
                    for="password_confirmation"
                    value="Confirmar nova senha"
                />
                <div class="relative mt-1">
                    <TextInput
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="showConfirm ? 'text' : 'password'"
                        class="block w-full pr-12"
                        autocomplete="new-password"
                        placeholder="Repita a nova senha"
                    />
                    <button
                        type="button"
                        @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-700"
                        :aria-label="
                            showConfirm ? 'Ocultar senha' : 'Mostrar senha'
                        "
                    >
                        <svg
                            v-if="!showConfirm"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                            />
                        </svg>
                        <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path d="M3 3l18 18" />
                            <path
                                d="M10.73 5.08A9.99 9.99 0 0112 5c4.477 0 8.267 2.943 9.541 7a9.956 9.956 0 01-4.18 5.021M6.11 6.51A9.98 9.98 0 002.46 12C3.732 16.057 7.523 19 12 19c.65 0 1.29-.06 1.91-.175"
                            />
                            <path d="M14.12 14.12A3 3 0 019.88 9.88" />
                        </svg>
                    </button>
                </div>
                <InputError
                    :message="form.errors.password_confirmation"
                    class="mt-2"
                />
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">
                    Salvar alterações
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-emerald-700"
                    >
                        Senha atualizada com sucesso.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
