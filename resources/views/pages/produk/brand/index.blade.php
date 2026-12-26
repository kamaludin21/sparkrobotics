@extends('layout.app', ['activePage' => 'produk'])

@php
  $whatsapp = '6281228800063';
  $gridPattern =
      'background-image: linear-gradient(to right, rgba(255,255,255,0.15) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.15) 1px, transparent 1px); background-size: 36px 36px;';
  $breadcrumbs = [
      'Beranda' => '/',
      'Produk' => '/produk',
      'DJI Enterprise' => '/produk/dji-enterprise',
      // 'DJI Enterprise' => '/produk/dji-enterprise',
      // 'DJI Matrice 5T' => null, // Halaman aktif (tidak bisa diklik)
  ];
  $slides = [
      [
          'title' => 'DJI Dock 4',
          'description' => 'Concise supporting description for the first slide.',
          'image' => 'https://sparkrobotics.id/storage/hero/slides/01KZ2XR7P4E719CXS6W9HZHVCM.webp',
      ],
      [
          'title' => 'DJI Matrice 5TD',
          'description' => 'Concise supporting description for the second slide.',
          'image' => 'https://sparkrobotics.id/storage/hero/slides/01M4CWYCT826YF3S2Y1BQE82NQ.webp',
      ],
      [
          'title' => 'DJI Matrice 4D Series',
          'description' => 'Concise supporting description for the third slide.',
          'image' => 'https://sparkrobotics.id/storage/hero/slides/01M4CWVQ640NRJ0576BPCNPNZM.webp',
      ],
  ];
  $products = [
      [
          'brand' => 'DJI Enterprise',
          'category' => 'Drone',
          'name' => 'DJI Matrice 5T',
          'text' => 'Brand new drone with battery',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01M6RAPRWEHYWSHHJ5V1WGN69B.webp',
          'url' => '#',
      ],
      [
          'brand' => 'DJI Delivery',
          'category' => 'Docking System',
          'name' => 'DJI FlyCart 30',
          'text' => 'Brand new drone with battery',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01KY71YQPC3K3YGV17F8G87AXV.webp',
          'url' => '#',
      ],
      [
          'brand' => 'Unitree',
          'category' => 'Humanoid Series',
          'name' => 'Unitree As2',
          'text' => 'Brand new drone with battery',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01M1KBQ4J3GKADMTY1XQTQYKEF.webp',
          'url' => '#',
      ],
      [
          'brand' => 'QYSEA',
          'category' => 'ROV',
          'name' => 'QYSEA Fifish X1',
          'text' => 'Brand new drone with battery',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01M4FF4PRY9RSVVBMCNJBB8R33.webp',
          'url' => '#',
      ],
  ];
