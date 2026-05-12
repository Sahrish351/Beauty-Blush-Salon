@extends('layouts.app')
@section('title', 'About Us - Beauty Blush Salon')

@section('content')

<section style="background:linear-gradient(135deg,#1a1a2e,#2d1b35);
                padding:140px 0 80px; text-align:center; position:relative;">
    <div style="position:absolute; top:0; left:0; right:0; bottom:0;
                background:radial-gradient(circle at 50% 50%,
                rgba(200,80,110,0.15), transparent 60%);"></div>
    <div class="container" style="position:relative; z-index:1;">
        <h1 style="font-family:'Playfair Display',serif; font-size:3rem;
                   color:white; font-weight:700; margin-bottom:15px;">
            About <span style="color:#f4a0b5;">Us</span>
        </h1>
        <p style="color:rgba(255,255,255,0.7); font-size:1rem;">
            Learn more about Beauty Blush Salon
        </p>
    </div>
</section>

<section style="padding:80px 0; background:#fff9fa;">
    <div class="container">
       <div class="row align-items-center g-5">

    <!-- LEFT IMAGE -->
    <div class="col-lg-6">
        <img src="{{ asset('storage/images/salon3.jpg') }}"
             style="width:100%; height:600px; object-fit:cover;
                    border-radius:20px;
                    box-shadow:0 20px 60px rgba(0,0,0,0.15);"
             alt="About">
    </div>

    <!-- RIGHT CONTENT -->
    <div class="col-lg-6">

        <!-- TEXT -->
        <div style="display:inline-flex; align-items:center; gap:8px;
                    background:#fff0f3; border-radius:30px; padding:8px 20px;
                    color:#c8506e; font-size:0.9rem; margin-bottom:20px;">
            <i class="fas fa-info-circle"></i> Our Story
        </div>

        <h2 style="font-family:'Playfair Display',serif; font-size:2.2rem;
                   color:#1a1a2e; font-weight:700; margin-bottom:20px;">
            We Are <span style="color:#c8506e;">Beauty Blush</span> Salon
        </h2>

        <p style="color:#666; line-height:1.9; margin-bottom:20px;">
    Beauty Blush Salon has been serving clients with premium beauty
    services for over 10 years, building a strong reputation for
    quality and trust. We are dedicated to enhancing natural beauty
    while ensuring every client feels confident and valued.
</p>

<p style="color:#666; line-height:1.9; margin-bottom:30px;">
    Our team of skilled professionals uses the latest techniques and
    high-quality products to deliver outstanding results. From bridal
    makeup to everyday beauty care, we focus on providing personalized
    services tailored to each client's needs. At Beauty Blush Salon,
    your satisfaction and comfort are always our top priorities.
</p>

        <!-- STATS (RIGHT SIDE, TEXT KE NEECHY) -->
        <div class="row g-3">
            @foreach([
                ['num'=>'10+', 'label'=>'Years Experience', 'icon'=>'fas fa-user-tie'],
                ['num'=>'500+', 'label'=>'Happy Clients', 'icon'=>'fas fa-smile'],
                ['num'=>'20+', 'label'=>'Services', 'icon'=>'fas fa-cut'],
                ['num'=>'5★', 'label'=>'Rating', 'icon'=>'fas fa-star'],
            ] as $stat)

            <div class="col-6">
                <div style="background:linear-gradient(135deg,#fff,#fff0f3);
                            border-radius:15px;
                            padding:15px;
                            display:flex;
                            align-items:center;
                            gap:10px;
                            box-shadow:0 8px 20px rgba(200,80,110,0.1);">

                    <div style="width:40px; height:40px;
                                background:#c8506e;
                                border-radius:10px;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                color:white;">
                        <i class="{{ $stat['icon'] }}"></i>
                    </div>

                    <div>
                        <div style="font-weight:700; color:#c8506e;">
                            {{ $stat['num'] }}
                        </div>
                        <div style="font-size:0.8rem; color:#777;">
                            {{ $stat['label'] }}
                        </div>
                    </div>

                </div>
            </div>

            @endforeach
        </div>

    </div>

</div>
    </div>
</section>

<section style="padding:80px 0; background:white;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-family:'Playfair Display',serif; font-size:2rem;
                       color:#1a1a2e; font-weight:700;">
                Why Choose <span style="color:#c8506e;">Us?</span>
            </h2>
            <div style="width:60px; height:3px;
                        background:linear-gradient(to right,#c8506e,#f4a0b5);
                        margin:15px auto; border-radius:2px;"></div>
        </div>

        <div class="row g-4">
            @foreach([
                ['icon'=>'fas fa-home','title'=>'At Home Service',
                 'desc'=>'Get premium salon services in the comfort of your home.'],
                ['icon'=>'fas fa-certificate','title'=>'Certified Experts',
                 'desc'=>'All stylists are professionally trained and certified.'],
                ['icon'=>'fas fa-leaf','title'=>'Premium Products',
                 'desc'=>'We use only the finest skin-safe beauty products.'],
                ['icon'=>'fas fa-shield-alt','title'=>'100% Satisfaction',
                 'desc'=>'Your satisfaction is our top priority.'],
                ['icon'=>'fas fa-clock','title'=>'Flexible Timing',
                 'desc'=>'Book appointments at your convenience.'],
                ['icon'=>'fas fa-heart','title'=>'Personalized Care',
                 'desc'=>'Every service is tailored to your unique needs.'],
            ] as $item)
            <div class="col-lg-4 col-md-6">
                <div style="background:#fff9fa; border-radius:18px; padding:30px;
                            transition:all 0.3s; border:2px solid transparent;
                            cursor:default;"
                     onmouseover="this.style.borderColor='#f4a0b5';
                                  this.style.transform='translateY(-5px)'"
                     onmouseout="this.style.borderColor='transparent';
                                 this.style.transform='translateY(0)'">
                    <div style="width:60px; height:60px;
                                background:linear-gradient(135deg,#c8506e,#8b2252);
                                border-radius:15px; display:flex; align-items:center;
                                justify-content:center; color:white;
                                font-size:1.4rem; margin-bottom:18px;">
                        <i class="{{ $item['icon'] }}"></i>
                    </div>
                    <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:10px;">
                        {{ $item['title'] }}
                    </h5>
                    <p style="color:#888; font-size:0.875rem; line-height:1.7; margin:0;">
                        {{ $item['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection