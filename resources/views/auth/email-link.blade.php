<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and we will send you a login link')" />

        @if (session('status'))
            <div class="rounded-md bg-green-50 dark:bg-green-900/20 p-4 text-sm text-green-700 dark:text-green-300">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.send') }}" class="flex flex-col gap-6" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <flux:input name="email" :label="__('Email address')" :value="old('email')" type="email" required autofocus autocomplete="email" placeholder="email@example.com" />
            <flux:button variant="primary" type="submit" class="w-full" x-bind:disabled="loading">
                <span x-show="!loading">{{ __('Send login link') }}</span>
                <span x-show="loading">{{ __('Sending...') }}</span>
            </flux:button>
        </form>
    </div>
</x-layouts::auth>