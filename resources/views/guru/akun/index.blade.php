@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $nama = $user->nama ?? $user->name ?? 'Pengguna';
    $initials = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'CG';
@endphp
<div>
    <div class="cg-page-header">
        <div>
            <h1 class="cg-page-title">Detail Akun</h1>
            <p class="cg-page-subtitle">Informasi akun guru yang sedang digunakan.</p>
        </div>
        <a href="{{ route('pengaturan.index') }}" class="cg-btn cg-btn-primary">Pengaturan Akun</a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <section class="cg-panel" aria-labelledby="heading-info-akun">
                <div class="cg-panel-header">
                    <h2 class="cg-panel-title" id="heading-info-akun">Profil Pengguna</h2>
                    <span class="cg-status-badge cg-status-success">{{ ucfirst($user->role) }}</span>
                </div>
                <div class="cg-panel-body">
                    <div class="d-flex align-items-center gap-3 pb-3 mb-3" style="border-bottom: 1px solid var(--cg-border-subtle);">
                        @if (!empty($user->foto_profil_url))
                            <img src="{{ $user->foto_profil_url }}"
                                 alt="Foto profil {{ $nama }}"
                                 class="cg-avatar-photo-md"
                                 width="44" height="44">
                        @else
                            <span class="cg-avatar-initial" style="width: 44px; height: 44px; font-size: 16px;" aria-hidden="true">{{ $initials }}</span>
                        @endif
                        <div>
                            <div style="font-size: 16px; font-weight: 600; color: var(--cg-ink);">{{ $nama }}</div>
                            <div style="font-size: 13px; color: var(--cg-body);">{{ $user->email }}</div>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4" style="color: var(--cg-body); font-weight: 500;">Nama Lengkap</dt>
                        <dd class="col-sm-8">{{ $nama }}</dd>

                        <dt class="col-sm-4" style="color: var(--cg-body); font-weight: 500;">Email</dt>
                        <dd class="col-sm-8 cg-mono">{{ $user->email }}</dd>

                        <dt class="col-sm-4" style="color: var(--cg-body); font-weight: 500;">Peran</dt>
                        <dd class="col-sm-8 mb-0">{{ ucfirst($user->role) }}</dd>
                    </dl>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
