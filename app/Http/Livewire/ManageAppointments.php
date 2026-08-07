<?php

namespace App\Http\Livewire;

use App\Enums\UserRolesEnum;
use App\Models\Appointment;
use Carbon\Carbon;
use Livewire\Component;

class ManageAppointments extends Component
{

    private $appointments;

    public $search;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $appointment;

    public $confirmingAppointmentAdd;

    // state untuk modal cancel
    public $confirmingAppointmentCancellation = false;

    // state untuk modal konfirmasi
    public $confirmingAppointmentConfirmation = false;

    // state untuk bulk selection confirm
    public $selectedAppointments = [];
    public $selectAll = false;
    public $confirmingBulkConfirmation = false;

    private $timeNow;

    public $selectFilter = 'upcoming'; // can be 'upcoming' , 'previous' , 'cancelled'

    private $userId;

    protected $rules = [
//        "appointment.name" => "required|string|max:255",

    ];

    public function mount($userId = null, $selectFilter = 'upcoming') {

       if (auth()->user()->role->name == "Customer") {
            $this->userId = auth()->user()->id;
        } else if (auth()->user()->role->name == ("Employee" || "Admin")) {
           $this->userId = $userId;
        }
        $selectFilter ? $this->selectFilter = $selectFilter : $this->selectFilter = 'upcoming';

        $this->timeNow = Carbon::now();
    }

