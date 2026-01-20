@extends('layout')

@section('content')
<h2 class="mb-4">Patients List</h2>

<a href="{{ route('patients.create') }}" class="btn btn-success mb-3">Add New Patient</a>

@if(session()->has('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Visit Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($patients as $patient)
        <tr>
            <td>{{ $patient->name }}</td>
            <td>{{ $patient->age }}</td>
            <td>{{ $patient->visit_date }}</td>
            <td><a href="{{ route('patients.show', $patient->id) }}" class="btn btn-info btn-sm">View</a>
    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-primary btn-sm">Edit</a>

    <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
    </form>
                <td>
   

                <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection