<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\WasteReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CollectionController extends Controller
{
    use AuthorizesRequests;
 
    /**
     * Afficher la liste des collections
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Collection::with(['wasteReport.user', 'collector'])
            ->orderBy('created_at', 'desc');

        // Si collecteur (et pas admin), ne voir que ses propres collections
        $roles = $user->roles->pluck('name');
        if ($roles->contains('collector') && !$roles->contains('admin')) {
            $query->where('collector_id', $user->id);
        }

        // Filtre urgence : si ?urgent=1, ne garder que les collections dont le signalement est urgent
        if ($request->has('urgent') && $request->urgent == 1) {
            $query->whereHas('wasteReport', function($q) {
                $q->where('urgency', 'urgent');
            });
        }

        // Appliquer le filtre de statut si présent
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $collections = $query->paginate(15);

        // Préserver les paramètres de filtrage dans la pagination
        $collections->appends($request->query());

        return view('collections.index', compact('collections'));
    }

    /**
     * Afficher le formulaire de création d'une nouvelle collection
     */
    public function create(Request $request)
    {
        // Récupérer les signalements en attente (sans collection assignée)
        $wasteReports = WasteReport::whereNotIn('id', function($query) {
            $query->select('waste_report_id')->from('collections');
        })->with('user')->get();
        // la vue attend $pendingReports
        $pendingReports = $wasteReports;

        // Récupérer les collecteurs (utilisateurs avec le rôle collector)
        $collectors = User::role('collector')->get();

        // Vérifier si un waste_report_id spécifique est passé en paramètre
        $selectedWasteReportId = $request->get('waste_report_id');
        $selectedWasteReport = null;
        
        if ($selectedWasteReportId) {
            $selectedWasteReport = WasteReport::find($selectedWasteReportId);
        }

    return view('collections.create', compact('wasteReports', 'pendingReports', 'collectors', 'selectedWasteReportId', 'selectedWasteReport'));
    }

    /**
     * Enregistrer une nouvelle collection
     */
    public function store(Request $request)
    {
        $request->validate([
            'waste_report_id' => 'required|exists:waste_reports,id',
            'collector_id' => 'required|exists:users,id',
            'scheduled_date' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    if (strtotime($value) < strtotime(now()->format('Y-m-d H:i'))) {
                        $fail('La date de collecte doit être aujourd\'hui ou dans le futur.');
                    }
                }
            ],
            'notes' => 'nullable|string|max:500'
        ]);

        // Vérifier que le signalement n'est pas déjà assigné
        if (Collection::where('waste_report_id', $request->waste_report_id)->exists()) {
            return back()->withErrors(['waste_report_id' => 'Ce signalement est déjà assigné à un collecteur.']);
        }

        Collection::create([
            'waste_report_id' => $request->waste_report_id,
            'collector_id' => $request->collector_id,
            'scheduled_date' => $request->scheduled_date,
            'status' => 'assigned',
            'notes' => $request->notes,
            'assigned_at' => now(),
            'assigned_by' => Auth::id()
        ]);

        return redirect()->route('collections.index')->with('success', 'Collection assignée avec succès !');
    }

    /**
     * Assign multiple waste reports to a collector (bulk assign)
     */
    public function bulkAssign(Request $request)
    {
        $this->authorize('create', Collection::class);

        $request->validate([
            'report_ids' => 'required|array|min:1',
            'report_ids.*' => 'integer|exists:waste_reports,id',
            'collector_id' => 'required|integer|exists:users,id',
            'scheduled_date' => 'nullable|date',
        ]);

        $reportIds = $request->input('report_ids');
        $collectorId = $request->input('collector_id');
        $scheduled = $request->input('scheduled_date') ?: now()->toDateString();

        $created = 0;
        foreach ($reportIds as $rid) {
            // skip if already assigned
            if (Collection::where('waste_report_id', $rid)->exists()) continue;

            Collection::create([
                'waste_report_id' => $rid,
                'collector_id' => $collectorId,
                'scheduled_date' => $scheduled,
                'status' => 'assigned',
                'assigned_at' => now(),
                'assigned_by' => Auth::id(),
            ]);
            $created++;
        }

        return redirect()->back()->with('success', "{$created} signalement(s) assigné(s) avec succès.");
    }

    /**
     * Afficher les détails d'une collection
     */
    public function show(Collection $collection)
    {
        $collection->load(['wasteReport.user', 'collector']);
        return view('collections.show', compact('collection'));
    }

    /**
     * Mettre à jour le statut d'une collection
     */
    public function updateStatus(Request $request, Collection $collection)
    {
        $request->validate([
            'status' => 'required|in:in_progress,completed',
            'notes' => 'nullable|string|max:500'
        ]);

        $updateData = [
            'status' => $request->status
        ];

        // Ajouter les timestamps selon le nouveau statut
        if ($request->status === 'in_progress' && $collection->status === 'assigned') {
            $updateData['started_at'] = now();
        } elseif ($request->status === 'completed') {
            $updateData['completed_at'] = now();
            if (!$collection->started_at) {
                $updateData['started_at'] = now();
            }
        }

        // Ajouter les notes si fournies
        if ($request->notes) {
            $updateData['notes'] = $collection->notes ? $collection->notes . "\n" . $request->notes : $request->notes;
        }

        $collection->update($updateData);

        return back()->with('success', 'Statut mis à jour avec succès !');
    }

    /**
     * Supprimer une collection (annuler l'assignment)
     */
    public function destroy(Collection $collection)
    {
        // Ne permettre la suppression que si la collection n'est pas terminée
        if ($collection->status === 'completed') {
            return back()->withErrors(['error' => 'Impossible d\'annuler une collection terminée.']);
        }

        $collection->delete();

        return redirect()->route('collections.index')->with('success', 'Assignment annulée avec succès !');
    }
}