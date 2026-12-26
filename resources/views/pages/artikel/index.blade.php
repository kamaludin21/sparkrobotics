@extends('layout.app', ['activePage' => 'solusi'])

@php

  $breadcrumbs = [
      'Beranda' => '/',
      'Artikel' => null,
      // 'DJI Enterprise' => '/produk/dji-enterprise',
      // 'DJI Matrice 5T' => null, // Halaman aktif (tidak bisa diklik)
  ];

@endphp

@section('content')
  <main class="bg-neutral-50">
    <section class="main-wrapper mx-auto pt-24 pb-16 space-y-8 px-4">
      {{-- Breadcrumbs --}}
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      {{-- Breadcrumbs --}}

      {{-- Page Section Title --}}
      <x-sections.page-title title="Wawasan Drone & Robotika" subtitle="Artikel"
        description="Panduan membeli, regulasi, penjelasan teknologi, dan berita perusahaan dari SPARK Robotics." />
    </section>
    <section class="border-y border-neutral-200 bg-white py-20">
      <div class="main-wrapper mx-auto px-4 space-y-4">
        <div class="flex flex-wrap gap-4">

          {{-- Item --}}
          <div class="chip inline-flex items-center px-4 py-2 rounded-full bg-neutral-900 ">
            <span class="text-sm font-medium text-white">Semua</span>
          </div>
          <div
            class="chip inline-flex items-center px-4 py-2 rounded-full bg-white ring ring-neutral-400 group hover:bg-neutral-200 cursor-pointer">
            <span class="text-sm font-medium text-neutral-600 group-hover:text-neutral-700">Berita</span>
          </div>
          <div
            class="chip inline-flex items-center px-4 py-2 rounded-full bg-white ring ring-neutral-400 group hover:bg-neutral-200 cursor-pointer">
            <span class="text-sm font-medium text-neutral-600 group-hover:text-neutral-700">Tutorial</span>
          </div>
          <div
            class="chip inline-flex items-center px-4 py-2 rounded-full bg-white ring ring-neutral-400 group hover:bg-neutral-200 cursor-pointer">
            <span class="text-sm font-medium text-neutral-600 group-hover:text-neutral-700">Regulasi</span>
          </div>
        </div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

          @for ($i = 0; $i < 6; $i++)
            <!-- 1. Tambahkan 'relative' di article -->
            <article
              class="relative corner-squircle rounded-[clamp(2.5rem,3.2vw,3rem)] flex flex-col gap-4 border border-neutral-200 hover:shadow-lg duration-200 p-2 group">

              <img class="w-full max-h-56 object-cover corner-squircle rounded-4xl"
                src="https://images.unsplash.com/photo-1520870121499-7dddb6ccbcde?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                alt="">

              <div class="space-y-4 p-4 flex flex-col flex-1">
                <p
                  class="w-fit rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-700 ring-1 ring-inset ring-neutral-200">
                  Tutorial
                </p>

                <!-- 2. Sebaiknya ganti <p> judul menjadi <h3> (atau <h2>) untuk semantik SEO -->
                <h3 class="text-xl md:text-2xl font-semibold text-neutral-700">
                  Harga Drone DJI Enterprise di Indonesia 2026: Panduan Memilih

                </h3>

                <p class="text-base font-normal text-neutral-600 line-clamp-3">
                  SPARK menyediakan solusi drone kawasan cerdas untuk Weda Bay dan Morowali Industrial Park, termasuk
                  pembentukan departemen survei udara.
                </p>

                <!-- 3. Tambahkan 'after:absolute after:inset-0' di <a> -->
                <!-- Gunakan 'group-hover:' agar tombol ikut berubah warna saat bagian mana pun di card di-hover -->
                <a href="/artikel/detail"
                  class="mt-auto inline-flex text-neutral-600 w-fit items-center line-hover group">
                  <span class="group-hover:text-neutral-700">Baca selengkapnya</span>
                  <x-icons.narrow-right class="h-6 w-auto" stroke="1.5" />
                </a>
              </div>
            </article>
          @endfor


        </div>
      </div>
    </section>

    {{-- CTA --}}
   <x-sections.cta />

  </main>
@endsection
