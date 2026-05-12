@extends('layouts.app')

@section('title', 'Gallery - Beauty Blush Salon')

@section('styles')
<style>
.gallery-hero {
    background: linear-gradient(135deg, #1a1a2e, #2d1b35);
    padding: 140px 0 80px;
    text-align: center;
    position: relative;
}

.gallery-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 50% 50%,
                rgba(200,80,110,0.15), transparent 60%);
}

.gallery-filter {
    background: white;
    padding: 20px 0;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    position: sticky;
    top: 70px;
    z-index: 99;
}

.filter-btn {
    padding: 8px 22px;
    border-radius: 25px;
    border: 2px solid #f0f0f0;
    background: white;
    color: #555;
    font-weight: 500;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s;
}

.filter-btn:hover,
.filter-btn.active {
    background: #c8506e;
    border-color: #c8506e;
    color: white;
}

.gallery-item {
    border-radius: 15px;
    overflow: hidden;
    position: relative;
    cursor: pointer;
    height: 250px;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
}

.gallery-item:hover img { transform: scale(1.08); }

.gallery-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to top, rgba(200,80,110,0.8), transparent);
    opacity: 0;
    transition: opacity 0.3s;
    display: flex;
    align-items: flex-end;
    padding: 20px;
}

.gallery-item:hover .gallery-overlay { opacity: 1; }

.gallery-overlay span {
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
}
</style>
@endsection

@section('content')

<!-- Hero -->
<section class="gallery-hero">
    <div class="container" style="position:relative; z-index:1;">
        <div style="display:inline-flex; align-items:center; gap:8px;
                    background:rgba(200,80,110,0.2);
                    border:1px solid rgba(200,80,110,0.4);
                    border-radius:30px; padding:8px 20px;
                    color:#f4a0b5; font-size:0.9rem; margin-bottom:20px;">
            <i class="fas fa-images"></i> Our Gallery
        </div>
        <h1 style="font-family:'Playfair Display',serif; font-size:3rem;
                   color:white; font-weight:700; margin-bottom:15px;">
            Our <span style="color:#f4a0b5;">Work Gallery</span>
        </h1>
        <p style="color:rgba(255,255,255,0.7); max-width:500px; margin:0 auto;">
            Browse through our stunning transformations and beauty work
        </p>
    </div>
</section>

<!-- Filter -->
<div class="gallery-filter">
    <div class="container">
        <div class="d-flex gap-3 flex-wrap justify-content-center">
            <button class="filter-btn active"
                    onclick="filterGallery('all', this)">All</button>
            <button class="filter-btn"
                    onclick="filterGallery('bridal', this)">
                <i class="fas fa-ring me-1"></i>Bridal
            </button>
            <button class="filter-btn"
                    onclick="filterGallery('hair', this)">
                <i class="fas fa-cut me-1"></i>Hair
            </button>
            <button class="filter-btn"
                    onclick="filterGallery('makeup', this)">
                <i class="fas fa-magic me-1"></i>Makeup
            </button>
            <button class="filter-btn"
                    onclick="filterGallery('skin', this)">
                <i class="fas fa-seedling me-1"></i>Skin Care
            </button>
            <button class="filter-btn"
                    onclick="filterGallery('nails', this)">
                <i class="fas fa-hand-peace me-1"></i>Nails
            </button>
            <button class="filter-btn"
                    onclick="filterGallery('mehndi', this)">
                <i class="fas fa-hands me-1"></i>Mehndi
            </button>
        </div>
    </div>
</div>

