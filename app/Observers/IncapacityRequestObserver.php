<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\IncapacityRequest;
use App\Notifications\NewIncapacityRequestNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class IncapacityRequestObserver
{
    /**
     * Handle the IncapacityRequest "created" event.
     */
    public function created(IncapacityRequest $incapacityRequest): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => get_class($incapacityRequest),
            'model_id' => $incapacityRequest->id,
            'new_values' => $incapacityRequest->getAttributes(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        // Enviar notificación al usuario que creó la solicitud si hay un usuario autenticado
        if (Auth::check()) {
            Auth::user()->notify(new NewIncapacityRequestNotification($incapacityRequest));
        }
    }

    /**
     * Handle the IncapacityRequest "updated" event.
     */
    public function updated(IncapacityRequest $incapacityRequest): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => get_class($incapacityRequest),
            'model_id' => $incapacityRequest->id,
            'old_values' => $incapacityRequest->getOriginal(),
            'new_values' => $incapacityRequest->getChanges(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Handle the IncapacityRequest "deleted" event.
     */
    public function deleted(IncapacityRequest $incapacityRequest): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => get_class($incapacityRequest),
            'model_id' => $incapacityRequest->id,
            'old_values' => $incapacityRequest->getAttributes(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Handle the IncapacityRequest "restored" event.
     */
    public function restored(IncapacityRequest $incapacityRequest): void
    {
        //
    }

    /**
     * Handle the IncapacityRequest "force deleted" event.
     */
    public function forceDeleted(IncapacityRequest $incapacityRequest): void
    {
        //
    }
}
