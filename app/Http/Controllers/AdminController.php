<?php
namespace App\Http\Controllers;
use App\Models\{Hotel, Reservation, Paiement, User, Avis};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct() { $this->middleware(['auth', 'admin']); }

    // ── DASHBOARD ──────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'hotels'       => Hotel::count(),
            'reservations' => Reservation::count(),
            'clients'      => User::where('role', 'client')->count(),
            'revenus'      => Paiement::reussi()->sum('montant'),
            'paiements'    => Paiement::count(),
            'avis'         => Avis::count(),
        ];

        $dernieres_reservations = Reservation::with('user', 'chambre.hotel')
            ->latest()->take(5)->get();
        
        $dernieres_paiements = Paiement::with('reservation.user', 'reservation.chambre.hotel')
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'dernieres_reservations', 'dernieres_paiements'));
    }

    // ── RÉSERVATIONS ───────────────────────────────────────
    public function reservations()
    {
        $reservations = Reservation::with('user', 'chambre.hotel', 'paiement')
            ->latest()->paginate(15);
        return view('admin.reservations', compact('reservations'));
    }

    public function showReservation(Reservation $reservation)
    {
        $reservation->load('user', 'chambre.hotel', 'paiement');
        return view('admin.reservations.show', compact('reservation'));
    }

    // ── CLIENTS ────────────────────────────────────────────
    public function clients()
    {
        $clients = User::where('role', 'client')
            ->withCount('reservations')
            ->latest()
            ->paginate(15);
        return view('admin.clients', compact('clients'));
    }

    public function showClient(User $client)
    {
        $client->load('reservations.chambre.hotel', 'avis.hotel');
        return view('admin.clients.show', compact('client'));
    }

    // ── PAIEMENTS ──────────────────────────────────────────
    public function paiements()
    {
        $paiements = Paiement::with('reservation.user', 'reservation.chambre.hotel')
            ->latest()->paginate(15);
        return view('admin.paiements.index', compact('paiements'));
    }

    public function showPaiement(Paiement $paiement)
    {
        $paiement->load('reservation.user', 'reservation.chambre.hotel');
        return view('admin.paiements.show', compact('paiement'));
    }

    public function updatePaiement(Request $request, Paiement $paiement)
    {
        $validated = $request->validate(['statut' => 'required|in:en_attente,reussi,echoue']);
        $paiement->update($validated);

        $reservation = $paiement->reservation;

        if ($reservation) {
            if ($paiement->statut === 'reussi') {
                $reservation->update(['statut' => 'confirmee']);
                $reservation->chambre?->update(['disponible' => false]);
            } elseif ($reservation->statut !== 'annulee') {
                $reservation->update(['statut' => 'en_attente']);
                $reservation->chambre?->update(['disponible' => true]);
            }
        }
        return back()->with('success', 'Paiement mis à jour avec succès.');
    }

    // ── AVIS ───────────────────────────────────────────────
    public function avis()
    {
        $avis = Avis::with('user', 'hotel')
            ->latest()->paginate(15);
        return view('admin.avis.index', compact('avis'));
    }

    public function deleteAvis(Avis $avis)
    {
        $avis->delete();
        return back()->with('success', 'Avis supprimé avec succès.');
    }
}
