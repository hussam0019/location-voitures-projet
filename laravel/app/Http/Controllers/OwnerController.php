<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    public function index()
    {
        $agency = Agency::where('owner_id', Auth::id())->first();

        $vehicles = collect();
        $incomingRentals = collect();

        if ($agency) {
            $vehicles = Vehicle::with(['brand', 'category'])
                ->where('agency_id', $agency->id)
                ->orderByDesc('created_at')
                ->get();

            $incomingRentals = Rental::with(['user', 'vehicle.brand', 'options'])
                ->whereIn('vehicle_id', $vehicles->pluck('id'))
                ->orderByDesc('created_at')
                ->get();
        }

        $categories = Category::all();
        $brands = Brand::all();

        return view('owner-dashboard', compact('agency', 'vehicles', 'incomingRentals', 'categories', 'brands'));
    }

    public function createAgency(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255'],
        ], [
            'name.required' => 'Le nom de l’agence est obligatoire.',
            'city.required' => 'La ville est obligatoire.',
            'address.required' => 'L’adresse est obligatoire.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.digits' => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
            'email.email' => 'L’adresse email n’est pas valide.',
        ]);

        Agency::firstOrCreate(
            ['owner_id' => Auth::id()],
            $data
        );

        // Promote user role to admin/owner once they register an agency
        Auth::user()->update(['role' => 'admin']);

        return redirect()->route('owner.dashboard')->with('success', 'Votre espace propriétaire est activé.');
    }

    public function storeVehicle(Request $request)
    {
        $agency = Agency::where('owner_id', Auth::id())->firstOrFail();

        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'model' => ['required', 'string', 'max:100'],
            'registration_plate' => ['required', 'string', 'max:30', 'unique:vehicles,registration_plate'],
            'year' => ['required', 'integer', 'min:1990', 'max:2027'],
            'color' => ['nullable', 'string', 'max:50'],
            'daily_price' => ['required', 'numeric', 'min:0'],
            'fuel_type' => ['required', 'in:petrol,diesel,electric,hybrid'],
            'transmission' => ['required', 'in:manual,automatic'],
            'seats_count' => ['required', 'integer', 'min:1', 'max:15'],
            'mileage' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'category_id.required' => 'La catégorie est obligatoire.',
            'brand_id.required' => 'La marque est obligatoire.',
            'model.required' => 'Le modèle est obligatoire.',
            'registration_plate.required' => 'L’immatriculation est obligatoire.',
            'registration_plate.unique' => 'Cette immatriculation est déjà enregistrée.',
            'year.integer' => 'L’année doit être un nombre valide.',
            'year.min' => 'L’année doit être au moins 1990.',
            'year.max' => 'L’année ne peut pas dépasser 2027.',
            'daily_price.numeric' => 'Le prix par jour doit être un nombre.',
            'daily_price.min' => 'Le prix par jour ne peut pas être négatif.',
            'seats_count.min' => 'Le nombre de places doit être d’au moins 1.',
            'seats_count.max' => 'Le nombre de places ne peut pas dépasser 15.',
            'mileage.min' => 'Le kilométrage ne peut pas être négatif.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'Formats acceptés : JPG, JPEG, PNG ou WEBP.',
            'image.max' => 'L’image ne doit pas dépasser 4 Mo.',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/vehicles'), $filename);
            $imageUrl = 'images/vehicles/' . $filename;
        }

        unset($data['image']);

        Vehicle::create($data + [
            'agency_id' => $agency->id,
            'status' => 'available',
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Véhicule ajouté avec succès.');
    }

    public function destroyVehicle($id)
    {
        $agency = Agency::where('owner_id', Auth::id())->firstOrFail();
        $vehicle = Vehicle::where('agency_id', $agency->id)->findOrFail($id);

        if ($vehicle->rentals()->exists()) {
            return back()->withErrors([
                'vehicle' => 'Impossible de supprimer un véhicule lié à des réservations.',
            ]);
        }

        if ($vehicle->image_url && str_starts_with($vehicle->image_url, 'images/vehicles/')) {
            $imagePath = public_path($vehicle->image_url);
            if (is_file($imagePath)) {
                @unlink($imagePath);
            }
        }

        $vehicle->delete();

        return redirect()->route('owner.dashboard')->with('success', 'Véhicule supprimé.');
    }

    public function updateRentalStatus(Request $request, $id)
    {
        $agency = Agency::where('owner_id', Auth::id())->firstOrFail();
        $rental = Rental::with('vehicle')->findOrFail($id);

        // Ensure this rental belongs to one of the logged-in owner's vehicles
        abort_if($rental->vehicle?->agency_id !== $agency->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:confirmed,cancelled,active,completed'],
        ]);

        $rental->update(['status' => $data['status']]);

        return redirect()->route('owner.dashboard')->with('success', 'Statut de la réservation mis à jour.');
    }
}
