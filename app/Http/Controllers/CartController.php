<?php

namespace App\Http\Controllers;

use App\Jobs\SendAppointmentConfirmationMailJob;
use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Ramsey\Collection\Collection;

class CartController extends Controller
{
    public function index()
    {
        // get the cart of the user that is not paid
        $cart = auth()->user()->cart()
            ->where('is_paid', false)

            ->first();
        return view('web.cart', compact('cart'));

    }

    public function removeItem($cart_service_id) {
        // Get the cart of the user that is not paid
        $cart = auth()->user()->cart()->where('is_paid', false)->first();

        // If the cart is not found, redirect back
        if (!$cart) {
            return redirect()->back();
        }

        // get the cart_service with id = cart service id Raw query
        $cart_service = DB::table('cart_service')->where('id', $cart_service_id)->where('cart_id', $cart->id)->get();

        // If the cart service is not found, redirect back
        if (!$cart_service) {
            return redirect()->back();
        }


        // Delete the cart service
        DB::table('cart_service')->where('id', $cart_service_id)->where('cart_id', $cart->id)->delete();

        // Clear stale checkout validation data so user can re-book time slots after removing items
        session()->forget('unavailable_time_slots');


        // Update the total
        $cart->total = $cart->services()->sum('cart_service.price');
        $cart->save();

        return redirect()->back();
    }

    public function checkout() {
        // checkout hanya untuk membuka step payment
        $cart = auth()->user()->cart()->where('is_paid', false)->first();

        if (!$cart) {
            return redirect()->back();
        }

        // Validasi cepat slot (biar error tetap tampil saat checkout)
        $is_time_slots_available = true;
        $unavailable_time_slots = new Collection('array');

        $cart->load('services');

        $cart->services->map(function ($service) use ($unavailable_time_slots, &$is_time_slots_available) {
            $is_available = DB::table('appointments')
                ->where('date', $service->pivot->date)
                ->where('time_slot_id', $service->pivot->time_slot_id)
                ->where('location_id', $service->pivot->location_id)
                ->doesntExist();

            if (!$is_available) {
                $is_time_slots_available = false;
                $start_time = DB::table('time_slots')->where('id', $service->pivot->time_slot_id)->value('start_time');
                $end_time = DB::table('time_slots')->where('id', $service->pivot->time_slot_id)->value('end_time');

                $unavailable_time_slots->add([
                    'service_name' => $service->name,
                    'date' => $service->pivot->date,
                    'start_time' => $start_time,
                    'end_time' => $end_time,
                    'location' => $service->pivot->location->name,
                ]);
            }
        });

        if (!$is_time_slots_available) {
            return redirect()->back()->with('unavailable_time_slots', $unavailable_time_slots);
        }

        return redirect()->route('cart')->with('show_payment', true);
    }

    public function payment(
        \Illuminate\Http\Request $request,
        string $paymentMethod
    ) {
        $paymentMethod = strtolower($paymentMethod);
        if (!in_array($paymentMethod, ['qr', 'transfer'], true)) {
            abort(404);
        }

        // Bukti pembayaran tidak diwajibkan
        $request->validate([
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'reference_code' => ['nullable', 'string', 'max:255'],
        ]);


        $cart = auth()->user()->cart()->where('is_paid', false)->first();
        if (!$cart) {
            return redirect()->back();
        }

        $is_time_slots_available = true;
        $unavailable_time_slots = new Collection('array');

        $cart->load('services');

        $cart->services->map(function ($service) use ($unavailable_time_slots, &$is_time_slots_available) {
            $is_available = DB::table('appointments')
                ->where('date', $service->pivot->date)
                ->where('time_slot_id', $service->pivot->time_slot_id)
                ->where('location_id', $service->pivot->location_id)
                ->doesntExist();

            if (!$is_available) {
                $is_time_slots_available = false;
                $start_time = DB::table('time_slots')->where('id', $service->pivot->time_slot_id)->value('start_time');
                $end_time = DB::table('time_slots')->where('id', $service->pivot->time_slot_id)->value('end_time');

                $unavailable_time_slots->add([
                    'service_name' => $service->name,
                    'date' => $service->pivot->date,
                    'start_time' => $start_time,
                    'end_time' => $end_time,
                    'location' => $service->pivot->location->name,
                ]);
            }
        });

        if (!$is_time_slots_available) {
            return redirect()->back()->with('unavailable_time_slots', $unavailable_time_slots);
        }

        // Create appointments (UNCONFIRMED yet)
        $cart->services->map(function ($service) use ($cart) {
            Appointment::create([
                'cart_id' => $cart->id,
                'user_id' => $cart->user_id,
                'service_id' => $service->id,
                'time_slot_id' => $service->pivot->time_slot_id,
                'date' => $service->pivot->date,
                'start_time' => $service->pivot->start_time,
                'end_time' => $service->pivot->end_time,
                'location_id' => $service->pivot->location_id,
                'total' => $service->pivot->price,
                // status awal tetap 1 agar appointment muncul di dashboard customer.
                // Revenue admin akan dihitung hanya saat admin konfirmasi (status=2).
                'status' => 1,
            ]);

        });


        // Upload proof (optional)
        $proofPath = null;
        $proofOriginalName = null;
        if ($request->hasFile('proof')) {
            $file = $request->file('proof');
            $proofOriginalName = $file->getClientOriginalName();
            $proofPath = $file->store('payments/proofs', 'public');
        }

        $referenceCode = $request->input('reference_code');

        // Simpan record payment ke database
        Payment::create([
            'cart_id' => $cart->id,
            'user_id' => auth()->id(),
            'method' => $paymentMethod,
            'reference_code' => $referenceCode,
            'proof_path' => $proofPath,
            'proof_original_name' => $proofOriginalName,
            'status' => 'pending',
            'amount' => $cart->total,
        ]);

        // Simpan status pembayaran (agar cart tidak diambil lagi), tapi revenue/appointment view tetap menunggu confirm admin
        $cart->is_paid = true;
        $cart->save();


        // get the appointments of the cart
        $appointments = Appointment::where('cart_id', $cart->id)->get();
        $customer = auth()->user();
        foreach ($appointments as $appointment) {
            SendAppointmentConfirmationMailJob::dispatch($customer, $appointment);
        }

        return redirect()->route('dashboard')->with('success', 'Your payment has been submitted and appointment has been booked successfully');
    }



}
