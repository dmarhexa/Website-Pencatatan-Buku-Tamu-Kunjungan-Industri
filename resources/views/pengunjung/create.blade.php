@extends('layouts.app')

@section('title', 'Tambah Pengunjung')
@section('breadcrumb', 'Tambah Pengunjung')

@section('content')

    <div class="page-header">
        <div>
            <h2 class="page-title">Catat Pengunjung Baru</h2>
            <p class="page-subtitle">Isi formulir di bawah untuk mendaftarkan kunjungan industri</p>
        </div>
        <a href="{{ route('pengunjung.index') }}" class="btn btn-secondary">
            ← Kembali ke Daftar
        </a>
    </div>

    <div style="max-width: 780px;">
        <div class="card">
            <div class="card-header">
                <h3>📝 Formulir Pendaftaran Kunjungan</h3>
                <span style="font-size:.78rem; color:var(--muted);">Kolom bertanda <span style="color:var(--accent)">*</span>
                    wajib diisi</span>
            </div>
            <div class="card-body">

                <form action="{{ route('pengunjung.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="form-grid">

                        {{-- NAMA PENGUNJUNG --}}
                        <div class="form-group">
                            <label for="nama_pengunjung">
                                Nama Pengunjung <span class="req">*</span>
                            </label>
                            <input type="text" id="nama_pengunjung" name="nama_pengunjung"
                                class="form-control @error('nama_pengunjung') is-invalid @enderror"
                                value="{{ old('nama_pengunjung') }}" placeholder="Masukkan nama lengkap" autofocus>
                            @error('nama_pengunjung')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- INSTANSI ASAL --}}
                        <div class="form-group">
                            <label for="instansi_asal">
                                Instansi Asal <span class="req">*</span>
                            </label>
                            <input type="text" id="instansi_asal" name="instansi_asal"
                                class="form-control @error('instansi_asal') is-invalid @enderror"
                                value="{{ old('instansi_asal') }}" placeholder="Nama sekolah / universitas / perusahaan">
                            @error('instansi_asal')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- TANGGAL KUNJUNGAN --}}
                        <div class="form-group">
                            <label for="tanggal_kunjungan">
                                Tanggal Kunjungan <span class="req">*</span>
                            </label>
                            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan"
                                class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
                                value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}">
                            @error('tanggal_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- NO KONTAK --}}
                        <div class="form-group">
                            <label for="no_kontak">Nomor Kontak</label>
                            <input type="text" id="no_kontak" name="no_kontak"
                                class="form-control @error('no_kontak') is-invalid @enderror" value="{{ old('no_kontak') }}"
                                placeholder="08xxxxxxxxxx" maxlength="15">
                            @error('no_kontak')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <span class="form-hint">Masukkan angka saja, 10–15 digit</span>
                        </div>

                        {{-- JUMLAH ROMBONGAN --}}
                        <div class="form-group">
                            <label for="jumlah_rombongan">
                                Jumlah Rombongan <span class="req">*</span>
                            </label>
                            <input type="number" id="jumlah_rombongan" name="jumlah_rombongan"
                                class="form-control @error('jumlah_rombongan') is-invalid @enderror"
                                value="{{ old('jumlah_rombongan', 1) }}" min="1" max="1000"
                                placeholder="Jumlah orang">
                            @error('jumlah_rombongan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- STATUS --}}
                        <div class="form-group">
                            <label for="status">
                                Status Kunjungan <span class="req">*</span>
                            </label>
                            <select id="status" name="status"
                                class="form-control @error('status') is-invalid @enderror">
                                <option value="hadir" {{ old('status', 'hadir') === 'hadir' ? 'selected' : '' }}>✅ Hadir
                                </option>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>⏳ Pending
                                </option>
                                <option value="batal" {{ old('status') === 'batal' ? 'selected' : '' }}>❌ Batal</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- TUJUAN KUNJUNGAN --}}
                        <div class="form-group full">
                            <label for="tujuan_kunjungan">Tujuan Kunjungan</label>
                            <textarea id="tujuan_kunjungan" name="tujuan_kunjungan"
                                class="form-control @error('tujuan_kunjungan') is-invalid @enderror"
                                placeholder="Deskripsikan tujuan kunjungan industri ini..." rows="3">{{ old('tujuan_kunjungan') }}</textarea>
                            @error('tujuan_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div style="height:1px; background:var(--border); margin: 20px 0;"></div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            ✅ Simpan Data Pengunjung
                        </button>
                        <a href="{{ route('pengunjung.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection
