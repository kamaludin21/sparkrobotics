@props(['title', 'subtitle', 'description'])

<div class="grid grid-cols-1 gap-4 max-w-3xl">
  <div class="w-full">
    <p
      class="flex items-center gap-2 text-sky-700 text-sm font-medium before:h-0.5 before:w-4 before:bg-current before:content-['']">
      {{ $subtitle }}
    </p>
    <p class="mt-2 text-neutral-700 text-3xl leading-none font-bold md:text-4xl">
      {{ $title }}
    </p>
  </div>

  <div class="w-full">
    <p class="text-base md:text-lg font-normal text-neutral-600">{{ $description }}</p>
  </div>
</div>
