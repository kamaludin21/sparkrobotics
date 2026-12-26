@extends('layout.app', ['activePage' => 'tentang-kami'])

@php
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
  $clients = [
      [
          'title' => 'IWIP',
          'subtitle' => 'Indonesia Weda Bay Industrial Park',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ3T6M5VM3QCNJ9QWQG66R.webp',
      ],
      [
          'title' => 'IMIP - YMB',
          'subtitle' => 'IMIP - YMB',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0E3CFG91AZW0QVGM5JXQ4.webp',
      ],
      [
          'title' => 'IMIP',
          'subtitle' => 'Indonesia Morowali Industrial Park',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ3T79W31FQKND0CF8HWYY.webp',
      ],
      [
          'title' => 'POWERCHINA',
          'subtitle' => 'PowerChina / Sinohydro',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ3TAPGWZH3N83DP139MRF.webp',
      ],
      [
          'title' => '',
          'subtitle' => '',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJS6T3P8VV9MQ7ER2CXQ1FX.webp',
      ],
      [
          'title' => '',
          'subtitle' => '',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJS6T56553BVAF5N6H3DT4J.webp',
      ],
      [
          'title' => 'CHN ENERGY',
          'subtitle' => 'CHN Energy (GH EMM Indonesia)',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXCJ7J22SKK8ZSVH7EB71GQR.webp',
      ],
      [
          'title' => 'EAST HOPE',
          'subtitle' => 'East Hope Group',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ03SK3CFANX9EP78B6YP3Q.webp',
      ],
      [
          'title' => 'OSS',
          'subtitle' => 'Xiangyu Group (OSS)',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ03SM7JX0K863QZGA6FKFF.webp',
      ],

      [
          'title' => 'SHENHUA LION',
          'subtitle' => 'Shenhua Lion',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0E37MBPR07SF5M40S9YZZ.webp',
      ],
      [
          'title' => '',
          'subtitle' => '',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJRN8890QVVG5TAPFXNTHBM.webp',
      ],
      [
          'title' => 'IMIP - IRNC',
          'subtitle' => 'IMIP - IRNC',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0E3B01AZ70HP4JGN924FD.webp',
      ],
      [
          'title' => '',
          'subtitle' => '',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJS6T7550VD6AABAE5CVE9S.webp',
      ],
      [
          'title' => 'LCL',
          'subtitle' => 'LCL (PT Musi Prima Coal contractor)',
          'image' => 'https://sparkrobotics.id/storage/settings/company/client_image/01KXJ0H018MFYKP0QMVAAQWBV8.webp',
      ],
  ];
@endphp

@section('content')
  <main class="bg-neutral-100">
    {{-- Hero Section --}}
    <section class="main-wrapper grid place-items-center gap-8 px-4 py-32">

      <div
        class="relative inline-flex h-auto md:h-[37px] items-center gap-2 rounded-full border border-[#f1f1f1] bg-white px-3.5 py-2 text-center text-base text-neutral-700 no-underline">
        <span>Authorized Reseller of <strong>DJI Enterprise</strong> and
          <strong>Unitree</strong></span>
        <span aria-hidden="true"
          class="pointer-events-none absolute -inset-px rounded-[inherit] border border-transparent [mask-image:linear-gradient(transparent,transparent),linear-gradient(#000,#000)] [mask-composite:intersect] [mask-clip:padding-box,border-box] motion-reduce:hidden">
          <span
            class="animate-beam absolute aspect-square w-[50px] bg-gradient-to-l from-blue-300 via-sky-300 to-transparent [offset-anchor:90%_50%] [offset-path:rect(0_auto_auto_0_round_18.5px)]"></span>
        </span>
      </div>


      <h1
        class="text-6xl md:text-7xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-sky-700 to-cyan-500 text-center md:text-left">
        SPARK
        ROBOTICS</h1>
      <p class="text-xl font-medium text-sky-800 tracking-wider">Expertise Meets Excellence</p>

      <div class="max-w-3xl text-center">
        <p class="text-base font-normal text-neutral-600">Official Reseller of DJI Enterprise and Unitree Robotics
          technology in Indonesia. Delivering efficiency through aerial and ground automation.</p>
      </div>


    </section>

    <section class="w-full bg-white border-y border-neutral-200 py-24">
      <div class="main-wrapper mx-auto px-4 space-y-10">
        <!-- Ganti max-h-80 jadi h-80, tambahkan overflow-hidden dan rounded-3xl di sini jika perlu -->
        <div class="h-[25rem] mx-auto w-full max-w-4xl  overflow-hidden rounded-3xl">
          <img src="https://sparkrobotics.id/storage/settings/about/company/01KXQ542AQ4MZ4HY9WQ1C32F4S.webp"
            class="w-full h-full object-cover" alt="">
        </div>

        <div class="flex flex-col md:flex-row gap-20">
          <div class="flex-1">
            <p
              class="flex items-center gap-2 text-sky-700 text-sm font-medium before:h-0.5 before:w-5.5 before:bg-current before:content-['']">
              Siapa Kami
            </p>
            <p class="mt-2 text-neutral-700 text-3xl leading-none font-bold md:text-4xl">
              Dukungan lokal untuk teknologi canggih
            </p>
            <div class="html-content pt-4 text-base font-normal leading-8 space-y-2 text-neutral-600">
              <p>SPARK Robotics (PT SPARK SPACE INDONESIA) adalah perusahaan teknologi yang didirikan di Indonesia oleh
                wirausahawan asal Tiongkok. Kami adalah reseller resmi teknologi canggih dari Tiongkok, termasuk drone DJI
                Enterprise dan robot Unitree, serta melayani drone kargo DJI Delivery dan ROV bawah air QYSEA untuk pasar
                Indonesia.
              </p>
              <p>Dengan pengalaman bertahun-tahun di Indonesia, kami membangun kemampuan layanan dan dukungan teknis yang
                kuat dan terlokalisasi untuk sektor pertambangan, minyak dan gas, konstruksi, ketenagalistrikan, ilmu
                lingkungan, pemadam kebakaran, dan keselamatan publik.</p>
              <p>
                Klien kami meliputi Tsingshan Weda Bay Industrial Park, Tsingshan Morowali Industrial Park, Xiangyu Group,
                Huayou Group, WISDRI (Wuhan Iron and Steel Design & Research Institute), CHN Energy, SINOLIGHT Group,
                PowerChina, dan East Hope Group.</p>
            </div>
          </div>

          <div class="flex-1">
            <div class="bg-white rounded-3xl corner-squircle p-6 ring ring-neutral-200 space-y-8">
              <div>
                <p class="text-lg font-semibold text-neutral-700">Visi</p>
                <p class="text-base font-medium text-neutral-600">
                  Menjadi mitra teknologi drone dan robotika paling tepercaya bagi industri Indonesia.
                </p>
              </div>
              <div>
                <p class="text-lg font-semibold text-neutral-700">Misi</p>
                <div>
                  <ul class="text-base space-y-2 font-medium text-neutral-600 grid">
                    <li class="flex items-start gap-2">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        class="mt-0.5 h-4 w-auto shrink-0 text-sky-700">
                        <path fill="currentColor"
                          d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
                      </svg>
                      <span> Menghadirkan teknologi drone dan robot terbaik dunia dengan harga yang kompetitif dan garansi
                        resmi.</span>
                    </li>
                    <li class="flex items-start gap-2">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        class="mt-0.5 h-4 w-auto shrink-0 text-sky-700">
                        <path fill="currentColor"
                          d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
                      </svg>
                      <span>Memastikan setiap solusi berjalan di lapangan melalui demo, instalasi, pelatihan, dan dukungan
                        purna jual.
                      </span>
                    </li>
                    <li class="flex items-start gap-2">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        class="mt-0.5 h-4 w-auto shrink-0 text-sky-700">
                        <path fill="currentColor"
                          d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
                      </svg>
                      <span>Membuat pekerjaan berisiko lebih aman dengan menggantikan kehadiran manusia di area
                        berbahaya.</span>
                    </li>
                    <li class="flex items-start gap-2">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        class="mt-0.5 h-4 w-auto shrink-0 text-sky-700">
                        <path fill="currentColor"
                          d="M8.909 11.681c2.485-2.426 5.041-4.796 7.885-6.8a42 42 0 0 1 1.853-1.23c.316-.197.697-.495 1.052-.613c.138-.045.285-.059.429-.042c.304.036.541.204.719.445l.989 1.51c.409.713.021 1.108-.453 1.564l-.582.569l-1.5 1.522c-2.522 2.629-4.934 5.409-6.954 8.446l-.595.923c-.24.386-.422.814-.718 1.159a1.53 1.53 0 0 1-1.755.399a1.5 1.5 0 0 1-.475-.334l-6.485-6.738a1 1 0 0 1-.213-.336c-.152-.397-.028-.809.264-1.1l1.96-1.768c.186-.149.383-.246.625-.257c.241-.01.447.068.645.199Z" />
                      </svg>
                      <span>Menawarkan pilihan fleksibel: beli perangkat, atau gunakan jasa kami tanpa investasi awal.
                      </span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="border-b border-neutral-200 bg-neutral-100 py-24">
      <div class="main-wrapper mx-auto space-y-14 px-4">
        <x-sections.section-title title="Empat cara kami mendukung Anda" subtitle="Apa yang kami lakukan" />
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">01</p>
            <p class="text-xl font-semibold text-neutral-700">
              Penjualan Resmi</p>
            <p class="text-base font-normal text-neutral-600">
              Drone, dock, payload, robot, dan software dari DJI Enterprise, Unitree, DJI Delivery, dan QYSEA.

            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">02</p>
            <p class="text-xl font-semibold text-neutral-700">Implementasi & Integrasi</p>
            <p class="text-base font-normal text-neutral-600">
              Survei lokasi, instalasi dock, FlightHub 2 On-Premises, dan integrasi dengan sistem keamanan atau
              operasional Anda.

            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">03</p>
            <p class="text-xl font-semibold text-neutral-700">Jasa Lapangan</p>
            <p class="text-base font-normal text-neutral-600">
              Inspeksi, pemetaan, survei, dan monitoring oleh pilot berlisensi DKPPU dengan pengalaman lebih dari 8 tahun.
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border border-neutral-200 p-6 hover:border-neutral-400 bg-white">
            <p class="cursor-pointer text-xl md:text-2xl font-bold text-sky-700">04</p>
            <p class="text-xl font-semibold text-neutral-700">Pelatihan & Purna Jual</p>
            <p class="text-base font-normal text-neutral-600">
              Pelatihan operator, pendampingan klaim garansi, DJI Care Enterprise, dan dukungan teknis lokal.
            </p>
          </article>

        </div>
      </div>
    </section>

    <section class="border-b border-neutral-200 bg-neutral-50 py-24">
      <div class="main-wrapper mx-auto space-y-14 px-4">
        <x-sections.section-title title="Industri yang kami dukung" subtitle="Industri"
          inquiryText="Solusi terintegrasi yang disesuaikan dengan tantangan operasional sektor-sektor krusial di Indonesia." />

        <div class="flex flex-wrap gap-4">

          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Pertambangan</p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Konstruksi
            </p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Pertanian
            </p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Kehutanan
            </p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Energi & Ketenagalistrikan

            </p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Keselamatan Publik

            </p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Pemetaan
            </p>
          </div>
          <div class="w-fit px-4 py-2 bg-white  rounded-full ring ring-inset ring-neutral-200">
            <p class="text-sm font-medium text-neutral-600">Infrastruktur

            </p>
          </div>
        </div>

      </div>
    </section>

    <section aria-labelledby="cases-heading" class="border-b border-neutral-200 bg-white py-24">
      <div class="main-wrapper mx-auto space-y-16 px-4">
        {{-- Section Title --}}
        <x-sections.section-title title="Akreditasi & sertifikasi
