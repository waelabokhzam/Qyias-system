{{-- 
@extends('layout')

@section('title', 'List Users')

@section('content')

  <div class="head">
    <h1>Indicator List</h1>
  <a class="add" href="{{url('admin/indicator/add')}}">Add New Indicator</a>
  </div>
  <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <tr>
                            <th>ID</th>
                            <th>Reference Number</th>
                            <th>Indicator Name</th>
                            <th>Description</th>
                            <th>Requirements</th>
                            <th>Due Date</th>
                            <th>Owner</th>
                            <th>Reviewer</th>
                            <th>Evidence Documents</th>
                            <th>Status</th>
                            <th>Created date</th>
                            <th>Action</th>
                        </tr>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($indicator as $index => $s)
                        <tr>
                            <td style="vertical-align: middle;">{{ $index + 1 }}</td>
                            <td style="vertical-align: middle;min-width: 165px;"> {{ $s->reference_number}}</td>
                            <td style="vertical-align: middle;">{{ $s->indicator_name}}</td>
                            <td style="vertical-align: middle;">{{ $s->description }}</td>
                            <td style="vertical-align: middle;">{{ $s->requirements }}</td>
                            <td style="vertical-align: middle;">{{ $s->deadline }}</td>
                            <td style="vertical-align: middle;">{{ $s->owner ? $s->owner->name : "Not assign Yet" }}</td>
                            <td style="vertical-align: middle; min-width:180px;">
                                @if($s->reviewers->count())
                                    @foreach($s->reviewers as $reviewer)
                                        <span style="
                                            display:inline-block;
                                            background:#e3f2fd;
                                            color:#0a2540;
                                            padding:4px 10px;
                                            border-radius:14px;
                                            font-size:13px;
                                            margin:2px;
                                            white-space:nowrap;
                                        ">
                                            {{ $reviewer->name }}
                                        </span>
                                    @endforeach
                                @else
                                    <span style="color:#888;">Not assigned yet</span>
                                @endif
                            </td>
                            <td style="vertical-align: middle;">{{ $s->evidence_documents?$s->evidence_documents:"No documents Yet" }}</td>
                            <td style="vertical-align: middle;">{{ $s->status == 0 ? 'Not Started' : 'In Progress' }}</td>
                            <td style="vertical-align: middle;">{{ $s->created_at->format('Y-m-d h:i A') }}</td>
                            <td class="action-cell">
                                <a href="{{ url('admin/indicator/view', $s->id) }}" class="btn-action view">
                                    View
                                </a>
                                <a href="{{ url('admin/indicator/edit', $s->id) }}" class="btn-action edit">
                                    Edit
                                </a>
                                <a href="{{ url('admin/indicator/assign_owner', $s->id) }}" class="btn-action owner">
                                    Assign Owner
                                </a>
                                <a href="{{ url('admin/indicator/assign_reviewer', $s->id) }}" class="btn-action reviewer">
                                    Assign Reviewer
                                </a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
@endsection                                --}}
@extends('layout')

@section('title', 'Indicator Dashboard')

@section('content')

<div class="container-fluid py-4">

  @if(session('session_error'))
<div id="toast-error" style="
    position:fixed;
    top:20px;
    right:50%;
    transform: translateX(50%);
    background:#721c24;
    color:#fff;
    padding:14px 20px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.2);
    z-index:9999;
    display:flex;
    align-items:center;
    gap:10px;
">
    ⚠️ {{ session('session_error') }}
</div>
@endif
@if(session('session_success'))
<div id="toast-error" style="
    position:fixed;
    top:20px;
    right:50%;
    transform: translateX(50%);
    background:#28a745;
    color:#fff;
    padding:14px 20px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.2);
    z-index:9999;
    display:flex;
    align-items:center;
    gap:10px;
">
    ✅ {{ session('session_success') }}
</div>
@endif
<script>
    setTimeout(() => {
        document.getElementById('toast-error')?.remove();
    }, 4000);
