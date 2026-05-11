@extends('layouts.app')

@section('title', 'Edit Data Pengunjung')
@section('breadcrumb', 'Edit Pengunjung')

@section('content')

    <div class="page-header">
        <div>
            <h2 class="page-title">Edit Data Pengunjung</h2>
            <p class="page-subtitle">Perbarui informasi kunjungan: <strong>{{ $pengunjung->nama_pengunjung }}</strong></p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('pengunjung.show', $pengunjung) }}" class="btn btn-secondary">👁 Detail</a>
            <a href="{{ route('pengunjung.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div style="max-width: 780px;">
        <div class="card">
            <div class="card-header">
                <h3>✏️ Formulir Edit Data</h3>
                <span style="font-size:.78rem; color:var(--muted);">
                    Diperbarui terakhir: {{ $pengunjung->updated_at->diffForHumans() }}
                </span>
            </div>
            <div class="card-body">

                {{-- =============================================
                 FORM UPDATE — method spoofing PUT
                 Form DELETE diletakkan TERPISAH di bawah,
                 bukan di dalam form ini (mencegah nested form)
            ============================================== --}}
                <form action="{{ route('pengunjung.update', $pengunjung) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        {{-- NAMA PENGUNJUNG --}}
                        <div class="form-group">
                            <label for="nama_pengunjung">
                                Nama Pengunjung <span class="req">*</span>
                            </label>
                            <input type="text" id="nama_pengunjung" name="nama_pengunjung"
                                class="form-control @error('nama_pengunjung') is-invalid @enderror"
                                value="{{ old('nama_pengunjung', $pengunjung->nama_pengunjung) }}"
                                placeholder="Masukkan nama lengkap" autofocus>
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
                                value="{{ old('instansi_asal', $pengunjung->instansi_asal) }}"
                                placeholder="Nama sekolah / universitas / perusahaan">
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
                                value="{{ old('tanggal_kunjungan', \Carbon\Carbon::parse($pengunjung->tanggal_kunjungan)->format('Y-m-d')) }}">
                            @error('tanggal_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- NO KONTAK --}}
                        <div class="form-group">
                            <label for="no_kontak">Nomor Kontak</label>
                            <input type="text" id="no_kontak" name="no_kontak"
                                class="form-control @error('no_kontak') is-invalid @enderror"
                                value="{{ old('no_kontak', $pengunjung->no_kontak) }}" placeholder="08xxxxxxxxxx"
                                maxlength="15">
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
                                value="{{ old('jumlah_rombongan', $pengunjung->jumlah_rombongan) }}" min="1"
                                max="1000">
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
                                <option value="hadir"
                                    {{ old('status', $pengunjung->status) === 'hadir' ? 'selected' : '' }}>✅ Hadir
                                </option>
                                <option value="pending"
                                    {{ old('status', $pengunjung->status) === 'pending' ? 'selected' : '' }}>⏳ Pending
                                </option>
                                <option value="batal"
                                    {{ old('status', $pengunjung->status) === 'batal' ? 'selected' : '' }}>❌ Batal
                                </option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- TUJUAN KUNJUNGAN --}}
                        <div class="form-group full">
                            <label for="tujuan_kunjungan">Tujuan Kunjungan</label>
                            <textarea id="tujuan_kunjungan" name="tujuan_kunjungan"
                                class="form-control @error('tujuan_kunjungan') is-invalid @enderror" rows="3">{{ old('tujuan_kunjungan', $pengunjung->tujuan_kunjungan) }}</textarea>
                            @error('tujuan_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div style="height:1px; background:var(--border); margin: 20px 0;"></div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-teal">
                            💾 Simpan Perubahan
                        </button>
                        <a href="{{ route('pengunjung.show', $pengunjung) }}" class="btn btn-secondary">Batal</a>

                        {{-- Tombol ini men-trigger form-delete yang ada DI LUAR form ini --}}
                        <button type="button" class="btn btn-danger btn-sm" style="margin-left:auto;"
                            onclick="triggerDelete()">
                            🗑️ Hapus Data
                        </button>
                    </div>

                </form>
                {{-- ← FORM UPDATE DITUTUP DI SINI --}}

                {{-- =============================================
                 FORM DELETE — terpisah, tidak bersarang
                 Dipicu oleh tombol di atas via JavaScript
            ============================================== --}}
                <form id="form-delete" action="{{ route('pengunjung.destroy', $pengunjung) }}" method="POST">
                    @csrf
                    @method~('DELETE')
                </form>

            </div>
        </div>~
    </div>

@endsection

@push('scripts')
    <script>
        function triggerDelete() {
            const nama = "{{ $pengunjung->nama_pengunjung }}";
            if (confirm('⚠️ Konfirmasi Hapus\n\nYakin ingin menghapus data:\n"' + nama +
                    '"?\n\nTindakan ini tidak dapat dibatalkan.')) {
                document.getElementById('form-delete').submit();
            }
        }
    </script>
@endpush
