<x-layouts::auth :title="__('Email verification')">
    <div class="mt-4 flex flex-col gap-6">
        <flux:text class="text-center">
            {{ __('Please verify your email address. We will send a login link to :email — opening it verifies your email.', ['email' => auth()->user()->email]) }}
        </flux:text>

        @if (session('status'))
            <flux:text class="text-center font-medium dark:text-green-400! text-green-600!">
                {{ session('status') }}
            </flux:text>
        @endif

        @error('email')
            <flux:text class="text-center font-medium text-red-600! dark:text-red-400!">
                {{ $message }}
            </flux:text>
        @enderror

        <div class="flex flex-col items-center justify-between space-y-3">
            <form method="POST" action="{{ route('login.send') }}">
                @csrf
                <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                <flux:button type="submit" variant="primary" class="w-full">
                    {{ __('Send verification link') }}
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="text-sm cursor-pointer" data-test="logout-button">
                    {{ __('Log out') }}
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
