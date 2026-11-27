@if (session('success') || session('error'))
    @php
        $isError = session()->has('error');
        $message = session('error') ?? session('success');
    @endphp

    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4"
        class="fixed inset-x-4 top-20 z-50 mx-auto max-w-sm sm:inset-x-auto sm:right-6 sm:mx-0" role="status"
        aria-live="polite">
        <div
            class="flex items-start gap-3 rounded-xl border bg-white p-4 shadow-lg {{ $isError ? 'border-red-200' : 'border-brand/30' }}">
            <span
                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $isError ? 'bg-red-100 text-red-600' : 'bg-brand/15 text-brand-dark' }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"
                    stroke-linecap="round" stroke-linejoin="round">
                    @if ($isError)
                        <path d="M6 6l12 12M18 6 6 18" />
                    @else
                        <path d="m5 12 5 5 9-10" />
                    @endif
                </svg>
            </span>
            <p class="flex-1 text-sm">{{ $message }}</p>
            <button type="button" @click="show = false" aria-label="Tutup"
                class="text-muted transition hover:text-ink">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>
@endif
