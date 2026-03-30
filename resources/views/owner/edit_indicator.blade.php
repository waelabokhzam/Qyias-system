@extends('layout')

@section('title', 'Upload Required Documents')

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
                        <p><strong>Reference Number:</strong><br><span
                                style="color:#0a2540">{{ $indicator->reference_number }}</span></p>
                        <br>
                        <p><strong>Execution End Date:</strong><br><span
                                style="color:#0a2540">{{ \Carbon\Carbon::parse($indicator->deadline) }}</span></p>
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

                            <span
                                style="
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
                        @if (auth()->id() === $indicator->owner_id)
                            <br>
                            <form action="{{ url('owner/indicator/mark-completed', $indicator->id) }}" method="POST">
                                @csrf

                                <label
                                    style="
                                display:flex;
                                align-items:center;
                                gap:12px;
                                margin-top:15px;
                                font-weight:600;
                                color:#0a2540;
                                cursor:pointer;
                            ">
                                    <input type="checkbox" name="is_completed" value="1"
                                        {{ $indicator->is_completed ? 'checked' : '' }}
                                        style="width:20px; height:20px; cursor:pointer;">

                                    <span>
                                        Mark indicator as finished
                                    </span>
                                    <br>
                                    <button type="submit"
                                        style="
                                    background: #065fa8;
                                    border: none;
                                    color: #fff;
                                    font-size: 16px;
                                    cursor: pointer;
                                    border-radius: 15px;
                                    padding: 10px 20px;
                                        ">
                                        Update
                                    </button>
                                </label>
                            </form>
                        @endif
                        <!-- Document -->
                        <br>
                        <p class="mt-4">
                            <strong>Evidence Documents:</strong><br><br>

                            @if ($indicator->documents->count())
                                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                                    @foreach ($indicator->documents as $doc)
                                        <div
                                            style="
                background: #f4f9ff;
                border: 1px solid #d6e0f0;
                padding: 10px 14px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                gap: 10px;
            ">
                                            📄
                                            <span
                                                style="
                    font-size: 14px;
                    max-width: 160px;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                ">
                                                {{ $doc->file_name }}
                                            </span>

                                            {{-- زر التحميل --}}
                                            <a href="{{ url('owner/indicator/documents/download', $doc->id) }}"
                                                style="color:#0a2540; font-weight:600;">
                                                ⬇
                                            </a>

                                            {{-- زر الحذف (Owner أو Admin فقط) --}}
                                            @if (auth()->user()->role === 'admin' || auth()->id() === $indicator->owner_id)
                                                <form action="{{ url('owner/indicator/document', $doc->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this file?')"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        style="
                                    background: transparent;
                                    border: none;
                                    color: #c0392b;
                                    font-size: 16px;
                                    cursor: pointer;
                                ">
                                                        ❌
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span style="color:#888;">No document uploaded</span>
                            @endif

                        </p>

                        {{-- زر رفع الملفات يظهر فقط لل Owner أو Admin --}}
                        @if (auth()->user()->role == 'admin' || auth()->id() == $indicator->owner_id)
                            <form action="{{ url('owner/indicator/documents/upload', $indicator->id) }}" method="POST"
                                enctype="multipart/form-data" style="margin-top: 15px;">
                                @csrf
                                <input type="file" name="documents[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx"
                                    required>
                                <br><br>
                                <button type="submit"
                                    style="background:#133b5c; color:#fff; border:none; padding:8px 18px; border-radius:6px; font-weight:600;">
                                    ⬆ Upload Documents
                                </button>
                            </form>
                        @endif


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

                        <p
                            style="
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

            <!-- Back Button -->
            <div class="col-12">
                <a href="{{ auth()->user()->role == 'admin'
                    ? url('admin/indicator/list')
                    : (auth()->user()->role == 'owner'
                        ? url('owner/indicator/list')
                        : url('admin/indicator/list')) }}"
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
                    onmouseover="this.style.background='#133b5c';" onmouseout="this.style.background='#0a2540';">
                    ← Back to Indicators
                </a>
            </div>

        </div>
    </div>

@endsection
