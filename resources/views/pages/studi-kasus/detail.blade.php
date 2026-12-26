@extends('layout.app', ['activePage' => 'solusi'])

@php

  $breadcrumbs = [
      'Beranda' => '/',
      'Studi Kasus' => null,
      'LCL: Pemetaan dan Monitoring Tambang dengan Drone' => null,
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
    <section class="main-wrapper mx-auto py-24 space-y-8">
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      <div class="w-full flex flex-col md:flex-row gap-6 md:gap-8">
        {{-- Page Section Title --}}
        <div class="flex flex-col justify-center gap-6 w-full md:w-full w-full">

          <div class="w-full space-y-8">
            <div class="w-full space-y-6">
              <p
                class="flex items-center gap-2 text-sky-700 text-sm font-medium before:h-0.5 before:w-5.5 before:bg-current before:content-['']">
                LCL (PT Musi Prima Coal)
              </p>
              <p class="mt-2 text-neutral-800 text-3xl leading-none font-bold md:text-4xl">
                LCL: Pemetaan dan Monitoring Tambang dengan Drone
              </p>
              <p class="text-sm md:text-base font-normal leading-relaxed text-neutral-600">
                Temukan kerusakan sebelum menjadi gangguan. Drone dan robot kami memeriksa aset kritis Anda lebih cepat,
                lebih sering, dan tanpa membahayakan petugas.
              </p>
            </div>

            {{-- CTA Buttons: Stack di mobile sangat kecil, sejajar di sm ke atas --}}
            <div class="flex flex-col md:flex-row gap-3 ">
              <a href="#"
                class=" flex items-center justify-center corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] bg-neutral-50 px-5 py-3 text-sm md:text-base font-medium text-neutral-700 ring ring-neutral-200 transition hover:bg-neutral-900 hover:text-white">
                Jadwalkan Demo
              </a>
              <a href="#" target="_blank" rel="noopener" aria-label="Chat WhatsApp tentang DJI Enterprise"
                class="corner-squircle flex items-center gap-2 justify-center rounded-[clamp(1.15rem,3.2vw,2rem)] bg-sky-600 px-5 py-3 text-sm md:text-base font-medium text-white transition hover:bg-sky-700">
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
        <div class="w-fit max-h-80 flex justify-end">
          <img src="{{ asset('images/morowali-poster.png') }}" class="w-auto h-full" alt="">
        </div>
      </div>
    </section>

    <div class="grid bg-white border-t border-neutral-200 py-24">

      {{-- Wrapper --}}
      <div class="main-wrapper mx-auto grid gap-14">

        {{-- Loop --}}
        <div class="relative max-w-full flex justify-between gap-10 pl-6">
          <div class="max-w-3xl ">
            <span
              class="pointer-events-none absolute left-0 top-0 z-0 h-full w-px -translate-x-1/2 bg-neutral-400"></span>
            <div class="relative">
              <span
                class="pointer-events-none absolute -left-6 top-0 z-10 h-full w-1 -translate-x-1/2 bg-sky-700 rounded"></span>

              <p class="text-2xl font-bold text-neutral-700">Klien & Latar Belakang</p>
            </div>
            <div class="html-content pt-2 text-base font-normal">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores labore itaque expedita quaerat quasi quo
                nisi, architecto rem doloremque iste veritatis praesentium dignissimos, blanditiis ab, quibusdam sit quae
                necessitatibus deleniti.</p>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate aliquid nihil, facere,
                necessitatibus
                inventore consectetur labore at aut unde, dolorum cum harum adipisci illum saepe numquam odit recusandae
                perspiciatis id!</p>
            </div>
          </div>
          <div class="w-full h-full">
            <img class="w-full max-h-80 object-cover"
              src="https://images.unsplash.com/photo-1791395387932-ca633d928b13?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDE%3D"
              alt="">
          </div>
        </div>
        <div class="relative max-w-full flex justify-between gap-10 pl-6">
          <div class="max-w-3xl ">
            <span
              class="pointer-events-none absolute left-0 top-0 z-0 h-full w-px -translate-x-1/2 bg-neutral-400"></span>
            <div class="relative">
              <span
                class="pointer-events-none absolute -left-6 top-0 z-10 h-full w-1 -translate-x-1/2 bg-sky-700 rounded"></span>

              <p class="text-2xl font-bold text-neutral-700">Tantangan</p>
            </div>
            <div class="html-content pt-2 text-base font-normal">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores labore itaque expedita quaerat quasi quo
                nisi, architecto rem doloremque iste veritatis praesentium dignissimos, blanditiis ab, quibusdam sit quae
                necessitatibus deleniti.</p>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate aliquid nihil, facere,
                necessitatibus
                inventore consectetur labore at aut unde, dolorum cum harum adipisci illum saepe numquam odit recusandae
                perspiciatis id!</p>
            </div>
          </div>
          <div class="w-full h-full">
            <img class="w-full max-h-80 object-cover"
              src="https://plus.unsplash.com/premium_photo-1664475382326-3dc5510e4ff9?q=80&w=1169&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
              alt="">
          </div>
        </div>
        <div class="relative max-w-full flex justify-between gap-10 pl-6">
          <div class="max-w-3xl ">
            <span
              class="pointer-events-none absolute left-0 top-0 z-0 h-full w-px -translate-x-1/2 bg-neutral-400"></span>
            <div class="relative">
              <span
                class="pointer-events-none absolute -left-6 top-0 z-10 h-full w-1 -translate-x-1/2 bg-sky-700 rounded"></span>

              <p class="text-2xl font-bold text-neutral-700">Solusi SPARK</p>
            </div>
            <div class="html-content pt-2 text-base font-normal">
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores labore itaque expedita quaerat quasi quo
                nisi, architecto rem doloremque iste veritatis praesentium dignissimos, blanditiis ab, quibusdam sit quae
                necessitatibus deleniti.</p>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate aliquid nihil, facere,
                necessitatibus
                inventore consectetur labore at aut unde, dolorum cum harum adipisci illum saepe numquam odit recusandae
                perspiciatis id!</p>
            </div>
          </div>
          <div class="w-full h-full">
            <img class="w-full max-h-80 object-cover"
              src="https://images.unsplash.com/photo-1520870121499-7dddb6ccbcde?q=80&w=1332&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
              alt="">
          </div>
        </div>
        

      </div>

    </div>


  </main>
@endsection
