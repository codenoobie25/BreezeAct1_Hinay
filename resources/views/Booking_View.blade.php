<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    Welcome to Namis Booking! <br>
                    Book your stay with us!<br> 
                    
                    <div class="p-6 border border-info rounded">
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Booking Form
                        </h2>
                        <form method="POST" action="unknown">
                            @csrf
                            <x-text-input id="customer_name" class="block mt-1 w-full" type="text" name="customer_name" required autofocus autocomplete="name" />
                            <p class="font-semibold text-md">Customer Email:</p>
                            <x-text-input id="customer_email" class="block mt-1 w-full" type="email" name="customer_email" required autofocus autocomplete="email" />
                            <p class="font-semibold text-md">Customer Phone:</p>
                            <x-text-input id="customer_phone" class="block mt-1 w-full" type="text" name="customer_phone" required autofocus autocomplete="phone" />
                            <div x-data="{ roomType: 'Select room type' }" class="mt-3">
                                <p class="font-semibold text-md">Room Type:</p>

                                <x-dropdown align="left" width="48">
                                    <x-slot name="trigger">
                                        <button type="button"
                                            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            <span x-text="roomType"></span>
                                            <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.118l3.71-3.89a.75.75 0 111.08 1.04l-4.24 4.45a.75.75 0 01-1.08 0l-4.24-4.45a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <button type="button" @click="roomType = 'Single'" class="block w-full px-4 py-2 text-start text-sm hover:bg-gray-100">Single</button>
                                        <button type="button" @click="roomType = 'Double'" class="block w-full px-4 py-2 text-start text-sm hover:bg-gray-100">Double</button>
                                        <button type="button" @click="roomType = 'Suite'" class="block w-full px-4 py-2 text-start text-sm hover:bg-gray-100">Suite</button>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                            <p class="font-semibold text-md mt-3">Check-in Date:</p>
                            <x-text-input id="checkin_date" class="block mt-1 w-full" type="date" name="checkin_date" required />
                            <p class="font-semibold text-md mt-3">Check-out Date:</p>
                            <x-text-input id="checkout_date" class="block mt-1 w-full" type="date" name="checkout_date" required /> <br>
                            <x-primary-button onclick="window.location='{{ route('dashboard') }}'">
                                Book Now
                            </x-primary-button>
                        </form>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    <x-primary-button onclick="window.location='{{ route('dashboard') }}'" class="mx-3">
        Go Back
    </x-primary-button>
</x-app-layout>
