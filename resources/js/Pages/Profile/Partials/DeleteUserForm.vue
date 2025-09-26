<script setup>
import DangerButton from "@/Components/DangerButton.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import Modal from "@/Components/Modal.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { useForm } from "@inertiajs/vue3";
import { nextTick, ref } from "vue";

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);
const showPassword = ref(false);

const form = useForm({
    password: "",
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route("profile.destroy"), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
    showPassword.value = false;
};
</script>

<template>
    <section
        class="rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur space-y-4"
    >
        <header>
            <h2 class="text-lg font-semibold text-rose-700">Encerrar conta</h2>
            <p class="mt-1 text-sm text-rose-800/90">
                Ao excluir sua conta, todos os dados associados serão removidos
                <span class="font-medium">permanentemente</span>. Faça download
                de qualquer informação que deseje manter antes de prosseguir.
            </p>
        </header>

        <DangerButton @click="confirmUserDeletion">
            Excluir minha conta
        </DangerButton>
    </section>

    <Modal :show="confirmingUserDeletion" @close="closeModal">
        <div class="p-6">
            <div class="mb-3 flex items-start gap-3">
                <div
                    class="grid h-9 w-9 place-items-center rounded-xl bg-rose-600 text-white"
                >
                    <svg
                        viewBox="0 0 24 24"
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                        <path
                            d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3l-8.47-14.14a2 2 0 0 0-3.42 0Z"
                        />
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Tem certeza de que deseja excluir sua conta?
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Esta ação é irreversível. Para confirmar, informe sua
                        senha.
                    </p>
                </div>
            </div>

            <div class="mt-6">
                <InputLabel for="password" value="Senha" class="sr-only" />

                <div class="relative">
                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        class="mt-1 block w-full pr-12"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        @keyup.enter="deleteUser"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-700"
                        :aria-label="
                            showPassword ? 'Ocultar senha' : 'Mostrar senha'
                        "
                    >
                        <svg
                            v-if="!showPassword"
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

            <div class="mt-6 flex justify-end gap-3">
                <SecondaryButton @click="closeModal">
                    Cancelar
                </SecondaryButton>

                <DangerButton
                    class="ms-1"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing || !form.password"
                    @click="deleteUser"
                >
                    Excluir conta
                </DangerButton>
            </div>
        </div>
    </Modal>
</template>
