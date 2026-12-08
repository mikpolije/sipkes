{{--
    Lapisan animasi & transisi website publik.
    Hanya menambah gerak: tidak mengubah ukuran, posisi akhir, warna, maupun tipografi.
    Animasi memakai properti `opacity`, `translate`, dan `scale` (dijalankan GPU, ringan),
    terpisah dari `transform` milik Tailwind sehingga efek hover yang sudah ada tetap utuh.
    Dipasangkan dengan partials/motion-script.blade.php.
--}}
<style>
    :root {
        --mo-ease: cubic-bezier(.22, 1, .36, 1);   /* ease-out lembut, dipakai di semua animasi */
        --mo-fast: .2s;                              /* hover & klik */
        --mo-base: .3s;                              /* card, dropdown, perpindahan halaman */
        --mo-reveal: .7s;                            /* muncul saat scroll */
    }

    /* 1. Perpindahan antarhalaman: crossfade halus (browser yang mendukung View Transitions) */
    @view-transition { navigation: auto; }
    ::view-transition-old(root), ::view-transition-new(root) { animation-duration: var(--mo-base); animation-timing-function: var(--mo-ease); }

    /* Konten halaman masuk perlahan saat dibuka */
    main { animation: mo-fade .45s ease backwards; }

    /* 2. Muncul saat scroll: elemen ditandai oleh motion-script (.mo-rv), berjalan saat terlihat (.mo-in).
          Keyframe tanpa `to` → berakhir tepat di gaya asli elemen. */
    .mo-rv { animation: mo-up var(--mo-reveal) var(--mo-ease) var(--mo-delay, 0s) both paused; }
    .mo-rv.mo-in { animation-play-state: running; }
    @keyframes mo-up { from { opacity: 0; translate: 0 28px; } }
    @keyframes mo-fade { from { opacity: 0; } }
    @keyframes mo-drop { from { opacity: 0; translate: 0 -6px; } }

    /* 3. Dropdown navbar & menu mobile: turun halus setiap kali dibuka */
    header nav .group > .absolute { animation: mo-drop var(--mo-fast) var(--mo-ease); }
    #mobile-menu:not(.hidden) { animation: mo-drop var(--mo-base) var(--mo-ease); }

    /* 4. Interaksi elemen */
    /* Transisi Tailwind (.transition) ikut menghaluskan translate & scale */
    html .transition { transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, translate, scale; }

    /* Tombol (tautan/tombol berlatar & bersudut bulat): sedikit terangkat saat hover, mengecil saat diklik */
    :is(main, footer) :is(a, button):is([class*="rounded-xl"], [class*="rounded-lg"], [class*="rounded-full"]):is([class^="bg-"], [class*=" bg-"]):not(:disabled):not(.transition) {
        transition: color var(--mo-fast) ease, background-color var(--mo-fast) ease, border-color var(--mo-fast) ease, box-shadow var(--mo-fast) ease, translate var(--mo-base) var(--mo-ease), scale .15s ease;
    }
    :is(main, footer) :is(a, button):is([class*="rounded-xl"], [class*="rounded-lg"], [class*="rounded-full"]):is([class^="bg-"], [class*=" bg-"]):not(:disabled):hover { translate: 0 -2px; }
    :is(main, footer) :is(a, button):is([class*="rounded-xl"], [class*="rounded-lg"], [class*="rounded-full"]):is([class^="bg-"], [class*=" bg-"]):not(:disabled):active,
    header :is(a, button)[class*=" bg-primary-6"]:active,
    #mobile-menu a[class*=" bg-"]:active { translate: 0 0; scale: .97; }

    /* Card di dalam grid: terangkat ringan saat hover (yang belum punya efek angkat sendiri; form dikecualikan) */
    main .grid > :is(.rounded-2xl, .rounded-3xl):not([class*="hover:-translate"]):not(#kontak *):not(:has(form, input, textarea, select)):not(.transition) {
        transition: translate var(--mo-base) var(--mo-ease), box-shadow var(--mo-base) ease, border-color var(--mo-base) ease;
    }
    main .grid > :is(.rounded-2xl, .rounded-3xl):not([class*="hover:-translate"]):not(#kontak *):not(:has(form, input, textarea, select)):hover { translate: 0 -4px; }

    /* Ikon panah pada tautan teks ("Lihat Rincian →", tautan footer): bergeser sedikit saat hover */
    a i.fa-arrow-right, a i.fa-chevron-right { transition: translate var(--mo-base) var(--mo-ease); }
    a:hover i.fa-arrow-right, a:hover i.fa-chevron-right { translate: 3px 0; }

    /* Aksesibilitas: hormati pengaturan "kurangi gerak" & cetak tanpa animasi */
    @media (prefers-reduced-motion: reduce) {
        main, .mo-rv, header nav .group > .absolute, #mobile-menu:not(.hidden) { animation: none !important; }
        ::view-transition-group(*), ::view-transition-old(*), ::view-transition-new(*) { animation: none !important; }
        :is(main, footer, header) :is(a, button, div, i) { translate: none !important; scale: none !important; }
    }
    @media print { main, .mo-rv { animation: none !important; } }
</style>
