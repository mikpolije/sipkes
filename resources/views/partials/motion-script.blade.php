{{--
    Animasi muncul saat scroll (pasangan partials/motion-style.blade.php).
    Ditaruh tepat setelah </main> agar elemen ditandai sebelum tampil.
    Penandaan otomatis per section, tanpa mengubah markup:
      - setiap blok langsung di dalam kontainer section → muncul bertahap
      - blok berupa grid → tiap anak grid (card) muncul berurutan (stagger)
    Tambahkan data-no-motion pada section/elemen untuk mengecualikannya.
--}}
<script>
    (function () {
        if (!('IntersectionObserver' in window)) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var main = document.querySelector('main');
        if (!main) return;

        var visible = function (el) { return el.getAttribute('aria-hidden') !== 'true' && !el.hasAttribute('data-no-motion') && el.tagName !== 'SCRIPT' && el.tagName !== 'STYLE'; };
        var targets = [];

        main.querySelectorAll('section').forEach(function (sec) {
            if (sec.closest('[data-no-motion]') || sec.parentElement.closest('section')) return;
            // Kontainer konten = satu-satunya anak yang bukan ornamen; selain itu section itu sendiri
            var kids = Array.prototype.filter.call(sec.children, visible);
            var container = kids.length === 1 && kids[0].children.length ? kids[0] : sec;
            Array.prototype.filter.call(container.children, visible).forEach(function (block) {
                if (block.classList.contains('grid')) {
                    Array.prototype.filter.call(block.children, visible).forEach(function (card) { targets.push(card); });
                } else {
                    targets.push(block);
                }
            });
        });

        var io = new IntersectionObserver(function (entries) {
            var n = 0;
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                io.unobserve(el);
                // Elemen yang terlihat bersamaan muncul berurutan, jeda 80 ms (maks. 6 langkah)
                el.style.setProperty('--mo-delay', (Math.min(n++, 6) * 0.08) + 's');
                el.classList.add('mo-in');
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0 });

        targets.forEach(function (el) {
            el.classList.add('mo-rv');
            el.addEventListener('animationend', function done(e) {
                if (e.target !== el) return;
                // Selesai: lepas semua penanda, elemen kembali persis ke gaya aslinya
                el.classList.remove('mo-rv', 'mo-in');
                el.style.removeProperty('--mo-delay');
                el.removeEventListener('animationend', done);
            });
            io.observe(el);
        });
    })();
</script>