" subtitle="Akreditasi" />
        {{-- Section Title --}}

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
              class="w-8 h-8 text-neutral-700">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 15a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
              <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
              <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
              <path d="M6 9l12 0" />
              <path d="M6 12l3 0" />
              <path d="M6 15l2 0" />
            </svg>
            <div class=" text-xl md:text-2xl font-semibold text-neutral-700">
              DJI
              Enterprise DSEC – Public Safety
            </div>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">Program pelatihan dan evaluasi khusus untuk
              dealer resmi, engineer, dan personel teknis dalam ekosistem DJI Enterprise.
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
              class="w-8 h-8 text-neutral-700">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 15a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
              <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
              <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
              <path d="M6 9l12 0" />
              <path d="M6 12l3 0" />
              <path d="M6 15l2 0" />
            </svg>
            <div class=" text-xl md:text-2xl font-semibold text-neutral-700">
              DJI Dock 3 Delivery Engineer

            </div>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">Profesional bersertifikat untuk instalasi,
              integrasi sistem, dan operasi jarak jauh BVLOS (Beyond Visual Line of Sight).
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
              class="w-8 h-8 text-neutral-700">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 15a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
              <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
              <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
              <path d="M6 9l12 0" />
              <path d="M6 12l3 0" />
              <path d="M6 15l2 0" />
            </svg>
            <div class=" text-xl md:text-2xl font-semibold text-neutral-700">
              Dock Advanced Certification
            </div>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">Mampu mengonfigurasi livestream RTMP/RTSP,
              pemetaan/pemodelan, alur kerja otomatis, dan fitur analisis Dock 3.</p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
              class="w-8 h-8 text-neutral-700">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 15a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
              <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
              <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
              <path d="M6 9l12 0" />
              <path d="M6 12l3 0" />
              <path d="M6 15l2 0" />
            </svg>
            <div class=" text-xl md:text-2xl font-semibold text-neutral-700">
              JARUS SORA </div>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">Metodologi 10 langkah Specific Operations Risk
              Assessment dari JARUS, yang dipakai otoritas penerbangan seperti EASA dan CASA untuk operasi drone berisiko
              tinggi.


            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
              class="w-8 h-8 text-neutral-700">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 15a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
              <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
              <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
              <path d="M6 9l12 0" />
              <path d="M6 12l3 0" />
              <path d="M6 15l2 0" />
            </svg>
            <div class=" text-xl md:text-2xl font-semibold text-neutral-700">
              Sertifikasi Pilot DKPPU
            </div>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">Operator drone bersertifikat sesuai regulasi
              Direktorat Jenderal Perhubungan Udara (DKPPU) Indonesia.
            </p>
          </article>
          <article
            class="corner-squircle rounded-[clamp(1.15rem,3.2vw,2.75rem)] flex flex-col gap-4 border-x border-t-6 border-b border-neutral-200 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
              class="w-8 h-8 text-neutral-700">
              <path stroke="none" d="M0 0h24v24H0z" fill="none" />
              <path d="M12 15a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
              <path d="M13 17.5v4.5l2 -1.5l2 1.5v-4.5" />
              <path d="M10 19h-5a2 2 0 0 1 -2 -2v-10c0 -1.1 .9 -2 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -1 1.73" />
              <path d="M6 9l12 0" />
              <path d="M6 12l3 0" />
              <path d="M6 15l2 0" />
            </svg>
            <div class=" text-xl md:text-2xl font-semibold text-neutral-700">
              FlightHub 2 On-Premises Delivery Engineer

            </div>
            <p class="text-base font-normal text-neutral-600 line-clamp-3">Deployment software di server lokal, database
              lokal, dan konfigurasi jaringan perusahaan</p>
          </article>
        </div>
      </div>
    </section>

    <section aria-labelledby="clients-heading" class="relative antialiased">
      <div
        class="main-wrapper mx-auto grid content-center gap-8 space-y-0 md:space-y-16 px-4 py-16 lg:grid-cols-12 lg:gap-12 ">

        <div class="space-y-6 lg:col-span-4 pr-0 lg:pr-8">
          <p
            class="flex items-center gap-2 text-sky-700 text-sm font-medium before:h-0.5 before:w-5.5 before:bg-current before:content-['']">
            Dipercaya oleh
          </p>
          <p class="mt-2 text-neutral-700 text-3xl leading-none font-bold md:text-4xl">
            Klien yang Telah Puas dengan Layanan Kami
          </p>
        </div>

        <ul class="flex flex-wrap gap-4 self-start lg:col-span-8">
          @foreach ($clients as $client)
            <li
              class="corner-squircle rounded-[clamp(1.25rem,3vw,2.5rem)] flex flex-auto items-center gap-3 border border-neutral-200 bg-neutral-50/80 p-4 md:px-6 transition-all hover:border-neutral-400 hover:bg-white">

              {{-- Wrapper Logo dengan ukuran tetap agar rapi --}}
              <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-xs">
                <img class="max-h-full max-w-full object-contain" src="{{ $client['image'] }}"
                  alt="{{ $client['name'] ?? 'Client Logo' }}" loading="lazy">
              </div>

              {{-- Teks Title & Subtitle --}}
              <div class="min-w-0 text-left">
                <p class="truncate  font-semibold text-neutral-700 text-base">
                  {{ $client['title'] ?? 'Title' }}
                </p>
                @if (!empty($client['subtitle']))
                  <p class="font-normal text-neutral-500 text-sm">
                    {{ $client['subtitle'] }}
                  </p>
                @endif
              </div>

            </li>
          @endforeach
        </ul>
      </div>
    </section>

    <section aria-labelledby="brand-heading" class="bg-white pt-8 pb-14 lg:pt-10 lg:pb-20">
      <div class="main-wrapper mx-auto px-4 space-y-6 md:space-y-12 lg:space-y-16">
        <x-sections.section-title title="Jelajah Produk Setiap Brand" subtitle="Brand Internasional Terbaik" />
        <x-brand.list :brands="$brands" />
      </div>
    </section>

    <x-sections.cta />

  </main>
@endsection
