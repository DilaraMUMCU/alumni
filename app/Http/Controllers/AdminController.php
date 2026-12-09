<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AdminController
 *
 * Protected by AuthMiddleware ('role:admin').
 * Provides centralized administrative oversight and direct data manipulation
 * across users/roles, job postings, candidate applications, and announcements.
 */
class AdminController extends Controller
{
    /**
     * Display the Admin Control Panel dashboard (GET /admin).
     */
    public function index(Request $request)
    {
        $roleFilter = $request->query('role');
        $search = trim((string) $request->query('search', ''));

        $usersQuery = User::query()->orderByDesc('id');

        if (!empty($roleFilter) && in_array($roleFilter, ['unverified', 'student', 'alumni', 'academics', 'admin'], true)) {
            if ($roleFilter === 'academics') {
                $usersQuery->whereIn('role', ['academics', 'academician']);
            } else {
                $usersQuery->where('role', $roleFilter);
            }
        }

        if ($search !== '') {
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $users = $usersQuery->get();
        $jobPostings = JobPosting::with(['user', 'applications'])->orderByDesc('id')->get();
        $applications = Application::with(['user', 'jobPosting'])->orderByDesc('id')->get();
        $announcements = Announcement::orderByDesc('pinned')->orderByDesc('id')->get();

        $stats = [
            'total_users'         => User::count(),
            'unverified_users'    => User::where('role', User::ROLE_UNVERIFIED)->count(),
            'students_count'      => User::where('role', User::ROLE_STUDENT)->count(),
            'alumni_count'        => User::where('role', User::ROLE_ALUMNI)->count(),
            'academics_count'     => User::whereIn('role', [User::ROLE_ACADEMICS, 'academician'])->count(),
            'admins_count'        => User::where('role', User::ROLE_ADMIN)->count(),
            'jobs_count'          => $jobPostings->count(),
            'applications_count'  => $applications->count(),
            'announcements_count' => $announcements->count(),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'users',
            'jobPostings',
            'applications',
            'announcements',
            'roleFilter',
            'search'
        ));
    }

    /**
     * Update any user's role from the Admin Panel (PATCH /admin/users/{id}/role).
     */
    public function updateUserRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:unverified,student,alumni,academics,admin'],
        ]);

        $user = User::find($id);
        if (!$user) {
            return $this->respond($request, false, "User with ID #{$id} not found.", 404);
        }

        $oldRole = $user->role;
        $user->role = $validated['role'];
        $user->save();

        // Notify user of role change / verification via Mailtrap
        if ($oldRole !== $user->role) {
            app(MailService::class)->sendRoleUpdatedEmail($user, $oldRole, $user->role);
        }

        $newLabel = User::formatRoleLabel($user->role);
        $message = "User '{$user->name}' role updated from '{$oldRole}' to '{$newLabel}' ({$user->role}).";

        return $this->respond($request, true, $message, 200, ['user' => $user->toArray()]);
    }

    /**
     * Delete a user from the Admin Panel (DELETE /admin/users/{id}).
     */
    public function deleteUser(Request $request, $id)
    {
        if ((int) $id === (int) Auth::id()) {
            return $this->respond($request, false, 'You cannot delete your own active administrator account.', 422);
        }

        $user = User::find($id);
        if (!$user) {
            return $this->respond($request, false, "User #{$id} to delete was not found.", 404);
        }

        $name = $user->name;
        $user->delete();

        return $this->respond($request, true, "User '{$name}' (#{$id}) has been deleted from the system.");
    }

    /**
     * Update a candidate's job application status (PATCH /admin/applications/{id}/status).
     */
    public function updateApplicationStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewing,shortlisted,accepted,rejected'],
        ]);

        $application = Application::find($id);
        if (!$application) {
            return $this->respond($request, false, "Application #{$id} not found.", 404);
        }

        $application->update(['status' => $validated['status']]);

        return $this->respond(
            $request,
            true,
            "Application #{$id} status updated to '{$validated['status']}'.",
            200,
            ['application' => $application->toArray()]
        );
    }

    /**
     * Toggle an announcement's active or pinned flag (PATCH /admin/announcements/{id}/toggle).
     */
    public function toggleAnnouncement(Request $request, $id)
    {
        $validated = $request->validate([
            'field' => ['required', 'in:is_active,pinned'],
        ]);

        $announcement = Announcement::find($id);
        if (!$announcement) {
            return $this->respond($request, false, "Announcement #{$id} not found.", 404);
        }

        $field = $validated['field'];
        $announcement->{$field} = !$announcement->{$field};
        $announcement->save();

        $label = $field === 'pinned' ? 'Pinned' : 'Active';
        $state = $announcement->{$field} ? 'Enabled' : 'Disabled';

        return $this->respond(
            $request,
            true,
            "Announcement #{$id} {$label} status updated to '{$state}'.",
            200,
            ['announcement' => $announcement->toArray()]
        );
    }

    /**
     * Delete a job posting from the Admin Panel (DELETE /admin/job-postings/{id}).
     */
    public function deleteJobPosting(Request $request, $id)
    {
        $job = JobPosting::find($id);
        if (!$job) {
            return $this->respond($request, false, "Job posting #{$id} not found.", 404);
        }

        $title = $job->title;
        $job->delete();

        return $this->respond($request, true, "Job posting '{$title}' (#{$id}) has been removed.");
    }

    /**
     * Delete an announcement from the Admin Panel (DELETE /admin/announcements/{id}).
     */
    public function deleteAnnouncement(Request $request, $id)
    {
        $announcement = Announcement::find($id);
        if (!$announcement) {
            return $this->respond($request, false, "Announcement #{$id} not found.", 404);
        }

        $title = $announcement->title;
        $announcement->delete();

        return $this->respond($request, true, "Announcement '{$title}' (#{$id}) has been deleted.");
    }

    /**
     * Send a test email through Mailtrap API from the Admin Panel (POST /admin/mail/test).
     */
    public function sendTestMail(Request $request, MailService $mailService)
    {
        $validated = $request->validate([
            'to_email' => ['required', 'email', 'max:191'],
            'to_name'  => ['nullable', 'string', 'max:191'],
            'subject'  => ['nullable', 'string', 'max:200'],
            'message'  => ['nullable', 'string', 'max:2000'],
        ]);

        $result = $mailService->sendTestEmail(
            $validated['to_email'],
            $validated['to_name'] ?? null,
            $validated['subject'] ?? null,
            $validated['message'] ?? null
        );

        $msg = $result['sent']
            ? "Test email sent to '{$validated['to_email']}' via Mailtrap ({$result['mode']})."
            : 'Failed to send email: ' . ($result['error'] ?? 'Unknown error');

        return $this->respond($request, (bool) $result['sent'], $msg, $result['sent'] ? 200 : 422, ['mail' => $result]);
    }

    /**
     * Return either a JSON response (API/AJAX) or a redirect with flash message (Web).
     */
    protected function respond(Request $request, bool $success, string $message, int $status = 200, array $extra = [])
    {
        if ($request->wantsJson() || $request->isJson()) {
            return response()->json(array_merge([
                'success' => $success,
                'message' => $message,
            ], $extra), $status);
        }

        return redirect('/admin')->with($success ? 'success' : 'error', $message);
    }
}
