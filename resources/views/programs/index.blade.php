@extends('layouts.app')

@section('title', 'Programs')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1>Programs</h1>
    </div>
    @if(auth()->user()->canManageAcademics())
        <div class="col-md-6 text-end">
            <a href="{{ route('programs.create') }}" class="btn btn-success">+ Add New Program</a>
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
                    <th>Years</th>
                    @if(auth()->user()->canManageAcademics())
                        <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $program)
                    <tr>
                        <td><code>{{ $program->code }}</code></td>
                        <td>{{ $program->title }}</td>
                        <td>{{ $program->years }}</td>
                        @if(auth()->user()->canManageAcademics())
                            <td>
                                <a href="{{ route('programs.edit', $program) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('programs.destroy', $program) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->canManageAcademics() ? 4 : 3 }}" class="text-center text-muted py-4">No programs found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
