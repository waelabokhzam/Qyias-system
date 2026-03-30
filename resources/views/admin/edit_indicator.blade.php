
@extends('layout')

@section('title', 'Edit Indicator')

@section('content')

<div class="form-container">
    <h2>Edit Indicator</h2>
    <br>
    @if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ url('admin/indicator/edit',$indicator->id) }}" method="POST">
        @csrf
        <br>
        <div class="form-group">
            <label for="reference">Reference Number</label>
            <input type="text" name="reference_number" value="{{ old('reference_number', $indicator->reference_number) }}" id="reference" required>
        </div>

        <div class="form-group">
            <label for="name">Indicator Name</label>
            <input type="text" name="indicator_name" value="{{ old('indicator_name', $indicator->indicator_name) }}" id="name" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <input type="text" name="description" value="{{ old('description', $indicator->description) }}" id="description" >
        </div>

        <div class="form-group">
            <label for="requirements">Requirements</label>
            <input type="text" name="requirements" value="{{ old('requirements', $indicator->requirements) }}" id="requirements" >
        </div>

        <div class="form-group">
            <label for="deadline">Due Date</label>
            <input type="datetime-local" name="deadline" value="{{ old('deadline', $indicator->deadline) }}" id="deadline" required>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="" disabled >Select Status</option>
                <option value="{{0}}" {{ $indicator->status == 0 ? 'selected':''}} >Not started</option>
                <option value="{{1}}" {{ $indicator->status == 1 ? 'selected':''}} >In Progress</option>
                <option value="{{2}}" {{ $indicator->status == 2 ? 'selected':''}} >Under Review</option>
                <option value="{{3}}" {{ $indicator->status == 3 ? 'selected':''}} >Copmleted</option>
            </select>
        </div>

        <div class="form-group">
            <label for="noted">Notes</label>
            <input type="text" name="notes" value="{{ old('notes', $indicator->notes) }}" id="notes" >
        </div>
        
        <div class="form-group">
            <label for="noted">Mark indicator as finished</label>
            <input type="checkbox" name="is_completed" value="1"
                {{ $indicator->is_completed ? 'checked' : '' }}
                style="width:20px; height:20px; cursor:pointer;">
        </div>
        
        <div class="form-group">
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

        <div class="form-actions" style="float: right;">
            <button type="submit">Update</button>
        </div>
    </form>
    <br>
    <p class="mt-6">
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
                                            <a href="{{ url('admin/indicator/documents/download', $doc->id) }}"
                                                style="color:#0a2540; font-weight:600;">
                                                ⬇
                                            </a>

                                            {{-- زر الحذف (Admin فقط) --}}
                                                <form action="{{ url('admin/indicator/document', $doc->id) }}"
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
                                            
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span style="color:#888;">No document uploaded</span>
                            @endif

                        </p>
                          <p class="mt-4">
                            <form action="{{ url('admin/indicator/documents/upload', $indicator->id) }}" method="POST"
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
                          </p>

</div>
@endsection
