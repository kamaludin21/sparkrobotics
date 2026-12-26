{{-- Contact --}}
<section class="bg-neutral-900 px-4 xl:px-20 py-8">
  <div class="mx-auto grid gap-4 md:grid-cols-2 lg:grid-cols-4">
    <div class="space-y-2 text-neutral-50">
      <p class="text-lg font-bold text-sky-700">PT SPARK SPACE INDONESIA</p>
      <h2 class="text-lg font-medium text-neutral-50">Bicara dengan tim kami</h2>
      <p class="text-neutral-400 font-normal">Senin–Jumat, 09.00–17.00 WIB. <br /> WhatsApp adalah cara tercepat
        menghubungi
        kami.</p>
    </div>

    <div class="corner-squircle rounded-[clamp(1.5rem,4vw,3.5rem)] bg-neutral-200 p-6 relative overflow-hidden">
      <x-icons.whatsapp-outline
        class="h-5/6 pointer-events-none absolute -bottom-8 -right-20 md:-right-8 w-2/3 opacity-10 sm:w-1/2" />
      <h3 class="text-base font-medium text-sky-700">Whatsapp</h3>
      <p class="text-lg font-normal text-neutral-800"><a href="https://wa.me/" target="_blank" rel="noopener">+62
          812-2880-0063</a></p>
      <p class="text-sm font-medium text-neutral-600">Chat dengan tim sales &amp; support</p>
    </div>

    <div class="corner-squircle rounded-[clamp(1.5rem,4vw,3.5rem)] bg-neutral-200 p-6 relative overflow-hidden">
      <x-icons.envelope
        class="h-5/6 pointer-events-none absolute -bottom-8 -right-20 md:-right-8 w-2/3 opacity-10 sm:w-1/2" />
      <h3 class="text-base font-medium text-sky-700">Email</h3>
      <p class="text-lg font-normal text-neutral-800"><a
          href="mailto:sales@sparkroboticsid.com">sales@sparkroboticsid.com</a></p>
      <p class="text-sm font-medium text-neutral-600">Penawaran &amp; kerja sama</p>
    </div>

    <address
      class="corner-squircle rounded-[clamp(1.5rem,4vw,3.5rem)] bg-neutral-200 p-6 relative overflow-hidden not-italic">
      <x-icons.building-office
        class="h-5/6 pointer-events-none absolute -bottom-8 -right-20 md:-right-8 w-2/3 opacity-10 sm:w-1/2" />
      <h3 class="text-base font-medium text-sky-700">Alamat Kantor</h3>
      <p class="text-lg font-normal leading-none text-neutral-800">
        Rukan Arjuna Niaga, Jl. Arjuna Utara No. 1B, Lt. 4, RT.6/RW.2, Duri Kepa, Kebon Jeruk, Jakarta Barat,
        DKI Jakarta 11510, Indonesia
      </p>
    </address>
  </div>
