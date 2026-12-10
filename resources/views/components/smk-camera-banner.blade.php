@props([
    'media' => 'sekolah-2',
    'kicker' => 'SMK Muhammadiyah 4 Boyolali',
    'title' => 'Dashboard',
    'subtitle' => null,
])

@php
    $findAsset = function (string $baseName, array $exts): ?string {
        foreach ($exts as $ext) {
            $rel = "img/sekolah/{$baseName}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    };

    $animSrc = $findAsset($media, ['gif', 'webp', 'jpg', 'jpeg', 'png'])
        ?? $findAsset('sekolah-1', ['gif', 'webp', 'jpg', 'jpeg', 'png']);
    $staticSrc = $findAsset($media, ['jpg', 'jpeg', 'png', 'webp', 'gif'])
        ?? $findAsset('sekolah-1', ['jpg', 'jpeg', 'png', 'webp', 'gif'])
        ?? $animSrc;
    $isAnimated = $animSrc && str_ends_with(strtolower($animSrc), '.gif');
    $bannerId = 'cg-campus-banner-' . preg_replace('/[^a-z0-9\-]/i', '', $media);
@endphp

<section class="cg-campus-banner" id="{{ $bannerId }}" aria-label="{{ $title }}">
    <div class="cg-campus-media" aria-hidden="true">
        @if ($animSrc)
            <picture>
                <source srcset="{{ $staticSrc }}" media="(prefers-reduced-motion: reduce)">
                <img src="{{ $animSrc }}"
                     data-anim-src="{{ $animSrc }}"
                     data-static-src="{{ $staticSrc }}"
                     alt=""
                     class="cg-campus-img"
                     width="1280" height="720"
                     fetchpriority="high">
            </picture>
        @endif
    </div>

    <div class="cg-campus-scrim" aria-hidden="true"></div>
    <div class="cg-campus-frame" aria-hidden="true"></div>

    <div class="cg-campus-inner">
        <div class="cg-campus-copy">
            <p class="cg-campus-kicker">{{ $kicker }}</p>
            <h1 class="cg-campus-title">{{ $title }}</h1>
            @if ($subtitle)
                <p class="cg-campus-subtitle">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="cg-campus-actions">
            {{ $slot }}
            @if ($isAnimated)
                <button type="button"
                        class="cg-btn cg-btn-banner-pause cg-btn-sm"
                        data-campus-pause="{{ $bannerId }}"
                        aria-pressed="false"
                        aria-label="Jeda animasi latar sekolah">
                    <i class="fas fa-pause" aria-hidden="true"></i>
                    <span data-pause-label>Jeda animasi</span>
                </button>
            @endif
        </div>
    </div>
</section>

@if ($isAnimated)
    @once
        <script>
            (function () {
                var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                document.querySelectorAll('[data-campus-pause]').forEach(function (btn) {
                    var targetId = btn.getAttribute('data-campus-pause');
                    var banner = targetId ? document.getElementById(targetId) : null;
                    var img = banner ? banner.querySelector('.cg-campus-img') : null;
                    if (!img) return;

                    var paused = reduced;

                    function freezeFrame() {
                        var staticSrc = img.getAttribute('data-static-src');
                        var animSrc = img.getAttribute('data-anim-src');
                        if (staticSrc && staticSrc !== animSrc) {
                            img.setAttribute('src', staticSrc);
                            return;
                        }
                        if (img.dataset.frozenSrc) {
                            img.setAttribute('src', img.dataset.frozenSrc);
                            return;
                        }
                        var capture = function () {
                            try {
                                var canvas = document.createElement('canvas');
                                canvas.width = img.naturalWidth || 400;
                                canvas.height = img.naturalHeight || 225;
                                var ctx = canvas.getContext('2d');
                                if (ctx) {
                                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                                    var frozen = canvas.toDataURL('image/jpeg', 0.9);
                                    img.dataset.frozenSrc = frozen;
                                    img.setAttribute('src', frozen);
                                }
                            } catch (e) {}
                        };
                        if (img.complete && img.naturalWidth > 0) {
                            capture();
                        } else {
                            img.addEventListener('load', capture, { once: true });
                        }
                    }

                    function syncState(nextPaused) {
                        paused = nextPaused;
                        if (paused) {
                            freezeFrame();
                        } else {
                            var animSrc = img.getAttribute('data-anim-src');
                            if (animSrc) img.setAttribute('src', animSrc);
                        }
                        btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                        btn.setAttribute('aria-label', paused ? 'Putar animasi latar sekolah' : 'Jeda animasi latar sekolah');
                        var lbl = btn.querySelector('[data-pause-label]');
                        var icon = btn.querySelector('i');
                        if (lbl) lbl.textContent = paused ? 'Putar animasi' : 'Jeda animasi';
                        if (icon) icon.className = paused ? 'fas fa-play' : 'fas fa-pause';
                    }

                    if (reduced) {
                        syncState(true);
                    }

                    btn.addEventListener('click', function () {
                        syncState(!paused);
                    });
                });
            })();
        </script>
    @endonce
@endif
