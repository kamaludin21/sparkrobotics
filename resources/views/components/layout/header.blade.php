{{-- @php
  $locale = app()->getLocale();
  $prefix = $locale === 'en' ? '' : 'id';
  $isId = $locale === 'id';

  $contact = app(\App\Settings\Contact::class);

  $menus = [
      // Beranda
      [
          'title' => $isId ? 'Beranda' : 'Home',
          'url' => $locale === 'en' ? route('en.home') : route('id.home', ['locale' => $locale]),
          'active_key' => 'home',
          'children' => [],
      ],
      // Produk
      [
          'title' => $isId ? 'Produk' : 'Products',
          'url' => $locale === 'en' ? route('en.products.index') : route('id.products.index', ['locale' => $locale]),
          'active_key' => 'products',
          'children' => [
              // Profil Perusahaan
              [
                  'title' => $isId ? 'Profil Perusahaan' : 'Company Profile',
                  'url' => $locale === 'en' ? route('en.about.index') : route('id.about.index', ['locale' => $locale]),
                  'active_key' => 'about',
              ],
              // Studi Kasus
              [
                  'title' => $isId ? 'Studi Kasus' : 'Case Studies',
                  'url' =>
                      $locale === 'en'
                          ? route('en.about.case_study')
                          : route('id.about.case_study', ['locale' => $locale]),
                  'active_key' => 'case-studies',
              ],
              // Kontak
              [
                  'title' => $isId ? 'Kontak' : 'Contact',
                  'url' =>
                      $locale === 'en' ? route('en.about.contact') : route('id.about.contact', ['locale' => $locale]),
                  'active_key' => 'contact',
              ],
          ],
      ],
      // Solusi routes.solutions
      [
          'title' => $isId ? 'Solusi' : 'Solutions',
          'url' => $locale === 'en' ? route('en.solutions.index') : route('id.solutions.index', ['locale' => $locale]),
          'active_key' => 'solutions',
          'children' => [
              // Profil Perusahaan
              [
                  'title' => $isId ? 'Profil Perusahaan' : 'Company Profile',
                  'url' => $locale === 'en' ? route('en.about.index') : route('id.about.index', ['locale' => $locale]),
                  'active_key' => 'about',
              ],
              // Studi Kasus
              [
                  'title' => $isId ? 'Studi Kasus' : 'Case Studies',
                  'url' =>
                      $locale === 'en'
                          ? route('en.about.case_study')
                          : route('id.about.case_study', ['locale' => $locale]),
                  'active_key' => 'case-studies',
              ],
              // Kontak
              [
                  'title' => $isId ? 'Kontak' : 'Contact',
                  'url' =>
                      $locale === 'en' ? route('en.about.contact') : route('id.about.contact', ['locale' => $locale]),
                  'active_key' => 'contact',
              ],
          ],
      ],
      [
          'title' => $isId ? 'Studi Kasus' : 'Case Studies',
          'url' =>
              $locale === 'en' ? route('en.about.case_study') : route('id.about.case_study', ['locale' => $locale]),
          'active_key' => 'case-studies',
          'children' => [],
      ],
      // Berita
      [
          'title' => $isId ? 'Artikel' : 'News',
          'url' => $locale === 'en' ? route('en.news.index') : route('id.news.index', ['locale' => $locale]),
          'active_key' => 'news',
          'children' => [],
      ],
      // Tentang Kami / About Us
      [
          'title' => $isId ? 'Tentang Kami' : 'About Us',
          'url' => '#', // Induk tidak dapat di-klik langsung jika berupa dropdown
          'active_key' => ['about', 'case-studies', 'contact'],
      ],
  ];
@endphp --}}

