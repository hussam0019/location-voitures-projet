<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Rental;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['vehicle.brand', 'vehicle.category', 'options'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('my-rentals', compact('rentals'));
    }

    public function store(Request $request, $id)
    {
        $vehicle = Vehicle::with('agency')->findOrFail($id);

        // Block users from booking their own car
        if ($vehicle->agency?->owner_id === Auth::id()) {
            return back()->withErrors([
                'booking' => 'Vous ne pouvez pas réserver votre propre véhicule.',
            ]);
        }

        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'options' => ['nullable', 'array'],
            'options.*' => ['integer', 'exists:options,id'],
        ], [
            'start_date.required' => 'La date de début est obligatoire.',
            'start_date.date' => 'La date de début n’est pas valide.',
            'start_date.after_or_equal' => 'La date de début ne peut pas être dans le passé.',
            'end_date.required' => 'La date de fin est obligatoire.',
            'end_date.date' => 'La date de fin n’est pas valide.',
            'end_date.after' => 'La date de fin doit être après la date de début.',
            'options.*.exists' => 'Une option sélectionnée n’est pas valide.',
        ]);

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);
        $days = $start->diffInDays($end);

        // Look up real option prices from the database
        $selectedOptions = Option::whereIn('id', $data['options'] ?? [])->get();
        $optionsPerDay = $selectedOptions->sum('daily_price');

        $totalPrice = ($vehicle->daily_price + $optionsPerDay) * $days;

        $rental = Rental::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicle->id,
            'reference' => 'LOC-' . strtoupper(Str::random(8)),
            'start_date' => $start,
            'end_date' => $end,
            'total_price' => $totalPrice,
            'deposit_amount' => 3000,
            'status' => 'pending',
        ]);

        // Save selected options into the rental_option pivot table
        foreach ($selectedOptions as $option) {
            $rental->options()->attach($option->id, [
                'quantity' => $days,
                'unit_price' => $option->daily_price,
            ]);
        }

        return redirect()->route('rentals.index');
    }
}
