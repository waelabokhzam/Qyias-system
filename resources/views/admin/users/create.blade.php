
@extends('layout')

@section('title', 'Create User')

@section('content')
<div class="form-container">
    <h2>Create New User</h2>

    <form action="{{ url('admin/users/create') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email"  id="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="form-group">
            <label for="c_password">Confirmation Password</label>
            <input type="password" name="password_confirmation" id="c_password" required>
        </div>

        <div class="form-group">
            <label for="role">Role managment</label>
            <select name="role" id="role" required
                    style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; font-weight:600;">
                <option value="" selected disabled>Select Your Role</option>
                <option value="admin">Admin</option>
                <option value="owner">Owner</option>
                <option value="reviewer">Reviewer</option>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" required
                    style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; font-weight:600;">
                <option value="" selected disabled>Select Your Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Create</button>
        </div>
    </form>
</div>
@endsection
