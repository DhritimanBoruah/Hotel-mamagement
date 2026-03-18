@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Rooms</h1>
            <p class="text-muted">Manage hotel rooms</p>
        </div>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">Add Room</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('rooms.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search rooms...">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Room #</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                            <tr>
                                <td>{{ $room->number }}</td>
                                <td>{{ $room->roomType->name ?? 'N/A' }}</td>
                                <td>${{ number_format($room->price, 2) }}</td>
                                <td>{{ $room->capacity }}</td>
                                <td>{{ ucfirst($room->status) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('rooms.destroy', $room) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this room?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No rooms found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $rooms->links() }}
    </div>
@endsection
