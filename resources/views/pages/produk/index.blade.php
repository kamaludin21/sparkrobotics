@extends('layout.app', ['activePage' => 'produk'])

@section('title', t('meta_og_title'))
@php
  $whatsapp = '6281228800063';
  $gridPattern =
      'background-image: linear-gradient(to right, rgba(255,255,255,0.15) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.15) 1px, transparent 1px); background-size: 36px 36px;';
  $breadcrumbs = [
      'Beranda' => '/',
      'Produk' => null,
      // 'DJI Enterprise' => '/produk/dji-enterprise',
      // 'DJI Matrice 5T' => null, // Halaman aktif (tidak bisa diklik)
  ];
  $brands = [
      [
          'name' => 'DJI Enterprise',
          'logo' => 'https://sparkrobotics.id/storage/brands/01KXCHZBTWAWD9D5YARCMNRE57.webp',
          'description' => 'Drone, dock, payload & software industri',
          'url' => '#',
      ],
      [
          'name' => 'DJI Delivery',
          'logo' => 'https://sparkrobotics.id/storage/brands/01KXTQKXMVF5A4GA8DJCZKD2V1.webp',
          'description' => 'Drone, dock, payload & software industri',
          'url' => '#',
      ],
      [
          'name' => 'Unitree',
          'logo' => 'https://sparkrobotics.id/storage/brands/01KXCJ0CGRNZZY9WG59NM40S87.webp',
          'description' => 'Drone, dock, payload & software industri',
          'url' => '#',
      ],
      [
          'name' => 'QYSEA',
          'logo' => 'https://sparkrobotics.id/storage/brands/01M209F0S1PPK84B1X2R1WA8NZ.webp',
          'description' => 'Drone, dock, payload & software industri',
          'url' => '#',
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
    <section class="main-wrapper mx-auto pt-24 pb-16   space-y-8 px-4">
      {{-- Breadcrumbs --}}
      <x-sections.breadcrumbs :items="$breadcrumbs" />
      {{-- Breadcrumbs --}}

      {{-- Page Section Title --}}
      <x-sections.page-title title="Drone Industri, Robot & ROV Bawah Air" subtitle="Katalog produk"
        description="Produk resmi dari DJI Enterprise, Unitree, DJI Delivery, dan
      QYSEA, lengkap dengan garansi, demo gratis, dan dukungan lokal dari SPARK Robotics." />
    </section>

    <div class="w-full  border-y border-neutral-200"></div>


    {{-- Brands --}}
    <section aria-labelledby="brand-heading" class="bg-white pt-8 pb-14 lg:pt-10 lg:pb-20">
      <div class="main-wrapper mx-auto px-4 space-y-6 md:space-y-12 lg:space-y-16">
        <x-sections.section-title title="Jelajah Berdasarkan Brand" subtitle="Brand Internasional Terbaik" />
        <x-brand.list :brands="$brands" />
      </div>
    </section>

    {{-- Product Card --}}
    <section aria-labelledby="brand-heading" class="bg-white pt-8 pb-14 lg:pt-10 lg:pb-20 space-y-8">

      <x-brand.chips />

      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 main-wrapper mx-auto px-4">
        <x-product.list :products="$products" />
        <x-product.list :products="$products" />
      </div>

    </section>

    {{-- CTA --}}
    <x-sections.cta />
  </main>
@endsection
