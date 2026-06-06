<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();

        $existe = Avis::where('user_id', $userId)
            ->where('hotel_id', $hotel->id)
            ->exists();

        if ($existe) {
            return back()->withErrors(['note' => 'Vous avez déjà laissé un avis pour cet hôtel.']);
        }

        Avis::create([
            'user_id'     => $userId,
            'hotel_id'    => $hotel->id,
            'note'        => $data['note'],
            'commentaire' => $data['commentaire'] ?? null,
        ]);

        return back()->with('success', 'Avis ajouté, merci !');
    }

    public function destroy(Avis $avis)
    {
        abort_if($avis->user_id !== Auth::id(), 403);

        $avis->delete();

        return back()->with('success', 'Avis supprimé.');
    }
}
