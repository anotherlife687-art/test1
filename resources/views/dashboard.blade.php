<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        <h5 class="font-reguler text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __( Auth::user()->name ) }}
        </h5>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ 'Haloo selamat datang ' . Auth::user()->name . '!' }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