@endphp
@section('content')
  <main class="bg-neutral-50">
    <section class="main-wrapper mx-auto py-24 px-4 space-y-8">
      {{-- Breadcrumbs --}}
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      {{-- Breadcrumbs --}}

      <div class="w-full flex flex-col md:flex-row gap-6 md:gap-8 ">
        {{-- Page Section Title --}}
        <div class="flex flex-col justify-center gap-6 w-full md:w-1/2">
          <div class="w-full">
            <img class="h-10 md:h-12 w-auto" src="https://sparkrobotics.id/storage/brands/01KXCHZBTWAWD9D5YARCMNRE57.webp"
              alt="DJI Enterprise Logo">
          </div>

          <div class="w-full space-y-4">
            <h1 class="text-neutral-700 text-3xl leading-tight font-bold md:text-4xl">
              DJI Enterprise di Indonesia
            </h1>
            <p class="text-sm md:text-base font-normal leading-relaxed text-neutral-600">
              DJI Enterprise adalah lini drone industri dari DJI, pemimpin
              pasar drone dunia. Mulai dari drone ringkas multi-sensor, platform heavy-lift, dock otomatis 24/7, hingga
              software pemetaan dan manajemen armada, semuanya bekerja dalam satu ekosistem. SPARK Robotics adalah
              reseller resmi DJI Enterprise di Indonesia, lengkap dengan garansi resmi, engineer bersertifikat, dan
              dukungan purna
              jual lokal.
            </p>

            {{-- CTA Buttons: Stack di mobile sangat kecil, sejajar di sm ke atas --}}
            <div class="flex flex-col md:flex-row gap-3 pt-2">
              <a href="#"
                class="corner-squircle flex items-center justify-center rounded-[clamp(1.15rem,3.2vw,2.75rem)] bg-neutral-50 px-5 py-3 text-sm md:text-base font-medium text-neutral-600 ring ring-neutral-200 transition hover:bg-neutral-900 hover:text-white">
                Jadwalkan Demo
              </a>
              <a href="#" target="_blank" rel="noopener" aria-label="Chat WhatsApp tentang DJI Enterprise"
                class="corner-squircle flex items-center gap-2 justify-center rounded-[clamp(1.15rem,3.2vw,2rem)] bg-emerald-600 px-5 py-3 text-sm md:text-base font-medium text-white transition hover:bg-emerald-700">
                <span>Tanya Harga</span>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                  stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-white shrink-0">
                  <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
                  <path
                    d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
                </svg>
              </a>
            </div>
          </div>
        </div>

        <div aria-roledescription="carousel" aria-label="Galeri fitur utama" tabindex="0" data-carousel
          class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] relative w-full md:w-1/2 order-first flex aspect-square flex-col justify-end overflow-hidden border border-neutral-200/80 bg-neutral-900 p-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 md:order-0 md:col-span-6 md:aspect-video md:p-[clamp(1.5rem,3vw,2.5rem)]">

          {{-- Gambar --}}
          <div class="pointer-events-none absolute inset-0">
            @foreach ($slides as $slide)
              <img src="{{ $slide['image'] }}" alt="" data-slide="{{ $loop->index }}"
                @if ($loop->first) data-active @endif loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                decoding="async"
                class="absolute inset-0 size-full scale-105 object-cover opacity-0 transition duration-500 data-active:scale-100 data-active:opacity-100">
            @endforeach
            <div class="absolute inset-0 bg-linear-to-t from-neutral-950/90 via-neutral-950/35 to-transparent">
            </div>
          </div>

          {{-- Text dan navigator --}}
          <div class="relative z-10 flex flex-col gap-3 sm:gap-5">
            <div class="grid min-h-13 sm:min-h-16">
              @foreach ($slides as $slide)
                <div data-slide="{{ $loop->index }}"
                  @if ($loop->first) data-active @else aria-hidden="true" @endif
                  class="col-start-1 row-start-1 translate-y-2 opacity-0 transition duration-300 data-active:translate-y-0 data-active:opacity-100">
                  <h2 class="text-lg font-semibold tracking-tight text-white sm:text-2xl lg:text-3xl">
                    {{ $slide['title'] }}
                  </h2>
                  @if (!empty($slide['description']))
                    <p class="mt-1 line-clamp-2 max-w-prose text-xs leading-relaxed text-white/80 sm:mt-2 sm:text-base">
                      {{ $slide['description'] }}
                    </p>
                  @endif
                </div>
              @endforeach
            </div>

            <div class="flex items-center justify-between gap-4">
              <div class="flex items-center gap-2" role="group" aria-label="Slide pagination">
                @foreach ($slides as $slide)
                  <button type="button" data-dot="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }}"
                    @if ($loop->first) aria-current="true" @endif
                    class="h-2 w-2 cursor-pointer rounded-full bg-white/40 transition-all duration-300 hover:bg-white/70 aria-current:w-8 aria-current:bg-white"></button>
                @endforeach
              </div>

              <div class="flex items-center gap-2">
                <button type="button" data-carousel-prev aria-label="Previous slide"
                  class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/15 text-white backdrop-blur-md transition hover:bg-white/25 active:scale-95 sm:size-10">
                  <svg aria-hidden="true" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15.75 19.5 8.25 12l7.5-7.5" />
                  </svg>
                </button>
                <button type="button" data-carousel-next aria-label="Next slide"
                  class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/15 text-white backdrop-blur-md transition hover:bg-white/25 active:scale-95 sm:size-10">
                  <svg aria-hidden="true" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
          
        </div>
      </div>

    </section>

    <section class="main-wrapper mx-auto py-10 px-4 space-y-6">
      <div class="border-b border-neutral-200 py-2">
        <h3 class="text-3xl font-semibold text-neutral-600">DJI Drone</h3>
      </div>
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-product.list :products="$products" />
      </div>
    </section>
    <section class="main-wrapper mx-auto py-10 px-4 space-y-6">
      <div class="border-b border-neutral-200 py-2">
        <h3 class="text-3xl font-semibold text-neutral-600">DJI Dock</h3>
      </div>
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-product.list :products="$products" />
      </div>
    </section>

    <x-sections.cta />
  </main>
@endsection
