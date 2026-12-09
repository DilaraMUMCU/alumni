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
            'name.required'           => 'Ad Soyad alanı zorunludur.',
            'email.required'          => 'E-posta adresi zorunludur.',
            'email.email'             => 'Lütfen geçerli bir e-posta adresi giriniz.',
            'email.unique'            => 'Bu e-posta adresi sistemde zaten başka bir kullanıcıya kayıtlı.',
            'role.in'                 => 'Seçilen üyelik rolü geçerli değildir.',
            'graduation_year.integer' => 'Mezuniyet yılı geçerli bir sayı olmalıdır.',
            'linkedin_url.url'        => 'LinkedIn adresi geçerli bir URL (https://...) olmalıdır.',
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

        return redirect('/users')->with('success', "Kullanıcı '{$user->name}' başarıyla oluşturuldu ve listeye eklendi!");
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
            return redirect('/users')->with('error', "ID #{$id} ile kayıtlı kullanıcı bulunamadı.");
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
            return redirect('/users')->with('error', "Düzenlenecek kullanıcı #{$id} bulunamadı.");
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
            return redirect('/users')->with('error', "Güncellenecek kullanıcı #{$id} bulunamadı.");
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
            'name.required'           => 'Ad Soyad alanı zorunludur.',
            'email.required'          => 'E-posta adresi zorunludur.',
            'email.email'             => 'Lütfen geçerli bir e-posta adresi giriniz.',
            'email.unique'            => 'Bu e-posta adresi sistemde zaten başka bir kullanıcıya kayıtlı.',
            'role.in'                 => 'Seçilen üyelik rolü geçerli değildir.',
            'graduation_year.integer' => 'Mezuniyet yılı geçerli bir sayı olmalıdır.',
            'graduation_year.min'     => 'Mezuniyet yılı 1950 veya sonrası olmalıdır.',
            'graduation_year.max'     => 'Mezuniyet yılı 2035 veya öncesi olmalıdır.',
            'linkedin_url.url'        => 'LinkedIn adresi geçerli bir URL (https://...) olmalıdır.',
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

        return redirect("/users/{$id}")->with('success', "Kullanıcı #{$id} ({$user->name}) başarıyla güncellendi!");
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
                    'message' => 'Aktif oturum açtığınız kendi yönetici hesabınızı silemezsiniz.',
                ], 422);
            }
            return redirect("/users/{$id}")->with('error', 'Aktif oturum açtığınız kendi yönetici hesabınızı silemezsiniz.');
        }

        try {
            $deletedUser = User::deleteById($id);
        } catch (QueryException $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bu kullanıcıya bağlı ilan, başvuru veya etkinlik kayıtları olduğu için silinemedi.',
                ], 409);
            }
            return redirect("/users/{$id}")->with('error', 'Bu kullanıcıya bağlı ilan, başvuru veya etkinlik kayıtları olduğu için silinemedi.');
        }

        if (!$deletedUser) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "User with ID {$id} not found.",
                ], 404);
            }
            return redirect('/users')->with('error', "Silinecek kullanıcı #{$id} bulunamadı.");
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success'      => true,
                'source'       => 'UserController@destroy',
                'message'      => "User {$id} deleted successfully via UserController.",
                'deleted_user' => $deletedUser->toArray(),
            ]);
        }

        return redirect('/users')->with('success', "Kullanıcı #{$id} ({$deletedUser->name}) başarıyla sistemden silindi!");
    }
}
