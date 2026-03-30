
@extends('layout')

@section('title', 'Create Indicator')

@section('content')
<div class="form-container">
    <h2>Create New Indicator</h2>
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
    <form action="{{ url('admin/indicator/create') }}" method="POST">
        @csrf
        <br>
        <div class="form-group">
            <label for="reference">Reference Number</label>
            <input type="text" name="r_number" value="{{ old('r_number') }}" id="reference" required>
            @error('r_number') <small style="color:orangered">The reference number has already been taken.</small> @enderror
        </div>

        <div class="form-group">
            <label for="name">Indicator Name</label>
            <input type="text" name="name" value="{{ old('name') }}" id="name" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <input type="text" name="description" value="{{ old('description') }}" id="description" required>
        </div>

        <div class="form-group">
            <label for="requirements">Requirements</label>
            <input type="text" name="requirements" value="{{ old('requirements') }}" id="requirements" required>
        </div>

        <div class="form-group">
            <label for="deadline">Due Date</label>
            <input type="datetime-local" name="deadline" id="deadline" required
                   style="width:100%; padding:8px 12px; border-radius:6px; border:1px solid #ccc;">
            @error('deadline') <small style="color:orangered">{{ $message }}</small> @enderror
          </div>

        <div class="form-actions">
            <button type="submit">Create</button>
        </div>
    </form>
</div>
@endsection
