@extends('layout')

@section('title', 'Assign Reviewers')

@section('content')
<br>
<div class="container-fluid py-4" style="max-width: 850px; margin:auto;">

    <!-- Header -->
    <div class="card mb-4"
         style="background: linear-gradient(45deg, #0a2540, #133b5c);
                color:#fff; border-radius:14px;">
        <div style="padding:25px;">
            <h3 style="margin:0; font-weight:700;">Assign Reviewers</h3>
            <p style="opacity:0.8;">
                Assign one or more reviewers to: {{ $indicator->indicator_name }}
            </p>
        </div>
    </div>

    <form action="{{ url('admin/indicator/assign_reviewer/'.$indicator->id) }}" method="POST">
        @csrf

        <!-- Indicator Info -->
        <div class="card shadow-sm mb-4" style="background:#f4f9ff; border-radius:12px;">
            <div style="padding:25px;">
                <h5 style="color:#0a2540; font-weight:600;">📌 Indicator Details</h5>
                <hr>

                <p><strong>Name:</strong> {{ $indicator->indicator_name }}</p>
                <p><strong>Reference:</strong> {{ $indicator->reference_number }}</p>
                <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($indicator->deadline)->format('Y-m-d') }}</p>
            </div>
        </div>

        <!-- Current Reviewers -->
        <div class="card shadow-sm mb-4" style="background:#ffffff; border-radius:12px;">
            <div style="padding:25px;">
                <h5 style="color:#0a2540; font-weight:600;">👥 Current Reviewers</h5>
                <hr>

                @if($indicator->reviewers->count())
                    @foreach($indicator->reviewers as $reviewer)
                        <span style="
                            display:inline-block;
                            background:#d1ecf1;
                            color:#0c5460;
                            padding:6px 12px;
                            border-radius:20px;
                            margin:4px;
                            font-size:14px;
                        ">
                            {{ $reviewer->name }}
                        </span>
                    @endforeach
                @else
                    <span style="color:#888;">No reviewers assigned</span>
                @endif
            </div>
        </div>

        <!-- Assign Reviewers -->
        <div class="card shadow-sm mb-4" style="background:#eef4ff; border-radius:12px;">
            <div style="padding:25px;">
                <h5 style="color:#0a2540; font-weight:600;">➕ Assign Reviewers</h5>
                <hr>

                <div style="max-height:300px; overflow-y:auto;">
                    @foreach($users as $user)
                        <label style="
                            display:flex;
                            align-items:center;
                            padding:8px;
                            border-radius:8px;
                            cursor:pointer;
                            margin-bottom:6px;
                            background:#fff;
                        ">
                            <input type="checkbox"
                                   name="reviewers[]"
                                   value="{{ $user->id }}"
                                   {{ $indicator->reviewers->contains($user->id) ? 'checked' : '' }}
                                   style="margin-right:10px;">
                            <span style="font-weight:500;">{{ $user->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div style="text-align:center;">
            <button type="submit"
                    style="background:#0a2540; color:#fff;
                           padding:10px 26px;
                           border-radius:8px;
                           border:none;
                           font-weight:600;">
                Save Reviewers
            </button>
        </div>
    </form>

</div>
@endsection
