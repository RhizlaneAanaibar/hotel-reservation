<?php
namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    // ── PUBLIC ──────────────────────────────────────────

    /** GET /hotels — liste publique avec filtres */
    public function index(Request $request)
    {
        $query = Hotel::actif()->with('chambres', 'avis');

        // Filtre par ville
        if ($request->filled('ville'))
            $query->where('ville', 'like', '%' . $request->ville . '%');

        // Filtre par étoiles
        if ($request->filled('etoiles'))
            $query->where('etoiles', $request->etoiles);

        // Filtre chambres disponibles uniquement
        if ($request->filled('disponible_seulement') && $request->disponible_seulement == '1') {
            $query->whereHas('chambres', fn($q) => $q->where('disponible', true));
        }

        // Filtre par prix maximum
        if ($request->filled('prix_max')) {
            $query->whereHas('chambres', function($q) use ($request) {
                $q->where('prix', '<=', $request->prix_max);
                if ($request->filled('disponible_seulement') && $request->disponible_seulement == '1') {
                    $q->where('disponible', true);
                }
            });
        }

        // Filtre par disponibilité (dates)
        if ($request->filled('date_debut') || $request->filled('date_fin')) {
            $dateDebut = $request->date_debut ?: now()->addDay()->format('Y-m-d');
            $dateFin = $request->date_fin ?: now()->addDays(2)->format('Y-m-d');

            // S'assurer que date_fin est après date_debut
            if ($dateFin <= $dateDebut) {
                $dateFin = date('Y-m-d', strtotime($dateDebut . ' +1 day'));
            }

            $query->whereHas('chambres', function($q) use ($dateDebut, $dateFin) {
                $q->where('disponible', true)
                  ->whereDoesntHave('reservations', function($resQ) use ($dateDebut, $dateFin) {
                      $resQ->whereIn('statut', ['en_attente', 'confirmee'])
                           ->where(function ($dateQ) use ($dateDebut, $dateFin) {
                               $dateQ->whereBetween('date_debut', [$dateDebut, $dateFin])
                                     ->orWhereBetween('date_fin', [$dateDebut, $dateFin])
                                     ->orWhere(function ($overlapQ) use ($dateDebut, $dateFin) {
                                         $overlapQ->where('date_debut', '<=', $dateDebut)
                                                  ->where('date_fin', '>=', $dateFin);
                                     });
                           });
                  });
            });
        }

        $hotels = $query->paginate(9);
        return view('hotels.index', compact('hotels'));
    }

    /** GET /hotels/{hotel} — détail + chambres + avis */
    public function show(Hotel $hotel)
    {
        $hotel->load('chambres', 'avis.user');
        return view('hotels.show', compact('hotel'));
    }

    // ── ADMIN ────────────────────────────────────────────

    /** GET /admin/hotels — liste admin */
    public function adminIndex()
    {
        $hotels = Hotel::withCount('chambres', 'avis')->paginate(15);
        return view('admin.hotels.index', compact('hotels'));
    }

    /** GET /admin/hotels/create */
    public function create()
    {
        return view('admin.hotels.create');
    }

    /** POST /admin/hotels */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => 'required|string|max:255',
            'adresse'     => 'required|string',
            'ville'       => 'required|string',
            'pays'        => 'required|string',
            'description' => 'nullable|string',
            'etoiles'     => 'required|integer|min:1|max:5',
            'telephone'   => 'nullable|string',
            'email'       => 'nullable|email',
            'image'       => 'nullable|image|max:2048',
            'actif'       => 'boolean',
        ]);

        $data['actif'] = $request->boolean('actif');
        if ($request->hasFile('image'))
            $data['image'] = $request->file('image')->store('hotels', 'public');

        Hotel::create($data);
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hôtel créé avec succès !');
    }

    /** GET /admin/hotels/{hotel}/edit */
    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    /** PUT /admin/hotels/{hotel} */
    public function update(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'nom'         => 'required|string|max:255',
            'adresse'     => 'required|string',
            'ville'       => 'required|string',
            'pays'        => 'required|string',
            'description' => 'nullable|string',
            'etoiles'     => 'required|integer|min:1|max:5',
            'telephone'   => 'nullable|string',
            'email'       => 'nullable|email',
            'image'       => 'nullable|image|max:2048',
            'actif'       => 'boolean',
        ]);

        $data['actif'] = $request->boolean('actif');
        if ($request->hasFile('image')) {
            if ($hotel->image) Storage::disk('public')->delete($hotel->image);
            $data['image'] = $request->file('image')->store('hotels', 'public');
        }

        $hotel->update($data);
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hôtel mis à jour !');
    }

    /** DELETE /admin/hotels/{hotel} */
    public function destroy(Hotel $hotel)
    {
        if ($hotel->image) Storage::disk('public')->delete($hotel->image);
        $hotel->delete();
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hôtel supprimé !');
    }
}