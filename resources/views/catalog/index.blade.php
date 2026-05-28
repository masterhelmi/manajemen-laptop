@extends('layouts.public')

@section('title', 'Katalog')

@section('content')
    <div class="hero-section text-white py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-2">Karya Notebook Komputer</h2>
            <p class="mb-0 opacity-75">Temukan laptop terbaik untuk kebutuhan Anda</p>
        </div>
    </div>

    <div class="container py-4">
        <div class="row g-2 mb-4">
            <div class="col-12 col-md-4">
                <form method="GET" action="{{ route('catalog.index') }}">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari laptop..." value="{{ request('search') }}" style="border-color: #64748b;">
                        <button class="btn text-white" type="submit" style="background-color: #1a73e8;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-6 col-md-3">
                <form method="GET" action="{{ route('catalog.index') }}" id="statusForm">
                    <select name="status" class="form-select" onchange="this.form.submit()" style="border-color: #64748b;">
                        <option value="">Semua Status</option>
                        <option value="available" @selected(request('status') === 'available')>Tersedia</option>
                        <option value="booked" @selected(request('status') === 'booked')>Booked</option>
                        <option value="sold" @selected(request('status') === 'sold')>Terjual</option>
                    </select>
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                </form>
            </div>
            <div class="col-6 col-md-3">
                <form method="GET" action="{{ route('catalog.index') }}" id="categoryForm">
                    <select name="category" class="form-select" onchange="this.form.submit()" style="border-color: #64748b;">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                </form>
            </div>
            <div class="col-12 col-md-2 d-flex align-items-center">
                @if(request()->anyFilled(['search', 'status', 'category']))
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary w-100 btn-sm">Reset Filter</a>
                @endif
            </div>
        </div>

        <div class="row g-4 product-grid">
            @forelse($products as $product)
                @include('partials.product_card', ['product' => $product])
            @empty
                <div class="col-12 text-center py-5" style="color: #64748b;">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <p>Tidak ada produk ditemukan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
@endsection
