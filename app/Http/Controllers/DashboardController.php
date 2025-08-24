<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteReport;
use App\Models\Collection;
use App\Models\User;
use App\Models\Message;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Déterminer le rôle de l'utilisateur (utiliser hasRole() plus robuste)
        $userRole = 'user'; // par défaut
        $userRoles = $user->roles->pluck('name')->toArray();
        if (in_array('admin', $userRoles)) {
            $userRole = 'admin';
        } elseif (in_array('collector', $userRoles)) {
            $userRole = 'collector';
        }
        
        // Données spécifiques selon le rôle
        $dashboardData = [];
        
        if ($userRole === 'admin') {
            // Dashboard Administrateur
            $dashboardData = [
                'userRole' => 'admin',
                'stats' => [
                    // clés utilisées par la vue admin (ajout/normalisation)
                    'users' => User::count(),
                    'collectors' => User::role('collector')->count(),
                    'waste_reports' => WasteReport::count(),
                    'pending_reports' => WasteReport::whereNotIn('id', function($query) {
                        $query->select('waste_report_id')->from('collections');
                    })->count(),
                    'collections' => Collection::count(),
                    'collections_completed' => Collection::where('status', 'completed')->count(),
                    'assigned_collections' => Collection::where('status', 'assigned')->count(),
                    'messages_unread' => Message::whereNull('read_at')->count(),
                ],
                'recent_reports' => WasteReport::with('user')->latest()->take(5)->get(),
                'recent_collections' => Collection::with(['wasteReport.user', 'collector'])->latest()->take(5)->get(),
                // count messages for admin dashboard (today's count still available as separate key if needed)
                'messages_count' => Message::where('receiver_id', $user->id)->where('created_at', '>=', Carbon::today())->count(),
            ];
            
        } elseif ($userRole === 'collector') {
            // Dashboard Collecteur
            $dashboardData = [
                'userRole' => 'collector',
                'stats' => [
                    'my_collections' => Collection::where('collector_id', $user->id)->count(),
                    'pending_collections' => Collection::where('collector_id', $user->id)->where('status', 'assigned')->count(),
                    'in_progress' => Collection::where('collector_id', $user->id)->where('status', 'in_progress')->count(),
                    'completed' => Collection::where('collector_id', $user->id)->where('status', 'completed')->count(),
                ],
                'my_collections' => Collection::where('collector_id', $user->id)
                    ->with(['wasteReport.user'])
                    ->orderBy('scheduled_date', 'asc')
                    ->take(10)->get(),
                'urgent_collections' => Collection::where('collector_id', $user->id)
                    ->where('scheduled_date', '<=', Carbon::now()->addDays(2))
                    ->where('status', 'assigned')
                    ->with(['wasteReport.user'])
                    ->orderBy('scheduled_date', 'asc')
                    ->get(),
                'messages_count' => Message::where('receiver_id', $user->id)->where('created_at', '>=', Carbon::today())->count(),
            ];
            
        } else {
            // Dashboard Utilisateur standard
            $dashboardData = [
                'userRole' => 'user',
                'stats' => [
                    'my_reports' => WasteReport::where('user_id', $user->id)->count(),
                    'pending' => WasteReport::where('user_id', $user->id)->whereNotIn('id', function($query) {
                        $query->select('waste_report_id')->from('collections');
                    })->count(),
                    'in_progress' => WasteReport::where('user_id', $user->id)->whereIn('id', function($query) {
                        $query->select('waste_report_id')->from('collections')->where('status', '!=', 'completed');
                    })->count(),
                    'completed' => WasteReport::where('user_id', $user->id)->whereIn('id', function($query) {
                        $query->select('waste_report_id')->from('collections')->where('status', 'completed');
                    })->count(),
                ],
                'my_reports' => WasteReport::where('user_id', $user->id)->with('collection')->latest()->take(5)->get(),
                'messages_count' => Message::where('receiver_id', $user->id)->where('created_at', '>=', Carbon::today())->count(),
            ];
        }
        
        // Ajouter les activités récentes pour tous les rôles
        $recentActivity = [];
        if ($userRole === 'admin') {
            $recentReports = WasteReport::with('user')->latest()->take(3)->get();
            foreach ($recentReports as $report) {
                $recentActivity[] = "Nouveau signalement de {$report->user->name} - {$report->address}";
            }
            
            $recentCollections = Collection::with(['wasteReport.user', 'collector'])->latest()->take(2)->get();
            foreach ($recentCollections as $collection) {
                $recentActivity[] = "Collection assignée à {$collection->collector->name} - {$collection->wasteReport->address}";
            }
        } elseif ($userRole === 'collector') {
            $myCollections = Collection::where('collector_id', $user->id)->with('wasteReport')->latest()->take(5)->get();
            foreach ($myCollections as $collection) {
                $recentActivity[] = "Collection {$collection->status} - {$collection->wasteReport->address}";
            }
        } else {
            $myReports = WasteReport::where('user_id', $user->id)->with('collection')->latest()->take(5)->get();
            foreach ($myReports as $report) {
                $status = $report->collection ? $report->collection->status : 'en attente';
                $recentActivity[] = "Signalement {$status} - {$report->address}";
            }
        }
        
        $dashboardData['recent_activity'] = $recentActivity;

        return view('dashboard', compact('dashboardData'));
    }
}