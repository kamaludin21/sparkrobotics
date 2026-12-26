@props(['products'])

@foreach ($products as $product)
  <article class="corner-squircle rounded-[clamp(2rem,3vw,3.5rem)] bg-white p-1 ring ring-neutral-200">
    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy"
      class="corner-squircle aspect-video md:aspect-square w-full rounded-[inherit] object-cover ring ring-neutral-100">

    <div class="space-y-2 p-4">
      <p class="text-xs font-medium text-neutral-500">
        <span>{{ $product['brand'] }}</span>
        <span>&#x2022;</span>
        <span>{{ $product['category'] }}</span>
      </p>
      <h3 class="text-2xl font-bold text-neutral-700">{{ $product['name'] }}</h3>
      <p class="text-neutral-600">{{ $product['text'] }}</p>

      <a href="/produk/brand/detail"
        class="line-hover inline-flex items-center font-medium text-neutral-600 hover:text-sky-700">
        Lihat Detail Produk
        <x-icons.narrow-right class="h-6 w-auto" stroke="1.5" />
      </a>
    </div>
  </article>
@endforeach
