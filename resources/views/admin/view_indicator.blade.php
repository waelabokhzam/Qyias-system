@extends('layout')

@section('title', 'Indicator Details')

@section('content')

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="card mb-4"
         style="background: linear-gradient(45deg, #0a2540, #133b5c);
                color: #fff;
                border-radius: 14px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
        <div style="padding: 30px;">
            <h3 style="margin: 0; font-weight: 700; font-size: 1.9rem;">
                {{ $indicator->indicator_name }}
            </h3>
            <p style="margin: 8px 0 0; opacity: 0.85; font-size: 0.95rem;">
                Full Indicator Details Overview
            </p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Basic Info -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100"
                 style="background: #f4f9ff; border-radius: 12px; border-left: 5px solid #133b5c;">
                <div style="padding: 25px;">
                    <h5 style="color: #0a2540; font-weight: 600; margin-bottom: 12px;">📌 Basic Information</h5>
                    <hr style="border-top: 1px solid #cfd9e7;">
                    <br>
                    <p><strong>Name:</strong><br><span style="color:#0a2540">{{ $indicator->indicator_name }}</span></p>
                    <br>
                    <p><strong>Reference Number:</strong><br><span style="color:#0a2540">{{ $indicator->reference_number }}</span></p>
                    <br>
                    <p><strong>Execution End Date:</strong><br><span style="color:#0a2540">{{ \Carbon\Carbon::parse($indicator->deadline) }}</span></p>
                </div>
            </div>
        </div>

        <!-- Status + Documents -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100"
                 style="background: #eef4ff; border-radius: 12px; border-left: 5px solid #0a2540;">
                <div style="padding: 25px;">
                    <h5 style="color: #0a2540; font-weight: 600; margin-bottom: 12px;">📊 Status & Documents</h5>
                    <hr style="border-top: 1px solid #cfd9e7;">

                    <!-- Status -->
                    <br>
                    <p>
                        <strong>Status:</strong><br>
                        @php
                            $statusMap = [
                                0 => ['label' => 'Not Started', 'bg' => '#f8d7da', 'color' => '#721c24'],
                                1 => ['label' => 'In Progress', 'bg' => '#fff3cd', 'color' => '#856404'],
                                2 => ['label' => 'Under Review', 'bg' => '#d1ecf1', 'color' => '#0c5460'],
                                3 => ['label' => 'Completed', 'bg' => '#d4edda', 'color' => '#155724'],
                            ];
                        @endphp
                        
                        <span style="
                            display: inline-block;
                            padding: 8px 16px;
                            border-radius: 25px;
                            background: {{ $statusMap[$indicator->status]['bg'] }};
                            color: {{ $statusMap[$indicator->status]['color'] }};
                            font-weight: 600;
                            font-size: 0.95rem;
                            min-width: 120px;
                            text-align: center;
                        ">
                            {{ $statusMap[$indicator->status]['label'] }}
                        </span>
                    </p>

                    <!-- Document -->
                    <br>
                    <p class="mt-4">
    <strong>Evidence Documents:</strong><br><br>

    @if($indicator->documents->count())
        <div style="display:flex; flex-wrap:wrap; gap:12px;">
            @foreach($indicator->documents as $doc)
                <div style="
                    background:#f4f9ff;
                    border:1px solid #d6e0f0;
                    padding:10px 14px;
                    border-radius:8px;
                    display:flex;
                    align-items:center;
                    gap:8px;
                ">
                    📄
                    <span style="
                        font-size:14px;
                        max-width:180px;
                        white-space:nowrap;
                        overflow:hidden;
                        text-overflow:ellipsis;
                    ">
                        {{ $doc->file_name }}
                    </span>

                    {{-- زر تنزيل فقط --}}
                    <a href="{{ auth()->user()->role == 'admin'
                              ? url('admin/indicator/documents/download',$doc->id)
                              : (auth()->user()->role == 'owner'
                                  ? url('owner/indicator/documents/download',$doc->id)
                                  : url('reviewer/indicator/documents/download',$doc->id))  }}"
                       style="color:#0a2540; font-weight:600;">
                        ⬇
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <span style="color:#888;">No document uploaded</span>
    @endif
</p>

                </div>
            </div>
        </div>

        <!-- Requirements -->
        <div class="col-12">
            <div class="card shadow-sm"
                 style="background: #ffffff; border-radius: 12px; border-left: 5px solid #0a2540;">
                <div style="padding: 25px;">
                    <h5 style="color: #0a2540; font-weight: 600; margin-bottom: 12px;">📋 Requirements</h5>
                    <hr style="border-top: 1px solid #cfd9e7;">
                    
                    <p style="
                        line-height: 1.9;
                        color: #333;
                        font-size: 15px;
                        max-height: 400px;
                        overflow-y: auto;
                    ">
                        {{ $indicator->requirements }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="col-12">
            <div class="card shadow-sm"
                 style="background: #ffffff; border-radius: 12px; border-left: 5px solid #133b5c;">
                <div style="padding: 25px;">
                    <h5 style="color: #0a2540; font-weight: 600; margin-bottom: 12px;">📝 Description</h5>
                    <hr style="border-top: 1px solid #cfd9e7;">
                    <p style="line-height: 1.8; color: #444; font-size: 15px;">
                        {{ $indicator->description }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Admin / Reviewer Review Section --}}
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'reviewer')
        <div class="col-12">
            <div class="card shadow-sm"
                style="background: #f4f9ff; border-radius: 12px; border-left: 5px solid #133b5c;">
                <div style="padding: 25px;">
                    <h5 style="color: #0a2540; font-weight: 600; margin-bottom: 12px;">
                        🛂 Review Decision
                    </h5>
                    <hr style="border-top: 1px solid #cfd9e7;">
                @if( auth()->user()->role === 'reviewer')
                    <form method="POST" action="{{ auth()->user()->role == 'admin'
                        ? url('admin/indicator/edit_notes',$indicator->id)
                        : url('reviewer/indicator/edit',$indicator->id) }}" >
                        @csrf
                        <!-- Comment -->
                        <div class="mb-4">
                          <br>
                            <label style="font-weight:600; color:#0a2540;">📝 Notes / Comment</label>
                            <br>
                            <textarea name="notes"
                                      rows="4"
                                      style="
                                          width:100%;
                                          border-radius:10px;
                                          border:1px solid #cfd9e7;
                                          padding:12px;
                                          font-size:14px;
                                          background:#ffffff;
                                      "
                                      placeholder="Write your notes here...">{{$indicator->notes }}</textarea>
                        </div>
                      
                        @php
    $deadline = \Carbon\Carbon::parse($indicator->deadline);
    $now = \Carbon\Carbon::now();
@endphp

@if($deadline->isFuture())
    <!-- Time Remaining -->
    @php
        $diffInSeconds = $deadline->diffInSeconds($now);
        $days = floor($diffInSeconds / 86400);
        $hours = floor(($diffInSeconds % 86400) / 3600);
        $minutes = floor(($diffInSeconds % 3600) / 60);
    @endphp

    <div style="margin-bottom:10px; font-weight:600; color:#0a2540;">
        ⏰ Time Remaining: 
        @if($diffInSeconds >= 3600)
            {{ $days > 0 ? $days . ' day' . ($days > 1 ? 's' : '') . ' ' : '' }}
            {{ $hours }} hour{{ $hours > 1 ? 's' : '' }}
        @else
            {{ $minutes }} minute{{ $minutes > 1 ? 's' : '' }}
        @endif
    </div>

    <!-- Decision -->
    <div class="mb-4">
        <label style="font-weight:600; color:#0a2540;">✅ Approve Or ❌ Reject</label>
        <div style="display:flex; gap:20px; margin-top:10px;">
            
            <label style="cursor:pointer;">
                <input type="radio"
                      name="ap_rej"
                      value="1"
                      @if($indicator->ap_rej == 1) checked @endif>
                <span style="margin-left:6px; font-weight:600; color:#155724;">
                    Accept
                </span>
            </label>

            <label style="cursor:pointer;">
                <input type="radio"
                      name="ap_rej"
                      value="2"
                      @if($indicator->ap_rej === 2) checked @endif>
                <span style="margin-left:6px; font-weight:600; color:#721c24;">
                    Reject
                </span>
            </label>

        </div>
    </div>

@else
    <!-- Deadline Passed -->
    <div style="margin-bottom:10px; font-weight:600; color:#0a2540;">
        ⏳ Deadline Passed
    </div>

    <div class="mb-4">
        <label style="font-weight:600; color:#0a2540;">Status:</label>
        <div style="margin-top:5px; font-weight:600; 
                    color:{{ $indicator->ap_rej == 1 ? '#155724' : ($indicator->ap_rej == 2 ? '#721c24' : '#856404') }}">
            @if($indicator->ap_rej == 1)
                ✅ Approved
            @elseif($indicator->ap_rej == 2)
                ❌ Rejected
            @else
                ⚠ Incomplete
            @endif
        </div>
    </div>
@endif



                        <!-- Submit -->
                        <br><br>
                        <button type="submit"
                                style="
                                    background:#0a2540;
                                    color:#fff;
                                    padding:10px 26px;
                                    border:none;
                                    border-radius:8px;
                                    font-weight:600;
                                    margin-top: 25px;
                                "
                                onmouseover="this.style.background='#133b5c';"
                                onmouseout="this.style.background='#0a2540';">
                            Submit Review
                        </button>
                    </form>
                @endif
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                        <!-- Comment -->
                        <div class="mb-4">
                          <br>
                            <label style="font-weight:600; color:#0a2540;">📝 Notes / Comment</label>
                            <br>
                            <textarea name="notes"
                                      rows="4"
                                      style="
                                          width:100%;
                                          border-radius:10px;
                                          border:1px solid #cfd9e7;
                                          padding:12px;
                                          font-size:14px;
                                          background:#ffffff;
                                          outline: none;
                                      "
                                      placeholder="Write your notes here..." readonly >{{$indicator->notes }}</textarea>
                        </div>

                        <!-- Decision -->
                        <div class="mb-4">
                          <label style="font-weight:600; color:#0a2540;">✅ Approve Or ❌ Reject</label>
                          <div style="display:flex; gap:20px; margin-top:10px;">
                              
                              <label style="cursor:pointer;">
                                  @if($indicator->ap_rej == 1)
                                    <span style="margin-left:6px; font-weight:600; color:#155724;">
                                        Accept
                                    </span>
                                  @endif
                                  @if($indicator->ap_rej == 2)
                                    <span style="margin-left:6px; font-weight:600; color:#721c24;">
                                      Reject
                                    </span>
                                  @endif
                              </label>
                          </div>
                      </div>
                @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Back Button -->
        <div class="col-12">
            <a href="{{ auth()->user()->role == 'admin'
            ? url('admin/indicator/list')
            : (auth()->user()->role == 'owner'
                ? url('owner/indicator/list')
                : url('reviewer/indicator/list')) }}"
               style="
                    display: inline-block;
                    background: #0a2540;
                    color: #fff;
                    padding: 10px 22px;
                    border-radius: 8px;
                    text-decoration: none;
                    font-weight: 600;
                    transition: background 0.3s;
               "
               onmouseover="this.style.background='#133b5c';"
               onmouseout="this.style.background='#0a2540';">
                ← Back to Indicators
            </a>
        </div>

    </div>
</div>

@endsection
