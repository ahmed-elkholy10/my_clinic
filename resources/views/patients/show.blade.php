@extends('layout')

@section('content')
<h2 class="mb-4">Patient Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $patient->name }}</h5>
        <p class="card-text"><strong>Age:</strong> {{ $patient->age }}</p>
        <p class="card-text"><strong>Medical History:</strong> {{ $patient->medical_history ?? 'N/A' }}</p>
        <p class="card-text"><strong>Drugs:</strong> {{ $patient->drugs ?? 'N/A' }}</p>
        <p class="card-text"><strong>Analyses:</strong> {{ $patient->analyses ?? 'N/A' }}</p>
        <p class="card-text"><strong>Radiology:</strong> {{ $patient->radiology ?? 'N/A' }}</p>
        <p class="card-text"><strong>Visit Date:</strong> {{ $patient->visit_date }}</p>

        <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection