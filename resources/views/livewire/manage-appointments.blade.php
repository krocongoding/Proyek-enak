<div>
    <div>
        <div class="flex justify-between mx-7">
            <h2 class="text-2xl font-bold">

                @if ($selectFilter == 'upcoming')
                        Upcoming
                @elseif ($selectFilter == 'confirmed')
                        Confirmed
                @elseif ($selectFilter == 'previous')
                        Previous
                @elseif ($selectFilter == 'cancelled')
                        Cancelled
                @endif



                Appointments</h2>

{{--            <x-button wire:click="confirmAppointmentAdd"  class="px-5 py-2 text-white bg-pink-500 rounded-md hover:bg--600">--}}
{{--                Create--}}
{{--            </x-button>--}}
        </div>
        <div class="mt-4">
            @if (session()->has('message'))
                <div class="px-4 py-2 text-white bg-green-500 rounded-md">
                    {{ session('message') }}
                </div>
            @endif
        </div>

        <div class="overflow-auto rounded-lg border border-gray-200 shadow-md m-5">

            <div class="w-full m-4 flex">

                <div class="w-1/2 mx-2">
                    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only ">Search</label>
                    <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only ">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="search" wire:model="search" id="default-search" name="search" class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" placeholder="Search Appointments...">
                        <button type="submit" class="text-white absolute right-2.5 bottom-2.5 bg-pink-600 hover:bg-pink-700 focus:ring-4 focus:outline-none focus:ring-pink-300 font-medium rounded-lg text-sm px-4 py-2">Search</button>
                    </div>
                </div>

                <select class="border text-gray-900  border-gray-300 rounded-lg" wire:model="selectFilter" >
                    <option value="upcoming">Upcoming</option>
                    <option value="previous">Previous</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="confirmed">Confirmed</option>
                </select>

                @if(auth()->user()->role->name == 'Admin' && $selectFilter == 'upcoming' && count($selectedAppointments) > 0)
                    <div class="ml-4">
                        <x-button class="px-5 py-2 text-white bg-green-600 rounded-md hover:bg-green-700" wire:click="confirmBulkConfirmation" wire:loading.attr="disabled">
                            {{ __('Confirm Selected') }} ({{ count($selectedAppointments) }})
                        </x-button>
                    </div>
                @endif



            </div>

            <table class="w-full border-collapse bg-white text-left text-sm text-gray-500 overflow-x-scroll min-w-screen">
                <thead class="bg-gray-50">
                <tr>
                    @if(auth()->user()->role->name == 'Admin' && $selectFilter == 'upcoming')
                        <th scope="col" class="pl-6 py-4 font-medium text-gray-900">
                            <input type="checkbox" wire:model="selectAll" class="rounded border-gray-300 text-pink-600 shadow-sm focus:border-pink-300 focus:ring focus:ring-pink-200 focus:ring-opacity-50">
                        </th>
                    @endif
                    <th scope="col" class="pl-6 py-4 font-medium text-gray-900">Code</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Service</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Date</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Time Slot</th>
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Seat</th>
                    @if(auth()->user()->role->name == 'Customer')
                        <th scope="col" class="px-4 py-4 font-medium text-gray-900">Address</th>

                    @elseif (auth()->user()->role->name  == 'Admin' || auth()->user()->role->name  == 'Employee')

                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Customer</th>
                        <th scope="col" class="px-4 py-4 font-medium text-gray-900">Contact No</th>
                        <th scope="col" class="px-4 py-4 font-medium text-gray-900">Email</th>
                    @endif
                    <th scope="col" class="px-4 py-4 font-medium text-gray-900">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                @if($appointments->count() == 0)
                    <tr class="hover:bg-gray-50 text-center">
                        <td class="pl-6 py-4  max-w-0
                        " colspan="9">No Appointments Found</td>
                    </tr>
                @else
                @foreach ($appointments as $appointment)
                    <tr class="hover:bg-gray-50">
                        @if(auth()->user()->role->name == 'Admin' && $selectFilter == 'upcoming')
                            <td class="pl-6 py-4 max-w-0">
                                @if($appointment->status == 1)
                                    <input type="checkbox" wire:model="selectedAppointments" value="{{ $appointment->id }}" class="rounded border-gray-300 text-pink-600 shadow-sm focus:border-pink-300 focus:ring focus:ring-pink-200 focus:ring-opacity-50">
                                @endif
                            </td>
                        @endif
                        <td class="pl-6 py-4  max-w-0">{{ $appointment->appointment_code }}</td>

                        <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->service->name}}</td>
                        <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->date}}</td>
                        <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->timeSlot->start_time }} - {{  $appointment->timeSlot->end_time }}</td>
                        <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->location->name}}</td>

                        @if(auth()->user()->role->name == 'Customer')
                            <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->location->address}}</td>

                        @elseif (auth()->user()->role->name == 'Admin' || auth()->user()->role->name == 'Employee')
                            <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->user->name}}</td>
                            <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->user->phone_number}}</td>
                            <td class="px-6 py-4 max-w-xs font-medium text-gray-700">{{ $appointment->user->email}}</td>
                        @endif

                        <td>
                            <div class="flex gap-1 mt-5">
{{--                                <x-button wire:click="confirmAppointmentEdit({{ $appointment->id }})" wire:loading.attr="disabled">--}}
{{--                                    {{ __('Edit') }}--}}
{{--                                </x-button>--}}


                                @if ($selectFilter == 'upcoming')
                                    @if(auth()->user()->role->name == 'Admin')
                                        @if($appointment->status == 1)
                                            <x-button class="px-5 py-2 text-white bg-green-600 rounded-md hover:bg-green-700" wire:click="confirmAppointmentConfirmation({{ $appointment->id }})" wire:loading.attr="disabled">
                                                {{ __('Confirm') }}
                                            </x-button>
                                        @endif
                                    @endif

                                    <x-danger-button wire:click="confirmAppointmentCancellation({{ $appointment->id }})" wire:loading.attr="disabled">
                                        {{ __('Cancel') }}
                                    </x-danger-button>
                                @endif



                            </div>
                        </td>
                    </tr>
                @endforeach
                @endif

                </tbody>
            </table>
            <div class="p-5">
                {{ $appointments->links() }}
            </div>



            <x-dialog-modal wire:model="confirmingAppointmentConfirmation">
                <x-slot name="title">
                    {{ __('Confirm Appointment') }}
                </x-slot>

                <x-slot name="content">
                    {{ __('Are you sure you want to confirm this appointment?') }}
                </x-slot>

                <x-slot name="footer">
                    <div class="flex gap-3">
                        <x-secondary-button wire:click="$set('confirmingAppointmentConfirmation', false)" wire:loading.attr="disabled">
                            {{ __('Back') }}
                        </x-secondary-button>

                        <x-button class="px-5 py-2 text-white bg-green-600 rounded-md hover:bg-green-700" wire:click="confirmAppointmentConfirmationAction" wire:loading.attr="disabled">
                            {{ __('Confirm') }}
                        </x-button>
                    </div>
                </x-slot>
            </x-dialog-modal>

            <x-dialog-modal wire:model="confirmingBulkConfirmation">
                <x-slot name="title">
                    {{ __('Confirm Multiple Appointments') }}
                </x-slot>

                <x-slot name="content">
                    {{ __('Are you sure you want to confirm') }} <strong>{{ count($selectedAppointments) }}</strong> {{ __('appointments?') }}
                    <br><br>
                    {{ __('The customer will receive a single email with all confirmed appointment details.') }}
                </x-slot>

                <x-slot name="footer">
                    <div class="flex gap-3">
                        <x-secondary-button wire:click="$set('confirmingBulkConfirmation', false)" wire:loading.attr="disabled">
                            {{ __('Back') }}
                        </x-secondary-button>

                        <x-button class="px-5 py-2 text-white bg-green-600 rounded-md hover:bg-green-700" wire:click="confirmSelectedAppointmentsAction" wire:loading.attr="disabled">
                            {{ __('Confirm All') }}
                        </x-button>
                    </div>
                </x-slot>
            </x-dialog-modal>

            <x-dialog-modal wire:model="confirmingAppointmentCancellation">

                <x-slot name="title">
                    {{ __('Cancel Appointment') }}
                </x-slot>

                <x-slot name="content">
                    {{ __('Are you sure you want to cancel the appointment?') }}

                </x-slot>

                <x-slot name="footer">
                    <div class="flex gap-3">
                        <x-secondary-button wire:click="$set('confirmingAppointmentCancellation', false)" wire:loading.attr="disabled">
                            {{ __('Back') }}
                        </x-secondary-button>

                        <x-danger-button wire:click="cancelAppointment({{ $confirmingAppointmentCancellation }})" wire:loading.attr="disabled">
                            {{ __('Cancel') }}
                        </x-danger-button>
                    </div>

                </x-slot>
            </x-dialog-modal>
{{--            <x-dialog-modal wire:model="confirmingAppointmentAdd">--}}
{{--                <x-slot name="title">--}}
{{--                    {{ isset($this->appointment->id) ? 'Edit Appointment' : 'Add Appointment' }}--}}
{{--                </x-slot>--}}

{{--                <x-slot name="content">--}}
{{--                    <div>--}}
{{--                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>--}}
{{--                        <input type="text" wire:model="appointment.name" id="name" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500 sm:text-sm">--}}
{{--                        @error('appointment.name') <span class="text-red-500">{{ $message }}</span>@enderror--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-1 gap-6 mt-4 sm:grid-cols-2">--}}
{{--                        <div class="flex justify-end mt-4 gap-2">--}}
{{--                            <x-secondary-button wire:click="$set('confirmingAppointmentAdd', false)" wire:loading.attr="disabled">--}}
{{--                                {{ __('Cancel') }}--}}
{{--                            </x-secondary-button>--}}
{{--                            <x-button wire:click="saveAppointment">Save</x-button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </x-slot>--}}
{{--                <x-slot name="footer">--}}
{{--                </x-slot>--}}
{{--            </x-dialog-modal>--}}
        </div>
    </div>
</div>

