@extends('admin.layouts.app')

@section('title', __('messages.devices.title'))

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="{{ $device->platform_icon }} me-2"></i>
            {{ __('messages.devices.device_details') }}
        </h1>
        <a href="{{ route('super_admin.devices.index') }}" class="btn btn-secondary">
            {{ __('messages.back') }}
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">{{ __('messages.devices.device_name') }}</dt>
                <dd class="col-sm-9">{{ $device->display_name }}</dd>

                <dt class="col-sm-3">{{ __('messages.devices.ip_address') }}</dt>
                <dd class="col-sm-9"><code>{{ $device->ip_address ?: $device->ip }}</code></dd>

                <dt class="col-sm-3">{{ __('messages.devices.platform') }}</dt>
                <dd class="col-sm-9">{{ $device->platform ?: '-' }}</dd>

                <dt class="col-sm-3">{{ __('messages.devices.browser') }}</dt>
                <dd class="col-sm-9">{{ $device->browser ?: '-' }}</dd>

                <dt class="col-sm-3">{{ __('messages.devices.location') }}</dt>
                <dd class="col-sm-9">{{ $device->location ?: '-' }}</dd>

                <dt class="col-sm-3">{{ __('messages.devices.status') }}</dt>
                <dd class="col-sm-9">
                    <span class="badge bg-{{ $device->status_badge }}">
                        {{ __('messages.devices.' . $device->status) }}
                    </span>
                </dd>

                <dt class="col-sm-3">{{ __('messages.devices.last_seen') }}</dt>
                <dd class="col-sm-9">{{ $device->last_seen_formatted }}</dd>

                @if($device->owner)
                    <dt class="col-sm-3">{{ __('messages.devices.owner') }}</dt>
                    <dd class="col-sm-9">{{ $device->owner->name ?? $device->owner->email ?? $device->owner_id }}</dd>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection
