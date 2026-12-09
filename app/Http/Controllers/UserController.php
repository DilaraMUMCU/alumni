<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * UserController (Web Controller with View Layer)
 * 
 * Handles all web-level user CRUD operations and renders Blade templates.
 */
class UserController extends Controller
{
    /**
     * Display a listing of users (GET /users).
     */
    public function index()
    {
        $users = User::with(['jobPostings', 'events'])->orderByDesc('id')->get();

        if (view()->exists('users.index')) {
            return view('users.index', compact('users'));
        }

        return response()->json([
            'success' => true,
            'source'  => 'UserController@index',
            'count'   => count($users),
            'data'    => $users instanceof \Illuminate\Support\Collection ? $users->toArray() : array_map(fn($u) => $u->toArray(), $users),
        ]);
    }

    /**
     * Show the form for creating a new user (GET /users/create).
     */
    public function create()
    {
        if (view()->exists('users.create')) {
            return view('users.create');
        }

        return response()->json([
            'success' => true,
            'source'  => 'UserController@create',
            'message' => 'User create form view placeholder',
            'fields'  => ['name', 'email', 'role', 'department', 'graduation_year', 'current_company', 'job_title', 'skills', 'linkedin_url'],
        ]);
    }

    /**
     * Store a newly created user in storage (POST /users).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => ['required', 'string', 'min:2', 'max:191'],
            'email'           => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'role'            => ['required', 'string', Rule::in(['unverified', 'student', 'alumni', 'academics', 'admin'])],
            'department'      => ['nullable', 'string', 'max:191'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:2035'],
            'current_company' => ['nullable', 'string', 'max:191'],
            'job_title'       => ['nullable', 'string', 'max:191'],
            'linkedin_url'    => ['nullable', 'url', 'max:255'],
            'skills'          => ['nullable'],
        ], [
            'name.required'           => 'Full name is required.',
            'email.required'          => 'Email address is required.',
            'email.email'             => 'Please enter a valid email address.',
            'email.unique'            => 'This email address is already registered to another user.',
            'role.in'                 => 'The selected membership role is invalid.',
            'graduation_year.integer' => 'Graduation year must be a valid number.',
            'linkedin_url.url'        => 'LinkedIn URL must be a valid URL (https://...).',
        ]);

        $user = User::create([
            'name'            => trim($validated['name']),
            'email'           => strtolower(trim($validated['email'])),
            'role'            => $validated['role'],
            'department'      => !empty($validated['department']) ? trim($validated['department']) : null,
            'graduation_year' => $validated['graduation_year'] !== '' && isset($validated['graduation_year']) ? (int) $validated['graduation_year'] : null,
            'current_company' => !empty($validated['current_company']) ? trim($validated['current_company']) : null,
            'job_title'       => !empty($validated['job_title']) ? trim($validated['job_title']) : null,
            'linkedin_url'    => !empty($validated['linkedin_url']) ? trim($validated['linkedin_url']) : null,
            'skills'          => !empty($validated['skills']) ? $validated['skills'] : null,
        ]);

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'source'  => 'UserController@store',
                'message' => 'User created successfully via UserController',
                'data'    => $user->toArray(),
            ], 201);
        }

        return redirect('/users')->with('success', "User '{$user->name}' created and added to the directory successfully.");
    }

    /**
     * Display the specified user (GET /users/{id}).
     */
    public function show($id)
    {
        $user = User::with(['jobPostings', 'events', 'mentorRelationships.mentee', 'menteeRelationships.mentor'])->find($id);

        if (!$user) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "User with ID {$id} not found.",
                ], 404);
            }
            return redirect('/users')->with('error', "User with ID #{$id} not found.");
        }

        if (view()->exists('users.show')) {
            return view('users.show', compact('user'));
        }

        return response()->json([
            'success' => true,
            'source'  => 'UserController@show',
            'data'    => $user->toArray(),
        ]);
    }

    /**
     * Show the form for editing the specified user (GET /users/{id}/edit).
     */
    public function edit($id)
    {
        $user = User::find($id);

        if (!$user) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "User with ID {$id} not found.",
                ], 404);
            }
            return redirect('/users')->with('error', "User #{$id} to edit was not found.");
        }

        if (view()->exists('users.edit')) {
            return view('users.edit', compact('user'));
        }

        return response()->json([
            'success' => true,
            'source'  => 'UserController@edit',
            'message' => 'User edit form view placeholder',
            'data'    => $user->toArray(),
        ]);
    }

    /**
     * Update the specified user in storage (PUT/PATCH /users/{id}).
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "User with ID {$id} not found.",
                ], 404);
            }
            return redirect('/users')->with('error', "User #{$id} to update was not found.");
        }

        $validated = $request->validate([
            'name'            => ['required', 'string', 'min:2', 'max:191'],
            'email'           => ['required', 'string', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'role'            => ['required', 'string', Rule::in(['unverified', 'student', 'alumni', 'academics', 'admin'])],
            'department'      => ['nullable', 'string', 'max:191'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:2035'],
            'current_company' => ['nullable', 'string', 'max:191'],
            'job_title'       => ['nullable', 'string', 'max:191'],
            'linkedin_url'    => ['nullable', 'url', 'max:255'],
            'skills'          => ['nullable'],
        ], [
            'name.required'           => 'Full name is required.',
            'email.required'          => 'Email address is required.',
            'email.email'             => 'Please enter a valid email address.',
            'email.unique'            => 'This email address is already registered to another user.',
            'role.in'                 => 'The selected membership role is invalid.',
            'graduation_year.integer' => 'Graduation year must be a valid number.',
            'graduation_year.min'     => 'Graduation year must be 1950 or later.',
            'graduation_year.max'     => 'Graduation year must be 2035 or earlier.',
            'linkedin_url.url'        => 'LinkedIn URL must be a valid URL (https://...).',
        ]);

        $payload = [
            'name'            => trim($validated['name']),
            'email'           => strtolower(trim($validated['email'])),
            'role'            => $validated['role'],
            'department'      => !empty($validated['department']) ? trim($validated['department']) : null,
            'graduation_year' => ($validated['graduation_year'] ?? null) !== null && $validated['graduation_year'] !== ''
                ? (int) $validated['graduation_year']
                : null,
            'current_company' => !empty($validated['current_company']) ? trim($validated['current_company']) : null,
            'job_title'       => !empty($validated['job_title']) ? trim($validated['job_title']) : null,
            'linkedin_url'    => !empty($validated['linkedin_url']) ? trim($validated['linkedin_url']) : null,
            'skills'          => !empty($validated['skills']) ? $validated['skills'] : null,
        ];

        $user->update($payload);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'source'  => 'UserController@update',
                'message' => "User {$id} updated successfully via UserController",
                'data'    => $user->toArray(),
            ]);
        }

        return redirect("/users/{$id}")->with('success', "User #{$id} ({$user->name}) updated successfully.");
    }

    /**
     * Remove the specified user from storage (DELETE /users/{id}).
     */
    public function destroy(Request $request, $id)
    {
        if (Auth::check() && (string) Auth::id() === (string) $id) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own currently signed-in administrator account.',
                ], 422);
            }
            return redirect("/users/{$id}")->with('error', 'You cannot delete your own currently signed-in administrator account.');
        }

        try {
            $deletedUser = User::deleteById($id);
        } catch (QueryException $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This user cannot be deleted because they have associated job postings, applications, or event records.',
                ], 409);
            }
            return redirect("/users/{$id}")->with('error', 'This user cannot be deleted because they have associated job postings, applications, or event records.');
        }

        if (!$deletedUser) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "User with ID {$id} not found.",
                ], 404);
            }
            return redirect('/users')->with('error', "User #{$id} to delete was not found.");
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success'      => true,
                'source'       => 'UserController@destroy',
                'message'      => "User {$id} deleted successfully via UserController.",
                'deleted_user' => $deletedUser->toArray(),
            ]);
        }

        return redirect('/users')->with('success', "User #{$id} ({$deletedUser->name}) deleted from the system successfully.");
    }
}
