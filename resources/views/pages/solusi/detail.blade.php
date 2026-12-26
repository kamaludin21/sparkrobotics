@extends('layout.app', ['activePage' => 'solusi'])

@php

  $breadcrumbs = [
      'Beranda' => '/',
      'Solusi' => null,
      'Inspeksi Energi & Industri' => null,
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
          'name' => 'DJI Matrice 5T',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01M6RAPRWEHYWSHHJ5V1WGN69B.webp',
          'url' => '#',
      ],
      [
          'brand' => 'DJI Delivery',
          'name' => 'DJI FlyCart 30',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01KY71YQPC3K3YGV17F8G87AXV.webp',
          'url' => '#',
      ],
      [
          'brand' => 'Unitree',
          'name' => 'Unitree As2',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01M1KBQ4J3GKADMTY1XQTQYKEF.webp',
          'url' => '#',
      ],
      [
          'brand' => 'QYSEA',
          'name' => 'QYSEA Fifish X1',
          'image' => 'https://sparkrobotics.id/storage/products/thumbnail/01M4FF4PRY9RSVVBMCNJBB8R33.webp',
          'url' => '#',
      ],
  ];

@endphp

@section('content')
  <main class="bg-neutral-50">
    <section class="main-wrapper mx-auto pt-24 pb-24 px-4 space-y-8 border-b border-neutral-200">
      {{-- Breadcrumbs --}}
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      {{-- Breadcrumbs --}}
      <div class="w-full flex flex-col md:flex-row gap-6 md:gap-8 ">
        {{-- Page Section Title --}}
        <div class="flex flex-col justify-center gap-6 w-full md:w-1/2">
          <div class="w-full space-y-4">
            <h1 class="text-neutral-700 text-3xl leading-tight font-bold md:text-4xl">
              Inspeksi Energi & Industri
            </h1>
            <p class="text-sm md:text-base font-normal leading-relaxed text-neutral-600">
              Temukan kerusakan sebelum menjadi gangguan. Drone dan robot kami memeriksa aset kritis Anda lebih cepat,
              lebih sering, dan tanpa membahayakan petugas.
            </p>

            {{-- CTA Buttons: Stack di mobile sangat kecil, sejajar di sm ke atas --}}
            <div class="flex flex-col md:flex-row gap-3 pt-2">
              <a href="#" target="_blank" rel="noopener" aria-label="Chat WhatsApp tentang DJI Enterprise"
                class="corner-squircle flex items-center gap-2 justify-center rounded-[clamp(1.15rem,3.2vw,2rem)] bg-emerald-600 px-5 py-3 text-sm md:text-base font-medium text-white transition hover:bg-emerald-700">
                <span>Konsultasi Langsung</span>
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


    <section class="border-b border-neutral-200 bg-white py-24">
      <div class="main-wrapper mx-auto space-y-16 px-4">
        <x-sections.section-title title="Masalah yang Anda hadapi" subtitle="Studi Kasus" />
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6 border-red-200 hover:border-red-600">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-red-400">01</p>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">
              Petugas harus memanjat menara atau masuk ke area bertegangan dan berbahaya
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6 border-red-200 hover:border-red-600">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-red-400">02</p>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">
              Petugas harus memanjat menara atau masuk ke area bertegangan dan berbahaya
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6 border-red-200 hover:border-red-600">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-red-400">03</p>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">
              Petugas harus memanjat menara atau masuk ke area bertegangan dan berbahaya
            </p>
          </article>

        </div>
      </div>
    </section>

    <section class="border-b border-neutral-200 bg-neutral-100 py-24">
      <div class="main-wrapper mx-auto space-y-14 px-4">
        <x-sections.section-title title="Pendekatan kami" subtitle="Cara Kami Bekerja" />
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">01</p>
            <p class="text-xl font-semibold text-neutral-700">Survei & Perencanaan</p>
            <p class="text-base font-normal text-neutral-600">
              Petugas harus memanjat menara atau masuk ke area bertegangan dan berbahaya
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">02</p>
            <p class="text-xl font-semibold text-neutral-700">Akuisisi Data</p>
            <p class="text-base font-normal text-neutral-600">
              Drone dengan zoom, termal, dan LiDAR, atau robot As2, mengambil data visual dan suhu secara sistematis.
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">03</p>
            <p class="text-xl font-semibold text-neutral-700">Analisis & Deteksi</p>
            <p class="text-base font-normal text-neutral-600">
              Anomali seperti titik panas, isolator rusak, korosi, dan kebocoran ditandai dan diprioritaskan.
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">04</p>
            <p class="text-xl font-semibold text-neutral-700">Laporan & Otomatisasi</p>
            <p class="text-base font-normal text-neutral-600">
              Laporan dengan lokasi dan foto, serta opsi otomatisasi rutin dengan DJI Dock dan FlightHub 2.
            </p>
          </article>

        </div>
      </div>
    </section>

    <section class="bg-white">
      <div class="main-wrapper py-24 flex flex-col md:flex-row px-4 gap-6">
        <div class="flex-1 space-y-4">
          <p class="text-2xl font-bold text-neutral-700">Lingkup layanan</p>
          <ul class="text-base space-y-2 font-medium text-neutral-600 grid">
            <li class="inline-flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg>
              <span> Inspeksi saluran transmisi & distribusi</span>
            </li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span> Inspeksi gardu induk (drone & robot)</span></li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span>Inspeksi termal panel surya (PV)</span></li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span>Inspeksi pembangkit & cerobong</span></li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span>Inspeksi pipa & fasilitas migas</span></li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span>Digitalisasi aset & model 3D</span></li>
          </ul>
        </div>
        <div class="flex-1 space-y-4">
          <p class="text-2xl font-bold text-neutral-700">Yang anda terima</p>
          <ul class="text-base space-y-2 font-medium text-neutral-600 grid">
            <li class="inline-flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg>
              <span> Laporan temuan dengan foto, koordinat, dan tingkat prioritas</span>
            </li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span> Citra termal radiometrik (R-JPEG)</span></li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span>Model 3D / point cloud asset</span></li>
            <li class="inline-flex items-center gap-2"> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                class="h-5 w-5 text-sky-700">
                <path fill="currentColor"
                  d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
              </svg><span>Rekomendasi jadwal inspeksi otomatis</span></li>
          </ul>
        </div>
      </div>
    </section>

    <section id="produk" aria-labelledby="products-heading" class="bg-sky-700 py-24">
      <div class="main-wrapper mx-auto space-y-16 px-4">
        <header class="flex flex-col items-start gap-4 md:flex-row md:justify-between">
          <div class="w-full md:w-1/2">
            <p
              class="flex items-center gap-2 text-neutral-100 text-sm font-medium before:h-0.5 before:w-4 before:bg-current before:content-['']">
              Daftar Produk
            </p>
            <p class="mt-2 text-neutral-50 text-3xl leading-none font-bold md:text-4xl">
              Produk yang direkomendasikan
            </p>
          </div>
        </header>

        <div
          class="-mx-2 flex snap-x snap-mandatory gap-4 overflow-x-auto px-2 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-2 md:gap-6 md:overflow-visible md:px-0 md:pb-0 lg:grid-cols-4">
          @foreach ($products as $product)
            <article
              class="corner-squircle w-[82%] shrink-0 snap-center space-y-4 rounded-[clamp(2rem,3vw,3.5rem)] bg-white p-4 text-center md:w-auto md:shrink">
              <div class="space-y-1">
                <p class="text-xs font-normal uppercase text-sky-700">{{ $product['brand'] }}</p>
                <h3 class="text-2xl font-bold text-neutral-700">{{ $product['name'] }}</h3>
              </div>
              <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy"
                class="corner-squircle aspect-square w-full rounded-[clamp(2rem,3vw,3.5rem)] object-cover">

              <div class="flex gap-2">
                <a href="{{ $product['url'] }}"
                  class="corner-squircle flex flex-1 items-center justify-center rounded-[clamp(2rem,3.2vw,3.5rem)] bg-neutral-50 p-2 text-base font-medium text-neutral-600 ring ring-neutral-200 transition hover:bg-neutral-800 hover:text-white duration-200">
                  Detail Produk
                </a>
                <a href="https://wa.me/" target="_blank" rel="noopener"
                  aria-label="Chat WhatsApp tentang {{ $product['name'] }}"
                  class="corner-squircle flex shrink-0 items-center justify-center rounded-[clamp(2rem,3.2vw,3.5rem)] bg-emerald-600 p-2 transition hover:bg-emerald-700">
                  <x-icons.whatsapp-outline class="w-6 h-6 text-white" />
                </a>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="border-b border-neutral-200 bg-neutral-100 py-24">
      <div class="main-wrapper mx-auto space-y-14 px-4">
        <x-sections.section-title title="Studi kasus terkait" subtitle="Explore Solusi" />
        <div class="grid gap-6 md:grid-cols-2">
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-sm font-semibold text-sky-700">PT GH EMM Indonesia (CHN Energy)</p>
            <p class="text-xl font-semibold text-neutral-700">CHN Energy: Inspeksi Drone dan Digitalisasi Aset</p>
            <p class="text-base font-normal text-neutral-600">
              Inspeksi kawasan pembangkit dan rangkaian lengkap layanan digitalisasi aset.
            </p>
          </article>

        </div>
      </div>
    </section>


    <x-sections.cta />
  </main>
@endsection
