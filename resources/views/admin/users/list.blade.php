@extends('layout')

@section('title', 'List of Users')

@section('content')

<div class="container-fluid py-4">

    <!-- Header -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <h2 style="color:#0a2540; font-weight:700;">👥 Users List</h2>
        <a href="{{ url('admin/users/add') }}"
           style="background:#0a2540; color:#fff; padding:10px 20px; border-radius:10px;
                  text-decoration:none; font-weight:600; transition:0.3s;"
           onmouseover="this.style.background='#133b5c';"
           onmouseout="this.style.background='#0a2540';">
           + Add New User
        </a>
    </div>

    <!-- Table -->
    <div style="background:#fff; border-radius:15px; padding:20px; box-shadow:0 6px 18px rgba(0,0,0,0.1); overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f4f9ff; color:#0a2540; text-align:left;">
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">#</th>
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">Name</th>
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">Email</th>
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">Role</th>
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">Status</th>
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">Created At</th>
                    <th style="padding:12px 15px; border-bottom:2px solid #e0e0e0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                <tr style="border-bottom:1px solid #e0e0e0; transition:0.2s;" 
                    onmouseover="this.style.background='#f4f9ff';" 
                    onmouseout="this.style.background='';">

                    <td style="padding:12px 15px;">{{ $index + 1 }}</td>
                    <td style="padding:12px 15px;">{{ $user->name  }}@if(Auth::check() && Auth::id() === $user->id)
                            <span style="color:#ff9800; font-weight:bold;">★</span>
                        @endif
                    </td>
                    <td style="padding:12px 15px;">{{ $user->email }}</td>
                    <td style="padding:12px 15px;">
                        <span style="background:#e3f2fd; color:#0a2540; padding:4px 10px; border-radius:50px; font-size:13px;">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td style="padding:12px 15px;">
                        @php
                            $statusColors = [
                                'inactive' => ['bg'=>'#f8d7da','color'=>'#721c24','label'=>'Inactive'],
                                'active' => ['bg'=>'#66BB6A','color'=>'#155724','label'=>'Active'],
                            ];
                        @endphp
                        <span style="background:{{ $statusColors[$user->status]['bg'] }};
                                     color:{{ $statusColors[$user->status]['color'] }};
                                     padding:5px 14px; border-radius:50px; font-size:12px; font-weight:600;">
                            {{ $statusColors[$user->status]['label'] }}
                        </span>
                    </td>
                    <td style="padding:12px 15px;">{{ $user->created_at->format('Y-m-d H:i') }}</td>
                    <td style="padding:12px 15px; display:flex; gap:6px;">
                        <a href="{{ url('admin/users/view', $user->id) }}"
                           style="background:#0a2540; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; text-decoration:none; transition:0.3s;"
                           onmouseover="this.style.background='#133b5c';" onmouseout="this.style.background='#0a2540';">View</a>
                        <a href="{{ url('admin/users/edit', $user->id) }}"
                           style="background:#0275d8; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; text-decoration:none; transition:0.3s;"
                           onmouseover="this.style.background='#0a2540';" onmouseout="this.style.background='#133b5c';">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection
