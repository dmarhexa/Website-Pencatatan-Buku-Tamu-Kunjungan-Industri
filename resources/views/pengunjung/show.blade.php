@extends('layouts.app')

@section('title', 'Detail Pengunjung')
@section('breadcrumb', 'Detail Pengunjung')

@section('content')

    <div class="page-header">
        <div>
            <h2 class="page-title">Detail Kunjungan</h2>
            <p class="page-subtitle">Informasi lengkap pengunjung #{{ $pengunjung->id }}</p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('pengunjung.edit', $pengunjung) }}" class="btn btn-teal">✏️ Edit</a>
            <a href="{{ route('pengunjung.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div style="max-width: 720px;">

        {{-- IDENTITY CARD --}}
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header" style="background: var(--ink); color: #fff;">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div
                        style="width:48px; height:48px; background:var(--accent); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.4rem;">
                        👤
                    </div>
                    <div>
                        <h3 style="font-family:'Playfair Display',serif; font-size:1.2rem; color:#fff;">
                            {{ $pengunjung->nama_pengunjung }}
                        </h3>
                        <p style="font-size:.8rem; color:var(--gold); margin-top:2px;">
                            {{ $pengunjung->instansi_asal }}
                        </p>
                    </div>
                </div>
                <span class="badge badge-{{ $pengunjung->status }}">
                    {{ ucfirst($pengunjung->status) }}
                </span>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">📅 Tanggal Kunjungan</div>
                    <div class="detail-value">
                        {{ \Carbon\Carbon::parse($pengunjung->tanggal_kunjungan)->format('d F Y') }}
                        <span style="font-size:.8rem; color:var(--muted); margin-left:6px;">
                            ({{ \Carbon\Carbon::parse($pengunjung->tanggal_kunjungan)->diffForHumans() }})
                        </span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">📱 Nomor Kontak</div>
                    <div class="detail-value">
                        {{ $pengunjung->no_kontak ?? '—' }}
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">👥 Jumlah Rombongan</div>
                    <div class="detail-value">
                        <strong style="font-size:1.3rem; font-family:'Playfair Display',serif;">
                            {{ $pengunjung->jumlah_rombongan }}
                        </strong>
                        <span style="color:var(--muted); font-size:.85rem;"> orang</span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">🏷 Status</div>
                    <div class="detail-value">
                        <span class="badge badge-{{ $pengunjung->status }}" style="font-size:.88rem; padding:5px 14px;">
                            {{ ucfirst($pengunjung->status) }}
                        </span>
                    </div>
                </div>
                <div class="detail-item full">
                    <div class="detail-label">📋 Tujuan Kunjungan</div>
                    <div class="detail-value">
                        {{ $pengunjung->tujuan_kunjungan ?? '—' }}
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">🕒 Dicatat Pada</div>
                    <div class="detail-value" style="font-size:.88rem; color:var(--muted);">
                        {{ $pengunjung->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">🔄 Diperbarui</div>
                    <div class="detail-value" style="font-size:.88rem; color:var(--muted);">
                        {{ $pengunjung->updated_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div style="display:flex; gap:12px; align-items:center;">
            <a href="{{ route('pengunjung.edit', $pengunjung) }}" class="btn btn-primary">
                ✏️ Edit Data Ini
            </a>
            <a href="{{ route('pengunjung.create') }}" class="btn btn-secondary">
                ➕ Tambah Pengunjung Baru
            </a>
            <form action="{{ route('pengunjung.destroy', $pengunjung) }}" method="POST" style="margin-left:auto;"
                onsubmit="return confirm('Yakin hapus data {{ $pengunjung->nama_pengunjung }}?\n\nData yang dihapus tidak dapat dikembalikan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">🗑️ Hapus Data</button>
            </form>
        </div>
    </div>

@endsection
