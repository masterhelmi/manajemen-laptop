@extends('layouts.admin')

@section('title', 'Riwayat Stok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Riwayat Stok Masuk / Keluar</h4>
    <button class="btn text-white btn-sm" style="background-color: #1a73e8;" data-bs-toggle="modal" data-bs-target="#createModal">
        <i class="fas fa-plus me-1"></i>Mutasi Stok
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Catatan</th>
                        <th>Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mutations as $mutation)
                    <tr>
                        <td>{{ $mutation->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $mutation->product->brand ?? '-' }} {{ $mutation->product->model ?? '-' }}</td>
                        <td>
                            @if($mutation->type === 'in')
                                <span class="badge" style="background-color: #0d9488;">Masuk</span>
                            @else
                                <span class="badge" style="background-color: #ef4444;">Keluar</span>
                            @endif
                        </td>
                        <td>{{ $mutation->quantity }}</td>
                        <td>{{ $mutation->note ?? '-' }}</td>
                        <td>{{ $mutation->user->name ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $mutations->links() }}
</div>

<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.stock.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Mutasi Stok</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Produk</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->brand }} {{ $product->model }} (Stok: {{ $product->stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Tipe</label>
                        <select name="type" class="form-select" required>
                            <option value="in">Stok Masuk</option>
                            <option value="out">Stok Keluar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Jumlah</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Catatan</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white" style="background-color: #0d9488;">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
