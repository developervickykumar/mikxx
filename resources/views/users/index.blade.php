@extends('layouts.master')

@section('content')
<div class="container">
    <h2>User Management</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Email</th><th>User Type</th><th>Role</th><th>Admin</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->user_type ?? '-' }}</td>
                <td>{{ $user->role->name ?? '-' }}</td>
                <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                <td>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">Edit</button>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignRoleModal{{ $user->id }}">Assign Role</button>
                </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('users.update', $user) }}">
                        @csrf @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Edit User</h5></div>
                            <div class="modal-body">
                                <input type="text" name="name" class="form-control mb-2" value="{{ $user->name }}" required>
                                <input type="email" name="email" class="form-control mb-2" value="{{ $user->email }}" required>
                                <input type="date" name="dob" class="form-control mb-2" value="{{ $user->dob }}">
                                <select name="gender" class="form-control mb-2">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ $user->gender === 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $user->gender === 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ $user->gender === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <input type="text" name="contact" class="form-control mb-2" value="{{ $user->contact }}" placeholder="Contact">
                                <input type="text" name="state" class="form-control mb-2" value="{{ $user->state }}" placeholder="State">
                                <input type="text" name="country" class="form-control mb-2" value="{{ $user->country }}" placeholder="Country">
                                <input type="text" name="user_type" class="form-control mb-2" value="{{ $user->user_type }}" placeholder="User Type">
                                <select name="is_admin" class="form-control mb-2">
                                    <option value="0" {{ !$user->is_admin ? 'selected' : '' }}>Not Admin</option>
                                    <option value="1" {{ $user->is_admin ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Save</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Assign Role Modal -->
            <div class="modal fade" id="assignRoleModal{{ $user->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" action="{{ route('users.assignRole', $user) }}">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title">Assign Role</h5></div>
                            <div class="modal-body">
                                <select name="role_id" class="form-control">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Assign</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add User</h5></div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                    <input type="date" name="dob" class="form-control mb-2" placeholder="DOB">
                    <select name="gender" class="form-control mb-2">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="contact" class="form-control mb-2" placeholder="Contact">
                    <input type="text" name="state" class="form-control mb-2" placeholder="State">
                    <input type="text" name="country" class="form-control mb-2" placeholder="Country">
                    <input type="text" name="user_type" class="form-control mb-2" placeholder="User Type (optional)">
                    <select name="is_admin" class="form-control mb-2">
                        <option value="0">Not Admin</option>
                        <option value="1">Admin</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit">Create</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
