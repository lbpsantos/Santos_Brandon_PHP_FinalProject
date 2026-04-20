@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Subjects</h1>
    </div>
    @if(auth()->user()->canManageAcademics())
        <div class="col-md-6 text-end">
            <a href="{{ route('subjects.create') }}" class="btn btn-success">+ Add New Subject</a>
        </div>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Units</th>
                    @if(auth()->user()->canManageAcademics())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td><code>{{ $subject->code }}</code></td>
                        <td>{{ $subject->title }}</td>
                        <td>{{ $subject->unit }}</td>
                        @if(auth()->user()->canManageAcademics())
                            <td>
                                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('subjects.destroy', $subject) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->canManageAcademics() ? 4 : 3 }}" class="text-center text-muted py-4">No subjects found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
