@props([
    'items' => [],
])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-sm text-neutral-600']) }}>
  <ol class="flex flex-wrap items-center gap-2">
    @foreach ($items as $label => $url)
      <li class="inline-flex items-center ">
        @if (!$loop->last && $url)
          <a href="{{ $url }}" class="hover:text-neutral-900 transition-colors line-clamp-1 ">
            {{ $label }}
          </a>
        @else
          <span aria-current="page line-clamp-1">
            {{ $label }}
          </span>
        @endif
      </li>

      @if (!$loop->last)
        <li aria-hidden="true" class="text-neutral-300 select-none">/</li>
      @endif
    @endforeach
  </ol>
</nav>