{{-- New Header --}}
<header class="fixed top-0 left-0 z-50 w-full">
  <!-- Hanya <nav> yang relative: semua panel absolute mengambil lebar dari sini -->
  <nav class="group/nav relative shadow-xs bg-white py-3">

    {{-- Desktop --}}

    {{-- Desktop --}}
    <!-- Checkbox hamburger (mobile). Tanpa JS: label di bawah yang mengubah state-nya. -->
    <input id="menu-toggle" type="checkbox" class="sr-only" aria-label="Menu" />

    <div class="mx-auto flex max-w-7xl px-4 items-center justify-between">
      <!-- ============ MOBILE: logo + hamburger ============ -->
      <a href="#" class="font-semibold text-slate-900 md:hidden">
        <img src="{{ asset('images/spark.webp') }}" class="h-10 w-auto" alt="SPARK Robotics">
      </a>

      <label for="menu-toggle"
        class="-mr-2 grid size-10 cursor-pointer place-items-center rounded-lg hover:bg-neutral-100 group-has-[#menu-toggle:focus-visible]/nav:outline-2 group-has-[#menu-toggle:focus-visible]/nav:outline-sky-500 md:hidden">
        <!-- ikon hamburger -->
        <svg class="size-6 group-has-[#menu-toggle:checked]/nav:hidden" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <!-- ikon close -->
        <svg class="hidden size-6 group-has-[#menu-toggle:checked]/nav:block" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 6l12 12M18 6 6 18" />
        </svg>
      </label>

      <!-- ============ DESKTOP (md ke atas): hover menu ============ -->

      <div class="hidden md:flex items-center">
        {{-- {{ localized_route('home') }} --}}
        <a href="/" class="font-light grid -space-y-2 relative z-50">
          <img src="{{ asset('images/spark.webp') }}" class="h-10 w-auto" alt="SPARK Robotics">
        </a>
      </div>
      <!-- TANPA gap: item harus saling menempel agar hover tidak putus saat berpindah menu.
           Jarak dibuat lewat px-1 pada .nav-item dan mx-1 pada link biasa. -->
      <div class="hidden items-center md:flex text-neutral-600">
        <a href="/" class="corner-squircle rounded-xl px-2 py-1 bg-neutral-100 text-sky-700">Beranda</a>
        <div class="nav-item group/item px-1">
          <a href="/produk"
            class="relative flex items-center gap-1 rounded-lg px-2 py-1 transition-colors group-focus-within/item:bg-neutral-200/60 group-focus-within/item:text-sky-600 group-hover/item:bg-neutral-200/60 group-hover/item:text-sky-600 after:absolute after:-inset-x-1 after:top-full after:h-6 hover:bg-neutral-200/50">
            Produk
            <svg
              class="size-5 transition-transform duration-200 group-focus-within/item:rotate-180 group-hover/item:rotate-180"
              viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round">
              <path d="m6 9 6 6 6-6" />
            </svg>
          </a>

          <!-- Panel putih per item: tinggi = auto (mengikuti konten) -->
          <div
            class="pointer-events-none invisible absolute top-full left-0 z-50 max-h-[calc(100vh-4rem)] w-full overflow-x-hidden overflow-y-auto border-b border-gray-200 bg-white shadow-xl group-focus-within/item:pointer-events-auto group-focus-within/item:visible group-hover/item:pointer-events-auto group-hover/item:visible px-4">
            <div
              class="mx-auto max-w-7xl pt-4 pb-6 transition-[translate] duration-300 ease-out [.nav-item:has(~.nav-item:hover)_&]:-translate-x-8 [.nav-item:hover~.nav-item_&]:translate-x-8">
              {{-- Product Container --}}
              <div class="flex w-full gap-8">
                <div class="grid grid-cols-1 items-start h-fit gap-4 w-1/5">
                  <a href="/produk/brand" class="py-2 border-b border-b-sky-700 flex items-center justify-between">
                    <p class="text-sm font-medium text-sky-700">All Brands</p>
                    <x-icons.chevrons-right class="h-5 w-auto text-sky-700" />
                  </a>
                  <a href="/produk/brand"
                    class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <p class="text-sm font-medium group-hover:text-neutral-700">DJI Drone</p>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </a>
                  <a href="/produk/brand"
                    class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <p class="text-sm font-medium group-hover:text-neutral-700">DJI Delivery</p>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </a>
                  <a href="/produk/brand"
                    class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <p class="text-sm font-medium group-hover:text-neutral-700">UNITREE</p>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </a>
                  <a href="/produk/brand"
                    class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <p class="text-sm font-medium group-hover:text-neutral-700">QYSEA</p>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </a>

                </div>

                {{-- List of product from selector brand --}}
                <div class="grid grid-cols-2 gap-4 w-3/5">
                  <a href="/produk/brand/detail"
                    class="rounded-3xl p-4 flex items-start gap-4 bg-neutral-50 hover:bg-neutral-100 border border-neutral-50 hover:border-neutral-200 cursor-pointer">
                    <img class="w-1/3 h-full object-cover rounded-xl"
                      src="https://sparkrobotics.id/storage/products/showcase_images/01M0S1FV1BGHMMJGFM0178QNCE.webp"
                      alt="">
                    <div class="w-2/3 space-y-2 place-self-center">
                      <p class="text-lg font-semibold text-neutral-800">DJI Dock 3</p>
                      <p class="text-sm line-clamp-3 text-neutral-600">The DJI Matrice 5TD is an enterprise-grade drone
                        built specifically for automated, continuous "drone-in-a-box" operations alongside the DJI Dock
                        4 platform. </p>
                    </div>
                  </a>
                  @for ($i = 0; $i < 3; $i++)
                    <a href="/produk/brand/detail"
                      class="rounded-3xl p-4 flex items-start gap-4 bg-neutral-50 hover:bg-neutral-100 border border-neutral-50 hover:border-neutral-200 cursor-pointer place-self-auto">
                      <img class="w-1/3 h-full object-cover rounded-xl"
                        src="https://sparkrobotics.id/storage/products/thumbnail/01M5EYF72SK69CJ1ST999KYKB3.webp"
                        alt="">
                      <div class="w-2/3 space-y-2 place-self-center">
                        <p class="text-lg font-semibold text-neutral-800">DJI Dock 3</p>
                        <p class="text-sm line-clamp-3 text-neutral-600">The DJI Matrice 5TD is an enterprise-grade
                          drone built specifically for automated, continuous "drone-in-a-box" operations alongside the
                          DJI Dock 4 platform. </p>
                      </div>
                    </a>
                  @endfor
                </div>

                {{-- List of category --}}
                <div class="grid grid-cols-1 items-start h-fit gap-4 w-1/5">
                  <div class="py-1 border-b border-b-sky-700 flex items-center justify-between">
                    <p class="text-sm font-medium text-sky-700">All Categorys</p>
                    <x-icons.chevrons-right class="h-5 w-auto text-sky-700" />
                  </div>
                  <div class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <a href="/" class="text-sm font-medium group-hover:text-neutral-700">Accessories</a>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </div>
                  <div class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <a href="/" class="text-sm font-medium group-hover:text-neutral-700">Software & Ecosystem</a>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </div>
                  <div class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <a href="/" class="text-sm font-medium group-hover:text-neutral-700">Payload</a>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </div>
                  <div class="py-1 line-hover text-neutral-600 group flex items-center justify-between cursor-pointer">
                    <a href="/" class="text-sm font-medium group-hover:text-neutral-700">Humanoid Series</a>
                    <x-icons.chevrons-right class="invisible group-hover:visible h-5 w-auto text-neutral-800" />
                  </div>
                </div>

              </div>

              {{--  --}}
              <div class="w-fit flex items-center gap-2 place-self-center pt-4">
                <a href="/produk/brand"
                  class="flex gap-2  items-center py-2 px-4 rounded-full bg-sky-700 text-white hover:bg-sky-800 cursor-pointer">
                  <span>View All</span>
                  <x-icons.narrow-right class="h-6 w-auto" />
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="nav-item group/item px-1">
          <a href="/solusi"
            class="relative flex items-center gap-1 rounded-lg px-2 py-1 transition-colors group-focus-within/item:bg-neutral-200/60 group-focus-within/item:text-sky-600 group-hover/item:bg-neutral-200/60 group-hover/item:text-sky-600 after:absolute after:-inset-x-1 after:top-full after:h-6 hover:bg-neutral-200/50">
            Solusi
            <svg
              class="size-5 transition-transform duration-200 group-focus-within/item:rotate-180 group-hover/item:rotate-180"
              viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round">
              <path d="m6 9 6 6 6-6" />
            </svg>
          </a>

          <div
            class="pointer-events-none invisible absolute top-full left-0 z-50 max-h-[calc(100vh-4rem)] w-full overflow-x-hidden overflow-y-auto border-b border-gray-200 bg-white shadow-xl group-focus-within/item:pointer-events-auto group-focus-within/item:visible group-hover/item:pointer-events-auto group-hover/item:visible">
            <div
              class="mx-auto max-w-7xl pt-4 pb-6 transition-[translate] duration-300 ease-out [.nav-item:has(~.nav-item:hover)_&]:-translate-x-8 [.nav-item:hover~.nav-item_&]:translate-x-8 grid grid-cols-3 gap-6">

              @for ($i = 0; $i < 4; $i++)
                <div
                  class="rounded-3xl p-4 flex items-start gap-4 bg-neutral-50 hover:bg-neutral-100 border border-neutral-50 hover:border-neutral-200 cursor-pointer">
                  <img class="w-1/3 h-full object-cover rounded-xl"
                    src="https://plus.unsplash.com/premium_photo-1667511062563-9c1f21436ade?q=80&w=1169&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                    alt="">
                  <div class="w-2/3 space-y-2 place-self-center">
                    <p class="text-lg font-semibold text-neutral-800">Engineering Monitoring</p>
                    <p class="text-sm line-clamp-3 text-neutral-600">Our comprehensive solution for all terrain mapping
                      needs. SPARK Monitoring utilizes advanced photogrammetry and LiDAR technology to complete tasks
                      such as topographic surveys, asset and inventory mapping, construction progress monitoring,
                      inventory calculations, cut-and-fill analysis, and slope monitoring. Whether for architectural
                      design needs or site studies, we provide high-resolution data</p>
                  </div>
                </div>
              @endfor

            </div>
          </div>
        </div>
        <a href="/studi-kasus" class="mx-1 rounded-lg px-2 py-1 hover:bg-neutral-200/50 hover:text-sky-600">Studi
          Kasus</a>
        <a href="/artikel" class="mx-1 rounded-lg px-2 py-1 hover:bg-neutral-200/50 hover:text-sky-600">Artikel</a>
        <a href="/tentang-kami" class="mx-1 rounded-lg px-2 py-1 hover:bg-neutral-200/50 hover:text-sky-600">Tentang
          Kami</a>
      </div>

      <div class="hidden lg:flex items-center gap-2">


        <div class="inline-flex rounded-md " role="group">
          {{-- {{ switch_language_url('id') }} --}}
          <button type="button" onclick="window.location.href='/'"
            class="inline-flex items-center justify-center gap-1.5 px-2 py-1.5 text-xs font-medium border border-slate-200 rounded-l-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:z-10 {{ app()->getLocale() === 'id' ? 'bg-sky-600 text-slate-100' : 'bg-white text-slate-600 hover:bg-sky-600 hover:text-slate-50' }}">
            <span>ID</span>
          </button>

          {{-- {{ switch_language_url('en') }} --}}
          <button type="button" onclick="window.location.href='/'"
            class="-ml-px inline-flex items-center justify-center gap-1.5 px-2 py-1.5 text-xs font-medium border border-slate-200 rounded-r-md transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:z-10 {{ app()->getLocale() === 'en' ? 'bg-sky-600 text-slate-100' : 'bg-white text-slate-600 hover:bg-sky-600 hover:text-slate-50' }}">
            <span>EN</span>
          </button>
        </div>

        <a href="/" target="_blank" rel="noopener noreferrer"
          class="group flex items-center gap-2 text-white px-3 py-2 bg-emerald-600 hover:bg-emerald-700 
           corner-squircle rounded-[20px] cursor-pointer">
          <span class="max-w-fit overflow-hidden">
            Hubungi Kami
          </span>
        </a>
      </div>
    </div>

    <div
      class="invisible absolute top-full left-0 z-50 grid w-full grid-rows-[0fr] border-b border-gray-200 bg-white shadow-xl transition-[grid-template-rows,visibility] duration-300 group-has-[#menu-toggle:checked]/nav:visible group-has-[#menu-toggle:checked]/nav:grid-rows-[1fr] md:hidden">
      <div class="max-h-[calc(100dvh-4.5rem)] min-h-0 overflow-x-hidden overflow-y-auto">
        <div class="flex flex-col gap-1 p-3">
          <a href="/"
            class="rounded-lg px-3 py-3 font-medium hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Beranda</a>
          <!-- Accordion: Products -->
          <div class="group/acc">
            <input id="m-products" type="checkbox" class="peer sr-only" />
            <label for="m-products"
              class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-3 font-medium active:bg-neutral-100 group-has-[input:checked]/acc:text-sky-600 group-has-[input:focus-visible]/acc:outline-2 group-has-[input:focus-visible]/acc:outline-sky-500">
              Produk
              <svg class="size-5 transition-transform duration-200 group-has-[input:checked]/acc:rotate-180"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="m6 9 6 6 6-6" />
              </svg>
            </label>
            <div
              class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 group-has-[input:checked]/acc:grid-rows-[1fr]">
              <div
                class="invisible min-h-0 overflow-hidden transition-[visibility] duration-300 group-has-[input:checked]/acc:visible">
                <div class="mt-1 mb-2 ml-4 flex flex-col border-l border-slate-200 pl-2">

                  <a href="/produk/brand"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Semua
                    Brand</a>
                  <a href="/produk/brand"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">DJI
                    Drone</a>
                  <a href="/produk/brand"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">DJI
                    Delivery</a>
                  <a href="/produk/brand"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Unitree</a>
                  <a href="/produk/brand"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">QYSEA</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Accordion: Solutions -->
          <div class="group/acc">
            <input id="m-solutions" type="checkbox" class="peer sr-only" />
            <label for="m-solutions"
              class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-3 font-medium active:bg-neutral-100 group-has-[input:checked]/acc:text-sky-600 group-has-[input:focus-visible]/acc:outline-2 group-has-[input:focus-visible]/acc:outline-sky-500">
              Solutions
              <svg class="size-5 transition-transform duration-200 group-has-[input:checked]/acc:rotate-180"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="m6 9 6 6 6-6" />
              </svg>
            </label>
            <div
              class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-300 group-has-[input:checked]/acc:grid-rows-[1fr]">
              <div
                class="invisible min-h-0 overflow-hidden transition-[visibility] duration-300 group-has-[input:checked]/acc:visible">
                <div class="mt-1 mb-2 ml-4 flex flex-col border-l border-slate-200 pl-2">
                  <a href="/solusi/detail"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Engineering
                    Monitoring</a>
                  <a href="/solusi/detail"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">
                    Intelligent Surveying and Mapping</a>
                  <a href="/solusi/detail"
                    class="rounded-md px-3 py-2.5 text-sm text-slate-600 hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">
                    Environmental Monitoring</a>

                </div>
              </div>
            </div>
          </div>

          <a href="/studi-kasus"
            class="rounded-lg px-3 py-3 font-medium hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Studi
            Kasus</a>
          <a href="/artikel"
            class="rounded-lg px-3 py-3 font-medium hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Artikel</a>
          <a href="/tentang-kami"
            class="rounded-lg px-3 py-3 font-medium hover:bg-neutral-100 hover:text-sky-600 active:bg-neutral-100">Tentang
            Kami</a>

          <a href="#"
            class="mt-2 rounded-[20px] bg-emerald-600 px-3 py-3 text-center font-medium text-white hover:bg-emerald-700">Hubungi
            Kami</a>
        </div>
      </div>
    </div>

    <!-- Backdrop blur (desktop): aktif saat item menu di-hover/fokus -->
    <div
      class="pointer-events-none absolute top-full left-0 z-40 hidden h-screen w-full bg-neutral-900/30 opacity-0 backdrop-blur-sm transition-opacity duration-300 group-has-[.nav-item:hover,.nav-item:focus-within]/nav:opacity-100 md:block">
    </div>

    <!-- Backdrop blur (mobile): aktif saat menu terbuka; ketuk untuk menutup -->
    <label for="menu-toggle" aria-hidden="true"
      class="pointer-events-none absolute top-full left-0 z-40 h-screen w-full bg-neutral-900/30 opacity-0 backdrop-blur-sm transition-opacity duration-300 group-has-[#menu-toggle:checked]/nav:pointer-events-auto group-has-[#menu-toggle:checked]/nav:opacity-100 md:hidden"></label>
  </nav>
</header>
{{-- New Header --}}
