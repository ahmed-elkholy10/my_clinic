@extends('layout')

@section('content')
<h2 class="mb-4">Edit Patient</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('patients.update', $patient->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Patient Name</label>
        <input type="text" name="name" class="form-control" value="{{ $patient->name }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Age</label>
        <input type="number" name="age" class="form-control" value="{{ $patient->age }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Medical History</label>
        <textarea name="medical_history" class="form-control">{{ $patient->medical_history }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Drugs</label>
        <textarea name="drugs" class="form-control">{{ $patient->drugs }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Analyses</label>
        <textarea name="analyses" class="form-control">{{ $patient->analyses }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Radiology</label>
        <textarea name="radiology" class="form-control">{{ $patient->radiology }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Visit Date</label>
        <input type="date" name="visit_date" class="form-control" value="{{ $patient->visit_date }}">
    </div>

    <button type="submit" class="btn btn-primary">Update Patient</button>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection