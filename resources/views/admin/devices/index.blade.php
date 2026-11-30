@extends('admin.layouts.app')

@section('title', __('messages.devices.title'))

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-mobile-alt me-2"></i>
            {{ __('messages.devices.title') }}
        </h1>
    </div>

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">{{ __('messages.devices.total_devices') }}</h6>
                            <h2 class="mb-0">{{ $statistics['total_devices'] }}</h2>
                        </div>
                        <i class="fas fa-desktop fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">{{ __('messages.devices.active_devices') }}</h6>
                            <h2 class="mb-0">{{ $statistics['active_devices'] }}</h2>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">{{ __('messages.devices.blocked_devices') }}</h6>
                            <h2 class="mb-0">{{ $statistics['blocked_devices'] }}</h2>
                        </div>
                        <i class="fas fa-ban fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">{{ __('messages.devices.recent_devices') }}</h6>
                            <h2 class="mb-0">{{ $statistics['recent_devices'] }}</h2>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('super_admin.devices.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('messages.devices.filter_by_status') }}</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all" {{ $filters['status'] == 'all' ? 'selected' : '' }}>
                            {{ __('messages.devices.all') }}
                        </option>
                        <option value="active" {{ $filters['status'] == 'active' ? 'selected' : '' }}>
                            {{ __('messages.devices.active') }}
                        </option>
                        <option value="blocked" {{ $filters['status'] == 'blocked' ? 'selected' : '' }}>
                            {{ __('messages.devices.blocked') }}
                        </option>
                        <option value="inactive" {{ $filters['status'] == 'inactive' ? 'selected' : '' }}>
                            {{ __('messages.devices.inactive') }}
                        </option>
                    </select>
                </div>
                
                <div class="col-md-8">
                    <label class="form-label">{{ __('messages.devices.search') }}</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="{{ __('messages.devices.search_placeholder') }}"
                               value="{{ $filters['search'] ?? '' }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Devices Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('messages.devices.device_name') }}</th>
                            <th>{{ __('messages.devices.ip_address') }}</th>
                            <th>{{ __('messages.devices.location') }}</th>
                            <th>{{ __('messages.devices.last_seen') }}</th>
                            <th>{{ __('messages.devices.status') }}</th>
                            <th>{{ __('messages.devices.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($devices as $device)
                        <tr>
                            <td>{{ $device->id }}</td>
                            <td>
                                <i class="{{ $device->platform_icon }} me-2"></i>
                                <i class="{{ $device->browser_icon }} me-2"></i>
                                {{ $device->display_name }}
                            </td>
                            <td><code>{{ $device->ip }}</code></td>
                            <td>{{ $device->location ?? '-' }}</td>
                            <td>{{ $device->last_seen_formatted }}</td>
                            <td>
                                <span class="badge bg-{{ $device->status_badge }}">
                                    {{ __('messages.devices.' . $device->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('super_admin.devices.show', $device->id) }}" 
                                       class="btn btn-info" title="{{ __('messages.devices.view_details') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($device->status === 'active')
                                    <button class="btn btn-warning btn-block-device" 
                                            data-id="{{ $device->id }}"
                                            title="{{ __('messages.devices.block_device') }}">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    @else
                                    <button class="btn btn-success btn-unblock-device" 
                                            data-id="{{ $device->id }}"
                                            title="{{ __('messages.devices.unblock_device') }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    @endif
                                    
                                    <button class="btn btn-danger btn-delete-device" 
                                            data-id="{{ $device->id }}"
                                            title="{{ __('messages.devices.remove_device') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                {{ __('messages.no_data') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="mt-3">
                {{ $devices->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Block Device
    $('.btn-block-device').click(function() {
        const deviceId = $(this).data('id');
        
        Swal.fire({
            title: '{{ __("messages.devices.confirm_block") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ __("messages.yes") }}',
            cancelButtonText: '{{ __("messages.no") }}'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/super_admin/devices/${deviceId}/block`,
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function(response) {
                        Swal.fire('{{ __("messages.success.saved") }}', response.message, 'success')
                            .then(() => location.reload());
                    },
                    error: function() {
                        Swal.fire('{{ __("messages.errors.server_error") }}', '', 'error');
                    }
                });
            }
        });
    });
    
    // Unblock Device
    $('.btn-unblock-device').click(function() {
        const deviceId = $(this).data('id');
        
        Swal.fire({
            title: '{{ __("messages.devices.confirm_unblock") }}',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ __("messages.yes") }}',
            cancelButtonText: '{{ __("messages.no") }}'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/super_admin/devices/${deviceId}/unblock`,
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function(response) {
                        Swal.fire('{{ __("messages.success.saved") }}', response.message, 'success')
                            .then(() => location.reload());
                    },
                    error: function() {
                        Swal.fire('{{ __("messages.errors.server_error") }}', '', 'error');
                    }
                });
            }
        });
    });
    
    // Delete Device
    $('.btn-delete-device').click(function() {
        const deviceId = $(this).data('id');
        
        Swal.fire({
            title: '{{ __("messages.devices.confirm_delete") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ __("messages.delete") }}',
            cancelButtonText: '{{ __("messages.cancel") }}'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/super_admin/devices/${deviceId}`,
                    method: 'DELETE',
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function(response) {
                        Swal.fire('{{ __("messages.success.deleted") }}', response.message, 'success')
                            .then(() => location.reload());
                    },
                    error: function() {
                        Swal.fire('{{ __("messages.errors.server_error") }}', '', 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
@endsection
