<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
   public function index(Request $request)
{
    $query = User::query();

    // Search
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    // Sort
    $sortBy = $request->get('sortBy', 'created_at');
    $sortDir = $request->get('sortDir', 'desc');
    $query->orderBy($sortBy, $sortDir);

    // Paginate
    $users = $query->paginate(10)->withQueryString();

    return view('admin.users.index', compact('users'));
}

public function update(Request $request, User $user)
{
    $data = $request->only(['name', 'email', 'role', 'status']);

    // ✅ If it's an AJAX request (e.g. status change dropdown)
    if ($request->ajax()) {
        try {
            $user->update($data);
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 📝 Regular form update
    $user->update($data);
     // ✨ Update or create subscription (only from form submission)
    $user->subscription()->updateOrCreate([], [
        'plan' => $request->subscription_plan,
        'renewal_date' => $request->renewal_date,
        'status' => $request->subscription_status,
    ]);

    return redirect()->route('admin.users.index')
        ->with('success', 'User updated successfully!');
}

public function destroy(User $user)
{
    $user->delete();
    return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
}
}
