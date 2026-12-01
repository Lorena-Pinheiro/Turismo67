<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\TourismEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $eventQuery = TourismEvent::query()
            ->with(['organizer:id,name', 'category:id,name', 'reviewer:id,name'])
            ->orderByDesc('featured')
            ->orderBy('date');

        if (! $user) {
            $eventQuery->where('status', 'approved')
                ->whereDate('date', '>=', now()->toDateString());
        } elseif ($user->role === UserRole::Organizer) {
            $eventQuery->where('organizer_id', $user->id);
        }

        if ($search = trim((string) $request->query('search'))) {
            $eventQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = trim((string) $request->query('category'))) {
            $eventQuery->whereHas('category', fn ($query) => $query->where('name', $category));
        }

        if ($date = trim((string) $request->query('date'))) {
            $eventQuery->whereDate('date', $date);
        }

        $events = $eventQuery->get()->map(function (TourismEvent $event) {
            $date = $event->date;

            return [
                'id' => $event->id,
                'name' => $event->name,
                'description' => $event->description,
                'category' => $event->category->name ?? 'Sem categoria',
                'date' => $date?->format('Y-m-d'),
                'startTime' => substr((string) $event->start_time, 0, 5),
                'endTime' => substr((string) $event->end_time, 0, 5),
                'venue' => $event->venue,
                'address' => $event->address,
                'image' => str_starts_with((string) $event->image, 'http')
                    ? $event->image
                    : asset($event->image),
                'ticketType' => $event->ticket_type === 'paid' ? 'Pago' : 'Gratuito',
                'price' => (float) $event->price,
                'status' => match ($event->status) {
                    'approved' => 'Aprovado',
                    'rejected' => 'Reprovado',
                    default => 'Pendente',
                },
                'organizer' => $event->organizer?->name,
                'reviewedBy' => $event->reviewer?->name,
                'rejectionReason' => $event->rejection_reason,
                'featured' => (bool) $event->featured,
            ];
        });

        $categories = Category::where('active', true)->orderBy('name')->pluck('name')->values();
        $curatorQuery = User::where('role', 'curator')->orderBy('name');

        if ($user?->role === UserRole::Admin) {
            $curators = $curatorQuery
                ->get(['id', 'name', 'email', 'active'])
                ->map(fn (User $curator): array => [
                    'id' => $curator->id,
                    'name' => $curator->name,
                    'email' => $curator->email,
                    'active' => (bool) $curator->active,
                ]);
        } else {
            $curators = $curatorQuery
                ->where('active', true)
                ->get(['id', 'name', 'active'])
                ->map(fn (User $curator): array => [
                    'id' => $curator->id,
                    'name' => $curator->name,
                    'active' => (bool) $curator->active,
                ]);
        }

        return Inertia::render('welcome', [
            'events' => $events,
            'categories' => $categories,
            'categoryIds' => Category::where('active', true)
                ->orderBy('name')
                ->pluck('id', 'name'),
            'curators' => $curators,
            'notifications' => $user
                ? $user->unreadNotifications()->latest()->limit(20)->get()->map(fn ($notification): array => [
                    'id' => $notification->id,
                    'message' => $notification->data['message'] ?? 'Seu evento foi atualizado.',
                    'status' => $notification->data['status'] ?? null,
                    'eventName' => $notification->data['event_name'] ?? null,
                    'rejectionReason' => $notification->data['rejection_reason'] ?? null,
                    'createdAt' => $notification->created_at?->toISOString(),
                ])
                : [],
            'filters' => [
                'search' => $request->query('search'),
                'category' => $request->query('category'),
                'date' => $request->query('date'),
            ],
        ]);
    }
}
