<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Head, router, usePage, useForm } from "@inertiajs/vue3";
import { computed, ref, watch } from "vue";

const page = usePage();
const user = computed(() => page.props?.auth?.user ?? null);
const flash = computed(() => page.props.flash || {});
const errors = computed(() => page.props.errors || {});

const depositForm = useForm({ amount: "" });
const transferForm = useForm({ to_email: "", amount: "" });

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

const props = defineProps({
    balance_cents: Number,
    transactions: Array,
});

function centsToBRL(c) {
    const v = (c ?? 0) / 100;
    return v.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}

function makeUUID() {
    if (
        typeof crypto !== "undefined" &&
        typeof crypto.randomUUID === "function"
    )
        return crypto.randomUUID();
    if (
        typeof crypto !== "undefined" &&
        typeof crypto.getRandomValues === "function"
    ) {
        const b = new Uint8Array(16);
        crypto.getRandomValues(b);
        b[6] = (b[6] & 0x0f) | 0x40;
        b[8] = (b[8] & 0x3f) | 0x80;
        const h = [...b].map((v) => v.toString(16).padStart(2, "0")).join("");
        return `${h.slice(0, 8)}-${h.slice(8, 12)}-${h.slice(12, 16)}-${h.slice(
            16,
            20
        )}-${h.slice(20)}`;
    }
    return "id-" + Date.now() + "-" + Math.random().toString(16).slice(2);
}

const busy = ref(false);

async function post(url, data, { onSuccess } = {}) {
    busy.value = true;
    try {
        const idem = makeUUID();
        await router.post(
            url,
            { ...data, idempotency: idem },
            {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    onSuccess?.();
                },
                onError: (err) => {
                    console.error(err);
                },
            }
        );
    } finally {
        busy.value = false;
    }
}

const doDeposit = () => {
    busy.value = true;
    depositForm
        .transform((data) => ({ ...data, idempotency: makeUUID() }))
        .post(route("wallet.deposit"), {
            preserveScroll: true,
            onFinish: () => (busy.value = false),
            onSuccess: () => depositForm.reset(),
        });
};

const doTransfer = () => {
    busy.value = true;
    transferForm
        .transform((data) => ({ ...data, idempotency: makeUUID() }))
        .post(route("wallet.transfer"), {
            preserveScroll: true,
            onFinish: () => (busy.value = false),
            onSuccess: () => transferForm.reset(),
        });
};
const doReverse = (id) => post(route("wallet.reverse", id), {});

function formatType(type) {
    switch (type) {
        case "DEPOSIT":
            return "Depósito";
        case "TRANSFER":
            return "Transferência";
        case "REVERSAL":
            return "Estorno";
        default:
            return type;
    }
}

function formatDate(dateStr) {
    if (!dateStr) return "";
    const d = new Date(dateStr);
    return d.toLocaleString("pt-BR", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
}

function formatStatus(status) {
    const s = String(status || "").toUpperCase();
    switch (s) {
        case "COMPLETED":
            return "Concluído";
        case "PENDING":
            return "Pendente";
        case "FAILED":
            return "Falhou";
        case "REVERSED":
            return "Estornado";
        default:
            return status;
    }
}

function statusClass(status) {
    const s = String(status || "").toUpperCase();
    if (s === "COMPLETED") return "status status-ok";
    if (s === "REVERSED") return "status status-reversed";
    return "status status-warn";
}

function onlyDigits(str) {
    return (str || "").replace(/\D/g, "");
}
const nf2 = new Intl.NumberFormat("pt-BR", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});
function digitsToMasked(digits) {
    // "12" (centavos) => "0,12" | "1234" => "12,34"
    if (!digits) return "";
    const cents = digits.replace(/^0+/, "").padStart(3, "0");
    const int = cents.slice(0, -2);
    const frac = cents.slice(-2);
    return nf2.format(Number(int + "." + frac)); // "12,34" (sem "R$")
}

const depositAmountMasked = computed({
    get() {
        return digitsToMasked(depositForm.amount);
    },
    set(v) {
        depositForm.amount = onlyDigits(v);
    },
});

const transferAmountMasked = computed({
    get() {
        return digitsToMasked(transferForm.amount);
    },
    set(v) {
        transferForm.amount = onlyDigits(v);
    },
});

const canTransfer = computed(() => {
    const cents = Number(transferForm.amount || 0); // já são dígitos (centavos)
    return (
        cents > 0 &&
        cents <= (props.balance_cents ?? 0) &&
        !!transferForm.to_email
    );
});
</script>

<template>
    <AppLayout>
        <Head title="Minha Carteira" />
        <div
            class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-sky-50"
        >
            <div class="mx-auto max-w-6xl px-4 py-8 md:py-12">
                <div class="mb-6 flex items-center justify-between">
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
                                <rect
                                    x="3"
                                    y="6"
                                    width="18"
                                    height="12"
                                    rx="2"
                                />
                                <path d="M3 10h18M7 14h.01M11 14h6" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-semibold text-slate-900">
                                Minha Carteira
                            </h1>
                            <p class="text-sm text-slate-500">
                                Olá,
                                <span class="font-medium">{{
                                    user?.name ?? "usuário"
                                }}</span>
                                — gerencie seus depósitos e transferências.
                            </p>
                        </div>
                    </div>

                    <div
                        class="rounded-2xl border border-white/60 bg-white/80 px-5 py-3 shadow backdrop-blur"
                    >
                        <div class="text-xs text-slate-500">Saldo atual</div>
                        <div
                            class="text-2xl font-bold tracking-tight text-slate-900"
                        >
                            {{ centsToBRL(balance_cents) }}
                        </div>
                    </div>
                </div>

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
                                flash.error ? "Erro" : "Ok"
                            }}</span>
                            <span class="ml-1 whitespace-pre-wrap">
                                {{ flash.error ?? flash.success }}
                            </span>
                        </div>
                        <button
                            @click="closeToast"
                            class="ml-2 rounded-md px-2 py-1 text-sm hover:bg-black/5"
                        >
                            Fechar
                        </button>
                    </div>
                </transition>

                <div class="grid gap-6 md:grid-cols-2">
                    <div
                        class="group rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur transition hover:shadow-xl"
                    >
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Depósito
                            </h2>
                            <span
                                class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-700"
                                >Adicionar saldo</span
                            >
                        </div>

                        <div class="space-y-3">
                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400"
                                >
                                    R$
                                </span>
                                <input
                                    v-model="depositAmountMasked"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="100,00"
                                    class="w-full rounded-xl border border-slate-200 bg-white/70 pl-10 pr-3 py-2.5 text-slate-800 placeholder-slate-400 shadow-sm focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                                />
                            </div>

                            <button
                                :disabled="busy || !depositForm.amount"
                                @click="doDeposit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 px-4 py-2.5 font-medium text-white shadow hover:from-indigo-700 hover:to-sky-600 disabled:opacity-50"
                            >
                                <svg
                                    v-if="busy"
                                    class="mr-2 h-4 w-4 animate-spin"
                                    viewBox="0 0 24 24"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        stroke-opacity=".25"
                                        stroke-width="4"
                                        fill="none"
                                    />
                                    <path
                                        d="M22 12a10 10 0 0 1-10 10"
                                        stroke="currentColor"
                                        stroke-width="4"
                                        fill="none"
                                    />
                                </svg>
                                Depositar
                            </button>
                        </div>
                    </div>

                    <div
                        class="group rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur transition hover:shadow-xl"
                    >
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-slate-900">
                                Transferência
                            </h2>
                            <span
                                class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-medium text-indigo-700"
                                >Enviar para alguém</span
                            >
                        </div>

                        <div class="space-y-3">
                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"
                                >
                                    @
                                </span>
                                <input
                                    v-model="transferForm.to_email"
                                    type="email"
                                    placeholder="email@destinatario.com"
                                    class="w-full h-11 rounded-xl border border-slate-200 bg-white/70 pl-10 pr-3 text-slate-800 placeholder-slate-400 shadow-sm focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                                    :aria-invalid="!!errors.to_email"
                                />
                            </div>
                            <p
                                v-if="errors.to_email"
                                class="text-xs text-rose-600 mt-1"
                            >
                                {{ errors.to_email }}
                            </p>

                            <div class="relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400"
                                >
                                    R$
                                </span>
                                <input
                                    v-model="transferAmountMasked"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="50,00"
                                    class="w-full rounded-xl border border-slate-200 bg-white/70 pl-10 pr-3 py-2.5 text-slate-800 placeholder-slate-400 shadow-sm focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                                />
                            </div>

                            <button
                                :disabled="
                                    busy ||
                                    !transferForm.to_email ||
                                    !transferForm.amount ||
                                    !canTransfer
                                "
                                @click="doTransfer"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-4 py-2.5 font-medium text-white shadow hover:from-violet-700 hover:to-fuchsia-600 disabled:opacity-50"
                            >
                                <svg
                                    v-if="busy"
                                    class="mr-2 h-4 w-4 animate-spin"
                                    viewBox="0 0 24 24"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        stroke-opacity=".25"
                                        stroke-width="4"
                                        fill="none"
                                    />
                                    <path
                                        d="M22 12a10 10 0 0 1-10 10"
                                        stroke="currentColor"
                                        stroke-width="4"
                                        fill="none"
                                    />
                                </svg>
                                Transferir
                            </button>
                            <p
                                v-if="
                                    transferForm.amount &&
                                    Number(transferForm.amount) >
                                        (props.balance_cents ?? 0)
                                "
                                class="text-xs text-rose-600 mt-1"
                            >
                                Saldo insuficiente para esta transferência.
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    class="mt-8 rounded-2xl border border-white/60 bg-white/80 p-6 shadow-lg backdrop-blur"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Últimas transações
                        </h2>
                        <span class="text-xs text-slate-500"
                            >mostrando até 20 registros</span
                        >
                    </div>

                    <div
                        class="overflow-hidden rounded-xl border border-slate-200"
                    >
                        <table class="min-w-full bg-white/70 text-sm">
                            <thead class="bg-slate-50/80 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3 text-left">ID</th>
                                    <th class="px-4 py-3 text-left">Tipo</th>
                                    <th class="px-4 py-3 text-left">Direção</th>
                                    <th class="px-4 py-3 text-left">Valor</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-left">Data</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="t in transactions"
                                    :key="t.id"
                                    class="border-t border-slate-200/70 hover:bg-slate-50/50"
                                >
                                    <td class="px-4 py-3">{{ t.id }}</td>
                                    <td class="px-4 py-3">
                                        <span
                                            :class="{
                                                'badge badge-green':
                                                    t.type === 'DEPOSIT',
                                                'badge badge-blue':
                                                    t.type === 'TRANSFER',
                                                'badge badge-gray':
                                                    t.type === 'REVERSAL',
                                            }"
                                        >
                                            {{ formatType(t.type) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            :class="
                                                t.direction === 'IN'
                                                    ? 'text-emerald-700'
                                                    : 'text-rose-700'
                                            "
                                        >
                                            {{
                                                t.direction === "IN"
                                                    ? "Entrada"
                                                    : "Saída"
                                            }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-4 py-3 font-medium text-slate-900"
                                    >
                                        {{ centsToBRL(t.amount_cents) }}
                                    </td>
                                    <span :class="statusClass(t.status)">
                                        {{ formatStatus(t.status) }}
                                    </span>
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ formatDate(t.created_at) }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <button
                                            v-if="t.can_reverse"
                                            :disabled="busy"
                                            @click="doReverse(t.id)"
                                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-100 disabled:opacity-50"
                                        >
                                            Reverter
                                        </button>
                                    </td>
                                </tr>

                                <tr v-if="!transactions?.length">
                                    <td
                                        colspan="7"
                                        class="px-4 py-10 text-center text-slate-500"
                                    >
                                        Ainda não há transações. Faça um
                                        depósito ou uma transferência para
                                        começar.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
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
.badge {
    @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium;
}
.badge-green {
    @apply bg-emerald-100 text-emerald-700;
}
.badge-blue {
    @apply bg-indigo-100 text-indigo-700;
}
.badge-gray {
    @apply bg-slate-200 text-slate-700;
}

.status {
    @apply inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium;
}
.status-ok {
    @apply bg-emerald-100 text-emerald-700;
}
.status-warn {
    @apply bg-amber-100 text-amber-800;
}
.status-reversed {
    @apply bg-slate-200 text-slate-700;
}
</style>
