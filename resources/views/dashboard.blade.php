<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }} <br>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-4">
                <div class="px-5 py-5 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <p class="font-semibold">Check-in Date:</p>
                        <div class="mt-2">
                            <x-text-input class="w-full md:w-56 h-auto p-2" type="date" name="check_in"/>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold">Check-out Date:</p>
                        <div class="mt-2">
                            <x-text-input class="w-full md:w-56 h-auto p-2" type="date" name="check_out"/>
                        </div>
                    </div>
                    <div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
