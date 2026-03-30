@extends('layout')

@section('title', 'User Details')

@section('content')

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-center align-items-center mb-4 gap-2">
    <h2 style="color:#0a2540; font-weight:700; text-align: center; margin-bottom: 20px">👤 User Profile</h2>
    </div>

    
    <!-- User Card -->
    <div style="max-width:700px; margin:auto; background:#fff; border-radius:20px;
                box-shadow:0 8px 24px rgba(0,0,0,0.12); overflow:hidden; transition:0.3s;"
         onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 32px rgba(0,0,0,0.15)';"
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.12)';">

        <!-- Header -->
        <div style="background:#f4f9ff; padding:25px 30px; display:flex; flex-direction:column; align-items:center; text-align:center;">
            <div style="font-size:60px; width:100px; height:100px; line-height:100px; border-radius:50%; background:#e3f2fd; color:#0a2540; font-weight:700; margin-bottom:15px;">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <h3 style="color:#0a2540; font-weight:700; margin-bottom:5px;">
                {{ $user->name }}
                @if(Auth::check() && Auth::id() === $user->id)
                    <span style="color:#ff9800;">★</span>
                @endif
            </h3>
            <span style="color:#555;">{{ $user->email }}</span>
        </div>

        <!-- Body -->
        <div style="padding:30px 25px; display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            <!-- Role -->
            <div style="display:flex; flex-direction:column; gap:8px;">
                <span style="color:#555; font-weight:600;">🛡 Role</span>
                <span style="background:#e3f2fd; color:#0a2540; padding:8px 14px; border-radius:50px; font-weight:600; text-align:center;">
                    {{ ucfirst($user->role) }}
                </span>
            </div>

            <!-- Status -->
            <div style="display:flex; flex-direction:column; gap:8px;">
                <span style="color:#555; font-weight:600;">⚡ Status</span>
                @php
                    $statusColors = [
                        'inactive' => ['bg'=>'#f8d7da','color'=>'#721c24','label'=>'Inactive'],
                        'active' => ['bg'=>'#d4edda','color'=>'#155724','label'=>'Active'],
                    ];
                @endphp
                <span style="background:{{ $statusColors[$user->status]['bg'] }};
                             color:{{ $statusColors[$user->status]['color'] }};
                             padding:8px 14px; border-radius:50px; font-weight:600; text-align:center;">
                    {{ $statusColors[$user->status]['label'] }}
                </span>
            </div>

        </div>

        <!-- Footer / Actions -->
        <div style="padding:20px 25px; border-top:1px solid #e0e0e0; display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
            <a href="{{ url('admin/users/edit', $user->id) }}"
               style="background:#0275d8; color:#fff; padding:8px 16px; border-radius:12px;
                      text-decoration:none; font-weight:600; transition:0.3s;"
               onmouseover="this.style.background='#025aa5';"
               onmouseout="this.style.background='#0275d8';">
               Edit User
            </a>
        </div>
        
    </div>
        <div class="d-flex align-items-center  gap-2">
            <a href="{{ url('admin/users/list') }}"
               style="background:#0a2540; color:#fff; padding:8px 16px; border-radius:12px;
                      text-decoration:none; font-weight:600; transition:0.3s;"
               onmouseover="this.style.background='#133b5c';"
               onmouseout="this.style.background='#0a2540';">
               ← Back to Users
            </a>
            
        </div>
</div>

<!-- Responsive -->
<style>
    @media (max-width: 768px) {
        div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
        div[style*="max-width:700px"] {
            padding: 5px !important;
        }
        .container-fluid {
            padding: 15px !important;
        }
    }
</style>

@endsection