    public function render()
    {
        $query = Appointment::with('timeSlot', 'user', 'service', 'location');

        // SECURITY: untuk Customer, selalu paksa appointment hanya milik user login.
        if (auth()->check() && auth()->user()?->role?->name === 'Customer') {
            $query->where('user_id', auth()->id());
        } elseif ($this->userId) {
            // untuk Admin/Employee, pakai filter yang diberikan oleh mount()
            $query->where('user_id', $this->userId);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('date', 'like', '%' . $this->search . '%')
                    ->orWhere('appointment_code', 'like', '%' . $this->search . '%')
                    ->orWhere('start_time', 'like', '%' . $this->search . '%')
                    ->orWhere('end_time', 'like', '%' . $this->search . '%')
                    ->orWhere('status', 'like', '%' . $this->search . '%')
                    ->orWhere('service_id', 'like', '%' . $this->search . '%')
                    ->orWhere('time_slot_id', 'like', '%' . $this->search . '%')
                    ->orWhere('location_id', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%')
                            ->orWhere('phone_number', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('service', function ($serviceQuery) {
                        $serviceQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('description', 'like', '%' . $this->search . '%')
                            ->orWhere('category_id', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('location', function ($locationQuery) {
                        $locationQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('address', 'like', '%' . $this->search . '%');
                    });
            });
        }

//        dd($this->selectFilter);
        if ($this->selectFilter === 'previous') {
            $query->whereDate('date', '<', Carbon::today())->where('status', 1);

        } else if ($this->selectFilter === 'upcoming') {
            $query->whereDate('date', '>=', Carbon::today())->where('status', 1);

        } else if ($this->selectFilter === 'confirmed') {
            $query->where('status', 2);

        } else if ($this->selectFilter === 'cancelled') {
            $query->where('status', 0);
        }



        $this->appointments = $query
            ->orderBy('date')
            ->orderBy('start_time')
            ->paginate(10);
//        dd($this->appointments);

        return view('livewire.manage-appointments', [
            'appointments' => $this->appointments,
        ]);
    }




//    public function confirmAppointmentEdit(Appointment $appointment) {
//        $this->appointment = $appointment;
//        $this->confirmingAppointmentAdd= true;
//    }
    public function confirmAppointmentCancellation(Appointment $appointment) {
        $this->appointment = $appointment;
        $this->confirmingAppointmentCancellation = true;
    }

    public function confirmAppointmentConfirmation(Appointment $appointment)
    {
        // Only admin can confirm
        if (auth()->user()->role->name !== UserRolesEnum::Admin->name) {
            return;
        }

        $this->appointment = $appointment;
        $this->confirmingAppointmentConfirmation = true;
    }

    public function confirmAppointmentConfirmationAction()
    {
        if (!$this->appointment) {
            return;
        }

        // Only admin can confirm
        if (auth()->user()->role->name !== UserRolesEnum::Admin->name) {
            return;
        }

        // Appointment status confirmed = 2
        $this->appointment->status = 2;
        $this->appointment->save();

        // Update payment status to 'paid'
        $this->appointment->load('cart');
        if ($this->appointment->cart) {
            \App\Models\Payment::where('cart_id', $this->appointment->cart_id)
                ->where('status', 'pending')
                ->update(['status' => 'paid']);
        }

        // trigger modal close
        $this->confirmingAppointmentConfirmation = false;

        // send email notification to customer (if available)
        $this->appointment->loadMissing('user', 'service', 'location');

        if ($this->appointment->user) {
            dispatch(new \App\Jobs\SendAppointmentConfirmationMailJob(
                customer: $this->appointment->user,
                appointment: $this->appointment
            ));
        }

        session()->flash('message', 'Appointment confirmed.');
    }


//    public function saveAppointment() {

//        $this->validate();
//
//        if (isset($this->appointment->id)) {
//            $this->appointment->save();
//        } else {
//            Appointment::create(
//                [
//                    'name' => $this->appointment['name'],
//                ]
//            );
//        }
//
//        $this->confirmingAppointmentAdd = false;
//        $this->appointment = null;
//    }

    /**
     * When selectAll toggles, select/deselect all appointments on current page.
     */
    public function updatedSelectAll($value)
    {
        if ($value) {
            // Re-build query to get current page appointment IDs (only pending ones)
            $query = Appointment::with('timeSlot', 'user', 'service', 'location');

            if (auth()->check() && auth()->user()?->role?->name === 'Customer') {
                $query->where('user_id', auth()->id());
            } elseif ($this->userId) {
                $query->where('user_id', $this->userId);
            }

            // Apply same filters as render()
            if ($this->selectFilter === 'previous') {
                $query->whereDate('date', '<', Carbon::today())->where('status', 1);
            } else if ($this->selectFilter === 'upcoming') {
                $query->whereDate('date', '>=', Carbon::today())->where('status', 1);
            } else if ($this->selectFilter === 'confirmed') {
                $query->where('status', 2);
            } else if ($this->selectFilter === 'cancelled') {
                $query->where('status', 0);
            }

            $currentPageIds = $query
                ->orderBy('date')
                ->orderBy('start_time')
                ->paginate(10)
                ->where('status', 1) // only pending
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();

            $this->selectedAppointments = $currentPageIds;
        } else {
            $this->selectedAppointments = [];
        }
    }

    /**
     * Show modal for bulk confirmation.
     */
    public function confirmBulkConfirmation()
    {
        // Only admin
        if (auth()->user()->role->name !== UserRolesEnum::Admin->name) {
            return;
        }

        $this->confirmingBulkConfirmation = true;
    }

    /**
     * Confirm all selected appointments.
     * Group by user/cart and send ONE email per customer.
     */
    public function confirmSelectedAppointmentsAction()
    {
        // Only admin
        if (auth()->user()->role->name !== UserRolesEnum::Admin->name) {
            return;
        }

        if (empty($this->selectedAppointments)) {
            session()->flash('message', 'No appointments selected.');
            $this->confirmingBulkConfirmation = false;
            return;
        }

        $appointments = Appointment::whereIn('id', $this->selectedAppointments)
            ->where('status', 1) // only pending ones
            ->get();

        if ($appointments->isEmpty()) {
            session()->flash('message', 'No pending appointments selected.');
            $this->confirmingBulkConfirmation = false;
            $this->selectedAppointments = [];
            return;
        }

        // Update all selected to confirmed (status = 2)
        Appointment::whereIn('id', $appointments->pluck('id'))->update(['status' => 2]);

        // Update payment status to 'paid' for all related carts
        $cartIds = $appointments->pluck('cart_id')->unique()->filter();
        if ($cartIds->isNotEmpty()) {
            \App\Models\Payment::whereIn('cart_id', $cartIds)
                ->where('status', 'pending')
                ->update(['status' => 'paid']);
        }

        // Group by user_id to send 1 email per customer
        $grouped = $appointments->groupBy('user_id');

        foreach ($grouped as $userId => $userAppointments) {
            $customer = $userAppointments->first()->user;

            if ($customer) {
                \Illuminate\Support\Facades\Notification::send(
                    $customer,
                    new \App\Notifications\BulkAppointmentConfirmationNotification(
                        appointments: $userAppointments
                    )
                );
            }
        }

        $this->confirmingBulkConfirmation = false;
        $this->selectedAppointments = [];
        $this->selectAll = false;

        session()->flash('message', count($appointments) . ' appointments confirmed successfully.');
    }

    public function cancelAppointment()

    {

        // appointment dipilih sebelumnya saat confirm modal
        if (!$this->appointment) {
            return;
        }

        // pastikan sudah ada relasi user
        $this->appointment->loadMissing('user');

        $roleName = auth()->user()->role->name;

        $canCancel = auth()->user()->id == $this->appointment->user->id
            || in_array($roleName, [UserRolesEnum::Employee->name, UserRolesEnum::Admin->name], true);

        if ($canCancel) {
            $this->appointment->status = 0;
            // TODO add reason
            $this->appointment->save();

            $this->confirmingAppointmentCancellation = false;
        }
    }

//    public function confirmAppointmentAdd() {
//        $this->confirmingAppointmentAdd = true;
//    }

}
