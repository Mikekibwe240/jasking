<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Spatie\Permission\Traits\HasRoles;

class WasteReportController extends Controller
{
    use AuthorizesRequests, HasRoles;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Afficher selon le rôle : admin voit tout, collecteur voit ses assignations, utilisateur voit ses propres signalements
        $roles = $user->roles->pluck('name');
        if ($roles->contains('admin')) {
            $query = WasteReport::with(['user', 'collection']);
        } elseif ($roles->contains('collector')) {
            // collecteur voit les signalements qui lui sont assignés
            $query = WasteReport::whereHas('collection', function($q) use ($user) {
                $q->where('collector_id', $user->id);
            })->with(['user', 'collection']);
        } else {
            // utilisateur normal
            $query = WasteReport::where('user_id', $user->id)->with(['user', 'collection']);
        }
        
        // Filtres
        // search may come as 'q' (from views) or 'search'
        $search = $request->input('q', $request->input('search'));
        $statusFilter = $request->input('status');

        if ($statusFilter) {
            // If user filters by status, consider status stored either on the WasteReport or on the related Collection
            if ($statusFilter === 'pending') {
                // pending means not yet assigned OR explicitly pending
                $query->where(function($qq) {
                    $qq->where('status', 'pending')
                       ->orWhereDoesntHave('collection');
                });
            } else {
                $query->where(function($qq) use ($statusFilter) {
                    $qq->where('status', $statusFilter)
                       ->orWhereHas('collection', function($c) use ($statusFilter) {
                           $c->where('status', $statusFilter);
                       });
                });
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $reports = $query->latest()->paginate(10);
        
        // Calculer les statistiques selon le scope visible
        if ($roles->contains('admin')) {
            $baseQuery = WasteReport::query();
        } elseif ($roles->contains('collector')) {
            $baseQuery = WasteReport::whereHas('collection', function($q) use ($user) {
                $q->where('collector_id', $user->id);
            });
        } else {
            $baseQuery = WasteReport::where('user_id', $user->id);
        }
        $stats = [
            'total' => $baseQuery->count(),
            'pending' => $baseQuery->whereDoesntHave('collection')->count(),
            'in_progress' => $baseQuery->whereHas('collection', function($q) {
                $q->where('status', '!=', 'completed');
            })->count(),
            'completed' => $baseQuery->whereHas('collection', function($q) {
                $q->where('status', 'completed');
            })->count(),
        ];
        
        return view('waste-reports.index', compact('reports', 'stats'));
    }

    /**
     * Display all reports for admin/collector
     */
    public function allReports(Request $request)
    {
        // Afficher les signalements selon le rôle
        $user = Auth::user();
        $query = WasteReport::with(['user', 'collection.collector']);

        // Si collecteur (et pas admin), ne voir que les signalements qui lui sont assignés
        $roles = $user->roles->pluck('name');
        if ($roles->contains('collector') && !$roles->contains('admin')) {
            $query->whereHas('collection', function($q) use ($user) {
                $q->where('collector_id', $user->id);
            });
        }

        // Filtres
        $search = $request->input('q', $request->input('search'));
        $statusFilter = $request->input('status');

        if ($statusFilter) {
            if ($statusFilter === 'pending') {
                $query->where(function($qq) {
                    $qq->where('status', 'pending')
                       ->orWhereDoesntHave('collection');
                });
            } else {
                $query->where(function($qq) use ($statusFilter) {
                    $qq->where('status', $statusFilter)
                       ->orWhereHas('collection', function($c) use ($statusFilter) {
                           $c->where('status', $statusFilter);
                       });
                });
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

    $reports = $query->latest()->paginate(15);

    // Récupérer les collecteurs pour l'assignation en masse
    $collectors = \App\Models\User::role('collector')->get();

    return view('waste-reports.admin-index', compact('reports', 'collectors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    // Utiliser la version moderne du formulaire de création (meilleure UX)
    return view('waste-reports.create-modern');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'address.required' => "L'adresse est requise.",
            'address.max' => "L'adresse ne doit pas dépasser :max caractères.",
            'waste_type.required' => "Le type de déchets est requis.",
            'waste_type.in' => "Le type de déchets sélectionné n'est pas valide.",
            'quantity.required' => "La quantité est requise.",
            'quantity.integer' => "La quantité doit être un nombre entier.",
            'quantity.min' => "La quantité minimale est :min.",
            'quantity.max' => "La quantité maximale est :max.",
            'description.max' => "La description ne doit pas dépasser :max caractères.",
            'urgency.required' => "Le niveau d'urgence est requis.",
            'urgency.in' => "Le niveau d'urgence sélectionné n'est pas valide.",
            'photo.image' => "Le fichier doit être une image.",
            'photo.mimes' => "Le format de l'image doit être :values.",
            'photo.max' => "La photo ne doit pas dépasser :max kilo-octets.",
            'latitude.required' => "La position (latitude) est requise.",
            'latitude.numeric' => "La latitude doit être un nombre.",
            'latitude.between' => "La latitude doit être comprise entre :min et :max.",
            'longitude.required' => "La position (longitude) est requise.",
            'longitude.numeric' => "La longitude doit être un nombre.",
            'longitude.between' => "La longitude doit être comprise entre :min et :max.",
        ];

        $validated = $request->validate([
            'address' => 'required|string|max:500',
            // autoriser 'autre' (option présente dans la version moderne du formulaire)
            'waste_type' => 'required|string|in:plastique,organique,metal,verre,papier,electronique,dangereux,mixte,autre',
            'quantity' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string|max:1000',
            'urgency' => 'required|string|in:low,medium,high,urgent',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], $messages);

        // Débogage des coordonnées reçues
        Log::info('Coordonnées reçues pour nouveau signalement', [
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'user_id' => Auth::id(),
        ]);

        $lat = (float) $validated['latitude'];
        $lng = (float) $validated['longitude'];

        // Détecter les coordonnées problématiques (celles qu'on voulait éviter)
        if (abs($lat + 11.666300) < 0.001 && abs($lng - 27.475000) < 0.001) {
            Log::warning('Coordonnées problématiques détectées, remplacement par coordonnées aléatoires', [
                'old_lat' => $lat,
                'old_lng' => $lng,
                'user_id' => Auth::id()
            ]);
            
            // Utiliser les coordonnées configurées pour Lubumbashi avec variation aléatoire
            $default_lat = config('services.geolocation.default_latitude', -11.6645);
            $default_lng = config('services.geolocation.default_longitude', 27.4795);
            $lat = $default_lat + (mt_rand(-500, 500) / 100000); // ±5km de variation
            $lng = $default_lng + (mt_rand(-500, 500) / 100000);
        }
        
        // Détecter les coordonnées 0,0 (océan Atlantique - invalides)
        if (abs($lat) < 0.001 && abs($lng) < 0.001) {
            Log::warning('Coordonnées 0,0 détectées, remplacement par coordonnées par défaut', [
                'user_id' => Auth::id()
            ]);
            
            $default_lat = config('services.geolocation.default_latitude', -11.6645);
            $default_lng = config('services.geolocation.default_longitude', 27.4795);
            $lat = $default_lat + (mt_rand(-500, 500) / 100000);
            $lng = $default_lng + (mt_rand(-500, 500) / 100000);
        }

        // Génération du titre automatique
        $title = 'Signalement - ' . Str::limit($validated['address'], 30);
        
        // Description automatique ou fournie par l'utilisateur
        $description = $validated['description'] ?: "Signalement de {$validated['quantity']} sac(s) de déchets de type {$validated['waste_type']} à l'adresse: {$validated['address']}";

        $data = [
            'title' => $title,
            'description' => $description,
            'waste_type' => $validated['waste_type'],
            'quantity' => $validated['quantity'],
            'urgency' => $validated['urgency'],
            'address' => $validated['address'],
            'latitude' => $lat,
            'longitude' => $lng,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('waste-reports', 'public');
        }

        $wasteReport = WasteReport::create($data);

        return redirect()->route('waste-reports.show', $wasteReport)
            ->with('success', 'Signalement créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(WasteReport $wasteReport)
    {
        $this->authorize('view', $wasteReport);
        
        return view('waste-reports.show', compact('wasteReport'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WasteReport $wasteReport)
    {
        $this->authorize('update', $wasteReport);
        
        if ($wasteReport->status !== 'pending') {
            return redirect()->route('waste-reports.show', $wasteReport)
                ->with('error', 'Ce signalement ne peut plus être modifié.');
        }
        
        return view('waste-reports.edit', compact('wasteReport'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WasteReport $wasteReport)
    {
        $this->authorize('update', $wasteReport);
        
        if ($wasteReport->status !== 'pending') {
            return redirect()->route('waste-reports.show', $wasteReport)
                ->with('error', 'Ce signalement ne peut plus être modifié.');
        }

        $messages = [
            'address.required' => "L'adresse est requise.",
            'address.max' => "L'adresse ne doit pas dépasser :max caractères.",
            'waste_type.required' => "Le type de déchets est requis.",
            'waste_type.in' => "Le type de déchets sélectionné n'est pas valide.",
            'quantity.required' => "La quantité est requise.",
            'quantity.integer' => "La quantité doit être un nombre entier.",
            'quantity.min' => "La quantité minimale est :min.",
            'quantity.max' => "La quantité maximale est :max.",
            'description.max' => "La description ne doit pas dépasser :max caractères.",
            'urgency.required' => "Le niveau d'urgence est requis.",
            'urgency.in' => "Le niveau d'urgence sélectionné n'est pas valide.",
            'photo.image' => "Le fichier doit être une image.",
            'photo.mimes' => "Le format de l'image doit être :values.",
            'photo.max' => "La photo ne doit pas dépasser :max kilo-octets.",
            'latitude.required' => "La position (latitude) est requise.",
            'latitude.numeric' => "La latitude doit être un nombre.",
            'latitude.between' => "La latitude doit être comprise entre :min et :max.",
            'longitude.required' => "La position (longitude) est requise.",
            'longitude.numeric' => "La longitude doit être un nombre.",
            'longitude.between' => "La longitude doit être comprise entre :min et :max.",
        ];

        $validated = $request->validate([
            'address' => 'required|string|max:500',
            // autoriser 'autre' également à l'édition
            'waste_type' => 'required|string|in:plastique,organique,metal,verre,papier,electronique,dangereux,mixte,autre',
            'quantity' => 'required|integer|min:1|max:50',
            'description' => 'nullable|string|max:1000',
            'urgency' => 'required|string|in:low,medium,high,urgent',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], $messages);

        // Génération du titre automatique
        $title = 'Signalement - ' . Str::limit($validated['address'], 30);
        $description = $validated['description'] ?: "Signalement de {$validated['quantity']} sac(s) de déchets de type {$validated['waste_type']} à l'adresse: {$validated['address']}";

        $updateData = [
            'title' => $title,
            'description' => $description,
            'waste_type' => $validated['waste_type'],
            'address' => $validated['address'],
            'quantity' => $validated['quantity'],
            'urgency' => $validated['urgency'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ];

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($wasteReport->photo) {
                Storage::disk('public')->delete($wasteReport->photo);
            }
            $updateData['photo'] = $request->file('photo')->store('waste-reports', 'public');
        }

        $wasteReport->update($updateData);

        return redirect()->route('waste-reports.show', $wasteReport)
            ->with('success', 'Signalement mis à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WasteReport $wasteReport)
    {
        $this->authorize('delete', $wasteReport);
        
        if ($wasteReport->status !== 'pending') {
            return redirect()->route('waste-reports.index')
                ->with('error', 'Ce signalement ne peut plus être supprimé.');
        }

        // Supprimer la photo si elle existe
        if ($wasteReport->photo) {
            Storage::disk('public')->delete($wasteReport->photo);
        }

        $wasteReport->delete();

        return redirect()->route('waste-reports.index')
            ->with('success', 'Signalement supprimé avec succès!');
    }
}
