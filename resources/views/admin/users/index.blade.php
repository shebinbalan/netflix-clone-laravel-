@extends('admin-module.app')

@section('content')
<div class="container mt-4">
    <h1 class="h3 mb-4">👥 User Management</h1>

    <!-- Toast Container -->
    <div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055"></div>

    <!-- Toast on Page Load -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}");
            });
        </script>
    @endif

    <!-- Search -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..." class="form-control">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <!-- User Table -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                @foreach (['id', 'name', 'email', 'role', 'status', 'created_at'] as $column)
                    <th>
                        <a href="{{ route('admin.users.index', ['sortBy' => $column, 'sortDir' => request('sortDir') == 'asc' ? 'desc' : 'asc'] + request()->except(['sortBy', 'sortDir'])) }}" class="text-decoration-none text-dark">
                            {{ ucfirst(str_replace('_', ' ', $column)) }}
                        </a>
                    </th>
                @endforeach
                <th>Plan</th>
                <th>Renewal</th>
                <th>Sub Status</th>
                <th>Actions</th> <!-- Moved to the end -->
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-capitalize">{{ $user->role }}</td>

                    <!-- Inline status dropdown -->
                    <td>
                        <select class="form-select form-select-sm status-select" data-id="{{ $user->id }}">
                            <option value="active" {{ $user->status != 'banned' ? 'selected' : '' }}>Active</option>
                            <option value="banned" {{ $user->status == 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                    </td>

                    <td>{{ $user->created_at->format('Y-m-d') }}</td>

                    <!-- Subscription fields -->
                    <td>{{ $user->subscription->plan ?? '-' }}</td>
                    <td>
                        {{ $user->subscription && $user->subscription->renewal_date
                            ? \Carbon\Carbon::parse($user->subscription->renewal_date)->format('Y-m-d')
                            : '-' 
                        }}
                    </td>
                    <td>{{ $user->subscription->status ?? '-' }}</td>

                    <!-- Actions at the end -->
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">Edit</button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">Delete</button>
                    </td>
                </tr>
                    

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserLabel{{ $user->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title">Edit User - {{ $user->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="role" class="form-select">
                                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">ithenna editil varathathath
    <label class="form-label">Subscription Plan</label>
    <select name="subscription_plan" class="form-select">
        <option value="free" {{ $user->subscription?->plan == 'free' ? 'selected' : '' }}>Free</option>
        <option value="basic" {{ $user->subscription?->plan == 'basic' ? 'selected' : '' }}>Basic</option>
        <option value="premium" {{ $user->subscription?->plan == 'premium' ? 'selected' : '' }}>Premium</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Renewal Date</label>
    <input type="date" name="renewal_date" class="form-control" value="{{ $user->subscription?->renewal_date }}">
</div>

<div class="mb-3">
    <label class="form-label">Subscription Status</label>
    <select name="subscription_status" class="form-select">
        <option value="active" {{ $user->subscription?->status == 'active' ? 'selected' : '' }}>Active</option>
        <option value="expired" {{ $user->subscription?->status == 'expired' ? 'selected' : '' }}>Expired</option>
        <option value="cancelled" {{ $user->subscription?->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
</div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-warning">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserLabel{{ $user->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}">
                                @csrf
                                @method('DELETE')
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Confirm Delete</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong>{{ $user->name }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>

<!-- Status Update Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('.status-select');

    selects.forEach(select => {
        select.addEventListener('change', function () {
            const userId = this.dataset.id;
            const newStatus = this.value;
            const originalValue = this.querySelector('option:not([value="' + newStatus + '"])').value;

            fetch(`/admin/users/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest' // This ensures Laravel recognizes it as AJAX
                },
                body: JSON.stringify({
                    _method: 'PUT',
                    status: newStatus
                })
            })
            .then(response => {
                // Check if the response is ok (status 200-299)
                if (!response.ok) {
                    // If not ok, still try to parse JSON to get error message
                    return response.json().then(errorData => {
                        throw new Error(errorData.message || `HTTP Error: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Status updated successfully!');
                } else {
                    throw new Error(data.message || 'Unknown error occurred');
                }
            })
            .catch(error => {
                console.error('Status update error:', error);
                
                // Revert the dropdown to original value
                this.value = originalValue;
                
                // Show error message
                showErrorToast(error.message || 'Failed to update status. Please try again.');
            });
        });
    });
});

function showToast(message) {
    const toastHTML = `
    <div class="toast show bg-success text-white mb-2" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <strong class="me-auto">Success</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">${message}</div>
    </div>`;
    const container = document.getElementById('toast-container');
    container.innerHTML = toastHTML;
    setTimeout(() => container.innerHTML = '', 4000);
}

function showErrorToast(message) {
    const toastHTML = `
    <div class="toast show bg-danger text-white mb-2" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-danger text-white">
            <strong class="me-auto">Error</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">${message}</div>
    </div>`;
    const container = document.getElementById('toast-container');
    container.innerHTML = toastHTML;
    setTimeout(() => container.innerHTML = '', 5000);
}
</script>
@endsection
