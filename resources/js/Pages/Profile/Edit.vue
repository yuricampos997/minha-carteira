<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import DeleteUserForm from "./Partials/DeleteUserForm.vue";
import UpdatePasswordForm from "./Partials/UpdatePasswordForm.vue";
import UpdateProfileInformationForm from "./Partials/UpdateProfileInformationForm.vue";
import { Head, usePage } from "@inertiajs/vue3";
import { computed, ref, watch } from "vue";

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});

const page = usePage();
const user = computed(() => page.props?.auth?.user ?? null);

const flash = computed(() => page.props.flash || {});
const showToast = ref(false);
let toastTimer = null;

watch(
    flash,
    (val) => {
        const hasMsg = !!(val?.success || val?.error);
        if (!hasMsg) return;
        showToast.value = true;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => (showToast.value = false), 4000);
    },
    { immediate: true }
);

const closeToast = () => {
    showToast.value = false;
    clearTimeout(toastTimer);
};
</script>

<template>
    <AppLayout>
        <Head title="Perfil" />
        <div
            class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-sky-50"
        >
            <div class="mx-auto max-w-6xl px-4 py-8 md:py-12">
                <transition name="fade">
                    <div
                        v-if="showToast && (flash.success || flash.error)"
                        class="mb-6 flex items-start gap-3 rounded-xl border px-4 py-3 shadow backdrop-blur"
                        :class="
                            flash.error
                                ? 'border-rose-200 bg-rose-50/90 text-rose-800'
                                : 'border-emerald-200 bg-emerald-50/90 text-emerald-800'
                        "
                    >
                        <div class="mt-0.5">
                            <svg
                                v-if="!flash.error"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                            >
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <path d="M22 4 12 14.01l-3-3" />
                            </svg>
                            <svg
                                v-else
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                            >
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4" />
                                <path d="M12 16h.01" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span class="font-medium">{{
                                flash.error ? "Erro" : "Sucesso"
                            }}</span>
                            <span class="ml-1 whitespace-pre-wrap">{{
                                flash.error ?? flash.success
                            }}</span>
                        </div>
                        <button
                            @click="closeToast"
                            class="ml-2 rounded-md px-2 py-1 text-sm hover:bg-black/5"
                        >
                            Fechar
                        </button>
                    </div>
                </transition>

                <div
                    class="mb-8 flex flex-wrap items-center justify-between gap-4"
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
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-semibold text-slate-900">
                                Perfil
                            </h1>
                            <p class="text-sm text-slate-500">
                                Gerencie suas informações de conta e segurança.
                            </p>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl border border-white/60 bg-white/80 px-5 py-3 shadow backdrop-blur"
                    >
                        <div class="text-xs text-slate-500">Usuário</div>
                        <div class="text-sm font-medium text-slate-900">
                            {{ user?.name }} • {{ user?.email }}
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <section
                        class="rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur"
                    >
                        <header class="mb-5 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Informações pessoais
                            </h2>
                            <span
                                class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-700"
                                >Dados</span
                            >
                        </header>

                        <UpdateProfileInformationForm
                            :must-verify-email="props.mustVerifyEmail"
                            :status="props.status"
                            class="max-w-none"
                        />
                    </section>

                    <section
                        class="rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur"
                    >
                        <header class="mb-5 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Segurança
                            </h2>
                            <span
                                class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700"
                                >Senha</span
                            >
                        </header>

                        <UpdatePasswordForm class="max-w-none" />
                    </section>
                </div>

                <p class="mt-8 text-center text-xs text-slate-500">
                    Dica: mantenha seus dados sempre atualizados para garantir
                    segurança e melhor experiência.
                </p>
            </div>
        </div>
    </AppLayout>
</template>

<style>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s, transform 0.2s;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}
</style>
