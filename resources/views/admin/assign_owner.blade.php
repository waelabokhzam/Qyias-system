@extends('layout')

@section('title', 'Assign Owner')

@section('content')
<br>
<div class="container-fluid py-4" style="max-width: 800px; margin:auto;">

    <!-- Header -->
    <div class="card mb-4"
         style="background: linear-gradient(45deg, #0a2540, #133b5c);
                color: #fff;
                border-radius: 14px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
        <div style="padding: 25px;">
            <h3 style="margin:0; font-weight:700;">Assign Owner</h3>
            <p style="margin:5px 0 0; opacity:0.8;">Assign a user to indicator: {{ $indicator->indicator_name }}</p>
        </div>
    </div>

    <form action="{{ url('admin/indicator/assign_owner/'.$indicator->id) }}" method="POST">
        @csrf
        <!-- Indicator Details -->
        <div class="card shadow-sm mb-4" style="border-radius:12px; background:#f4f9ff;">
            <div style="padding:25px;">
                <h5 style="color:#0a2540; font-weight:600; margin-bottom:15px;">📌 Indicator Details</h5>
                <hr style="border-top:1px solid #cfd9e7;">
                <br>
                <p><strong>Name:</strong> {{ $indicator->indicator_name }}</p>
                <br>
                <p><strong>Reference Number:</strong> {{ $indicator->reference_number }}</p>
                <br>
                <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($indicator->deadline)->format('Y-m-d H:i') }}</p>
                <br>
                <p><strong>Status:</strong> 
                    @php
                        $statusMap = [
                            0 => ['label'=>'Not Started','color'=>'#d9534f'],
                            1 => ['label'=>'In Progress','color'=>'#f0ad4e'],
                            2 => ['label'=>'Under Review','color'=>'#0275d8'],
                            3 => ['label'=>'Completed','color'=>'#5cb85c'],
                        ];
                    @endphp
                    <span style="color:{{ $statusMap[$indicator->status]['color'] }}; font-weight:600;">
                        {{ $statusMap[$indicator->status]['label'] }}
                    </span>
                </p>
                <br>
                <p><strong>Requirements:</strong> {{ $indicator->requirements }}</p>
                <br>
                <p><strong>Description:</strong> {{ $indicator->description }}</p>
            </div>
        </div>

        <!-- Assign Owner -->
        <div class="card shadow-sm mb-4" style="border-radius:12px; background:#eef4ff;">
            <div style="padding:25px;">
                <h5 style="color:#0a2540; font-weight:600; margin-bottom:15px;">👤 Assign Owner</h5>
                <hr style="border-top:1px solid #cfd9e7;">

                <select name="owner_id" class="form-select" style="padding:10px; border-radius:8px; border:1px solid #ccc;">
                    <option value="">Not Assigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ $indicator->owner_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Buttons -->
        <div style="text-align:center;">
            <button type="submit" 
                    style="background:#0a2540; color:#fff; padding:10px 22px; border-radius:8px; border:none; font-weight:600; cursor:pointer; transition:0.3s;"
                    onmouseover="this.style.background='#133b5c';" 
                    onmouseout="this.style.background='#0a2540';">
                Assign Owner
            </button>
        </div>
    </form>

    <!-- Back Button -->
    <div style="margin-top:20px; text-align:center;">
        <a href="{{ url('admin/indicator/list') }}" 
           style="text-decoration:none; color:#0a2540; font-weight:600;">← Back to Indicator List</a>
    </div>
</div>
@endsection
