@if ($parent && $compact)
    <nav {{ $attributes->class(['page-navigation page-navigation--compact']) }} aria-label="Breadcrumb">
        <span class="header-parent-separator" aria-hidden="true">&middot;</span>
        <a @if ($parent['navigate'] ?? false) wire:navigate @endif href="{{ $parent['url'] }}"
            class="header-parent-link text-truncate" title="{{ $parent['label'] }}"
            aria-label="{{ 'Back to ' . $parent['label'] }}">{{ $parent['label'] }}</a>
    </nav>
@elseif ($parent)
	<nav {{ $attributes->class(['page-navigation rounded border bg-body px-5 py-4 shadow-sm']) }}
		aria-label="Breadcrumb">
		<a @if ($parent['navigate'] ?? false) wire:navigate @endif href="{{ $parent['url'] }}"
			class="d-flex d-md-none align-items-center gap-2 text-primary fw-semibold"
			aria-label="{{ 'Back to ' . $parent['label'] }}" title="{{ $parent['label'] }}">
			<i class="fa-solid fa-arrow-left flex-shrink-0" aria-hidden="true"></i>
			<span class="text-truncate">{{ \Illuminate\Support\Str::limit($parent['label'], 32, '...') }}</span>
		</a>
		<ol class="breadcrumb align-items-center mb-0 d-none d-md-flex flex-wrap">
			@foreach ($items as $item)
				<li @class(['breadcrumb-item', 'active' => $loop->last])
					@if ($loop->last) aria-current="page" @endif>
					@if (!$loop->last && $item['url'])
						<a @if ($item['navigate'] ?? false) wire:navigate @endif href="{{ $item['url'] }}" class="text-primary" title="{{ $item['label'] }}">{{ $item['label'] }}</a>
					@else
						<span class="text-body-secondary" title="{{ $item['label'] }}">{{ $item['label'] }}</span>
					@endif
				</li>
			@endforeach
		</ol>
	</nav>
@endif
