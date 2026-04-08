<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rooms') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    Welcome to Namis Rooms! <br>
                    Find your perfect stay!<br> 
                    
                    <div class="p-6 border border-info rounded">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Room 1
                        </h2>
                        <p>Price: ₱250/night</p>
                        <p>Features: Free Wi-Fi, Air Conditioning, Ocean View</p>
                        <x-primary-button onclick="window.location='{{ route('dashboard') }}'">
                            Book Now
                        </x-primary-button>
                    </div> <br>
                    <div class="p-6 border border-info rounded">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Room 2
                        </h2>
                        <p>Price: ₱300/night</p>
                        <p>Features: Free Wi-Fi, Air Conditioning, City View</p>
                        <x-primary-button onclick="window.location='{{ route('dashboard') }}'">
                            Book Now
                        </x-primary-button>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <x-primary-button onclick="window.location='{{ route('dashboard') }}'" class="mx-3">
        Go Back
    </x-primary-button>
</x-app-layout>