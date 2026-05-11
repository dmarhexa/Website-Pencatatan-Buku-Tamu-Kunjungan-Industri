@extends('layouts.app')

@section('title', 'Dashboard Buku Tamu')

@section('content')

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Buku Tamu Kunjungan</h2>
            <p class="page-subtitle">Pencatatan & manajemen data pengunjung industri</p>
        </div>
        <a href="{{ route('pengunjung.create') }}" class="btn btn-primary">
            ✏️ Catat Pengunjung Baru
        </a>
    </div>

    {{-- STATS CARDS --}}
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <div class="value">{{ $stats['total'] }}</div>
                <div class="label">Total Kunjungan</div>
            </div>
        </div>
        <div class="stat-card hadir">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <div class="value">{{ $stats['hadir'] }}</div>
                <div class="label">Hadir</div>
            </div>
        </div>
        <div class="stat-card batal">
            <div class="stat-icon">❌</div>
            <div class="stat-info">
                <div class="value">{{ $stats['batal'] }}</div>
                <div class="label">Dibatalkan</div>
            </div>
        </div>
        <div class="stat-card pending">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <div class="value">{{ $stats['pending'] }}</div>
                <div class="label">Pending</div>
            </div>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="card">
        <div class="card-header">
            <h3>📋 Daftar Pengunjung</h3>
            <span style="font-size:.82rem; color:var(--muted);">
                Total {{ $pengunjungs->total() }} data
            </span>
        </div>

        {{-- FILTER BAR --}}
        <div style="padding: 16px 24px; border-bottom: 1px solid var(--border); background: var(--cream);">
            <form action="{{ route('pengunjung.index') }}" method="GET"
                style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                <div class="search-group">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="search" placeholder="Cari nama atau instansi..."
                        value="{{ request('search') }}">
                </div>
                <select name="status" class="form-control" style="width:160px; padding:8px 12px;">
                    <option value="">Semua Status</option>
                    <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="batal" {{ request('status') === 'batal' ? 'selected' : '' }}>Batal</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('pengunjung.index') }}" class="btn btn-secondary">✕ Reset</a>
                @endif
            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Pengunjung</th>
                        <th>Instansi Asal</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Rombongan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengunjungs as $index => $item)
                        <tr>
                            <td style="color:var(--muted); font-size:.8rem;">
                                {{ $pengunjungs->firstItem() + $index }}
                            </td>
                            <td>
                                <div class="td-name">{{ $item->nama_pengunjung }}</div>
                                @if ($item->no_kontak)
                                    <div class="td-meta">📱 {{ $item->no_kontak }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $item->instansi_asal }}</div>
                                @if ($item->tujuan_kunjungan)
                                    <div class="td-meta"
                                        style="max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        {{ $item->tujuan_kunjungan }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d M Y') }}</div>
                                <div class="td-meta">{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                <strong>{{ $item->jumlah_rombongan }}</strong>
                                <span style="font-size:.78rem; color:var(--muted);"> orang</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('pengunjung.show', $item) }}"
                                        class="btn btn-secondary btn-sm btn-icon" title="Detail">👁</a>
                                    <a href="{{ route('pengunjung.edit', $item) }}" class="btn btn-teal btn-sm btn-icon"
                                        title="Edit">✏️</a>
                                    <form action="{{ route('pengunjung.destroy', $item) }}" method="POST"
                                        onsubmit="return konfirmasiHapus(event, '{{ $item->nama_pengunjung }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon"
                                            title="Hapus">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">📭</div>
                                    <p>Belum ada data pengunjung.</p>
                                    <a href="{{ route('pengunjung.create') }}" class="btn btn-primary"
                                        style="margin-top:16px; display:inline-flex;">
                                        ✏️ Tambah Data Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($pengunjungs->hasPages())
            <div class="pagination-wrap">
                <div>
                    Menampilkan {{ $pengunjungs->firstItem() }}–{{ $pengunjungs->lastItem() }}
                    dari {{ $pengunjungs->total() }} data
                </div>
                <div class="pagination-links">
                    {{-- Previous --}}
                    @if ($pengunjungs->onFirstPage())
                        <span>‹</span>
                    @else
                        <a href="{{ $pengunjungs->previousPageUrl() }}">‹</a>
                    @endif

                    {{-- Pages --}}
                    @foreach ($pengunjungs->getUrlRange(1, $pengunjungs->lastPage()) as $page => $url)
                        @if ($page == $pengunjungs->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($pengunjungs->hasMorePages())
                        <a href="{{ $pengunjungs->nextPageUrl() }}">›</a>
                    @else
                        <span>›</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        function konfirmasiHapus(event, nama) {
            event.preventDefault();
            const form = event.target;
            if (confirm(
                    `⚠️ Konfirmasi Hapus\n\nAnda yakin ingin menghapus data pengunjung:\n"${nama}"?\n\nData yang dihapus tidak dapat dikembalikan.`
                    )) {
                form.submit();
            }
            return false;
        }
    </script>
@endpush
