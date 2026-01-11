<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store - Koleksi Terbaik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .navbar { background-color: #ffffff; border-bottom: 1px solid #eee; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-weight: bold; color: #333 !important; font-size: 1.5rem; }
        
        /* Hero Section */
        .hero { 
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); 
            background-size: cover; 
            background-position: center; 
            height: 300px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            margin-bottom: 40px; 
            border-radius: 0 0 20px 20px; 
        }
        
        /* Card Style */
        .product-card { border: none; border-radius: 15px; overflow: hidden; transition: all 0.3s ease; background: #fff; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .product-img-wrapper { height: 300px; overflow: hidden; position: relative; }
        .product-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .product-card:hover .product-img-wrapper img { transform: scale(1.1); }
        
        .price { color: #2ecc71; font-weight: 600; font-size: 1.2rem; }
        .btn-buy { border-radius: 50px; font-weight: 600; padding: 10px 20px; transition: 0.3s; }
        .category-badge { position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.9); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; color: #333; z-index: 2; }
        
        /* Cart Badge */
        .cart-badge { font-size: 0.65rem; padding: 0.35em 0.6em; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="#">FASHION<span class="text-primary">HUB</span></a>
            
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-dark position-relative p-2" data-bs-toggle="modal" data-bs-target="#cartModal">
                    <i class="fa-solid fa-bag-shopping fa-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                        {{ count((array) session('cart')) }}
                    </span>
                </button>
                
                <a href="/admin" class="btn btn-outline-dark btn-sm rounded-pill px-3">Admin Panel</a>
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show rounded-pill px-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    @endif

    <div class="container px-0">
        <div class="hero shadow-sm">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-2" style="font-family: 'Playfair Display', serif;">New Summer Collection</h1>
                <p class="lead">Temukan gaya terbaikmu dengan koleksi terbaru kami</p>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row align-items-center mb-4">
            <div class="col-6">
                <h3 class="fw-bold m-0">Katalog Produk</h3>
            </div>
            <div class="col-6 text-end">
                <span class="text-muted small">Menampilkan produk terbaru 2026</span>
            </div>
        </div>

        <div class="row">
            @php 
                // Mengambil data produk langsung dari model untuk demo
                $products = \App\Models\Product::with('category')->latest()->get(); 
            @endphp
            
            @forelse($products as $product)
                <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                    <div class="card product-card h-100 shadow-sm">
                        <div class="product-img-wrapper">
                            <span class="category-badge shadow-sm">{{ $product->category->name ?? 'Fashion' }}</span>
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        </div>
                        <div class="card-body d-flex flex-column text-center">
                            <h5 class="card-title text-dark mb-1 fw-bold">{{ $product->name }}</h5>
                            <p class="price mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            
                            <div class="mt-auto">
                                <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-buy w-100 shadow-sm">
                                        <i class="fa-solid fa-cart-plus me-2"></i>Tambah
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <img src="https://illustrations.popsy.co/gray/empty-cart.svg" alt="empty" style="width: 200px;" class="mb-3">
                    <p class="text-muted">Oops! Belum ada produk yang tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="cartModalLabel">Keranjang Belanja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @if(session('cart'))
                        <div class="cart-items mb-4">
                            @foreach(session('cart') as $id => $details)
                                <div class="d-flex align-items-center mb-3">
                                    <img src="{{ asset('storage/' . $details['image']) }}" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-0 fw-bold text-dark">{{ $details['name'] }}</h6>
                                        <small class="text-muted">{{ $details['quantity'] }} x Rp {{ number_format($details['price'], 0, ',', '.') }}</small>
                                    </div>
                                    <span class="fw-bold text-primary">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <hr class="text-muted opacity-25">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="h6 text-muted mb-0">Total Pembayaran</span>
                            <span class="h4 fw-bold text-success mb-0">
                                @php $total = 0 @endphp
                                @foreach((array) session('cart') as $id => $details)
                                    @php $total += $details['price'] * $details['quantity'] @endphp
                                @endforeach
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                        <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow">Lanjutkan ke Pembayaran</button>
                    @else
                        <div class="text-center py-4">
                            <i class="fa-solid fa-basket-shopping fa-3x text-light-emphasis mb-3"></i>
                            <p class="text-muted">Keranjang belanja kosong nih!</p>
                            <button class="btn btn-outline-primary btn-sm rounded-pill" data-bs-dismiss="modal">Mulai Belanja</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container text-center">
            <p class="mb-0 opacity-75">&copy; 2026 FashionHub Store. Built with Laravel & Filament.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>