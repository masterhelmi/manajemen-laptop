@extends('layouts.staff')

@section('title', 'Dashboard Staff')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold mb-0">Stok Real-Time</h4>
    <a href="{{ route('staff.orders.create') }}" class="btn text-white btn-sm" style="background-color: #1a73e8;">
        <i class="fas fa-plus me-1"></i>Input Pesanan Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="stockTable">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Unduh</th>
                    </tr>
                </thead>
                <tbody id="stockBody">
                    @foreach($products as $product)
                    <tr>
                        <td>
                            @php
                                $firstPhoto = $product->photos->first();
                            @endphp
                            @if($firstPhoto)
                                <img src="{{ $firstPhoto->url() }}" alt=""
                                     class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <i class="fas fa-laptop" style="color: #64748b; font-size: 1.5rem;"></i>
                            @endif
                        </td>
                        <td>{{ $product->brand }} {{ $product->model }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                        </td>
                        <td>
                            @if($product->photos->count() > 0)
                                <div class="d-flex gap-1 flex-wrap" style="min-width: 80px;">
                                    @foreach($product->photos as $photo)
                                        <a href="{{ route('photos.download', $photo) }}" class="btn btn-sm btn-outline-secondary" title="Unduh {{ $loop->iteration }}">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
setInterval(function() {
    fetch('{{ route("staff.stock.api") }}')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('stockBody');
            tbody.innerHTML = '';
            data.forEach(p => {
                const badgeClass = 'badge-' + p.status;
                const firstUrl = p.photos_list && p.photos_list.length > 0 ? p.photos_list[0].url : null;
                const photoHtml = firstUrl
                    ? `<img src="${firstUrl}" alt="" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">`
                    : `<i class="fas fa-laptop" style="color: #64748b; font-size: 1.5rem;"></i>`;
                let downloadHtml = '<span class="text-muted">-</span>';
                if (p.photos_list && p.photos_list.length > 0) {
                    downloadHtml = '<div class="d-flex gap-1 flex-wrap" style="min-width: 80px;">';
                    p.photos_list.forEach((photo, i) => {
                        downloadHtml += `<a href="${photo.download_url}" class="btn btn-sm btn-outline-secondary" title="Unduh ${i+1}"><i class="fas fa-download"></i></a>`;
                    });
                    downloadHtml += '</div>';
                }
                tbody.innerHTML += `<tr>
                    <td>${photoHtml}</td>
                    <td>${p.brand} ${p.model}</td>
                    <td>${p.category ? p.category.name : '-'}</td>
                    <td>Rp ${new Intl.NumberFormat('id-ID').format(p.price)}</td>
                    <td>${p.stock}</td>
                    <td><span class="badge ${badgeClass}">${p.status.charAt(0).toUpperCase() + p.status.slice(1)}</span></td>
                    <td>${downloadHtml}</td>
                </tr>`;
            });
        });
}, 30000);
</script>
@endpush
