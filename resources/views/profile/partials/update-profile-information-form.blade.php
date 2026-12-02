<section>
    <header>
        <h2 class="text-lg font-semibold text-[#10241A] dark:text-[#EBE5DC]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/85">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" class="font-semibold text-[#10241A] dark:text-[#EBE5DC]" />
            <x-text-input id="name" name="name" type="text"
                class="mt-1 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 text-[#10241A] shadow-sm transition focus:border-[#d94e1f] focus:outline-none focus:ring-0 dark:border-[#EBE5DC]/25 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#8FB996]"
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="font-semibold text-[#10241A] dark:text-[#EBE5DC]" />
            <x-text-input id="email" name="email" type="email"
                class="mt-1 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 text-[#10241A] shadow-sm transition focus:border-[#d94e1f] focus:outline-none focus:ring-0 dark:border-[#EBE5DC]/25 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#8FB996]"
                :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-[#10241A] dark:text-[#EBE5DC]">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                            class="rounded-md text-sm font-semibold text-[#1B3B2B]/85 underline transition hover:text-[#d94e1f] focus:outline-none dark:text-[#EBE5DC]/85 dark:hover:text-[#FF6B35]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-semibold text-emerald-800 dark:text-[#8FB996]">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" :value="__('Teléfono / Bizum')" class="font-semibold text-[#10241A] dark:text-[#EBE5DC]" />
            <x-text-input id="phone" name="phone" type="tel"
                class="mt-1 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 text-[#10241A] placeholder-[#1B3B2B]/50 shadow-sm transition focus:border-[#d94e1f] focus:outline-none focus:ring-0 dark:border-[#EBE5DC]/25 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#8FB996]"
                :value="old('phone', $user->phone)" autocomplete="tel" placeholder="Ej. 600 123 456" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="rounded-full bg-[#FF6B35] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#e05a2b] focus:outline-none focus:ring-0">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[#10241A]/85 dark:text-[#EBE5DC]/85">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>