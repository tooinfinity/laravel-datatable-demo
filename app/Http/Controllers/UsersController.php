<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use TooInfinity\LaravelDataTable\Column;
use TooInfinity\LaravelDataTable\DataTable;

class UsersController extends Controller
{
    /**
     * Display a listing of users with server-side pagination, search, sort, and filters.
     */
    public function index(Request $request): Response
    {
        $users = DataTable::query(User::query())
            ->columns([
                Column::make('id')
                    ->label('ID')
                    ->hidden()
                    ->sortable(),

                Column::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Column::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                Column::make('role')
                    ->label('Role')
                    ->searchable()
                    ->sortable()
                    ->filterable()
                    ->filterType('select')
                    ->filterOptions([
                        ['value' => 'admin', 'label' => 'Admin'],
                        ['value' => 'editor', 'label' => 'Editor'],
                        ['value' => 'viewer', 'label' => 'Viewer'],
                        ['value' => 'user', 'label' => 'User'],
                    ]),

                Column::make('email_verified_at')
                    ->label('Verified')
                    ->filterable()
                    ->filterType('boolean'),

                Column::make('created_at')
                    ->label('Created')
                    ->sortable(),
            ])
            ->responseKey('id')
            ->defaultSort('name', 'asc')
            ->perPage(10)
            ->handle();

        return Inertia::render('users/index', [
            'users' => $users,
        ]);
    }

    /**
     * Perform a contextual bulk action on the selected users.
     *
     * Demo-only endpoint: supports deleting the selected users while refusing
     * to delete the currently authenticated user.
     */
    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:delete'],
            'selected' => ['required', 'array', 'min:1'],
            'selected.*' => ['required', 'integer', 'exists:users,id'],
        ]);

        $selected = $validated['selected'];
        $authId = $request->user()->getKey();

        $deleted = User::whereKey($selected)
            ->whereKeyNot($authId)
            ->delete();

        return redirect()
            ->route('users')
            ->with('success', "Deleted {$deleted} user(s).");
    }
}
