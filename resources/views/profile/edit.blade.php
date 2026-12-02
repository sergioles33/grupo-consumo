<x-app-layout>
    <x-slot name="header">
        <h2
            class="px-12 text-center text-2xl font-bold leading-tight tracking-tight text-[#10241A] dark:text-[#EBE5DC] sm:px-0 sm:text-3xl md:text-4xl">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#DFD6C7] py-12 transition-colors duration-300 dark:bg-[#0B1912]">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div
                class="rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-4 shadow-sm transition-colors duration-300 dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">
                <div class="max-w-xl text-[#10241A] dark:text-[#EBE5DC]">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div
                class="rounded-3xl border border-[#10241A]/25 bg-[#F7F3EC] p-4 shadow-sm transition-colors duration-300 dark:border-[#EBE5DC]/15 dark:bg-[#163023] sm:p-8">
                <div class="max-w-xl text-[#10241A] dark:text-[#EBE5DC]">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div
                class="rounded-3xl border border-red-700/35 bg-[#F7F3EC] p-4 shadow-sm transition-colors duration-300 dark:border-red-400/30 dark:bg-[#163023] sm:p-8">
                <div class="max-w-xl text-[#10241A] dark:text-[#EBE5DC]">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>