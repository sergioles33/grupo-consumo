<section>
    <header>
        <h2 class="text-lg font-semibold text-[#10241A] dark:text-[#EBE5DC]">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-[#1B3B2B]/85 dark:text-[#EBE5DC]/85">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')"
                class="font-semibold text-[#10241A] dark:text-[#EBE5DC]" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="mt-1 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 text-[#10241A] shadow-sm transition focus:border-[#d94e1f] focus:outline-none focus:ring-0 dark:border-[#EBE5DC]/25 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#8FB996]"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')"
                class="font-semibold text-[#10241A] dark:text-[#EBE5DC]" />
            <x-text-input id="update_password_password" name="password" type="password"
                class="mt-1 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 text-[#10241A] shadow-sm transition focus:border-[#d94e1f] focus:outline-none focus:ring-0 dark:border-[#EBE5DC]/25 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#8FB996]"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')"
                class="font-semibold text-[#10241A] dark:text-[#EBE5DC]" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="mt-1 block w-full rounded-xl border border-[#10241A]/25 bg-[#EAE2D3]/70 text-[#10241A] shadow-sm transition focus:border-[#d94e1f] focus:outline-none focus:ring-0 dark:border-[#EBE5DC]/25 dark:bg-[#10241A] dark:text-[#EBE5DC] dark:focus:border-[#8FB996]"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="rounded-full bg-[#FF6B35] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#e05a2b] focus:outline-none focus:ring-0">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[#10241A]/85 dark:text-[#EBE5DC]/85"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>