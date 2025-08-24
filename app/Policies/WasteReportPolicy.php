<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WasteReport;
use Illuminate\Auth\Access\Response;

class WasteReportPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-own-waste-reports') || 
               $user->hasPermissionTo('view-all-waste-reports');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WasteReport $wasteReport): bool
    {
        // Admin peut voir tous les signalements
        if ($user->hasPermissionTo('view-all-waste-reports')) {
            return true;
        }
        
        // Utilisateur peut voir ses propres signalements
        if ($user->hasPermissionTo('view-own-waste-reports')) {
            return $wasteReport->user_id === $user->id;
        }
        
        // Collecteur peut voir les signalements qui lui sont assignés
        if ($user->hasRole('collector') && $wasteReport->collection) {
            return $wasteReport->collection->collector_id === $user->id;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-waste-report');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WasteReport $wasteReport): bool
    {
        // Admin peut modifier tous les signalements
        if ($user->hasPermissionTo('manage-waste-reports')) {
            return true;
        }
        
        // Utilisateur peut modifier ses propres signalements seulement s'ils sont en attente
        if ($user->hasPermissionTo('view-own-waste-reports')) {
            return $wasteReport->user_id === $user->id && $wasteReport->status === 'pending';
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WasteReport $wasteReport): bool
    {
        // Admin peut supprimer tous les signalements
        if ($user->hasPermissionTo('manage-waste-reports')) {
            return true;
        }
        
        // Utilisateur peut supprimer ses propres signalements seulement s'ils sont en attente
        if ($user->hasPermissionTo('view-own-waste-reports')) {
            return $wasteReport->user_id === $user->id && $wasteReport->status === 'pending';
        }
        
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WasteReport $wasteReport): bool
    {
        return $user->hasPermissionTo('manage-waste-reports');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WasteReport $wasteReport): bool
    {
        return $user->hasPermissionTo('manage-waste-reports');
    }
}
