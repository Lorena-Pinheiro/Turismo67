<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\TourismEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === UserRole::Organizer, 403);

        $data = $this->validateEvent($request);
        $category = Category::where('name', $data['category'])->where('active', true)->firstOrFail();

        $image = $this->storeImage($request);
        if (! $image) {
            return back()->withErrors(['image' => 'Adicione uma imagem válida para o evento.']);
        }

        $event = TourismEvent::create([
            'organizer_id' => $request->user()->id,
            'category_id' => $category->id,
            'name' => $data['name'],
            'description' => $data['description'],
            'date' => $data['date'],
            'start_time' => $data['startTime'],
            'end_time' => $data['endTime'],
            'venue' => $data['venue'],
            'address' => $data['address'],
            'image' => $image,
            'ticket_type' => $data['ticketType'] === 'Pago' ? 'paid' : 'free',
            'price' => $data['ticketType'] === 'Pago' ? $data['price'] : 0,
            'status' => 'pending',
        ]);

        $this->audit($request, 'event.created', $event);

        return to_route('home')->with('success', 'Evento enviado para análise da curadoria.');
    }

    public function update(Request $request, TourismEvent $event): RedirectResponse
    {
        Gate::authorize('update', $event);
        $data = $this->validateEvent($request);
        $category = Category::where('name', $data['category'])->where('active', true)->firstOrFail();

        $before = $event->only(['name', 'description', 'date', 'status']);
        $image = $request->hasFile('image') ? $this->storeImage($request) : $event->image;

        $event->update([
            'category_id' => $category->id,
            'name' => $data['name'],
            'description' => $data['description'],
            'date' => $data['date'],
            'start_time' => $data['startTime'],
            'end_time' => $data['endTime'],
            'venue' => $data['venue'],
            'address' => $data['address'],
            'image' => $image,
            'ticket_type' => $data['ticketType'] === 'Pago' ? 'paid' : 'free',
            'price' => $data['ticketType'] === 'Pago' ? $data['price'] : 0,
            'status' => 'pending',
            'reviewed_by' => null,
            'rejection_reason' => null,
        ]);

        $this->audit($request, 'event.updated', $event, ['before' => $before, 'after' => $event->only(['name', 'description', 'date', 'status'])]);

        return to_route('home')->with('success', 'Evento corrigido e enviado para nova análise.');
    }

    public function destroy(Request $request, TourismEvent $event): RedirectResponse
    {
        Gate::authorize('delete', $event);
        $name = $event->name;
        $event->delete();
        $this->audit($request, 'event.deleted', null, ['name' => $name]);

        return to_route('home')->with('success', 'Evento excluído.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
            'category' => ['required', 'string', Rule::exists('categories', 'name')->where(fn ($query) => $query->where('active', true))],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'startTime' => ['required', 'date_format:H:i'],
            'endTime' => ['required', 'date_format:H:i', 'after:startTime'],
            'venue' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:250'],
            'ticketType' => ['required', 'in:Gratuito,Pago'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => $request->hasFile('image')
                ? ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
                : ['nullable', 'string', 'url:http,https', 'max:2048'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            $url = trim((string) $request->input('image'));

            return $url !== '' ? $url : null;
        }

        return '/storage/'.$request->file('image')->store('events', 'public');
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function audit(Request $request, string $action, ?TourismEvent $event = null, array $changes = []): void
    {
        AuditLog::create([
            'user_id' => $request->user()?->id,
            'action' => $action,
            'subject_type' => $event ? TourismEvent::class : null,
            'subject_id' => $event?->id,
            'changes' => $changes,
            'ip_address' => $request->ip(),
        ]);
    }
}
