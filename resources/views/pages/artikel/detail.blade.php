@extends('layout.app', ['activePage' => 'solusi'])

@php

  $breadcrumbs = [
      'Beranda' => '/',
      'Artikel' => null,
      'LCL: Pemetaan dan Monitoring Tambang dengan Drone' => null,
  ];

@endphp

@section('content')
  <main class="bg-white">
    <div class="bg-neutral-50 border-b border-neutral-200">
      <section class="main-wrapper mx-auto py-24 space-y-8 px-4">
        <x-sections.breadcrumbs :items="$breadcrumbs" />
        <div class="w-full flex flex-col md:flex-row gap-6 md:gap-8">
          {{-- Page Section Title --}}
          <div class="flex flex-col justify-center gap-6 w-full md:w-1/2">

            <div class="w-full space-y-4 md:space-y-6">
              <p
                class="flex items-center gap-2 text-sky-700 text-sm font-medium before:h-0.5 before:w-5.5 before:bg-current before:content-['']">
                Berita
              </p>
              <p class="mt-2 text-neutral-800 text-3xl leading-10 md:leading-14 font-bold md:text-5xl">
                Harga Drone DJI Enterprise di Indonesia 2026: Panduan Memilih
              </p>
              <p class="text-sm md:text-base font-normal leading-relaxed text-neutral-600">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio dolores eos ipsa. Ducimus quam velit
                alias delectus in qui eveniet, ipsam labore magnam dolores, amet unde nisi, aliquam dicta placeat?
              </p>
            </div>
          </div>
          <div class="w-full md:w-1/2 max-h-96">
            <img
              src="https://images.unsplash.com/photo-1631052941794-2a6e26d4ac17?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
              class="w-full h-full object-cover" alt="">
            <div class="py-1">
              <p class="text-xs font-light leading-4">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Perspiciatis beatae, saepe delectus amet commodi nam laborum sequi placeat eaque.</p>
            </div>
          </div>
        </div>
      </section>
    </div>

    <section class="main-wrapper mx-auto grid gap-4 grid-cols-1 md:grid-cols-2 p-4">
      <div>
        <p class="text-lg font-normal text-neutral-500">Updated</p>
        <p class="text-base font-medium text-neutral-600">12 January 2026</p>
      </div>
      <div>
        <p class="text-lg font-normal text-neutral-500">Bagikan</p>
        <button type="button"
          class="relative flex items-center gap-2 bg-sky-700 text-white px-3 py-1 rounded-lg cursor-pointer hover:text-neutral-100 select-none">

          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M9 15l6 -6"></path>
            <path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.534 .464"></path>
            <path d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.127 0a4.972 4.972 0 0 1 0 -7.071l.524 -.463"></path>
          </svg>

          <span class="text-sm font-semibold tracking-widest" x-text="copied ? 'Copied!' : 'Share'">Share</span>

        </button>
      </div>

    </section>

    <div class="grid main-wrapper mx-auto p-4">

      {{-- Wrapper --}}
      <div class="max-w-3xl mx-auto pb-10 border-b border-neutral-400 grid gap-14">

        {{-- Loop --}}
        <div class="relative max-w-full gap-10">
          <div class="html-content pt-4 text-neutral-600 text-base font-normal leading-8 space-y-2">
            <p>JAKARTA, 5 November 2026 – Spark Robotics took part in the Business Gathering and the launch of the
              Hangzhou
              Chamber of Commerce in Indonesia, held in the Bali Room at the Hotel Indonesia Kempinski, Jakarta, on 5
              November 2026. At the event, business leaders from Hangzhou, China, officially announced the establishment
              of the organisation to facilitate strategic partnerships and expand economic cooperation between Indonesia
              and China.</p>

            <p>The Chairman of the Hangzhou Chamber of Commerce in Indonesia, Ye Daifeng, stated that the organisation
              serves as a bridge for Hangzhou entrepreneurs wishing to expand their businesses in Indonesia, whilst also
              opening up opportunities for Indonesian businesses to explore the Chinese market.</p>

            <p>To liven up the event, Spark Robotics showcased the Unitree G1 humanoid robot and the Unitree Go2
              quadruped
              robot, which interactively welcomed invited guests and even danced alongside visitors. In addition to
              interactions with the robots, Spark Robotics also showcased a range of industrial technology devices for
              participants to see first-hand, including the DJI Dock 3 + DJI Matrice 4TD aerial automation solution, the
              QYSEA Fifish E-Master underwater drone, and the LZ Tech HDJ 1.0 handheld counter-UAS jammer gun.</p>

            <p>Through this event, Spark Robotics reaffirmed its commitment to demonstrating how the integration of
              modern
              robotics and automation technology can optimise a wide range of busin</p>
          </div>
        </div>


      </div>

    </div>

    {{-- CTA --}}
    <x-sections.cta />


  </main>
@endsection
