@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('equipment.create') }}" class="btn btn-primary">Add equipment</a>
        <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="q" />
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Serial number</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Purchased</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="table-hover">
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->serial_number }}</td>
                        <td>{{ $item->category }}</td>
                        <td>
                            @switch(str_replace('_', ' ', $item->status))
                                @case('available')
                                    <span class="badge text-bg-success">Available</span>
                                    @break

                                @case('in use')
                                    <span class="badge text-bg-warning">In use</span>
                                    @break

                                @case('repair')
                                    <span class="badge text-bg-danger">For repair</span>
                                    @break

                                @default
                                    <span class="badge text-bg-secondary">Available</span>
                            @endswitch
                        </td>
                        <td>{{ $item->purchased_at?->format('Y-m-d') }}</td>
                        <td class="text-end">
                            <a href="{{ route('equipment.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('equipment.destroy', $item) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this equipment?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No equipment yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    {{ $items->links() }}
@endsection