</section>
{{-- MyFooter --}}
<footer class="bg-neutral-950 text-white pl-4 xl:pl-20 pr-4 xl:pr-20">
  <a id="floating-wa" href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer"
    aria-label="Hubungi Kami"
    class="fixed bottom-4 right-4 md:bottom-8 md:right-8 z-50 flex items-center gap-2 rounded-full bg-emerald-600 p-3 sm:px-5 sm:py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:bg-emerald-500 opacity-0 translate-y-4 pointer-events-none">
    <x-icons.whatsapp class="h-6 w-6" />
    <span>Chat dengan kami</span>
  </a>
  <div
    class="corner-squircle rounded-br-[clamp(2.5rem,4vw,4rem)] grid grid-cols-1 gap-0 md:gap-24 lg:grid-cols-3 lg:items-start border-r border-b border-neutral-800 py-16 md:py-16 w-full pr-2">

    <div class="space-y-4 pb-8 md:pb-0 w-full">
      <img src="{{ asset('images/spark-footer.webp') }}" loading="lazy" class="h-10 w-auto" alt="SPARK Robotics">
      <p class="text-neutral-400">Reseller resmi DJI Enterprise & Unitree di Indonesia. Drone, robot, dan solusi
        end-to-end untuk industri.</p>

      <p class="text-lg font-medium text-neutral-50">Ikuti Kami</p>
      <div class="flex max-w-md flex-wrap gap-2">
        @if ($contact->email)
          <a href="mailto:{{ $contact->email }}" aria-label="Email"
            class="corner-squircle inline-flex flex-auto items-center gap-2 rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-700 bg-neutral-800 px-4 py-2 text-neutral-200 transition-colors hover:border-neutral-500 hover:bg-neutral-900" />
          <x-icons.envelope class="h-5 w-auto shrink-0" />
          <span>Email</span>
          </a>
        @endif

        @if ($contact->mobile)
          <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->mobile) }}" aria-label="Phone"
            class="corner-squircle inline-flex flex-auto items-center gap-2 rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-700 bg-neutral-800 px-4 py-2 text-neutral-200 transition-colors hover:border-neutral-500 hover:bg-neutral-900">
            <x-icons.phone class="h-5 w-auto shrink-0" />
            <span>Phone</span>
          </a>
        @endif

        @if ($contact->whatsapp)
          <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}" target="_blank"
            rel="noopener noreferrer" aria-label="WhatsApp"
            class="corner-squircle inline-flex flex-auto items-center gap-2 rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-700 bg-neutral-800 px-4 py-2 text-neutral-200 transition-colors hover:bg-emerald-700 group ">
            <x-icons.whatsapp-outline class="h-5 w-auto shrink-0 group-hover:text-neutral-800" />
            <span class="group-hover:text-neutral-800">WhatsApp</span>
          </a>
        @endif

        @if ($contact->wechat)
          <a href="{{ Str::startsWith($contact->wechat, ['http://', 'https://', 'weixin://']) ? $contact->wechat : 'weixin://dl/chat?' . $contact->wechat }}"
            target="_blank" rel="noopener noreferrer" aria-label="WeChat"
            class="corner-squircle inline-flex flex-auto items-center gap-2 rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-700 bg-neutral-800 px-4 py-2 text-neutral-200 transition-colors hover:border-neutral-500 hover:bg-neutral-900">
            <x-icons.wechat class="h-5 w-auto shrink-0" />
            <span>WeChat</span>
          </a>
        @endif

        @if ($contact->instagram)
          <a href="{{ Str::startsWith($contact->instagram, ['http://', 'https://']) ? $contact->instagram : 'https://instagram.com/' . ltrim($contact->instagram, '@') }}"
            target="_blank" rel="noopener noreferrer" aria-label="Instagram"
            class="corner-squircle inline-flex flex-auto items-center gap-2 rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-700 bg-neutral-800 px-4 py-2 text-neutral-200 transition-colors hover:border-neutral-500 hover:bg-neutral-900">
            <x-icons.instagram class="h-5 w-auto shrink-0" />
            <span>Instagram</span>
          </a>
        @endif

        @if ($contact->tiktok)
          <a href="{{ Str::startsWith($contact->tiktok, ['http://', 'https://']) ? $contact->tiktok : 'https://www.tiktok.com/@' . ltrim($contact->tiktok, '@') }}"
            target="_blank" rel="noopener noreferrer" aria-label="TikTok"
            class="corner-squircle inline-flex flex-auto items-center gap-3 rounded-[clamp(1.5rem,4vw,3.5rem)] border border-neutral-700 bg-neutral-800 px-4 py-2 text-neutral-200 transition-colors hover:border-neutral-500 hover:bg-neutral-900">
            <x-icons.tiktok class="h-5 w-auto shrink-0" />
            <span>TikTok</span>
          </a>
        @endif
      </div>
    </div>

    <div class="flex flex-col flex-wrap md:flex-row col-span-2 gap-4 md:gap-24 justify-start lg:justify-between">
      <div class="space-y-2 w-fit ">
        <p class="text-lg font-medium text-neutral-50">
          Produk
        </p>
        <ul class="text-base text-neutral-400 space-y-1">
          <li>
            <a href="/produk/brand" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">DJI
              Enterprise</a>
          </li>
          <li>
            <a href="/produk/brand" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">DJI
              Delivery</a>
          </li>
          <li>
            <a href="/produk/brand" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Unitree</a>
          </li>
          <li>
            <a href="/produk/brand" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">QYSEA</a>
          </li>
          <li>
            <a href="/produk/brand" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Semua
              Produk</a>
          </li>
        </ul>
      </div>
      <div class="space-y-2 w-fit ">
        <p class="text-lg font-medium text-neutral-50">
          Solusi
        </p>
        <ul class="text-base text-neutral-400 space-y-2">
          <li>
            <a href="/solusi/detail"
              class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Engineering
              Monitoring</a>
          </li>
          <li>
            <a href="/solusi/detail"
              class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Intelligent Surveying and
              Mapping</a>
          </li>
          <li>
            <a href="/solusi/detail"
              class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Environmental Monitoring</a>
          </li>
        </ul>
      </div>
      <div class="space-y-2 w-fit pr-6">
        <p class="text-lg font-medium text-neutral-50">
          Perusahaan
        </p>
        <ul class="text-base text-neutral-400 space-y-2">
          <li>
            <a href="/solusi/detail" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Tentang
              Kami</a>
          </li>
          <li>
            <a href="/solusi/detail" class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Studi
              Kasus</a>
          </li>

          <li>
            <a href="/solusi/detail"
              class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Artikel</a>
          </li>
          <li>
            <a href="/solusi/detail"
              class="line-hover whitespace-nowrap hover:text-neutral-100 duration-200">Kontak</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  {{-- <hr class="my-8 border-slate-800" /> --}}
  <div class="flex flex-col md:flex-row gap-4 justify-between items-center py-8">
    <p class="tracking-wide text-sm text-neutral-400">&copy; 2026 PT SPARK SPACE
      INDONESIA. Hak cipta dilindungi.</p>
    <p class="text-xs font-normal text-neutral-500">DJI, Unitree, dan QYSEA adalah merek dagang milik pemiliknya
      masing-masing.</p>
  </div>
</footer>
