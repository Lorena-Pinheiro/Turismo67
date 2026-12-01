<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\TourismEvent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function statistics(Request $request): JsonResponse
    {
        $user = $request->user();

        $events = TourismEvent::query();
        if ($user?->role === UserRole::Organizer) {
            $events->where('organizer_id', $user->id);
        }

        $base = clone $events;

        return response()->json([
            'events' => [
                'total' => (clone $base)->count(),
                'pending' => (clone $base)->where('status', 'pending')->count(),
                'approved' => (clone $base)->where('status', 'approved')->count(),
                'rejected' => (clone $base)->where('status', 'rejected')->count(),
                'featured' => (clone $base)->where('featured', true)->count(),
            ],
            'users' => $user?->role === UserRole::Admin ? [
                'total' => User::count(),
                'organizers' => User::where('role', 'organizer')->count(),
                'curators' => User::where('role', 'curator')->count(),
                'admins' => User::where('role', 'admin')->count(),
                'active' => User::where('active', true)->count(),
            ] : null,
            'categories' => $user?->role === UserRole::Admin
                ? Category::where('active', true)->count()
                : null,
            'recentAuditLogs' => $user?->role === UserRole::Admin
                ? AuditLog::with('user:id,name')->latest()->limit(20)->get()
                : [],
        ]);
    }
}
