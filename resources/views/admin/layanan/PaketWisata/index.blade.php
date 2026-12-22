@extends('layouts.admin')

@section('title', 'Daftar Paket Wisata')

@section('content')
<div class="container-fluid py-4">
<<<<<<< HEAD
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-gray-800">Paket Wisata</h2>
        </div>
=======

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-gray-800">Paket Wisata</h2>
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
        <button class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Paket Baru
        </button>
    </div>

<<<<<<< HEAD
    <!-- Alert Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
=======
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control bg-light border-0" placeholder="🔍 Cari nama paket..." onkeyup="filterData()">
                </div>
                <div class="col-md-4">
                    <select id="kategoriFilter" class="form-select bg-light border-0" onchange="filterData()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->nama_kategori }}">{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

<<<<<<< HEAD
    <!-- Card Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">No.</th>
                            <th class="py-3">Nama Paket</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Kapasitas</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pakets as $index => $item)
                        <tr>
                            <td>{{ $pakets->firstItem() + $index }}</td>
                            <td>
                                <span class="fw-bold text-dark">{{ $item->nama_paket }}</span>
                                <div class="text-muted small">{{ $item->durasi }}</div>
                            </td>
                            <td>
                                <span class="badge bg-soft-info text-info rounded-pill px-3">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="fw-bold text-primary">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->kapasitas }} Orang</td>
                            <td>
                                @if($item->status == 'Aktif')
                                    <span class="badge bg-success rounded-pill px-3">Aktif</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3">Non-aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-warning btn-sm text-white rounded-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm rounded-3"
                                            onclick="confirmDelete('{{ $item->id }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ route('admin.paket-wisata.destroy', $item->id) }}"
                                          method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- MODAL EDIT
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada paket wisata tersedia.</td>
                        </tr>
=======
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="paketTable">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Paket</th>
                            <th>Kategori</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="fw-bold text-dark">{{ $item->nama_paket }}</span></td>
                            <td class="kategori-col">{{ $item->kategori->nama_kategori ?? 'Umum' }}</td>
                            <td>{{ $item->durasi }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->kapasitas }} Orang</td>
                            <td>
                                <span class="badge {{ $item->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}"><i class="fas fa-edit"></i></button>

                                <button class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $item->id }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('admin.paket-wisata.destroy', $item->id) }}" method="POST" style="display: none;">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <form action="{{ route('admin.paket-wisata.update', $item->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-header border-0 p-4">
                                            <h5 class="modal-title fw-bold">Edit Paket Wisata</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body px-4 pb-4">
                                            <div class="row g-3">
                                                <div class="col-md-6"><label class="form-label fw-semibold">Nama Paket</label><input type="text" name="nama_paket" class="form-control" value="{{ $item->nama_paket }}" required></div>
                                                <div class="col-md-6"><label class="form-label fw-semibold">Kategori</label>
                                                    <select name="kategori_paket_id" class="form-select" required>
                                                        @foreach($categories as $cat)
                                                            <option value="{{ $cat->id }}" {{ $item->kategori_paket_id == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4"><label class="form-label fw-semibold">Harga (Rp)</label><input type="number" name="harga" class="form-control" value="{{ $item->harga }}" required></div>
                                                <div class="col-md-4"><label class="form-label fw-semibold">Durasi</label><input type="text" name="durasi" class="form-control" value="{{ $item->durasi }}" required></div>
                                                <div class="col-md-4"><label class="form-label fw-semibold">Kapasitas</label><input type="number" name="kapasitas" class="form-control" value="{{ $item->kapasitas }}" required></div>
                                                <div class="col-12"><label class="form-label fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3" required>{{ $item->deskripsi }}</textarea></div>
                                                <div class="col-12"><label class="form-label fw-semibold">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Aktif" {{ $item->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="Nonaktif" {{ $item->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 p-4"><button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr><td colspan="8" class="text-center">Belum ada data.</td></tr>
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
                        @endforelse
                    </tbody>
                </table>
            </div>
<<<<<<< HEAD

            <div class="mt-4">
                {{ $pakets->links() }}
            </div>
=======
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
        </div>
    </div>
</div>

<<<<<<< HEAD
<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Input Paket Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.paket-wisata.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Kategori Paket</label>
                            <select name="kategori_paket_id" class="form-select rounded-3" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nama Paket</label>
                            <input type="text" name="nama_paket" class="form-control rounded-3" placeholder="Nama paket wisata" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control rounded-3" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Kapasitas (Orang)</label>
                            <input type="number" name="kapasitas" class="form-control rounded-3" placeholder="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Durasi</label>
                            <input type="text" name="durasi" class="form-control rounded-3" placeholder="Contoh: 2 Jam" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="Aktif">Aktif</option>
                                <option value="Non-aktif">Non-aktif</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Deskripsi Paket</label>
                            <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Tuliskan detail paket..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4 rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3">Simpan Paket</button>
                </div>
=======
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('admin.paket-wisata.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title fw-bold">Tambah Paket Wisata</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Nama Paket</label><input type="text" name="nama_paket" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Kategori</label>
                            <select name="kategori_paket_id" class="form-select" required>
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Harga (Rp)</label><input type="number" name="harga" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Durasi</label><input type="text" name="durasi" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label fw-semibold">Kapasitas</label><input type="number" name="kapasitas" class="form-control" required></div>
                        <div class="col-12"><label class="form-label fw-semibold">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3" required></textarea></div>
                        <div class="col-12"><label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4"><button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary px-4">Simpan Paket</button></div>
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<<<<<<< HEAD
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Paket Wisata?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
=======
    function filterData() {
        let searchText = document.getElementById('searchInput').value.toLowerCase();
        let filterKategori = document.getElementById('kategoriFilter').value.toLowerCase();
        let table = document.getElementById('paketTable');
        let tr = table.getElementsByTagName('tr');
        for (let i = 1; i < tr.length; i++) {
            let tdNama = tr[i].getElementsByTagName('td')[1].textContent.toLowerCase();
            let tdKategori = tr[i].getElementsByTagName('td')[2].textContent.toLowerCase();
            tr[i].style.display = (tdNama.includes(searchText) && (filterKategori === "" || tdKategori === filterKategori)) ? "" : "none";
        }
    }

    // Fungsi konfirmasi hapus
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Paket?',
            text: "Data akan dihapus permanen!",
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
            confirmButtonText: 'Ya, Hapus!'
>>>>>>> c92048a68a070a7518679fe1b04a85453906c7aa
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endpush
