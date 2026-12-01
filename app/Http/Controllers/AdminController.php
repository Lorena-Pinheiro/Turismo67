<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\TourismEvent;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function requireAdmin(Request $request): void
    {
        abort_unless($request->user()?->role === UserRole::Admin, 403);
    }

    public function storeCurator(Request $request): RedirectResponse
    {
        $this->requireAdmin($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
        ]);

        $curator = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make(Str::random(32)),
            'active' => true,
        ]);
        $curator->role = UserRole::Curator;
        $curator->save();

        $this->audit($request, 'curator.created', $curator);

        return back()->with('success', 'Perfil de curador criado.');
    }

    public function toggleCurator(Request $request, User $user): RedirectResponse
    {
        $this->requireAdmin($request);
        abort_unless($user->role === UserRole::Curator, 404);

        $user->active = ! $user->active;
        $user->save();
        $this->audit($request, 'curator.toggled', $user, ['active' => $user->active]);

        return back()->with('success', $user->active ? 'Curador ativado.' : 'Curador desativado.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->requireAdmin($request);
        $data = $request->validate(['name' => ['required', 'string', 'max:80', 'unique:categories,name']]);
        $category = Category::create(['name' => $data['name'], 'active' => true]);
        $this->audit($request, 'category.created', $category);

        return back()->with('success', 'Categoria adicionada.');
    }

    public function toggleCategory(Request $request, Category $category): RedirectResponse
    {
        $this->requireAdmin($request);
        $category->active = ! $category->active;
        $category->save();
        $this->audit($request, 'category.toggled', $category, ['active' => $category->active]);

        return back()->with('success', 'Status da categoria atualizado.');
    }

    public function destroyCategory(Request $request, Category $category): RedirectResponse
    {
        $this->requireAdmin($request);

        if ($category->events()->exists()) {
            abort(422, 'Esta categoria está sendo usada por eventos.');
        }

        $name = $category->name;
        $category->delete();
        $this->audit($request, 'category.deleted', $category, ['name' => $name]);

        return back()->with('success', 'Categoria removida.');
    }

    public function toggleFeatured(Request $request, TourismEvent $event): RedirectResponse
    {
        $this->requireAdmin($request);
        abort_unless($event->status === 'approved', 422, 'Somente eventos aprovados podem ser destacados.');

        $event->featured = ! $event->featured;
        $event->save();
        $this->audit($request, 'event.featured_toggled', $event, ['featured' => $event->featured]);

        return back()->with('success', 'Destaque atualizado.');
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    public function audit(Request $request, string $action, User|Category|TourismEvent $subject, array $changes = []): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
            'changes' => $changes,
            'ip_address' => $request->ip(),
        ]);
    }
}
