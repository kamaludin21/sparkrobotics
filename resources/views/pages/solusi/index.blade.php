@extends('layout.app', ['activePage' => 'solusi'])

@php

  $breadcrumbs = [
      'Beranda' => '/',
      'Solusi' => null,
      // 'DJI Enterprise' => '/produk/dji-enterprise',
      // 'DJI Matrice 5T' => null, // Halaman aktif (tidak bisa diklik)
  ];

@endphp

@section('content')
  <main class="bg-neutral-50">
    <section class="main-wrapper mx-auto pt-24 pb-16   space-y-8 px-4">
      {{-- Breadcrumbs --}}
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      {{-- Breadcrumbs --}}

      {{-- Page Section Title --}}
      <x-sections.page-title title="Layanan solusi dan jasa" subtitle="Solusi dan Layanan"
        description="Temukan kerusakan sebelum menjadi gangguan. Drone dan robot kami memeriksa aset kritis Anda lebih cepat, lebih sering, dan tanpa membahayakan petugas." />
    </section>

    <section class="border-y border-neutral-200 bg-white py-24">
      <div class="main-wrapper mx-auto space-y-16 px-4">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

          <!-- 1. Inspeksi Energi & Industri -->
          <article
            class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 hover:border-neutral-600 duration-300 p-6 group">
            <p class="cursor-pointer text-lg md:text-2xl font-semibold text-neutral-700">Inspeksi Energi &amp; Industri
            </p>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">
              Inspeksi jaringan listrik, gardu, pembangkit, PV, dan fasilitas migas dengan drone dan robot.
            </p>
            <a href="/solusi/detail" class="mt-auto inline-flex text-neutral-600 w-fit items-center line-hover group">
              <span class="group-hover:text-neutral-700">Pelajari lebih lanjut</span>
              <x-icons.narrow-right class="h-6 w-auto" stroke="1.5" />
            </a>
          </article>

          <!-- 2. Pemetaan & Survei Cerdas -->
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 hover:border-neutral-600 duration-300 p-6 group">

            <p class="cursor-pointer text-lg md:text-2xl font-semibold text-neutral-800">Pemetaan &amp; Survei Cerdas</p>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">
              Ortofoto, model 3D, dan peta LiDAR presisi sentimeter, 5–10× lebih cepat dari survei manual.
            </p>
            <a href="/solusi/detail" class="mt-auto inline-flex text-neutral-600 w-fit items-center line-hover group">
              <span class="group-hover:text-neutral-700">Pelajari lebih lanjut</span>
              <x-icons.narrow-right class="h-6 w-auto" stroke="1.5" />
            </a>
          </article>

          <!-- 3. Monitoring Rekayasa & Konstruksi -->
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 hover:border-neutral-600 duration-300 p-6 group">

            <p class="cursor-pointer text-lg md:text-2xl font-semibold text-neutral-800">Monitoring Rekayasa &amp;
              Konstruksi</p>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">
              Survei topografi, progres konstruksi, volume, cut-and-fill, dan monitoring lereng.
            </p>
            <a href="/solusi/detail" class="mt-auto inline-flex text-neutral-600 w-fit items-center line-hover group">
              <span class="group-hover:text-neutral-700">Pelajari lebih lanjut</span>
              <x-icons.narrow-right class="h-6 w-auto" stroke="1.5" />
            </a>
          </article>


        </div>
      </div>
    </section>

    {{-- CTA --}}
    <x-sections.cta />

  </main>
@endsection
