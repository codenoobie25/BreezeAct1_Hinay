<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    Welcome to Namis Booking List! <br>
                    Here are the current bookings:<br> 
                    
                    <div class="p-6 border border-info rounded">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Booking 1
                        </h2>
                        <p>Customer: John Doe</p>
                        <p>Room: Room 1</p>
                        <p>Check-in: 2024-07-01</p>
                        <p>Check-out: 2024-07-05</p>
                    </div> <br>
                    <div class="p-6 border border-info rounded">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Booking 2
                        </h2>
                        <p>Customer: Jane Smith</p>
                        <p>Room: Room 2</p>
                        <p>Check-in: 2024-07-10</p>
                        <p>Check-out: 2024-07-15</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-primary-button onclick="window.location='{{ route('dashboard') }}'" class="mx-3">
        Go Back
    </x-primary-button>
</x-app-layout>
