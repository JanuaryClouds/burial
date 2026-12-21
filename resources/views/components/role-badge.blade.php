@props(['user'])

@if ($user->isInternal())
    @php
        $badge = $user->isSystemAdministrator() ? 'superadmin' : ($user->hasOfficeAccess() ? 'CSWDO' : 'staff');
        $roleNames = $user->roles->pluck('name')->sort(SORT_NATURAL | SORT_FLAG_CASE)->implode(', ');
    @endphp
    <button type="button" class="btn btn-icon btn-light-primary flex-shrink-0 w-50px h-50px me-5"
        data-role-badge="{{ $badge }}" data-bs-toggle="tooltip" data-bs-trigger="manual"
        data-bs-html="false" data-bs-placement="bottom" data-bs-custom-class="text-uppercase" title="{{ $roleNames }}"
        aria-label="Roles: {{ $roleNames }}">
        <span aria-hidden="true" class="d-flex align-items-center justify-content-center">
            @if ($badge === 'CSWDO')
                <x-icon.cswdo />
            @else
                <x-icon.keen :icon="$badge === 'superadmin' ? 'security-user' : 'briefcase'" size="2hx" :pathsCount="2" />
            @endif
        </span>
    </button>
@endif