</script>

    <br>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <h2 style="color:#0a2540; font-weight:700;">📊 Indicator Dashboard</h2>
        <a href="{{ url('admin/indicator/add') }}"
           style="background:#0a2540; color:#fff; padding:10px 20px; border-radius:10px;
                  text-decoration:none; font-weight:600; transition:0.3s;"
           onmouseover="this.style.background='#133b5c';"
           onmouseout="this.style.background='#0a2540';">
           + Add New Indicator
        </a>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:25px;">

        @foreach($indicator as $ind)
        <div style="background:#fff; border-radius:15px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.1);
                    transition:0.3s; border-top:5px solid #0a2540;"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.15)';"
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.1)';">

            <!-- Card Header -->
            <div style="background:#f4f9ff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center;">
                <h4 style="margin:0; font-weight:700; color:#0a2540; font-size:17px;">{{ $ind->indicator_name }}</h4>
                <span style="font-size:13px; color:#555;">#{{ $ind->reference_number }}</span>
            </div>

            <!-- Card Body -->
            <div style="padding:20px;">
                <p style="color:#555; font-size:14px; margin-bottom:8px;">
                    <strong>📋 Description:</strong> {{ $ind->description }}
                </p>
                <p style="color:#555; font-size:14px; margin-bottom:8px;">
                    <strong>✅ Requirements:</strong> {{ $ind->requirements }}
                </p>

                <!-- Owner -->
                <p style="margin:5px 0;">
                    <strong>👤 Owner:</strong>
                    @if($ind->owner)
                        <span style="background:#e3f2fd; color:#0a2540; padding:4px 10px; border-radius:50px; font-size:13px;">
                            {{ $ind->owner->name }}
                        </span>
                    @else
                        <span style="color:#888; font-size:13px;">Not assigned</span>
                    @endif
                </p>

                <!-- Reviewers -->
                <p style="margin:5px 0;"><strong>🧑‍💻 Reviewers:</strong></p>
                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px;">
                    @forelse($ind->reviewers as $rev)
                        <span style="background:#fff3cd; color:#856404; padding:3px 10px; border-radius:50px; font-size:12px;">
                            {{ $rev->name }}
                        </span>
                    @empty
                        <span style="color:#888; font-size:13px;">No reviewers assigned</span>
                    @endforelse
                </div>

                <!-- Status & Deadline -->
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <span style="font-size:12px; color:#888;">⏰ Due: {{ \Carbon\Carbon::parse($ind->deadline)->format('Y-m-d H:i') }}</span>
                    @php
                        $statusMap = [
                            0 => ['label'=>'Not Started','bg'=>'#f8d7da','color'=>'#721c24'],
                            1 => ['label'=>'In Progress','bg'=>'#fff3cd','color'=>'#856404'],
                            2 => ['label'=>'Under Review','bg'=>'#d1ecf1','color'=>'#0c5460'],
                            3 => ['label'=>'Completed','bg'=>'#d4edda','color'=>'#155724'],
                        ];
                    @endphp
                    <span style="background:{{ $statusMap[$ind->status]['bg'] }};
                                 color:{{ $statusMap[$ind->status]['color'] }};
                                 padding:5px 14px; border-radius:50px; font-size:12px; font-weight:600;">
                        {{ $statusMap[$ind->status]['label'] }}
                    </span>
                </div>

                <!-- Actions -->
                <div style="display:flex; justify-content:flex-end; gap:8px;">
                    <a href="{{ url('admin/indicator/view', $ind->id) }}"
                       style="background:#0a2540; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; text-decoration:none; transition:0.3s;"
                       onmouseover="this.style.background='#133b5c';" onmouseout="this.style.background='#0a2540';">View</a>
                    <a href="{{ url('admin/indicator/edit', $ind->id) }}"
                       style="background:#133b5c; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; text-decoration:none; transition:0.3s;"
                       onmouseover="this.style.background='#0a2540';" onmouseout="this.style.background='#133b5c';">Edit</a>
                    <a href="{{ url('admin/indicator/assign_owner', $ind->id) }}"
                       style="background:#6c757d; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; text-decoration:none; transition:0.3s;"
                       onmouseover="this.style.background='#5a6268';" onmouseout="this.style.background='#6c757d';">Owner</a>
                    <a href="{{ url('admin/indicator/assign_reviewer', $ind->id) }}"
                       style="background:#0275d8; color:#fff; padding:6px 12px; border-radius:8px; font-size:13px; text-decoration:none; transition:0.3s;"
                       onmouseover="this.style.background='#025aa5';" onmouseout="this.style.background='#0275d8';">Reviewers</a>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>

@endsection
