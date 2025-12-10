 @extends('layouts.app')

@section('title', 'Student Details')
 @section('content')
 
 <div class="container mt-4">
    <div class="row">
<h2 class="mb-4 text-white">Students Details</h2>
        <div class="card bg-dark text-white">
            <div class="card-body border border-success rounded">
            <h5 class="card-title"><strong>Name:</strong>{{ $student->name }}</h5>
            <p class="card-text"><strong>Email:</strong>{{ $student->email }}</p>
            <p class="card-text"><strong>Phone:</strong>{{ $student->phone }}</p>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to list</a>
            </div>
        </div>
    </div>
 </div>
  @endsection