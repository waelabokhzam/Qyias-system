@extends('layout')

@section('title', 'Edit User')

@section('content')
<div class="form-container" style="max-width: 700px; margin: auto; padding: 25px; background: #f4f9ff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 25px; color: #0a2540;"> Edit User</h2>

    <form action="{{ url('admin/users/edit/'.$user->id) }}" method="POST">
        @csrf
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="reference" style="font-weight: 600;">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" id="reference" required
                   style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc;">
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="email" style="font-weight: 600;">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" id="email" required
                   style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc;">
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="status" style="font-weight: 600;">Status</label>
            <select name="status" id="status" required
                    style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; font-weight:600;">
                @php
                    $statuses = [
                        'inactive' => ['label'=>'Inactive','color'=>'#d9534f'],
                        'active' => ['label'=>'Active','color'=>'#5cb85c'],
                    ];
                @endphp
                @foreach($statuses as $key => $status)
                    <option value="{{ $key }}" {{ $user->status == $key ? 'selected' : '' }} style="color: {{ $status['color'] }};">
                        {{ $status['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="role" style="font-weight: 600;">Role</label>
            <select name="role" id="role" required
                    style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; font-weight:600;">
                @php
                    $roles = [
                        'admin' => ['label'=>'Admin','color'=>'#d9534f'],
                        'owner' => ['label'=>'Owner','color'=>'#5cb85c'],
                        'reviewer' => ['label'=>'Reviewer','color'=>'#5cb85c'],
                    ];
                @endphp
                @foreach($roles as $key => $role)
                    <option value="{{ $key }}" {{ $user->role == $key ? 'selected' : '' }} style="color: {{ $role['color'] }};">
                        {{ $role['label'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 25px;">
            <label for="password" style="font-weight: 600;">Change Password</label>
            <input type="password" name="password" id="password"
                   style="width: 100%; padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc;">
        </div>

        <div class="form-actions" style="text-align: center;">
            <button type="submit"
                    style="background: #0a2540; color: #fff; padding: 10px 22px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.3s;"
                    onmouseover="this.style.background='#133b5c';"
                    onmouseout="this.style.background='#0a2540';">
                Update Users
            </button>
        </div>
    </form>
</div>
@endsection
