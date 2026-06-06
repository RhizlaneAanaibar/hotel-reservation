<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ReservationConfirmee;
use Barryvdh\DomPDF\Facade\Pdf;
class ReservationController extends Controller
{
    public function __construct()
    {
        // Khass l-user ykon m-connecti bch y-accédi l-had l-routes
        $this->middleware('auth');
    }

    /** GET /reservations — mes réservations */
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        $reservations = $user
            ->reservations()
            ->with(['chambre.hotel', 'paiement'])
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    /** GET /chambres/{chambre}/reserver */
    public function create(Chambre $chambre)
    {
        abort_if(!$chambre->disponible, 403, 'Chambre non disponible.');
        $chambre->load('hotel');
        return view('reservations.create', compact('chambre'));
    }

    /** POST /reservations */
    public function store(Request $request)
    {
        // 1. Validation dial data
        $data = $request->validate([
            'chambre_id'       => 'required|exists:chambres,id',
            'date_debut'       => 'required|date|after_or_equal:today',
            'date_fin'         => 'required|date|after:date_debut',
            'nombre_personnes' => 'required|integer|min:1',
            'remarques'        => 'nullable|string|max:500',
        ]);

        $chambre = Chambre::findOrFail($data['chambre_id']);

        // 2. Vérification dial l-capacité
        if ($data['nombre_personnes'] > $chambre->capacite) {
            return back()
                ->withErrors(['nombre_personnes' => 'Capacité de la chambre dépassée.'])
                ->withInput();
        }

        // 3. Vérification dial dispo dial l-chambre
        if (!$chambre->estDisponible($data['date_debut'], $data['date_fin'])) {
            return back()->withErrors(['date_debut' => 'Cette chambre n\'est pas disponible pour ces dates.']);
        }

        // 4. Calcul prix total & Remplissage dial l-data
        $nuits = Carbon::parse($data['date_debut'])->diffInDays($data['date_fin']);
        $data['prix_total'] = $chambre->prix * $nuits;
        $data['user_id']    = Auth::id();
        $data['statut']     = 'en_attente';

       // 5. Enregistrement f l-Base de données
$reservation = Reservation::create($data);

// Génération du PDF
$pdf = Pdf::loadView('reservations.pdf', compact('reservation'));

// --- MODIFIE HAD L-CHEMIN HNA ---
$pdfPath = storage_path('app/reservation_' . $reservation->id . '.pdf');
$pdf->save($pdfPath);
        // ────────────────────────────────────────────────────

        // 6. Envoi dial l-notification b tariqa safe
       if (Auth::check()) {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    // Db l-khat l-7mer ghadi y-t-m7a 100% mn notify()
    $user->notify(new ReservationConfirmee($reservation));
}

        // 7. Redirection
        return redirect()
            ->route('reservations.index')
            ->with('success', 'Réservation créée. Vous pouvez payer maintenant ou annuler avant confirmation.');
    }

    /** DELETE /reservations/{reservation} — annuler */
    public function destroy(Reservation $reservation)
    {
        abort_if($reservation->user_id !== Auth::id(), 403);
        abort_if(!in_array($reservation->statut, ['en_attente', 'confirmee']), 403, 'Impossible d\'annuler.');

        // Si la réservation était confirmée (payée), remettre la chambre disponible
        if ($reservation->statut === 'confirmee') {
            $reservation->chambre->update(['disponible' => true]);
        }

        $reservation->update(['statut' => 'annulee']);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation annulée.');
    }
}