
@extends('layout')

@section('title', 'Indicator Not Started')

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
        <h2 style="color:#0a2540; font-weight:700;">⏰ Indicators due within the next 36 hours </h2>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:25px;">
        @if($indicator->count() == 0)
            <div style="
                background:#fff;
                border-radius:15px;
                padding:30px;
                text-align:center;
                box-shadow:0 6px 18px rgba(0,0,0,0.1);
                border-top:5px solid #0a2540;
                color:#e22626;
                font-size:16px;
            ">
                📭 You don’t have any indicators that will expire within the next 36 hours yet !
            </div>
        @endif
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
                    <span style="font-size:12px; color:#888;">
                        ⏰ Due: {{ \Carbon\Carbon::parse($ind->deadline)->format('Y-m-d H:i') }}
                    </span>

                    @php
                        $now = \Carbon\Carbon::now();
                        $deadline = \Carbon\Carbon::parse($ind->deadline);
                        $diffInMinutes = $now->diffInMinutes($deadline, false); // الفرق بالدقائق، بالسالب إذا انتهى
                    @endphp

                    @if($diffInMinutes <= 0)
                        <span style="color:red; font-weight:600; font-size:12px;">Expired</span>
                    @elseif($diffInMinutes < 60)
                        <span style="color:#dc3545; font-weight:600; font-size:12px;">
                            {{ $diffInMinutes }} minutes left
                        </span>
                    @else
                        @php
                            $days = intdiv($diffInMinutes, 1440); // 1440 دقيقة = يوم
                            $hours = intdiv($diffInMinutes % 1440, 60);
                        @endphp
                        <span style="color:#fd7e14; font-weight:600; font-size:12px;">
                            {{ $days > 0 ? $days.' day'.($days > 1 ? 's' : '').' ' : '' }}
                            {{ $hours }} hour{{ $hours > 1 ? 's' : '' }} left
                        </span>
                    @endif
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
