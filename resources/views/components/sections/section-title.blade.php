@props([
    'title' => 'title',
    'subtitle' => 'subtitle',
    'inquiryText' => null,
])

<div class="flex flex-col gap-4 md:flex-row md:items-end md:gap-8">
  <div class="w-full md:w-1/2">
    <p
      class="flex items-center gap-2 text-sky-600 text-sm font-medium before:h-0.5 before:w-4 before:bg-current before:content-['']">
      {{ $subtitle }}
    </p>
    <p class="mt-2 text-neutral-700 text-3xl leading-none font-bold md:text-4xl">
      {{ $title }}
    </p>
  </div>

  @if (filled($inquiryText))
    <div class="w-full md:w-1/2">
      <p class="text-base font-normal text-neutral-600">{{ $inquiryText }}</p>
    </div>
  @endif
</div>
