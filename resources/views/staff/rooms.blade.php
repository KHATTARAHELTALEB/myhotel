@extends('layouts.staff')

@section('content')
<!-- Debug info -->
@php
    $currentUser = Auth::guard('staff')->user();
    $userRole = $currentUser->role->name ?? 'No role';
@endphp
<div class="alert alert-info">
    Current user: {{ $currentUser->name }} ({{ $userRole }})
</div>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Rooms Management</h6>
                    @if(Auth::guard('staff')->user()->hasRole('Housekeeper'))
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                        <i class="bi bi-plus-circle me-2"></i>Add Room
                    </button>
                    @endif
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>Room Number</th>
                                    <th>Type</th>
                                    <th>Floor</th>
                                    <th>Price/Night</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rooms as $room)
                                <tr>
                                    <td>
                                        <div class="d-flex px-3 py-1">
                                            @if($room->photo)
                                            <div class="me-3">
                                                <img src="{{ asset('storage/' . $room->photo) }}"
                                                     class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;"
                                                     alt="Room {{ $room->room_number }}">
                                            </div>
                                            @endif
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">Room {{ $room->room_number }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">{{ ucfirst($room->type) }}</p>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">{{ $room->floor }}</p>
                                    </td>
                                    <td>
                                        <p class="text-sm font-weight-bold mb-0">{{ number_format($room->price_per_night, 2) }} DH</p>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-{{ $room->status->name === 'Available' ? 'success' : ($room->status->name === 'Occupied' ? 'warning' : 'danger') }}">
                                            {{ $room->status->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            @if(Auth::guard('staff')->user()->hasRole('Housekeeper'))
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editRoomModal{{ $room->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#updateStatusModal{{ $room->id }}">
                                                <i class="bi bi-arrow-repeat"></i> Status
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#deleteRoomModal{{ $room->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(Auth::guard('staff')->user()->hasRole('Housekeeper'))
<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('staff.rooms.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Room Number</label>
                            <input type="text" name="room_number" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="simple">Simple</option>
                                <option value="double">Double</option>
                                <option value="suite">Suite</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Floor</label>
                            <input type="number" name="floor" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price per Night (DH)</label>
                            <input type="number" name="price_per_night" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="statu_id" class="form-select" required>
                                @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Room Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit & Status Update & Delete Modals -->
@foreach($rooms as $room)
<!-- Edit Room Modal -->
<div class="modal fade" id="editRoomModal{{ $room->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('staff.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Room Number</label>
                            <input type="text" name="room_number" class="form-control"
                                   value="{{ $room->room_number }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="simple" {{ $room->type === 'simple' ? 'selected' : '' }}>Simple</option>
                                <option value="double" {{ $room->type === 'double' ? 'selected' : '' }}>Double</option>
                                <option value="suite" {{ $room->type === 'suite' ? 'selected' : '' }}>Suite</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Floor</label>
                            <input type="number" name="floor" class="form-control"
                                   value="{{ $room->floor }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price per Night (DH)</label>
                            <input type="number" name="price_per_night" class="form-control"
                                   value="{{ $room->price_per_night }}" step="0.01" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Room Photo</label>
                            @if($room->photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $room->photo) }}"
                                     class="img-thumbnail" style="height: 100px;">
                            </div>
                            @endif
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal{{ $room->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Room Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('staff.rooms.update-status', $room->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="statu_id" class="form-select" required>
                            @foreach($statuses as $status)
                            <option value="{{ $status->id }}" {{ $room->statu_id == $status->id ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ $room->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Room Modal -->
<div class="modal fade" id="deleteRoomModal{{ $room->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete Room {{ $room->room_number }}?</p>
                <p class="text-danger"><strong>This action cannot be undone.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('staff.rooms.destroy', $room->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endif
@endsection
