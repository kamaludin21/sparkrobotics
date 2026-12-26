<div class="flex w-full flex-col md:flex-row gap-0 md:gap-6">
  <div
    class="corner-squircle h-auto w-full overflow-hidden rounded-t-[clamp(2rem,4vw,3rem)] border-l-4 border-red-400 bg-white p-6 pb-8 ring ring-neutral-200 ring-inset md:min-w-0 md:flex-1 md:rounded-[clamp(1.5rem,4vw,3rem)] md:pr-8 md:pb-6">
    <p class="text-sm font-normal text-neutral-400">Tantangan</p>
    <p class="text-base font-semibold text-neutral-600">{{ $problem }}</p>
  </div>

  <div class="relative z-10 flex h-0 shrink-0 items-center justify-center md:h-auto w- md:w-0.5">
    <div
      class="flex size-10 shrink-0 items-center justify-center rounded-full border border-neutral-200 bg-white shadow-xs">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
        class="h-8 w-auto rotate-90 text-neutral-600 md:rotate-0">
        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
        <path d="M5 12h.5m3 0h1.5m3 0h6" />
        <path d="M15 16l4 -4" />
        <path d="M15 8l4 4" />
      </svg>
    </div>
  </div>

  <div
    class="corner-squircle h-auto w-full overflow-hidden rounded-b-[clamp(2rem,4vw,3rem)] border-l-4 border-emerald-400 bg-white p-6 pt-8 ring ring-neutral-200 ring-inset md:min-w-0 md:flex-1 md:rounded-[clamp(1.5rem,4vw,3rem)] md:pt-6 md:pl-8">
    <p class="text-sm font-normal text-neutral-400">Solusi</p>
    <p class="text-base font-semibold text-neutral-600">{{ $solution }}</p>
  </div>
</div>
