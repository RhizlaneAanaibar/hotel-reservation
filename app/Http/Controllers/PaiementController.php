<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Reservation $reservation)
    {
        abort_if($reservation->user_id !== Auth::id(), 403);
        $reservation->load(['chambre.hotel', 'paiement']);

        if ($reservation->paiement && $reservation->paiement->statut === 'reussi') {
            return redirect()
                ->route('reservations.index')
                ->with('success', 'Paiement déjà effectué.');
        }

        return view('paiements.create', compact('reservation'));
    }

    public function store(Request $request, Reservation $reservation)
    {
        abort_if($reservation->user_id !== Auth::id(), 403);

        if ($reservation->statut === 'annulee') {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'Impossible de payer une rÃ©servation annulÃ©e.');
        }

        $paiement = $reservation->paiement;

        if ($paiement && $paiement->statut === 'reussi') {
            return redirect()
                ->route('reservations.index')
                ->with('success', 'Paiement déjà effectué.');
        }

        $data = $request->validate([
            'methode' => 'required|in:carte,especes,virement',
            'card_name' => 'required_if:methode,carte|nullable|string|max:120',
            'card_number' => ['required_if:methode,carte', 'nullable', 'regex:/^[0-9 ]{13,23}$/'],
            'card_expiry' => ['required_if:methode,carte', 'nullable', 'regex:/^(0[1-9]|1[0-2])\/[0-9]{2}$/'],
            'card_cvv' => ['required_if:methode,carte', 'nullable', 'regex:/^[0-9]{3,4}$/'],
        ]);

        $paiementStatut = $data['methode'] === 'carte' ? 'reussi' : 'en_attente';

        if ($paiement) {
            $paiement->update([
                'montant' => $reservation->prix_total,
                'methode' => $data['methode'],
                'statut'  => $paiementStatut,
            ]);
        } else {
            Paiement::create([
                'reservation_id' => $reservation->id,
                'montant'        => $reservation->prix_total,
                'methode'        => $data['methode'],
                'statut'         => $paiementStatut,
            ]);
        }

        if ($paiementStatut === 'reussi') {
            $reservation->update(['statut' => 'confirmee']);
            $reservation->chambre->update(['disponible' => false]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Paiement effectué ! Réservation confirmée.');
        }

        $reservation->update(['statut' => 'en_attente']);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Paiement en attente de validation par l administrateur.');
    }

    public function destroy(Paiement $paiement)
    {
        abort_if($paiement->reservation->user_id !== Auth::id(), 403);

        // Annuler la réservation
        $paiement->reservation->update(['statut' => 'annulee']);

        // Remettre la chambre disponible
        $paiement->reservation->chambre->update(['disponible' => true]);

        // Supprimer le paiement
        $paiement->delete();

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Paiement annulé. La réservation a été annulée et la chambre est de nouveau disponible.');
    }
}
