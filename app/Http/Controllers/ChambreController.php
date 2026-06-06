<?php
namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChambreController extends Controller
{
    public function index(Hotel $hotel)
    {
        $chambres = $hotel->chambres()->paginate(10);
        return view('admin.chambres.index', compact('hotel', 'chambres'));
    }

    public function create(Hotel $hotel)
    {
        return view('admin.chambres.create', compact('hotel'));
    }

    public function store(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'numero'      => 'required|string',
            'type'        => 'required|in:simple,double,suite,familiale',
            'prix'        => 'required|numeric|min:0',
            'capacite'    => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',
            'disponible'  => 'boolean',
        ]);

        $data['disponible'] = $request->boolean('disponible', true);

        if ($request->hasFile('image'))
            $data['image'] = $request->file('image')->store('chambres', 'public');

        $hotel->chambres()->create($data);
        return redirect()->route('admin.hotels.chambres.index', $hotel)
            ->with('success', 'Chambre créée !');
    }

    public function edit(Hotel $hotel, Chambre $chambre)
    {
        return view('admin.chambres.edit', compact('hotel', 'chambre'));
    }

    public function update(Request $request, Hotel $hotel, Chambre $chambre)
    {
        $data = $request->validate([
            'numero'      => 'required|string',
            'type'        => 'required|in:simple,double,suite,familiale',
            'prix'        => 'required|numeric|min:0',
            'capacite'    => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:2048',
            'disponible'  => 'boolean',
        ]);

        $data['disponible'] = $request->boolean('disponible', true);

        if ($request->hasFile('image')) {
            if ($chambre->image) Storage::disk('public')->delete($chambre->image);
            $data['image'] = $request->file('image')->store('chambres', 'public');
        }

        $chambre->update($data);
        return redirect()->route('admin.hotels.chambres.index', $hotel)
            ->with('success', 'Chambre mise à jour !');
    }

    public function destroy(Hotel $hotel, Chambre $chambre)
    {
        if ($chambre->image) Storage::disk('public')->delete($chambre->image);
        $chambre->delete();
        return redirect()->route('admin.hotels.chambres.index', $hotel)
            ->with('success', 'Chambre supprimée !');
    }
}