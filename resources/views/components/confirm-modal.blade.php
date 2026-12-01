@props([
    'action',
    'title',
    'label',
    'message' => null,
    'confirm' => 'Ya, lanjutkan',
    'cancel' => 'Batal',
    'variant' => 'brand', // brand atau danger
])

@php
    $danger = $variant === 'danger';

    $triggerClass = $danger ? 'border border-red-300 text-red-600 hover:bg-red-50' : 'bg-brand-dark text-white';

    $confirmClass = $danger ? 'bg-red-600 text-white hover:bg-red-700' : 'bg-brand-dark text-white hover:brightness-95';

    $iconClass = $danger ? 'bg-red-100 text-red-600' : 'bg-brand/15 text-brand-dark';
@endphp

<div x-data="{ open: false, loading: false }" x-init="$watch('open', value => { if (value) $nextTick(() => $refs.cancel.focus()) })" x-effect="document.body.classList.toggle('overflow-hidden', open)"
    @keydown.escape.window="open = false">

    <button type="button" @click="open = true"
        {{ $attributes->merge(['class' => 'w-full rounded-lg px-4 py-2.5 text-sm font-semibold transition active:scale-95 ' . $triggerClass]) }}>
        {{ $label }}
    </button>

    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[60] flex items-end justify-center p-4 sm:items-center" role="dialog" aria-modal="true"
        aria-label="{{ $title }}">

        <div class="absolute inset-0 bg-black/50" @click="open = false"></div>

        <form method="POST" action="{{ $action }}" @submit="loading = true"
            class="animate-fade-up relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            @csrf

            <div class="flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $iconClass }}">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        @if ($danger)
                            <path d="M12 9v4M12 17h.01" />
                            <path
                                d="M10.3 3.9 2.4 17.5a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z" />
                        @else
                            <circle cx="12" cy="12" r="9" />
                            <path d="m8.5 12.5 2.5 2.5 4.5-5" />
                        @endif
                    </svg>
                </span>

                <div class="min-w-0 flex-1">
                    <h3 class="text-lg font-bold">{{ $title }}</h3>

                    @if ($message)
                        <p class="mt-1 text-sm text-gray-600">{{ $message }}</p>
                    @endif

                    @if ($slot->isNotEmpty())
                        <div class="mt-4">{{ $slot }}</div>
                    @endif
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" x-ref="cancel" @click="open = false"
                    class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold transition hover:bg-gray-50 active:scale-95">
                    {{ $cancel }}
                </button>

                <button type="submit" :disabled="loading"
                    class="rounded-lg px-4 py-2.5 text-sm font-semibold transition active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 {{ $confirmClass }}">
                    <span x-text="loading ? 'Memproses…' : @js($confirm)"></span>
                </button>
            </div>
        </form>
    </div>
</div>
