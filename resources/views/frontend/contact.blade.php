@extends('layouts.app')
@section('title', 'Contact Us - Beauty Blush Salon')

@section('content')

<section style="background:linear-gradient(135deg,#1a1a2e,#2d1b35);
                padding:140px 0 80px; text-align:center; position:relative;">
    <div style="position:absolute; top:0; left:0; right:0; bottom:0;
                background:radial-gradient(circle at 50% 50%,
                rgba(200,80,110,0.15), transparent 60%);"></div>
    <div class="container" style="position:relative; z-index:1;">
        <h1 style="font-family:'Playfair Display',serif; font-size:3rem;
                   color:white; font-weight:700; margin-bottom:15px;">
            Contact <span style="color:#f4a0b5;">Us</span>
        </h1>
        <p style="color:rgba(255,255,255,0.7); font-size:1rem;">
            We'd love to hear from you!
        </p>
    </div>
</section>

<section style="padding:80px 0; background:#fff9fa;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div style="background:linear-gradient(135deg,#c8506e,#8b2252);
                            border-radius:20px; padding:40px; color:white; height:100%;">
                    <h4 style="font-family:'Playfair Display',serif; margin-bottom:30px;">
                        Beauty Blush Salon
                    </h4>
                    @foreach([
                        ['icon'=>'fas fa-map-marker-alt','title'=>'Address',
                         'value'=>'Jinnah Park, Sheikhupura'],
                        ['icon'=>'fas fa-phone','title'=>'Phone',
                         'value'=>'+92 306 9734142'],
                        ['icon'=>'fas fa-envelope','title'=>'Email',
                         'value'=>'info@beautyblush.com'],
                        ['icon'=>'fas fa-clock','title'=>'Hours',
                         'value'=>'Mon - Sat: 9AM - 8PM'],
                    ] as $info)
                    <div style="display:flex; gap:15px; margin-bottom:25px;">
                        <div style="width:45px; height:45px;
                                    background:rgba(255,255,255,0.15);
                                    border-radius:12px; display:flex;
                                    align-items:center; justify-content:center;
                                    flex-shrink:0;">
                            <i class="{{ $info['icon'] }}"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem; opacity:0.7; margin-bottom:3px;">
                                {{ $info['title'] }}
                            </div>
                            <div style="font-weight:600; font-size:0.9rem;">
                                {{ $info['value'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-8">
                <div style="background:white; border-radius:20px; padding:40px;
                            box-shadow:0 10px 40px rgba(200,80,110,0.08);">
                    <h4 style="font-weight:700; color:#1a1a2e; margin-bottom:25px;">
                        Send Us A Message
                    </h4>

                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-4">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label style="font-weight:600; color:#444;
                                              font-size:0.875rem; margin-bottom:6px;
                                              display:block;">Your Name</label>
                                <input type="text" name="name"
                                       class="form-control"
                                       style="border:2px solid #f0f0f0; border-radius:12px;"
                                       placeholder="Your full name" required>
                            </div>
                            <div class="col-md-6">
                                <label style="font-weight:600; color:#444;
                                              font-size:0.875rem; margin-bottom:6px;
                                              display:block;">Email Address</label>
                                <input type="email" name="email"
                                       class="form-control"
                                       style="border:2px solid #f0f0f0; border-radius:12px;"
                                       placeholder="Your email" required>
                            </div>
                            <div class="col-12">
                                <label style="font-weight:600; color:#444;
                                              font-size:0.875rem; margin-bottom:6px;
                                              display:block;">Subject</label>
                                <input type="text" name="subject"
                                       class="form-control"
                                       style="border:2px solid #f0f0f0; border-radius:12px;"
                                       placeholder="How can we help?">
                            </div>
                            <div class="col-12">
                                <label style="font-weight:600; color:#444;
                                              font-size:0.875rem; margin-bottom:6px;
                                              display:block;">Message</label>
                                <textarea name="message" rows="5"
                                          class="form-control"
                                          style="border:2px solid #f0f0f0; border-radius:12px;"
                                          placeholder="Your message..."
                                          required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit"
                                        style="background:linear-gradient(135deg,#c8506e,#8b2252);
                                               color:white; border:none; border-radius:12px;
                                               padding:14px 35px; font-weight:600;
                                               font-size:1rem; cursor:pointer;">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection