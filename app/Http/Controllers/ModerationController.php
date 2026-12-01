<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\TourismEvent;
use App\Notifications\EventModerated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ModerationController extends Controller
{
    public function approve(Request $request, TourismEvent $event): RedirectResponse
    {
        Gate::authorize('moderate', $event);

        $event->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => null,
        ]);

        $event->organizer->notify(new EventModerated($event));
        $this->audit($request, 'event.approved', $event);

        return back()->with('success', 'Evento aprovado e publicado.');
    }

    public function reject(Request $request, TourismEvent $event): RedirectResponse
    {
        Gate::authorize('moderate', $event);

        $data = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $event->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'rejection_reason' => $data['reason'],
        ]);

        $event->organizer->notify(new EventModerated($event));
        $this->audit($request, 'event.rejected', $event, ['reason' => $data['reason']]);

        return back()->with('success', 'Motivo enviado ao organizador.');
    }

    private function audit(Request $request, string $action, TourismEvent $event, array $changes = []): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => TourismEvent::class,
            'subject_id' => $event->id,
            'changes' => $changes,
            'ip_address' => $request->ip(),
        ]);
    }
}
