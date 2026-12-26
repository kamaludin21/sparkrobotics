@extends('layout.app', ['activePage' => 'produk'])

@php

  $breadcrumbs = [
      'Beranda' => '/',
      'Produk' => '/produk',
      'DJI Enterprise' => '/produk/dji-enterprise',
      'DJI Matrice 5T' => null, // Halaman aktif (tidak bisa diklik)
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
  <main class="bg-neutral-100">
    <section class="main-wrapper mx-auto pt-24 pb-24 px-4 space-y-8 border-b border-neutral-200">
      {{-- Breadcrumbs --}}
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      {{-- Breadcrumbs --}}
      <div class="w-full flex flex-col md:flex-row gap-6 md:gap-8 ">
        {{-- Page Section Title --}}
        <div class="flex flex-col justify-center gap-6 w-full md:w-1/2">
          <div class="w-full space-y-4">
            <h1 class="text-neutral-700 text-3xl leading-tight font-bold md:text-4xl">
              DJI Dock 4
            </h1>
            <p class="text-sm md:text-base font-normal leading-relaxed text-neutral-600">
              Dock drone pertama DJI dengan penggantian baterai otomatis dalam 25 detik, untuk operasi 24/7 tanpa pilot di
              lokasi. Dilengkapi drone Matrice 5TD dengan kamera tele, termal 1K, LiDAR, radar mmWave, dan AI yang
              mengenali 17 jenis objek.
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
    <div class="bg-white pb-4">
      <div
        class="main-wrapper mx-auto -translate-y-1/2 flex gap-4 overflow-x-auto px-4 snap-x snap-mandatory md:overflow-visible md:items-center justify-start [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        {{-- Grower Content --}}
        <div class="shrink-0 snap-center w-[80vw] max-w-[300px] md:w-auto md:max-w-none">
          <div class="corner-squircle rounded-3xl bg-white p-4 ring ring-neutral-200 ring-inset h-full">
            <p class="text-sm font-normal text-neutral-600">Berat</p>
            <p class="text-base font-medium text-neutral-800">Dock 66 kg (tanpa baterai & drone)</p>
          </div>
        </div>

        <div class="shrink-0 snap-center w-[80vw] max-w-[300px] md:w-auto md:max-w-none">
          <div class="corner-squircle rounded-3xl bg-white p-4 ring ring-neutral-200 ring-inset h-full">
            <p class="text-sm font-normal text-neutral-600">Dimensi</p>
            <p class="text-base font-medium text-neutral-800">Tertutup 639×640×836 mm</p>
          </div>
        </div>

        <div class="shrink-0 snap-center w-[80vw] max-w-[300px] md:w-auto md:max-w-none">
          <div class="corner-squircle rounded-3xl bg-white p-4 ring ring-neutral-200 ring-inset h-full">
            <p class="text-sm font-normal text-neutral-600">Proteksi</p>
            <p class="text-base font-medium text-neutral-800">Dock IP56 · Drone IP55</p>
          </div>
        </div>
      </div>
    </div>
    <section class="bg-white py-16 space-y-8">
      <div class="px-4 main-wrapper mx-auto grid grid-cols-1 space-y-8">
        <x-sections.section-title title="Keunggulan Utama" subtitle="DJI Dock 4" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

          <div class="bg-white corner-squircle rounded-[clamp(1.5rem,4vw,3rem)] ring ring-neutral-200 space-y-2 p-6">
            <div class="flex gap-2">
              <p class="h-fit bg-sky-700 text-white font-bold py-0.5 px-1 corner-squircle rounded-lg">01</p>
              <p class="text-lg font-semibold text-neutral-800">Ganti Baterai dalam 25 Detik</p>
            </div>
            <div>
              <p class="text-base font-normal text-neutral-600">Waktu jeda antar-penerbangan turun dari ±30 menit
                pengisian menjadi hitungan detik. Data
                penerbangan
                sebelumnya ditransfer otomatis selama penggantian.</p>
            </div>
          </div>
          <div class="bg-white corner-squircle rounded-[clamp(1.5rem,4vw,3rem)] ring ring-neutral-200 space-y-2 p-6">
            <div class="flex gap-2">
              <p class="h-fit bg-sky-700 text-white font-bold py-0.5 px-1 corner-squircle rounded-lg">02</p>
              <p class="text-lg font-semibold text-neutral-800">Respons Instan, Tiba Lebih Dulu</p>
            </div>
            <div>
              <p class="text-base font-normal text-neutral-600">Drone lepas landas begitu tutup terbuka dan melaju hingga
                21 m/s, terbang hingga 59 menit dengan radius operasi 10 km, sehingga tiba sebelum tim darat.</p>
            </div>
          </div>
          <div class="bg-white corner-squircle rounded-[clamp(1.5rem,4vw,3rem)] ring ring-neutral-200 space-y-2 p-6">
            <div class="flex gap-2">
              <p class="h-fit bg-sky-700 text-white font-bold py-0.5 px-1 corner-squircle rounded-lg">03</p>
              <p class="text-lg font-semibold text-neutral-800">Tangguh di Cuaca Ekstrem</p>
            </div>
            <div>
              <p class="text-base font-normal text-neutral-600">Dock IP56 dan drone IP55 beroperasi dari -40° hingga
                50°C, dengan pemanas baterai, AC kompresor, dan sensor angin serta hujan.</p>
            </div>
          </div>
          <div class="bg-white corner-squircle rounded-[clamp(1.5rem,4vw,3rem)] ring ring-neutral-200 space-y-2 p-6">
            <div class="flex gap-2">
              <p class="h-fit bg-sky-700 text-white font-bold py-0.5 px-1 corner-squircle rounded-lg">04</p>
              <p class="text-lg font-semibold text-neutral-800">AI yang Bertindak Otomatis</p>
            </div>
            <div>
              <p class="text-base font-normal text-neutral-600">Deteksi 17 jenis objek di drone, pencarian objek via teks
                atau gambar di FlightHub 2, lalu peringatan otomatis lewat SMS, email, atau platform.</p>
            </div>
          </div>


        </div>

      </div>
      <div
        class="px-4 main-wrapper mx-auto flex w-full snap-x snap-mandatory [scrollbar-width:none] gap-4 overflow-x-auto md:grid md:grid-cols-2 md:gap-6 md:overflow-visible lg:grid-cols-3 [&::-webkit-scrollbar]:hidden">
        <div
          class="corner-squircle w-[82vw] max-w-[340px] shrink-0 snap-center overflow-hidden rounded-[clamp(2rem,4vw,3rem)] ring ring-neutral-200 ring-inset md:w-auto md:max-w-none">
          <img class="aspect-3/2 h-full w-full object-cover"
            src="https://i0.wp.com/halorobotics.com/wp-content/uploads/2026/10/Dock-4_White-background-image_2.webp?fit=3840%2C3840&ssl=1"
            alt="" />
        </div>

        <div
          class="corner-squircle w-[82vw] max-w-[340px] shrink-0 snap-center overflow-hidden rounded-[clamp(2rem,4vw,3rem)] ring ring-neutral-200 ring-inset sm:w-auto sm:max-w-none">
          <img class="aspect-3/2 h-full w-full object-cover"
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSU2Sx8clS0xuMKoCF4nkvIVk50tqbndvDPyiWpLABn5jhKoh_QfB2Y4cS0&s=10"
            alt="" />
        </div>

        <div
          class="corner-squircle w-[82vw] max-w-[340px] shrink-0 snap-center overflow-hidden rounded-[clamp(2rem,4vw,3rem)] ring ring-neutral-200 ring-inset sm:w-auto sm:max-w-none">
          <img class="aspect-3/2 h-full w-full object-cover"
            src="https://dorangadgetcom.b-cdn.net/wp-content/uploads/2025/03/Spesifikasi-DJI-Dock-3-2.jpg"
            alt="" />
        </div>
      </div>

    </section>


    <section class="bg-neutral-100 px-4">
      <div class=" py-24 main-wrapper mx-auto grid grid-cols-1 space-y-8">
        <x-sections.section-title title="Bagaimana DJI Dock 4 menjawab tantangan umum di lapangan."
          subtitle="Masalah yang Diselesaikan" />

        <div class="grid gap-4">
          <!-- Item 1 -->
          <x-product.pair-card problem="Ada jeda pengawasan saat drone mengisi daya"
            solution="Ganti baterai 25 detik dan task relay antar-drone menjaga pengawasan tanpa putus" />
          <x-product.pair-card problem="Tidak ada pilot di lokasi saat malam atau hari libur"
            solution="Drone diluncurkan dari jarak jauh dalam hitungan detik" />
          <x-product.pair-card problem="Respons darat lambat karena lalu lintas"
            solution="Drone terbang langsung ke lokasi hingga 21 m/s dan mengirim live video" />
        </div>

        <div class="space-y-6">
          <p class="text-neutral-600 text-lg leading-tight font-bold md:text-xl">Aplikasi & Industri</p>
          <div class="flex flex-wrap gap-2 md:gap-4">

            <div class="w-fit px-4 py-2 bg-white rounded-full ring ring-inset ring-neutral-200">
              <p class="text-sm font-medium text-neutral-600">Dock as First Responder (DFR)</p>
            </div>
            <div class="w-fit px-4 py-2 bg-white rounded-full ring ring-inset ring-neutral-200">
              <p class="text-sm font-medium text-neutral-600">Keamanan kawasan industri
              </p>
            </div>
            <div class="w-fit px-4 py-2 bg-white rounded-full ring ring-inset ring-neutral-200">
              <p class="text-sm font-medium text-neutral-600">Inspeksi gardu induk
              </p>
            </div>
            <div class="w-fit px-4 py-2 bg-white rounded-full ring ring-inset ring-neutral-200">
              <p class="text-sm font-medium text-neutral-600">Pelabuhan & logistik
              </p>
            </div>
            <div class="w-fit px-4 py-2 bg-white rounded-full ring ring-inset ring-neutral-200">
              <p class="text-sm font-medium text-neutral-600">Smart city

              </p>
            </div>
          </div>


        </div>
      </div>

    </section>

    <section class="bg-neutral-50">
      <div class="py-24 main-wrapper flex flex-col md:flex-row px-4 gap-6 space-y-8">

        <div class="space-y-4 w-full md:w-1/2">
          <p class="mt-2 text-neutral-700 text-3xl leading-none font-bold md:text-4xl">
            Spesifikasi
          </p>
          <p class="text-base font-normal text-neutral-600">Angka utama. Lembar spesifikasi lengkap tersedia atas
            permintaan.
          </p>
          <button class="px-4 py-2 text-white bg-sky-700 corner-squircle rounded-[clamp(2rem,3.2vw,3rem)]">Minta
            spesifikasi lengkap</button>
        </div>
        <div class="w-full w-full md:w-1/2 overflow-hidden">
          <table class="w-full text-left border-collapse">
            <tbody class="divide-y divide-neutral-200 text-sm sm:text-base">
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Berat
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  Dock 66 kg (tanpa baterai &amp; drone)
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Dimensi
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  Tertutup 639×640×836 mm
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Proteksi
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  Dock IP56 · Drone IP55
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Suhu operasi
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  −40° hingga 50°C
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Ganti baterai
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  &lt; 25 detik (turnaround &lt; 45 detik)
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Waktu terbang maks.
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  Matrice 5TD: 59 menit
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Radius operasi
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  10 km
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Kamera
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  5TD: tele 252 mm (11× optik), termal 1280×1024
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Payload maks.
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  Aksesori hingga 450 g (speaker, lampu, parasut)
                </td>
              </tr>
              <tr>
                <th scope="row"
                  class="w-2/5 sm:w-1/3 px-5 py-4 font-semibold text-neutral-600 bg-neutral-100 align-top">
                  Integrasi
                </th>
                <td class="px-5 py-4 text-neutral-800 leading-relaxed">
                  FlightHub 2, FlightHub 2 On-Premises, Cloud API
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="bg-neutral-950 py-24">
      <div class="main-wrapper px-4">
        <p class="text-base font-normal text-neutral-300">Beli di SPARKROBOTICS</p>
        <p class="mt-2 text-neutral-100 text-3xl leading-none font-bold md:text-4xl">Yang anda dapatkan saat membeli DJI
          DOCK 4</p>
        <div class="flex flex-wrap gap-2 py-10">

          <div class="bg-white/10 p-4 corner-squircle rounded-3xl ring ring-neutral-600">
            <p class="text-base font-medium text-neutral-100">Garansi Resmi</p>
            <p class="text-sm font-normal text-neutral-400">Unit Asli dari Distributor resmi</p>
          </div>
          <div class="bg-white/10 p-4 corner-squircle rounded-3xl ring ring-neutral-600">
            <p class="text-base font-medium text-neutral-100">Demo gratis</p>
            <p class="text-sm font-normal text-neutral-400">Coba di lokasi Anda sebelum membeli</p>
          </div>
          <div class="bg-white/10 p-4 corner-squircle rounded-3xl ring ring-neutral-600">
            <p class="text-base font-medium text-neutral-100">Instalasi & pelatihan</p>
            <p class="text-sm font-normal text-neutral-400">Setup, integrasi, dan pelatihan operator</p>
          </div>
          <div class="bg-white/10 p-4 corner-squircle rounded-3xl ring ring-neutral-600">
            <p class="text-base font-medium text-neutral-100">Klaim purna jual</p>
            <p class="text-sm font-normal text-neutral-400">Kami urus garansi & DJI Care / servis</p>
          </div>
          <div class="bg-white/10 p-4 corner-squircle rounded-3xl ring ring-neutral-600">
            <p class="text-base font-medium text-neutral-100">Atau sewa jasa</p>
            <p class="text-sm font-normal text-neutral-400">Kami kerjakan misinya untuk Anda</p>
          </div>

        </div>
        <div class="flex flex-col md:flex-row gap-3 pt-2">

          <a href="#" target="_blank" rel="noopener" aria-label="Chat WhatsApp tentang DJI Enterprise"
            class="corner-squircle flex items-center gap-2 justify-center rounded-[clamp(1.15rem,3.2vw,2rem)] bg-sky-600 px-5 py-3 text-sm md:text-base font-medium text-white transition hover:bg-sky-700">
            <span>Tanya Harga</span>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
              stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-white shrink-0">
              <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" />
              <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" />
            </svg>
          </a>
          <a href="#"
            class=" flex items-center justify-center corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] bg-neutral-50 px-5 py-3 text-sm md:text-base font-medium text-neutral-700 ring ring-neutral-200 transition hover:bg-neutral-900 hover:text-white">
            Lihat jasa inspeksi
          </a>
        </div>
      </div>
    </section>

    <section class="bg-white">
      <div class="py-24 main-wrapper px-4 space-y-8">
        <div class="border-b border-neutral-200 py-2">
          <h3 class="text-3xl font-semibold text-neutral-600">Produk Lainnya</h3>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
          <x-product.list :products="$products" />
        </div>
      </div>
    </section>
  </main>
@endsection
