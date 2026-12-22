<<<<<<< HEAD
@php
    /*
        PROTEKSI ERROR:
        Jika $data tidak dikirim dari Controller, kita buat koleksi kosong.
    */
    $data = $data ?? collect();
@endphp

=======
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
@extends('layouts.admin')

@section('title', 'Jenis Inventaris')

<<<<<<< HEAD
@push('styles')
<style>
    /* Hilangkan min-height 100vh agar tidak double scroll dengan layout utama */
    .content-wrapper-custom {
        padding: 0;
        background-color: transparent;
    }

    /* Header Styling */
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .header-title {
        color: #2D3748;
        font-weight: 700;
        font-size: 1.75rem;
        margin: 0;
    }

    .btn-tambah {
        background-color: #4188FF;
        color: white !important;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(65, 136, 255, 0.2);
    }

    .btn-tambah:hover {
        background-color: #2d6cd1;
        transform: translateY(-2px);
    }

    /* Card & Table Styling */
    .card-custom-box {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        padding: 2rem;
    }

    .search-filter-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        align-items: center;
    }

    .search-wrapper {
        position: relative;
        flex: 1;
    }

    .search-wrapper i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: #A0AEC0;
    }

    .form-control-custom {
        padding-left: 3rem;
        height: 50px;
        border-radius: 12px;
        border: 1px solid #E2E8F0;
        background-color: #FAFBFF;
        transition: all 0.2s;
    }

    .filter-wrapper {
        min-width: 220px;
    }

    .form-select-custom {
        height: 50px;
        border-radius: 12px;
        border: 1px solid #E2E8F0;
        background-color: #FAFBFF;
        color: #718096;
        font-weight: 500;
        padding: 0 1rem;
        cursor: pointer;
    }

    /* Table Design */
    .table-custom thead th {
        background: #F8FAFC;
        color: #718096;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 1.25rem;
        border: none;
    }

    .table-custom tbody td {
        padding: 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #F1F5F9;
    }

    /* Badges */
    .badge-kat {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-block;
    }
    .kat-outdoor { background-color: #E6FFFA; color: #047481; }
    .kat-elektronik { background-color: #FFFBEB; color: #B45309; }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        color: white;
    }
    .btn-edit { background-color: #FFB020; }
    .btn-delete { background-color: #F04438; }
</style>
@endpush

@section('content')
<div class="content-wrapper-custom">

    <!-- Header -->
    <div class="header-container">
        <h2 class="header-title">Jenis Inventaris</h2>
        <button type="button" class="btn btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Jenis Inventaris
        </button>
    </div>

    <!-- NOTIFIKASI DISAMAKAN DENGAN KATEGORI PAKET -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
=======
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-gray-800 mb-1">Jenis Inventaris</h2>
            <p class="text-muted small mb-0">Kelola master data jenis inventaris barang beserta spesifikasinya</p>
        </div>
        <button class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Jenis Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

<<<<<<< HEAD
    <div class="card-custom-box">
        <!-- Search & Filter -->
        <div class="search-filter-row">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control form-control-custom" placeholder="Cari inventaris Kalisawah...">
            </div>

            <div class="filter-wrapper">
                <select class="form-select form-select-custom" onchange="location = this.value;">
                    <option value="{{ route('admin.jenisInventaris.index') }}" {{ !request('kategori') ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach(['Peralatan Camping', 'Peralatan Rafting', 'Peralatan paintball', 'Peralatan Outbound', 'Peralatan Panahan', 'Peralatan Elektronik', 'Peralatan Pertukangan & Kebersihan'] as $kat)
                        <option value="{{ route('admin.jenisInventaris.index', ['kategori' => $kat]) }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th width="80" class="text-center">No.</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $key => $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td><span class="fw-bold">{{ $item->nama_barang }}</span></td>
                            <td class="text-center">
                                <span class="badge-kat {{ $item->kategori == 'Peralatan Elektronik' ? 'kat-elektronik' : 'kat-outdoor' }}">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form id="delete-form-{{ $item->id }}" action="{{ route('admin.jenisInventaris.destroy', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn-action btn-delete" onclick="confirmDelete('{{ $item->id }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
=======
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tableJenisInventaris">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3" style="width: 5%">No.</th>
                            <th class="py-3" style="width: 25%">Nama Barang</th>
                            <th class="py-3" style="width: 20%">Subkategori</th>
                            <th class="py-3" style="width: 35%">Spesifikasi</th>
                            <th class="py-3 text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jenisInventaris as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-bold text-dark">{{ $item->nama_barang }}</span>
                            </td>
                            <td>
                                <span class="badge bg-soft-primary text-primary rounded-pill px-3">
                                    {{ $item->subkategori->nama_subkategori ?? 'Tanpa Subkategori' }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted d-block text-truncate" style="max-width: 300px;">
                                    {{ $item->spesifikasi ?? '-' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-warning btn-sm text-white rounded-3" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id_jenis_inventaris }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm rounded-3" onclick="confirmDeleteJenis('{{ $item->id_jenis_inventaris }}', '{{ $item->nama_barang }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <!-- PERBAIKAN: Menggunakan objek $item langsung agar menghindari kesalahan parameter {jenis_inventari} -->
                                    <form id="delete-form-{{ $item->id_jenis_inventaris }}" action="{{ route('admin.jenis-inventaris.destroy', $item) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
                                    </form>
                                </div>
                            </td>
                        </tr>

<<<<<<< HEAD
                        <!-- Modal Edit -->
                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header border-0 pb-0" style="padding: 2rem;">
                                        <h5 class="modal-title fw-bold">Edit Jenis Inventaris</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('admin.jenisInventaris.update', $item->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body" style="padding: 2rem;">
                                            <div class="mb-4">
                                                <label class="form-label fw-bold">Nama Barang</label>
                                                <input type="text" name="nama_barang" class="form-control form-control-custom" value="{{ $item->nama_barang }}" required style="padding-left: 1.5rem;">
                                            </div>
                                            <div class="mb-4">
                                                <label class="form-label fw-bold">Kategori</label>
                                                <select name="kategori" class="form-select form-select-custom">
                                                    @foreach(['Peralatan Camping', 'Peralatan Rafting', 'Peralatan paintball', 'Peralatan Outbound', 'Peralatan Panahan', 'Peralatan Elektronik', 'Peralatan Pertukangan & Kebersihan'] as $kat)
                                                        <option value="{{ $kat }}" {{ $item->kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label fw-bold">Keterangan</label>
                                                <textarea name="keterangan" class="form-control" rows="3" style="border-radius: 12px;">{{ $item->keterangan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0" style="padding: 0 2rem 2rem 2rem;">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                                            <button type="submit" class="btn-tambah" style="margin-bottom: 0;">Simpan Perubahan</button>
=======
                        <!-- MODAL EDIT -->
                        <div class="modal fade" id="modalEdit{{ $item->id_jenis_inventaris }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pt-4 px-4">
                                        <h5 class="modal-title fw-bold">Edit Jenis Inventaris</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <!-- PERBAIKAN: Menggunakan objek $item langsung pada form action update -->
                                    <form action="{{ route('admin.jenis-inventaris.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body px-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold small">Subkategori</label>
                                                <select name="id_subkategori" class="form-select rounded-3" required>
                                                    @foreach($subkategori as $sub)
                                                        <option value="{{ $sub->id_subkategori }}" {{ $item->id_subkategori == $sub->id_subkategori ? 'selected' : '' }}>
                                                            {{ $sub->nama_subkategori }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold small">Nama Barang</label>
                                                <input type="text" name="nama_barang" class="form-control rounded-3" value="{{ $item->nama_barang }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold small">Spesifikasi</label>
                                                <textarea name="spesifikasi" class="form-control rounded-3" rows="3">{{ $item->spesifikasi }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pb-4 px-4">
                                            <button type="button" class="btn btn-light px-4 rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary px-4 rounded-3">Update Data</button>
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
<<<<<<< HEAD
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data inventaris.</td></tr>
                    @endforelse
                </tbody>
            </table>
=======
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data jenis inventaris tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
        </div>
    </div>
</div>

<<<<<<< HEAD
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0" style="padding: 2rem;">
                <h5 class="modal-title fw-bold">Tambah Jenis Inventaris</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.jenisInventaris.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2rem;">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control form-control-custom" style="padding-left: 1.5rem;" placeholder="Contoh: Perahu Karet" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Kategori</label>
                        <select name="kategori" class="form-select form-select-custom" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            <option value="Peralatan Camping">Peralatan Camping</option>
                            <option value="Peralatan Rafting">Peralatan Rafting</option>
                            <option value="Peralatan paintball">Peralatan paintball</option>
                            <option value="Peralatan Outbound">Peralatan Outbound</option>
                            <option value="Peralatan Panahan">Peralatan Panahan</option>
                            <option value="Peralatan Elektronik">Peralatan Elektronik</option>
                            <option value="Peralatan Pertukangan & Kebersihan">Peralatan Pertukangan & Kebersihan</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" style="border-radius: 12px;" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0" style="padding: 0 2rem 2rem 2rem;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn-tambah" style="margin-bottom: 0;">Simpan Inventaris</button>
=======
<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Input Jenis Inventaris Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.jenis-inventaris.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Pilih Subkategori</label>
                        <select name="id_subkategori" class="form-select rounded-3" required>
                            <option value="">Pilih Subkategori</option>
                            @foreach($subkategori as $sub)
                                <option value="{{ $sub->id_subkategori }}">{{ $sub->nama_subkategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control rounded-3" placeholder="Contoh: Laptop ASUS Core i7, Kursi Kerja Hidrolik" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Spesifikasi</label>
                        <textarea name="spesifikasi" class="form-control rounded-3" rows="3" placeholder="Contoh: RAM 16GB, SSD 512GB, Warna Hitam"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3">Simpan Data</button>
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<<<<<<< HEAD
<script>
    // Konfirmasi Hapus (Sama persis gayanya dengan Kategori Paket)
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Jenis Inventaris?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
=======

<script>
    /**
     * KONFIRMASI HAPUS DATA JENIS INVENTARIS
     */
    function confirmDeleteJenis(id, namaBarang) {
        Swal.fire({
            title: 'Hapus Jenis Inventaris?',
            text: `Apakah Anda yakin ingin menghapus barang "${namaBarang}"?`,
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
<<<<<<< HEAD
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
=======
            confirmButtonText: '<i class="fas fa-trash me-2"></i>Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-4 border-0 shadow-sm',
                confirmButton: 'btn btn-danger px-4 py-2 rounded-3',
                cancelButton: 'btn btn-light px-4 py-2 rounded-3'
            },
            buttonsStyling: false
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
<<<<<<< HEAD
        })
=======
        });
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
    }
</script>
@endpush
