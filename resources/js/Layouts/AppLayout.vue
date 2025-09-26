<script setup>
import { Link, router, usePage } from "@inertiajs/vue3";
import { computed, ref, onMounted, onBeforeUnmount } from "vue";

const page = usePage();
const user = computed(() => page.props?.auth?.user ?? null);
const mobileOpen = ref(false);
const userOpen = ref(false);


function onKey(e) {
    if (e.key === "Escape") {
        userOpen.value = false;
        mobileOpen.value = false;
    }
}
onMounted(() => window.addEventListener("keydown", onKey));
onBeforeUnmount(() => window.removeEventListener("keydown", onKey));

function logout() {
    router.post(route("logout"));
}

const isActive = (path) => page.url.startsWith(path);


const initials = computed(() => {
    const n = user.value?.name || "";
    const parts = n.trim().split(/\s+/);
    if (!parts.length) return "U";
    return (parts[0][0] || "") + (parts[parts.length - 1]?.[0] || "");
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-50">
        
        <nav class="sticky top-0 z-40 backdrop-blur bg-white/80">
            
            <div
                class="h-px w-full bg-gradient-to-r from-indigo-300/60 via-sky-300/60 to-indigo-300/60"
            ></div>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-20 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-indigo-600 to-sky-500 text-white shadow-lg"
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
                        <Link
                            href="/"
                            class="text-xl font-semibold tracking-tight text-slate-900"
                        >
                            Minha Carteira
                        </Link>
                    </div>

                    <div class="hidden md:flex items-center gap-6">
                        <Link
                            href="/wallet"
                            class="relative px-2 py-2 text-sm font-medium transition"
                            :class="
                                isActive('/wallet')
                                    ? 'text-indigo-700'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                        >
                            Carteira
                            <span
                                v-if="isActive('/wallet')"
                                class="absolute inset-x-0 -bottom-2 h-0.5 rounded-full bg-gradient-to-r from-indigo-600 to-sky-500"
                            />
                        </Link>

                        <Link
                            href="/profile"
                            class="relative px-2 py-2 text-sm font-medium transition"
                            :class="
                                isActive('/profile')
                                    ? 'text-indigo-700'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                        >
                            Perfil
                            <span
                                v-if="isActive('/profile')"
                                class="absolute inset-x-0 -bottom-2 h-0.5 rounded-full bg-gradient-to-r from-indigo-600 to-sky-500"
                            />
                        </Link>
                    </div>

                    <div class="hidden md:flex items-center gap-4">
                        <div class="text-right mr-1">
                            <div class="text-xs text-slate-500 leading-4">
                                Logado como
                            </div>
                            <div
                                class="text-sm font-medium text-slate-900 truncate max-w-[180px]"
                            >
                                {{ user?.name || "Usuário" }}
                            </div>
                        </div>

                        <div class="relative">
                            <button
                                @click="userOpen = !userOpen"
                                class="flex items-center gap-2 rounded-xl border border-white/60 bg-white/80 px-3 py-2 shadow-sm hover:shadow transition"
                            >
                                <div
                                    class="grid h-8 w-8 place-items-center rounded-lg bg-slate-800 text-white text-xs font-semibold"
                                >
                                    {{ initials }}
                                </div>
                                <svg
                                    class="h-4 w-4 text-slate-600"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.186l3.71-3.955a.75.75 0 011.08 1.04l-4.24 4.52a.75.75 0 01-1.08 0l-4.24-4.52a.75.75 0 01.02-1.06z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>

                            <transition
                                enter-active-class="transition transform ease-out duration-100"
                                enter-from-class="opacity-0 -translate-y-1"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition transform ease-in duration-100"
                                leave-from-class="opacity-100 translate-y-0"
                                leave-to-class="opacity-0 -translate-y-1"
                            >
                                <div
                                    v-if="userOpen"
                                    @click.outside="userOpen = false"
                                    class="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200/70 bg-white shadow-lg ring-1 ring-black/5"
                                >
                                    <div class="px-4 py-3">
                                        <div class="text-xs text-slate-500">
                                            Conta
                                        </div>
                                        <div
                                            class="truncate text-sm font-medium text-slate-900"
                                        >
                                            {{ user?.email }}
                                        </div>
                                    </div>
                                    <div class="h-px bg-slate-100"></div>
                                    <div class="py-1">
                                        <Link
                                            href="/wallet"
                                            class="block px-4 py-2 text-sm hover:bg-slate-50"
                                            :class="
                                                isActive('/wallet')
                                                    ? 'text-indigo-700 font-medium'
                                                    : 'text-slate-700'
                                            "
                                            @click="userOpen = false"
                                        >
                                            Ir para a Carteira
                                        </Link>
                                        <Link
                                            href="/profile"
                                            class="block px-4 py-2 text-sm hover:bg-slate-50"
                                            :class="
                                                isActive('/profile')
                                                    ? 'text-indigo-700 font-medium'
                                                    : 'text-slate-700'
                                            "
                                            @click="userOpen = false"
                                        >
                                            Editar Perfil
                                        </Link>
                                    </div>
                                    <div class="h-px bg-slate-100"></div>
                                    <button
                                        @click="logout"
                                        class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-rose-700 hover:bg-rose-50"
                                    >
                                        <svg
                                            class="h-4 w-4"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                        >
                                            <path
                                                d="M15 12H3"
                                                stroke-width="2"
                                            />
                                            <path
                                                d="M7 16l-4-4 4-4"
                                                stroke-width="2"
                                            />
                                            <path
                                                d="M21 19V5a2 2 0 0 0-2-2h-6"
                                                stroke-width="2"
                                            />
                                        </svg>
                                        Sair
                                    </button>
                                </div>
                            </transition>
                        </div>
                    </div>

                    <div class="md:hidden">
                        <button
                            @click="mobileOpen = !mobileOpen"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-slate-700 shadow-sm hover:bg-slate-50"
                            :aria-expanded="mobileOpen"
                            aria-controls="mobile-menu"
                        >
                            <svg
                                v-if="!mobileOpen"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                fill="none"
                                stroke-width="2"
                            >
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg
                                v-else
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                fill="none"
                                stroke-width="2"
                            >
                                <path d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <transition
                enter-active-class="transition ease-out duration-150"
                enter-from-class="opacity-0 -translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition ease-in duration-150"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-2"
            >
                <div
                    v-if="mobileOpen"
                    id="mobile-menu"
                    class="md:hidden border-t border-slate-200 bg-white"
                >
                    <div class="space-y-1 px-4 py-4">
                        <Link
                            href="/wallet"
                            class="block rounded-lg px-3 py-2 text-sm font-medium"
                            :class="
                                isActive('/wallet')
                                    ? 'bg-indigo-50 text-indigo-700'
                                    : 'text-slate-700 hover:bg-slate-50'
                            "
                            @click="mobileOpen = false"
                        >
                            Carteira
                        </Link>
                        <Link
                            href="/profile"
                            class="block rounded-lg px-3 py-2 text-sm font-medium"
                            :class="
                                isActive('/profile')
                                    ? 'bg-indigo-50 text-indigo-700'
                                    : 'text-slate-700 hover:bg-slate-50'
                            "
                            @click="mobileOpen = false"
                        >
                            Perfil
                        </Link>

                        <div class="h-px bg-slate-100 my-2"></div>

                        <div class="px-3 py-2 text-xs text-slate-500">
                            {{ user?.name }} • {{ user?.email }}
                        </div>

                        <button
                            @click="logout"
                            class="mt-1 inline-flex w-full items-center justify-center rounded-lg bg-rose-600 px-3 py-2 text-sm font-medium text-white hover:bg-rose-700"
                        >
                            Sair
                        </button>
                    </div>
                </div>
            </transition>
        </nav>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="bg-gray-100 text-center py-5 text-sm text-gray-500">
            © {{ new Date().getFullYear() }} Minha Carteira
        </footer>
    </div>
</template>
