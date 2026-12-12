@if ($employee->photo_url)
    <span class="avatar {{ $size ?? '' }}"><img src="{{ $employee->photo_url }}" alt="Photo de {{ $employee->full_name }}" loading="lazy"></span>
@else
    <span class="avatar {{ $size ?? '' }}" aria-hidden="true">{{ $employee->initials }}</span>
@endif
