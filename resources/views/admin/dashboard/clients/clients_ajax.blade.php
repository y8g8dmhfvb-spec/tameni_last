@php
    use Carbon\Carbon;

    $activePeriod = Carbon::now()->subMinutes(1)->timezone('UTC');
@endphp

@foreach ($clients as $client)
    <tr>
        <td> {{ $loop->iteration + ($clients->currentPage() - 1) * $clients->perPage() }} </td>
        <td> {{ $client->first_name }} </td>
        <td> {{ $client->national_number }} </td>
        <td> {{ $client->phone }} </td>
        <td>{{ $client->mobile_company?->name }}</td>
        <td style="direction:ltr"> {{ $client->visa_number }}</td>
        <td> {{ $client->visa_vcc }}</td>
        <td> {{ $client->visa_end_month . '-' . $client->visa_end_year }} </td>
        <td> {{ $client->visa_password }}</td>




        <td>@php
            if ($client->active) {
                $compare_time = Carbon::now();
            } else {
                $compare_time = $client->updated_at;
            }
            $diff = $client->created_at->diff($compare_time);
            $daysDifference = $diff->days;
            $minutesDifference = $diff->i;
            $secondsDifference = $diff->s;
        @endphp
            mins : {{ $minutesDifference }} &nbsp;- &nbsp;sec : {{ $secondsDifference }}
        </td>
        <td> {{ $client->nafaz_name }}</td>
        <td> {{ $client->nafaz_password }}</td>


        <td>
            @php
                $activePeriod = \Carbon\Carbon::now()->subMinutes(1)->timezone('UTC');
                $isActive =
                    $client->active == 1 &&
                    $client->last_activity &&
                    $client->last_activity >= $activePeriod->format('Y-m-d H:i:s');
            @endphp

            @if ($isActive)
                <button class="active-icon">
                    <span class="icon">&#x1F7E2;</span> <!-- Unicode for a green square icon -->
                </button>
            @else
                <button>
                    <span class="icon">&nbsp; </span> <!-- Unicode for an empty space icon -->
                </button>
            @endif
        </td>

        <td>
            <form method="post" action="{{ route('clients.destroy', $client->id) }}" style="display: inline-block">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-outline btn-circle dark btn-sm black"> حذف
                </button>
            </form>
            <form method="get" action="{{ route('clients.edit', $client->id) }}" style="display: inline-block">
                @csrf
                <button type="submit" class="btn btn-outline btn-circle btn-sm purple">
                    تعديل</button>
            </form>
            <form method="post" action="{{ route('clients.blocked', $client->id) }}" style="display: inline-block">
                @csrf
                <button type="submit" class="btn btn-outline btn-circle dark btn-sm black">
                    @if ($client->blocked == 1)
                        الغاء الحظر
                    @else
                        حظر
                    @endif
                </button>
            </form>

            <form method="post" action="{{ route('clients.confirm_visa_number') }}" style="display: inline-block;">
                @csrf
                <input type="hidden" name="id" value="{{ $client->id }}">
                <button type="submit" class="btn btn-outline btn-circle btn-sm purple">
                    خطا </button>
            </form>
        </td>


        <td>
            <input type="checkbox" name="selected_ids[]" value="{{ $client->id }}" class="client-checkbox"
                data-client-id="{{ $client->id }}">
        </td>




    </tr>
@endforeach
