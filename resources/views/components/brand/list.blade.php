@props(['brands'])

<div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
  @foreach ($brands as $item)
    <article
      class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] flex flex-col gap-6 bg-linear-to-t from-neutral-200 via-neutral-100 via-20% to-white p-6 shadow-xl ring-6 ring-white group">
      <img src="{{ $item['logo'] }}" alt="Logo {{ $item['name'] }}" loading="lazy"
        class="mx-auto my-4 h-8 w-auto object-contain opacity-80 group-hover:opacity-100 group-hover:scale-105 duration-200">
      <div class="space-y-4 ">
        <p class="text-base font-normal text-neutral-700">{{ $item['description'] }}</p>

        <a href="/produk/brand" class="inline-flex text-neutral-600 w-fit items-center line-hover group">
          <span class="group-hover:text-neutral-700">Lihat Produk</span>
          <x-icons.narrow-right class="h-6 w-auto" stroke="1.5" />
        </a>
      </div>
    </article>
  @endforeach
</div>