<!-- Gallery Grid -->
<section style="padding:60px 0; background:#fff9fa;">
    <div class="container">
        <div class="row g-4" id="galleryGrid">

            <!-- BRIDAL - 9 images -->
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="bridal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridalm.jpg') }}" alt="Bridal">
                    <div class="gallery-overlay"><span>Bridal Look</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="bridal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/dulhan.jpg') }}" alt="Dulhan">
                    <div class="gallery-overlay"><span>Dulhan Look</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="bridal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/engagement.jpg') }}" alt="Engagement">
                    <div class="gallery-overlay"><span>Engagement Look</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="bridal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal mehndi.jpg') }}" alt="Bridal Mehndi">
                    <div class="gallery-overlay"><span>Bridal Mehndi</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="bridal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal premium.jpg') }}" alt="Premium Bridal">
                    <div class="gallery-overlay"><span>Premium Bridal</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="bridal">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal.jpg') }}" alt="Bridal">
                    <div class="gallery-overlay"><span>Bridal Makeup</span></div>
                </div>
            </div>

            <!-- HAIR - 9 images -->
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair color.jpg') }}" alt="Hair Color">
                    <div class="gallery-overlay"><span>Hair Color</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair color2.jpg') }}" alt="Hair Color 2">
                    <div class="gallery-overlay"><span>Hair Coloring</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair colorrr.jpg') }}" alt="Hair Highlights">
                    <div class="gallery-overlay"><span>Hair Highlights</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair cut.jpg') }}" alt="Hair Cut">
                    <div class="gallery-overlay"><span>Hair Cut & Style</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair cut 2.jpg') }}" alt="Hair Cut 2">
                    <div class="gallery-overlay"><span>Hair Cut</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair cut 3.jpg') }}" alt="Hair Styling">
                    <div class="gallery-overlay"><span>Hair Styling</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair cut4.jpg') }}" alt="Modern Cut">
                    <div class="gallery-overlay"><span>Modern Hair Cut</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair smoothening.jpg') }}" alt="Smoothening">
                    <div class="gallery-overlay"><span>Hair Smoothening</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="hair">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/hair straight.jpg') }}" alt="Straightening">
                    <div class="gallery-overlay"><span>Hair Straightening</span></div>
                </div>
            </div>

            <!-- MAKEUP - 6 images -->
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="makeup">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/eye makeup.jpg') }}" alt="Eye Makeup">
                    <div class="gallery-overlay"><span>Eye Makeup</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="makeup">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridalm.jpg') }}" alt="Bridal Makeup">
                    <div class="gallery-overlay"><span>Bridal Makeup</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="makeup">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/engagement.jpg') }}" alt="Engagement Makeup">
                    <div class="gallery-overlay"><span>Engagement Makeup</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="makeup">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/dulhan.jpg') }}" alt="Party Makeup">
                    <div class="gallery-overlay"><span>Party Makeup</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="makeup">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal.jpg') }}" alt="HD Makeup">
                    <div class="gallery-overlay"><span>HD Makeup</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="makeup">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal premium.jpg') }}" alt="Premium Makeup">
                    <div class="gallery-overlay"><span>Premium Makeup</span></div>
                </div>
            </div>

            <!-- SKIN CARE - 6 images -->
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="skin">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/ficial simple.jpg') }}" alt="Simple Facial">
                    <div class="gallery-overlay"><span>Simple Facial</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="skin">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/ficial.jpg') }}" alt="Facial">
                    <div class="gallery-overlay"><span>Facial Treatment</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="skin">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/ficial2.jpg') }}" alt="Facial 2">
                    <div class="gallery-overlay"><span>Gold Facial</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="skin">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/golden ficial.jpg') }}" alt="Golden Facial">
                    <div class="gallery-overlay"><span>Golden Facial</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="skin">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/face treatement.jpg') }}" alt="Face Treatment">
                    <div class="gallery-overlay"><span>Face Treatment</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="skin">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/ficial simple.jpg') }}" alt="Skin Care">
                    <div class="gallery-overlay"><span>Skin Care</span></div>
                </div>
            </div>

            <!-- MEHNDI - 6 images -->
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="mehndi">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal mehndi.jpg') }}" alt="Bridal Mehndi">
                    <div class="gallery-overlay"><span>Bridal Mehndi</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="mehndi">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridalm.jpg') }}" alt="Mehndi Look">
                    <div class="gallery-overlay"><span>Mehndi Look</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="mehndi">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/engagement.jpg') }}" alt="Engagement Mehndi">
                    <div class="gallery-overlay"><span>Engagement Mehndi</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="mehndi">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/dulhan.jpg') }}" alt="Party Mehndi">
                    <div class="gallery-overlay"><span>Party Mehndi</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="mehndi">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal premium.jpg') }}" alt="Premium Mehndi">
                    <div class="gallery-overlay"><span>Premium Mehndi</span></div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 gallery-item-wrapper" data-cat="mehndi">
                <div class="gallery-item">
                    <img src="{{ asset('storage/images/bridal.jpg') }}" alt="Arabic Mehndi">
                    <div class="gallery-overlay"><span>Arabic Mehndi</span></div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function filterGallery(cat, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.gallery-item-wrapper').forEach(item => {
        if (cat === 'all' || item.dataset.cat === cat) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endsection