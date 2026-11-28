@extends('layouts.app')

@section('title','Produk')

@section('content')
<section class="hero">
    <div>
        <span class="eyebrow">Pilihan untuk keseharian</span>
        <h1>Hal kecil yang bikin harimu lebih nyaman.</h1>
        <p>Temukan kebutuhan rumah, aksesori, dan elektronik pilihan. Harga jelas, stok tersedia, siap menemani aktivitasmu.</p>
        <div class="hero-bottom">
            <span>Informasi stok langsung</span>
            <span>Pilihan ekspedisi</span>
            <span>Riwayat pesanan lengkap</span>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">▦ ◉</div>
</section>

<div class="section-heading">
    <h2>Temukan pilihanmu</h2>
    <span class="muted">{{ $products->total() }} produk ditemukan</span>
</div>

<form method="GET" class="card filters">
    <div class="row">
        <label style="flex:2">Cari
            <input class="input" name="q" value="{{ request('q') }}" placeholder="Nama atau SKU">
        </label>
        <label style="flex:1">Kategori
            <select name="category">
                <option value="">Semua</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Harga min
            <input class="input" type="number" name="min_price" value="{{ request('min_price') }}" min="0">
        </label>
        <label>Harga max
            <input class="input" type="number" name="max_price" value="{{ request('max_price') }}" min="0">
        </label>
        <label>Urutkan
            <select name="sort">
                <option value="" @selected(request('sort') === null)>Terbaru</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga termurah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga termahal</option>
                <option value="name" @selected(request('sort') === 'name')>Nama</option>
            </select>
        </label>
        <label>
            <input type="checkbox" name="ready" value="1" @checked(request('ready'))> Stok tersedia
        </label>
        <div class="filter-actions">
            <button class="btn" type="submit">Filter</button>
            @if (request()->query())
                <a class="search-reset" href="{{ route('shop.index') }}">Hapus filter</a>
            @endif
        </div>
    </div>
</form>

<div class="grid product-grid">
    @forelse($products as $product)
        <article class="card product-card">
            @if ($product->image)
                <img class="thumb" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="thumb product-placeholder" aria-hidden="true">◇</div>
            @endif
            <div class="product-info">
                <div class="muted">{{ $product->category->name }}</div>
                <h3>{{ $product->name }}</h3>
                <p class="price">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                <span class="stock {{ $product->stock < 1 ? 'empty' : '' }}">
                    {{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Stok habis' }}
                </span>
                <a class="btn" href="{{ route('shop.show', $product->slug) }}">Lihat Detail</a>
            </div>
        </article>
    @empty
        <div class="empty-state">
            <h3>Produk belum tersedia</h3>
            <p class="muted">Produk akan muncul di sini setelah ditambahkan oleh admin.</p>
        </div>
    @endforelse
</div>

{{ $products->links() }}
@endsection
