    @extends('layout.app', ['activePage' => 'home'])

    @section('title', t('meta_og_title'))

    @php
      /*
       * Content data. Move this to the controller once the real data (DB / CMS) is ready.
       * Repeated blocks below are rendered with @foreach so the markup is written only once.
       */
      $whatsapp = '6281228800063';

      $gridPattern =
          'background-image: linear-gradient(to right, rgba(255,255,255,0.15) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.15) 1px, transparent 1px); background-size: 36px 36px;';

      $heroPoints = [
          'Produk asli dengan garansi resmi produsen',
          'Demo gratis di lokasi Anda',
          'Engineer bersertifikat DJI & pilot berlisensi DKPPU',
      ];

      $slides = [
          [
              'title' => 'DJI Matrice 5T',
              'description' => 'Enterprise and smart drone level for hight availability',
              'image' => 'https://sparkrobotics.id/storage/hero/slides/01KZ2XR7P4E719CXS6W9HZHVCM.webp',
          ],
          [
              'title' => 'DJI Matrice 4 Series',
              'description' => 'The Age of Intelligent Flight',
              'image' => 'https://sparkrobotics.id/storage/category/01KXFSX8N7XBJCBFZVFDXVA2V3.webp',
          ],
          [
              'title' => 'Unitree As2',
              'description' => 'Compact Size Industrial Capability',
              'image' => 'https://sparkrobotics.id/storage/category/01KXFS76ASD5F2MAFY29BMP7QP.webp',
          ],
      ];

      $metrics = [
          ['value' => '4 Brand', 'label' => 'Brand teknologi global resmi'],
          ['value' => '8+ Tahun', 'label' => 'Pengalaman pilot survei & pemetaan'],
          ['value' => '4 Pulau', 'label' => 'Proyek di Sulawesi, Maluku, Kalimantan & Sumatra'],
          ['value' => 'DSEC', 'label' => 'Sertifikasi DJI Enterprise untuk engineer kami'],
      ];

      // TODO: replace '#' with real routes, e.g. route('brands.show', $brand)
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

      $solutions = array_fill(0, 3, [
          'title' => 'Engineering Monitoring',
          'image' =>
              'https://plus.unsplash.com/premium_photo-1663952767406-291a3424a5de?q=80&w=1075&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
          'detail_title' => 'Environmental Monitoring',
          'detail' =>
              'Real-time environmental monitoring services to detect natural changes, monitor greenhouse gases, and ensure regulatory compliance.',
          'url' => '#',
      ]);

      $advantages = [
          [
              'title' => 'Harga resmi terbaik, tanpa biaya tersembunyi',
              'text' =>
                  'Harga resmi yang bersaing, transparan, dan disesuaikan dengan skala proyek Anda, termasuk paket bundling perangkat, pelatihan, dan layanan.',
          ],
          [
              'title' => 'Coba dulu, putuskan kemudian',
              'text' =>
                  'Lihat langsung performa drone atau robot di lokasi Anda sebelum memutuskan. Tanpa biaya, tanpa kewajiban membeli.',
          ],
          [
              'title' => 'Dari survei lokasi hingga siap terbang',
              'text' =>
                  'Engineer bersertifikat DJI Dock 3 Delivery Engineer dan FlightHub 2 On-Premises membantu survei lokasi, pemasangan dock, jaringan, hingga integrasi sistem.',
          ],
          [
              'title' => 'Kami urus klaimnya, Anda tetap fokus bekerja',
              'text' =>
                  'Kami bantu urus klaim garansi, DJI Care Enterprise, dan servis ke pusat resmi, sehingga tim Anda tidak repot dan downtime lebih singkat.',
          ],
          [
              'title' => 'Butuh datanya? Kami yang terbangkan',
              'text' =>
                  'Belum siap investasi perangkat? Tim kami bisa melakukan inspeksi, pemetaan, dan monitoring untuk Anda. Anda cukup menerima data dan laporannya.',
          ],
          [
              'title' => 'Produk asli, garansi resmi, tim lokal',
              'text' =>
                  'Reseller resmi DJI Enterprise dan Unitree, dengan pilot berlisensi DKPPU dan dukungan teknis yang responsif di seluruh Indonesia.',
          ],
      ];

      $clients = [
          [
              'title' => 'IWIP',
              'subtitle' => 'Indonesia Weda Bay Industrial Park',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ3T6M5VM3QCNJ9QWQG66R.webp',
          ],
          [
              'title' => 'IMIP - YMB',
              'subtitle' => 'IMIP - YMB',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0E3CFG91AZW0QVGM5JXQ4.webp',
          ],
          [
              'title' => 'IMIP',
              'subtitle' => 'Indonesia Morowali Industrial Park',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ3T79W31FQKND0CF8HWYY.webp',
          ],
          [
              'title' => 'POWERCHINA',
              'subtitle' => 'PowerChina / Sinohydro',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ3TAPGWZH3N83DP139MRF.webp',
          ],
          [
              'title' => '',
              'subtitle' => '',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJS6T3P8VV9MQ7ER2CXQ1FX.webp',
          ],
          [
              'title' => '',
              'subtitle' => '',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJS6T56553BVAF5N6H3DT4J.webp',
          ],
          [
              'title' => 'CHN ENERGY',
              'subtitle' => 'CHN Energy (GH EMM Indonesia)',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ7J22SKK8ZSVH7EB71GQR.webp',
          ],
          [
              'title' => 'EAST HOPE',
              'subtitle' => 'East Hope Group',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ03SK3CFANX9EP78B6YP3Q.webp',
          ],
          [
              'title' => 'OSS',
              'subtitle' => 'Xiangyu Group (OSS)',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ03SM7JX0K863QZGA6FKFF.webp',
          ],

          [
              'title' => 'SHENHUA LION',
              'subtitle' => 'Shenhua Lion',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0E37MBPR07SF5M40S9YZZ.webp',
          ],
          [
              'title' => '',
              'subtitle' => '',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJRN8890QVVG5TAPFXNTHBM.webp',
          ],
          [
              'title' => 'IMIP - IRNC',
              'subtitle' => 'IMIP - IRNC',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0E3B01AZ70HP4JGN924FD.webp',
          ],
          [
              'title' => '',
              'subtitle' => '',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJS6T7550VD6AABAE5CVE9S.webp',
          ],
          [
              'title' => 'LCL',
              'subtitle' => 'LCL (PT Musi Prima Coal contractor)',
              'image' =>
                  'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0H018MFYKP0QMVAAQWBV8.webp',
          ],
      ];

      $caseStudies = array_fill(0, 3, [
          'title' => 'TSINGSHAN GROUP：SMART PARK DRONE SOLUTION',
          'text' =>
              'SPARK Robotics provides smart park drone solutions for the Tsingshan Weda Bay and Morowali Industrial Parks. The parks have specifically established an Aerial Survey Department, utilizing drones for unified intelligent management of the entire park',
      ]);

      $faqs = [
          [
              'question' => 'Is there a free trial available?',
              'answer' =>
                  'Yes, you can try us for free for 30 days. If you want, we’ll provide you with a free, personalized 30-minute onboarding call to get you up and running as soon as possible.',
          ],
          [
              'question' => 'Can I change my plan later?',
              'answer' =>
                  'Yes, you can upgrade or downgrade your plan at any time through your account settings. Changes will be prorated automatically.',
          ],
          [
              'question' => 'What is your cancellation policy?',
              'answer' =>
                  'You can cancel your subscription anytime with no cancellation fees. You will continue to have access until the end of your current billing cycle.',
          ],
          [
              'question' => 'Can other info be added to an invoice?',
              'answer' =>
                  'Yes, you can add your company name, address, VAT/tax ID, and custom notes directly from the billing settings page.',
          ],
      ];
    @endphp

    @section('content')
      <main class="bg-white">
        {{-- Hero --}}
        <section aria-labelledby="hero-heading" class="bg-neutral-200 py-20 lg:py-24">
          <div class="main-wrapper mx-auto flex w-full flex-col gap-4 md:gap-6 px-4 lg:gap-10">
            <div class="flex flex-col gap-4 md:gap-6 lg:flex-row lg:items-stretch lg:gap-10">
              <div class="flex flex-col gap-4 md:gap-6 lg:w-1/2 lg:flex-1 lg:gap-10">
                <div
                  class="corner-squircle font-jakarta relative flex flex-1 flex-col justify-between gap-5 overflow-hidden bg-sky-600 p-6 text-white gap-6 md:p-8 rounded-[clamp(1.5rem,4vw,3.5rem)] lg:gap-4 lg:p-[clamp(1.5rem,2.5vw,2rem)]">
                  <img src="{{ asset('images/chevron.svg') }}" alt="" aria-hidden="true"
                    class="absolute right-0 bottom-0 w-2/3 translate-x-1/4 translate-y-1/4 opacity-20 md:w-1/2 lg:inset-0 lg:top-1/2 lg:left-2/3 lg:translate-x-0 lg:translate-y-0" />

                  <header class="relative z-10 space-y-4 md:space-y-6">
                    <p class="text-sm font-medium tracking-wider text-neutral-100 uppercase lg:text-base">Reseller Resmi
                      DJI Enterprise &amp; Unitree di Indonesia</p>
                    <h1 id="hero-heading"
                      class="text-3xl leading-tight font-bold text-neutral-50 lg:text-4xl text-shadow-sm">Solusi
                      Drone &amp; Robotika Industri untuk Indonesia</h1>
                    <p class="text-sm leading-relaxed text-neutral-100 md:text-base">SPARK Robotics membantu perusahaan
                      tambang, energi, konstruksi, kawasan industri, dan instansi keselamatan publik bekerja lebih aman
                      dan efisien dengan drone DJI Enterprise, robot Unitree, drone kargo DJI Delivery, dan ROV QYSEA.
                      Kami mendampingi dari konsultasi, demo gratis, instalasi, hingga layanan purna jual, atau
                      mengerjakan inspeksinya langsung untuk Anda.</p>
                  </header>

                  <ul class="relative z-10 space-y-2.5 text-sm text-neutral-100 md:text-base">
                    @foreach ($heroPoints as $point)
                      <li class="flex items-start gap-2.5 md:items-center">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="mt-0.5 size-5 shrink-0 fill-white md:mt-0">
                          <circle cx="12" cy="12" r="4" />
                        </svg>
                        <span>{{ $point }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>

                <div
                  class="corner-squircle flex flex-col gap-2.5 rounded-[clamp(1.5rem,4vw,3.5rem)] bg-neutral-950 p-2 text-white min-[420px]:flex-row md:p-3 lg:p-[0.6rem]">
                  <a href="#produk"
                    class="corner-squircle flex min-h-13 w-full items-center justify-center rounded-[clamp(2rem,3.2vw,3.5rem)] bg-neutral-800 px-5 py-3.5 text-sm font-medium transition hover:bg-neutral-600 md:min-h-15 md:text-base">
                    Jelajah Produk </a>
                  <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
                    class="corner-squircle flex min-h-13 w-full items-center justify-center rounded-[clamp(2rem,3.2vw,3.5rem)] bg-emerald-600 px-5 py-3.5 text-sm font-medium transition hover:bg-emerald-700 md:min-h-15 md:text-base">
                    Chat WhatsApp </a>
                </div>
              </div>
              <section aria-roledescription="carousel" aria-label="Galeri fitur utama" tabindex="0" data-carousel
                class="corner-squircle rounded-[clamp(1.5rem,4vw,3.5rem)] relative flex flex-col justify-end overflow-hidden border border-neutral-200/80 p-6 lg:p-8 lg:w-1/2 lg:flex-1 aspect-square lg:aspect-auto">
                <div class="pointer-events-none absolute inset-0">
                  @foreach ($slides as $slide)
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" data-slide="{{ $loop->index }}"
                      @if ($loop->first) data-active @endif loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                      decoding="async"
                      class="absolute inset-0 size-full scale-105 object-cover opacity-0 transition duration-500 data-active:scale-100 data-active:opacity-100">
                  @endforeach
                  <div class="absolute inset-0 bg-linear-to-t from-neutral-950/90 via-neutral-950/35 to-transparent">
                  </div>
                </div>

                <div class="relative z-10 flex flex-col gap-4 md:gap-6">
                  <div class="grid min-h-13 md:min-h-16">
                    @foreach ($slides as $slide)
                      <div data-slide="{{ $loop->index }}"
                        @if ($loop->first) data-active @else aria-hidden="true" @endif
                        class="col-start-1 row-start-1 translate-y-2 opacity-0 transition duration-300 data-active:translate-y-0 data-active:opacity-100">
                        <h2
                          class="text-xl font-semibold tracking-tight text-white drop-shadow-xs md:text-2xl lg:text-3xl">
                          {{ $slide['title'] }}</h2>
                        @if (!empty($slide['description']))
                          <p
                            class="mt-1 line-clamp-2 max-w-prose text-xs leading-relaxed text-white/80 md:mt-2 md:text-base">
                            {{ $slide['description'] }}</p>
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
                        class="inline-flex p-2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/15 text-white backdrop-blur-md transition hover:bg-white/25 active:scale-95">
                        <x-icons.chevron-right class="h-4 md:h-6 w-auto rotate-180" />
                      </button>
                      <button type="button" data-carousel-next aria-label="Next slide"
                        class="inline-flex p-2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-white/15 text-white backdrop-blur-md transition hover:bg-white/25 active:scale-95">
                        <x-icons.chevron-right class="h-4 md:h-6 w-auto" />
                      </button>
                    </div>
                  </div>
                </div>
              </section>
            </div>
            <div
              class="corner-squircle grid grid-cols-1 divide-y divide-neutral-300 overflow-hidden rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-300 md:grid-cols-2 md:divide-y-0 lg:grid-cols-4 lg:divide-x bg-white">
              @foreach ($metrics as $metric)
                <div class="flex flex-col-reverse justify-end p-6">
                  <dt class="text-sm text-neutral-500">{{ $metric['label'] }}</dt>
                  <dd class="text-xl font-bold text-neutral-700">{{ $metric['value'] }}</dd>
                </div>
              @endforeach
            </div>
          </div>
        </section>

        <div aria-hidden="true" class="flex h-16 w-full items-start justify-center bg-white">
          <div
            class="relative -translate-y-1/2 rounded-full bg-white p-1.5 text-white
              before:pointer-events-none before:absolute before:bottom-1/2 before:left-[-12.66px] before:size-4
              before:bg-[radial-gradient(circle_at_0_0,transparent_16px,currentColor_16.5px)] before:content-['']
              after:pointer-events-none after:absolute after:bottom-1/2 after:right-[-12.66px] after:size-4
              after:bg-[radial-gradient(circle_at_100%_0,transparent_16px,currentColor_16.5px)] after:content-['']">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round"
              stroke-linejoin="round" class="size-10 text-neutral-400">
              <path d="M10 10h4v4h-4l0 -4" />
              <path d="M10 10l-3.5 -3.5" />
              <path d="M9.96 6a3.5 3.5 0 1 0 -3.96 3.96" />
              <path d="M14 10l3.5 -3.5" />
              <path d="M18 9.96a3.5 3.5 0 1 0 -3.96 -3.96" />
              <path d="M14 14l3.5 3.5" />
              <path d="M14.04 18a3.5 3.5 0 1 0 3.96 -3.96" />
              <path d="M10 14l-3.5 3.5" />
              <path d="M6 14.04a3.5 3.5 0 1 0 3.96 3.96" />
            </svg>
          </div>
        </div>

        {{-- Brands --}}
        <section aria-labelledby="brand-heading" class="bg-white pt-8 pb-14 lg:pt-10 lg:pb-20">
          <div class="main-wrapper mx-auto px-4 space-y-6 md:space-y-12 lg:space-y-16">
            <x-sections.section-title title="Brand yang Kami Wakili" subtitle="Produk"
              inquiryText="Pilih brand untuk melihat seluruh produknya. Semua unit resmi, bergaransi, dan didukung tim teknis lokal." />
            <x-brand.list :brands="$brands" />
          </div>
        </section>

        {{-- Products --}}
        <section id="produk" aria-labelledby="products-heading" class="bg-sky-700 py-24">
          <div class="main-wrapper mx-auto space-y-16 px-4">
            <header class="flex flex-col items-start gap-4 md:flex-row md:justify-between">
              <div class="w-full md:w-1/2">
                <p
                  class="flex items-center gap-2 text-neutral-100 text-sm font-medium before:h-0.5 before:w-4 before:bg-current before:content-['']">
                  Daftar Produk
                </p>
                <p class="mt-2 text-neutral-50 text-3xl leading-none font-bold md:text-4xl">
                  Beragam Pilihan Produk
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
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Halo, saya tertarik dengan ' . $product['name']) }}"
                      target="_blank" rel="noopener" aria-label="Chat WhatsApp tentang {{ $product['name'] }}"
                      class="corner-squircle flex shrink-0 items-center justify-center rounded-[clamp(2rem,3.2vw,3.5rem)] bg-emerald-600 p-2 transition hover:bg-emerald-700">
                      <x-icons.whatsapp-outline class="w-6 h-6 text-white" />
                    </a>
                  </div>
                </article>
              @endforeach
            </div>

            <a href="/" target="_blank" rel="noopener noreferrer"
              class="group w-fit flex items-center gap-1 px-3 py-2 bg-neutral-200 hover:bg-white corner-squircle rounded-[20px] cursor-pointer border border-neutral-200 shadow-lg">
              <span class="text-neutral-600 group-hover:text-neutral-700">
                Lihat Produk Lainnya
              </span>
              <x-icons.arrow-right
                class="h-5 w-auto text-neutral-600 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-neutral-700" />
            </a>
          </div>
        </section>

        {{-- Solutions --}}
        <section aria-labelledby="solutions-heading" class="bg-white py-24">
          <div class="main-wrapper mx-auto space-y-16 px-4">
            {{-- Section Title --}}
            <x-sections.section-title title="Masalah yang Kami Selesaikan" subtitle="Beragam Solusi"
              inquiryText="Dari inspeksi gardu sampai pemetaan tambang, temukan solusi yang sesuai dengan tantangan operasional Anda." />
            {{-- Section Title --}}

            <div class="grid gap-4 grid-cols-2 lg:grid-cols-3">
              @foreach ($solutions as $solution)
                <article
                  style="background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.3) 40%, transparent), url('{{ $solution['image'] }}');"
                  class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] flex min-h-64 md:min-h-80 cursor-pointer select-none flex-col justify-end border border-neutral-200 bg-cover bg-center p-4 md:p-6 shadow-md">

                  <div class="flex flex-col h-full items-end justify-between gap-4 text-wrap">

                    <h3 class="self-start text-2xl font-semibold tracking-tight text-white">
                      {{ $solution['title'] }}
                    </h3>

                    <button type="button"
                      class="group flex self-end size-10 shrink-0 items-center justify-center rounded-3xl corner-squircle border border-white/80 bg-white/30 text-white backdrop-blur-lg hover:bg-white">
                      <x-icons.arrow-up-right class="h-6 w-6 group-hover:text-neutral-800" stroke="1.7" />
                    </button>
                  </div>

                </article>
              @endforeach

              <div
                class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] bg-sky-700 p-6 md:p-8 col-span-2 relative overflow-hidden flex flex-col justify-between gap-6">
                <div
                  class="h-full w-full pointer-events-none left-1/3 top-1/3 absolute opacity-10 [&>svg]:w-full [&>svg]:h-full">
                  {!! file_get_contents(public_path('images/sweep.svg')) !!}
                </div>

                {{-- Konten Atas --}}
                <div class="space-y-4 relative z-10">
                  <h3 class="text-3xl text-neutral-50 font-semibold">Tidak ingin membeli? Kami kerjakan untuk Anda.</h3>
                  <p class="text-base font-normal text-neutral-200">
                    Tim pilot dan engineer bersertifikat SPARK dapat melakukan inspeksi, pemetaan, atau monitoring di
                    lokasi
                    Anda sebagai layanan. Anda cukup menerima data dan laporannya.
                  </p>
                </div>
                <a href="/"
                  class="group relative inline-flex self-start h-14 items-center justify-center rounded-full bg-sky-800 hover:bg-sky-800 transition py-1 pl-6 pr-14 font-medium text-neutral-50 z-10">
                  <span class="z-10 pr-2">Lihat Layanan Lain</span>
                  <div
                    class="absolute right-1 inline-flex h-12 w-12 items-center justify-end rounded-full bg-neutral-900 transition-[width] group-hover:w-[calc(100%-8px)]">
                    <div class="mr-3.5 flex items-center justify-center">
                      <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                        class="h-5 w-5 text-neutral-50">
                        <path
                          d="M8.14645 3.14645C8.34171 2.95118 8.65829 2.95118 8.85355 3.14645L12.8536 7.14645C13.0488 7.34171 13.0488 7.65829 12.8536 7.85355L8.85355 11.8536C8.65829 12.0488 8.34171 12.0488 8.14645 11.8536C7.95118 11.6583 7.95118 11.3417 8.14645 11.1464L11.2929 8H2.5C2.22386 8 2 7.77614 2 7.5C2 7.22386 2.22386 7 2.5 7H11.2929L8.14645 3.85355C7.95118 3.65829 7.95118 3.34171 8.14645 3.14645Z"
                          fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                      </svg>
                    </div>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </section>

        {{-- Advantages --}}
        <section aria-labelledby="advantages-heading" class="border-y border-neutral-200 bg-white py-24">
          <div class="main-wrapper mx-auto space-y-16 px-4">
            {{-- Section Title --}}
            <x-sections.section-title title="Mengapa SPARK Robotics" subtitle="Keunggulan kami"
              inquiryText="Kami tidak hanya menjual perangkat. Kami memastikan teknologi itu benar-benar bekerja di lapangan Anda." />
            {{-- Section Title --}}

            <ol
              class="grid grid-cols-1 divide-y divide-neutral-200 border-y border-neutral-200 md:grid-cols-2 md:divide-y-0">
              @foreach ($advantages as $advantage)
                <li @class([
                    'flex items-start gap-6 py-8 md:border-neutral-200 md:px-8',
                    'md:border-r' => $loop->odd,
                    'md:border-b' => $loop->iteration <= 4,
                ])>
                  <span
                    class="mt-1 font-mono text-sm font-medium text-sky-700">{{ sprintf('%02d', $loop->iteration) }}</span>
                  <div>
                    <h3 class="text-lg font-semibold text-neutral-900">{{ $advantage['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">{{ $advantage['text'] }}</p>
                  </div>
                </li>
              @endforeach
            </ol>
          </div>
        </section>

        {{-- Clients --}}
        <section aria-labelledby="clients-heading" class="relative antialiased">
          <div
            class="main-wrapper mx-auto grid content-center gap-8 space-y-0 md:space-y-16 px-4 py-16 lg:grid-cols-12 lg:gap-12 ">

            <div class="space-y-6 lg:col-span-4 pr-0 lg:pr-8">
              <p
                class="flex items-center gap-2 text-sky-700 text-sm font-medium before:h-0.5 before:w-5.5 before:bg-current before:content-['']">
                Mitra kami
              </p>
              <p class="mt-2 text-neutral-800 text-3xl leading-none font-bold md:text-4xl">
                Klien yang Telah Puas dengan Layanan Kami
              </p>
            </div>

            <ul class="flex flex-wrap gap-4 self-start lg:col-span-8">
              @foreach ($clients as $client)
                <li
                  class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] flex flex-auto items-center gap-2 border border-neutral-200 bg-neutral-100 p-4 md:p-6 w-fit">

                  {{-- Wrapper Logo dengan ukuran tetap agar rapi --}}
                  <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-white p-1 shadow-xs">
                    <img class="max-h-full max-w-full object-contain" src="{{ $client['image'] }}"
                      alt="{{ $client['name'] ?? 'Client Logo' }}" loading="lazy">
                  </div>

                  {{-- Teks Title & Subtitle --}}
                  <div class="min-w-content text-left">
                    <p class="truncate font-medium text-neutral-700 text-base">
                      {{ $client['title'] ?? 'Title' }}
                    </p>
                    @if (!empty($client['subtitle']))
                      <p class="font-normal text-neutral-600 text-sm">
                        {{ $client['subtitle'] }}
                      </p>
                    @endif
                  </div>

                </li>
              @endforeach
            </ul>
          </div>
        </section>

        {{-- Case studies --}}
        <section aria-labelledby="cases-heading" class="border-b border-neutral-200 bg-white py-24">
          <div class="main-wrapper mx-auto space-y-16 px-4">
            {{-- Section Title --}}
            <x-sections.section-title title="Studi Kasus Terbaru" subtitle="Studi Kasus"
              inquiryText="Dari inspeksi gardu sampai pemetaan tambang, temukan solusi yang sesuai dengan tantangan operasional Anda." />
            {{-- Section Title --}}

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
              @foreach ($caseStudies as $case)
                <article
                  class="corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-300 p-6 hover:border-sky-700 duration-200">
                  <a href="/"
                    class="cursor-pointer text-xl md:text-2xl font-bold text-neutral-700 hover:text-sky-700 line-hover">{{ $case['title'] }}</a>
                  <p class="text-base font-normal text-neutral-600 line-clamp-3">{{ $case['text'] }}</p>
                </article>
              @endforeach
            </div>
          </div>
        </section>

        <section aria-labelledby="faq-heading" class="bg-white py-24">
          <div class="main-wrapper mx-auto grid gap-8 px-4 lg:grid-cols-3">
            {{-- Section Title --}}
            <div class="w-full">
              <p
                class="flex items-center gap-2 text-sky-600 text-sm font-medium before:h-0.5 before:w-4 before:bg-current before:content-['']">
                FAQs
              </p>
              <p class="mt-2 text-neutral-700 text-3xl leading-none font-bold md:text-4xl">
                Pertanyaan yang Sering Diajukan
              </p>
            </div>
            {{-- Section Title --}}
            <div class="mx-auto w-full max-w-3xl space-y-4 lg:col-span-2 select-none">
              @foreach ($faqs as $faq)
                <details name="faq" @if ($loop->first) open @endif
                  class="group corner-squircle rounded-[clamp(2rem,3.2vw,3.5rem)] bg-neutral-100">
                  <summary
                    class="flex cursor-pointer list-none items-start gap-6 p-4 md:p-6 group-open:pb-2 [&::-webkit-details-marker]:hidden">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                      class="size-6 shrink-0 text-neutral-400">
                      <path d="M12 9v6" class="group-open:hidden" />
                      <path d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="flex-1  font-semibold text-neutral-800 text-base md:text-lg">{{ $faq['question'] }}</h3>
                  </summary>
                  <p class="pb-4 pl-16 md:pl-18 leading-relaxed text-neutral-600 text-base">
                    {{ $faq['answer'] }}
                  </p>
                </details>
              @endforeach
            </div>
          </div>
        </section>

        {{-- CTA --}}
        <x-sections.cta />
      </main>
    @endsection
