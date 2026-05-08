<div class="card menu-card h-100 border-0 shadow-lg position-relative overflow-hidden modern-card" data-aos="zoom-in">
    @php
        $image = $menu->image
            ? (str_starts_with($menu->image, 'http') ? $menu->image : asset($menu->image))
            : null;
    @endphp

    @if($image)
        <div class="menu-card-img overflow-hidden" style="height: 200px; background: #f3efe8;">
            <img src="{{ $image }}" alt="{{ $menu->name }}" class="w-100 h-100 hover-zoom" style="object-fit: cover; transition: transform 0.5s ease;">
        </div>
    @else
        <div class="menu-card-img" style="height: 200px; background: #f3efe8;"></div>
    @endif

    <div class="card-body">
        <div class="d-flex align-items-start justify-content-between gap-2">
            <div>
                <h5 class="card-title mb-1" style="font-weight: 700;">{{ $menu->name }}</h5>
                <div class="text-muted" style="font-size: 0.9rem;">
                    <i class="fas fa-tag"></i>
                    {{ $menu->category->name ?? '-' }}
                </div>
            </div>
            <div class="text-end">
                <div class="fw-bold text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
            </div>
        </div>

        @if(!empty($menu->description))
            <p class="card-text text-muted" style="min-height: 42px;">{{ 
                
                Str::limit($menu->description, 90)
                
            }}</p>
        @endif

        <div class="d-flex gap-2 mt-3">
            <form action="{{ route('cart.add', $menu) }}" method="POST" class="flex-grow-1">
                @csrf
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-plus-circle"></i> Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
</div>

