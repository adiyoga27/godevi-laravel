@auth
    @if(auth()->user()->hasRole(['admin', 'villager']))
    <script>window.location="{{ route('admin.dashboard') }}";</script>
    @endif
@endauth
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:site_name" content="GODEVI">
    <meta property="og:title" content="{{ $seo['title'] ?? 'GODEVI - Authentic Village Experiences' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'GODEVI is a socially pro-active business dedicated to uplifting local communities through tourism.' }}">
    <meta property="og:image" content="{{ $seo['image'] ?? asset('assets/customer/img/logo.png') }}">
    <meta property="og:type" content="website">
    <title>{{ $seo['title'] ?? 'GODEVI - Authentic Village Experiences' }}</title>
    <link rel="icon" href="{{ asset('assets/customer/img/favicon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root{--red:#d81c25;--red-dark:#b71c1c;--navy:#090031;--navy-light:#39325a;--white:#fff;--light:#f9f8fe;--text:#333;--gray:#797979;--radius:8px;--shadow:0 2px 15px rgba(0,0,0,.08);--transition:all .3s ease}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:'Rubik',sans-serif;color:var(--text);line-height:1.7;overflow-x:hidden;background:var(--white)}
        a{text-decoration:none;transition:var(--transition)}
        img{max-width:100%;height:auto;display:block}
        .container{max-width:1200px;margin:0 auto;padding:0 15px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:12px 30px;border-radius:30px;font-weight:600;font-size:.9rem;cursor:pointer;border:none;transition:var(--transition);font-family:'Rubik',sans-serif;text-transform:uppercase;letter-spacing:.5px}
        .btn-red{background:var(--red);color:var(--white)}.btn-red:hover{background:var(--red-dark);color:var(--white);transform:translateY(-2px);box-shadow:0 5px 20px rgba(216,28,37,.3)}
        .btn-outline{background:transparent;border:2px solid var(--white);color:var(--white)}.btn-outline:hover{background:var(--white);color:var(--red)}
        .btn-outline-dark{background:transparent;border:2px solid var(--red);color:var(--red)}.btn-outline-dark:hover{background:var(--red);color:var(--white)}
        .btn-sm{padding:8px 20px;font-size:.8rem}.btn-lg{padding:16px 40px;font-size:1rem}

        /* TOP HEADER */
        .top-bar{background:var(--navy);color:var(--white);padding:8px 0;font-size:.82rem}
        .top-bar .container{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
        .top-bar a{color:rgba(255,255,255,.85);white-space:nowrap}.top-bar a:hover{color:var(--white)}
        .top-bar i{font-size:.85rem;margin-right:3px}
        .top-contact{display:flex;gap:16px;flex-wrap:wrap;align-items:center}
        .lang-switch{display:flex;align-items:center;gap:2px;white-space:nowrap}
        .lang-switch a{padding:5px 10px;border-radius:4px;transition:var(--transition);font-size:.82rem}
        .lang-switch a.active{color:var(--red);font-weight:600}
        .lang-switch img{width:18px;height:12px;object-fit:cover;vertical-align:middle;margin-right:3px;border-radius:1px}

        /* NAVBAR */
        .navbar{background:var(--white);box-shadow:0 2px 10px rgba(0,0,0,.05);position:sticky;top:0;z-index:1000;transition:var(--transition)}
        .navbar .container{display:flex;justify-content:space-between;align-items:center;padding:12px 15px}
        .logo{display:flex;align-items:center}.logo img{height:55px}
        .nav-links{display:flex;align-items:center;gap:5px;list-style:none}
        .nav-links a{padding:10px 16px;color:var(--navy);font-weight:500;font-size:.9rem;border-radius:4px;transition:var(--transition)}
        .nav-links a:hover,.nav-links a.active{color:var(--red);background:rgba(216,28,37,.06)}
        .nav-actions{display:flex;align-items:center;gap:8px}
        .hamburger{display:none;background:none;border:none;font-size:1.5rem;color:var(--navy);cursor:pointer;padding:4px}
        .dropdown{position:relative}.dropdown-menu{position:absolute;top:100%;right:0;background:var(--white);border-radius:4px;box-shadow:0 5px 25px rgba(0,0,0,.15);min-width:200px;padding:8px 0;opacity:0;visibility:hidden;transform:translateY(8px);transition:var(--transition);z-index:100}
        .dropdown:hover .dropdown-menu{opacity:1;visibility:visible;transform:translateY(0)}
        .dropdown-menu a,.dropdown-menu button{display:flex;align-items:center;gap:8px;padding:10px 20px;color:var(--text);font-size:.88rem;width:100%;text-align:left;background:none;border:none;cursor:pointer}.dropdown-menu a:hover,.dropdown-menu button:hover{background:rgba(216,28,37,.05);color:var(--red)}

        /* HERO SLIDER */
        .hero-slider{position:relative;width:100%;height:85vh;min-height:500px;overflow:hidden;background:var(--navy)}
        .slider-wrapper{width:100%;height:100%}
        .slide{position:absolute;inset:0;opacity:0;transition:opacity .8s ease;pointer-events:none}
        .slide.active{opacity:1;pointer-events:auto}
        .slide img{width:100%;height:100%;object-fit:cover}
        .slide-overlay{position:absolute;inset:0;background:linear-gradient(to right,rgba(9,0,49,.75) 0%,rgba(9,0,49,.35) 60%,rgba(9,0,49,.2) 100%)}
        .slide-content{position:absolute;top:50%;left:10%;transform:translateY(-50%);max-width:600px;color:var(--white);z-index:1;animation:fadeIn 1s ease-out}
        .slide-content h1{font-size:clamp(1.8rem,4vw,3.2rem);font-weight:700;line-height:1.2;margin-bottom:16px;text-transform:uppercase;letter-spacing:1px}
        .slide-content p{font-size:1.05rem;opacity:.9;margin-bottom:28px;line-height:1.7;font-family:'Roboto',sans-serif}
        .slide-buttons{display:flex;gap:12px;flex-wrap:wrap}
        .slider-prev,.slider-next{position:absolute;top:50%;transform:translateY(-50%);z-index:10;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:var(--white);width:50px;height:50px;border-radius:50%;cursor:pointer;font-size:1.3rem;display:flex;align-items:center;justify-content:center;transition:var(--transition);backdrop-filter:blur(4px)}
        .slider-prev{left:20px}.slider-next{right:20px}
        .slider-prev:hover,.slider-next:hover{background:var(--red);border-color:var(--red)}
        .slider-dots{position:absolute;bottom:30px;left:50%;transform:translateX(-50%);display:flex;gap:10px;z-index:10}
        .dot{width:12px;height:12px;border-radius:50%;background:rgba(255,255,255,.4);cursor:pointer;transition:var(--transition)}
        .dot.active{background:var(--red);transform:scale(1.3)}
        @media(max-width:768px){.hero-slider{height:65vh;min-height:400px}.slide-content{left:5%;right:5%;max-width:100%}.slider-prev,.slider-next{width:40px;height:40px;font-size:1rem}.slider-prev{left:10px}.slider-next{right:10px}}
        @keyframes fadeIn{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}

        /* SECTIONS */
        .section{padding:80px 0}.section-bg{background:var(--light)}
        .section-header{text-align:center;margin-bottom:50px}
        .section-label{display:inline-block;color:var(--red);font-weight:600;font-size:.85rem;text-transform:uppercase;letter-spacing:2px;margin-bottom:8px}
        .section-title{font-size:clamp(1.6rem,3vw,2.2rem);font-weight:700;color:var(--navy);margin-bottom:12px}
        .section-subtitle{color:var(--gray);max-width:550px;margin:0 auto;font-family:'Roboto',sans-serif}

        /* CARDS */
        .card-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:28px}
        .card{background:var(--white);border-radius:12px;overflow:hidden;box-shadow:var(--shadow);transition:var(--transition);border:1px solid #eee}
        .card:hover{transform:translateY(-6px);box-shadow:0 12px 35px rgba(0,0,0,.12)}
        .card-img-wrap{position:relative;overflow:hidden;aspect-ratio:16/10}
        .card-img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}.card:hover .card-img{transform:scale(1.06)}
        .card-img-overlay{position:absolute;bottom:0;left:0;right:0;padding:20px;background:linear-gradient(to top,rgba(0,0,0,.5),transparent)}
        .card-badge{position:absolute;top:15px;left:15px;padding:5px 14px;border-radius:20px;font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px}
        .card-badge.red{background:var(--red);color:var(--white)}.card-badge.navy{background:var(--navy);color:var(--white)}
        .card-body{padding:22px}.card-cat{color:var(--red);font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px}
        .card-title{font-size:1.15rem;font-weight:600;color:var(--navy);margin-bottom:8px;line-height:1.4}.card-title a{color:inherit}.card-title a:hover{color:var(--red)}
        .card-meta{color:var(--gray);font-size:.85rem;display:flex;gap:14px;flex-wrap:wrap;margin-bottom:10px}.card-meta i{font-size:.85rem}
        .card-price{font-size:1.2rem;font-weight:700;color:var(--red)}.card-price small{font-weight:400;font-size:.8rem;color:var(--gray)}
        .card-footer{display:flex;align-items:center;justify-content:space-between;padding:15px 22px;border-top:1px solid #f0f0f0}

        /* VILLAGE CARDS */
        .village-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:20px}
        .village-card{position:relative;border-radius:20px;overflow:hidden;aspect-ratio:3/4;cursor:pointer;transition:var(--transition)}
        .village-card:hover{transform:translateY(-5px);box-shadow:0 15px 40px rgba(0,0,0,.15)}
        .village-card img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}.village-card:hover img{transform:scale(1.1)}
        .village-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(9,0,49,.85) 0%,rgba(9,0,49,.2) 60%,transparent 100%)}
        .village-info{position:absolute;bottom:0;left:0;right:0;padding:24px;color:var(--white);transition:.3s}.village-card:hover .village-info{transform:translateY(-10px)}
        .village-info h3{font-size:1.15rem;font-weight:700;margin-bottom:4px}
        .village-info p{font-size:.82rem;opacity:.8;margin-bottom:10px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
        .village-info .btn-sm{background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:var(--white);padding:6px 16px;font-size:.78rem;border-radius:20px}.village-info .btn-sm:hover{background:var(--red);border-color:var(--red)}

        /* SERVICES */
        .service-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px}
        .service-card{text-align:center;padding:30px 20px;background:var(--white);border-radius:12px;box-shadow:var(--shadow);transition:var(--transition);cursor:pointer}
        .service-card:hover{transform:translateY(-6px);box-shadow:0 15px 35px rgba(0,0,0,.12)}
        .service-icon{width:70px;height:70px;margin:0 auto 16px;display:flex;align-items:center;justify-content:center}.service-icon img{max-width:50px;max-height:50px}
        .service-card h4{font-size:.92rem;font-weight:600;color:var(--navy)}

        /* TESTIMONIAL */
        .testimonial-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:24px}
        .testimonial-card{background:var(--white);padding:30px;border-radius:12px;box-shadow:var(--shadow);position:relative;transition:var(--transition)}
        .testimonial-card:hover{transform:translateY(-4px);box-shadow:0 10px 30px rgba(0,0,0,.1)}
        .testimonial-card::before{content:'\201C';font-size:4rem;color:rgba(216,28,37,.08);position:absolute;top:16px;left:20px;line-height:1;font-family:serif}
        .testimonial-text{font-size:.92rem;color:var(--text);line-height:1.8;margin-bottom:18px;position:relative;font-family:'Roboto',sans-serif}
        .testimonial-author{display:flex;align-items:center;gap:12px}.testimonial-avatar{width:50px;height:50px;border-radius:50%;background:var(--red);color:var(--white);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem}
        .testimonial-name{font-weight:600;font-size:.9rem;color:var(--navy)}.testimonial-role{font-size:.78rem;color:var(--gray)}.stars{color:#ffb800;font-size:.8rem}

        /* CTA */
        .cta{background:linear-gradient(135deg,var(--red),var(--red-dark));padding:60px 0;text-align:center;color:var(--white);border-radius:20px;margin:0 15px}
        .cta h2{font-size:2rem;font-weight:700;margin-bottom:12px}.cta p{opacity:.9;max-width:500px;margin:0 auto 24px}.cta .btn{background:var(--white);color:var(--red);font-weight:700}.cta .btn:hover{background:var(--navy);color:var(--white)}

        /* FOOTER */
        .footer{background:var(--navy);color:rgba(255,255,255,.75);padding:60px 0 0}.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1.2fr;gap:40px;padding-bottom:40px}
        .footer h4{color:var(--white);font-weight:600;margin-bottom:18px;font-size:1.05rem;text-transform:uppercase;letter-spacing:1px}
        .footer a{color:rgba(255,255,255,.65);font-size:.88rem;display:block;padding:5px 0;transition:var(--transition)}.footer a:hover{color:var(--red);transform:translateX(4px)}
        .footer p{font-size:.88rem;line-height:1.8;font-family:'Roboto',sans-serif}
        .footer .logo{margin-bottom:14px;display:inline-block}.footer .logo img{height:55px;filter:brightness(10)}
        .social-links{display:flex;gap:8px;margin-top:16px}.social-links a{width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:var(--white);font-size:1rem;transition:var(--transition)}.social-links a:hover{background:var(--red);color:var(--white);transform:translateY(-3px)}
        .footer-bottom{border-top:1px solid rgba(255,255,255,.06);padding:20px 0;text-align:center;font-size:.82rem;opacity:.6}

        /* ALERTS */
        .alert{padding:14px 18px;border-radius:8px;margin-bottom:16px;font-size:.9rem;font-weight:500}.alert-success{background:#d4edda;color:#155724}.alert-error{background:#f8d7da;color:#721c24;list-style:none}.alert-error ul{margin:0;padding-left:18px}

        /* FORMS */
        .form-group{margin-bottom:16px}.form-label{display:block;margin-bottom:5px;font-weight:500;font-size:.88rem;color:var(--navy-light)}
        .form-input{width:100%;padding:12px 16px;border:2px solid #e0e0e0;border-radius:8px;font-size:.92rem;font-family:'Rubik',sans-serif;transition:var(--transition);background:var(--white)}
        .form-input:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px rgba(216,28,37,.08)}
        textarea.form-input{resize:vertical}.form-input[type=file]{padding:10px;background:var(--light)}

        /* BLOG DETAIL */
        .article{max-width:800px;margin:0 auto;line-height:1.9}.article img{max-width:100%;border-radius:8px;margin:20px 0}
        .article h1{font-size:2rem;font-weight:700;color:var(--navy);margin-bottom:12px}.article h5,.article h4{font-size:1.15rem;color:var(--navy);margin:20px 0 10px}

        /* LOGIN / REGISTER */
        .auth-card{max-width:460px;margin:60px auto;background:var(--white);border-radius:16px;box-shadow:var(--shadow);padding:40px;border:1px solid #eee}

        @media(max-width:992px){.footer-grid{grid-template-columns:1fr 1fr}}
        @media(max-width:768px){
            .hamburger{display:block}
            .logo img{height:40px}
            .nav-links{display:none;position:absolute;top:100%;left:0;right:0;background:var(--white);flex-direction:column;padding:20px;box-shadow:0 5px 20px rgba(0,0,0,.1);gap:0}
            .nav-links.open{display:flex}.nav-links a{padding:14px 16px;width:100%}
            .card-grid{grid-template-columns:1fr}.testimonial-grid{grid-template-columns:1fr}.village-grid{grid-template-columns:repeat(2,1fr)}
            .footer-grid{grid-template-columns:1fr}.service-grid{grid-template-columns:repeat(2,1fr)}.section{padding:50px 0}
            .top-bar .container{flex-direction:column;text-align:center;gap:6px}
            .top-contact{justify-content:center;font-size:.78rem}
            .hero h1{font-size:1.6rem}.cta{padding:40px 20px}
        }
        @media(max-width:480px){
            .village-grid{grid-template-columns:1fr}.service-grid{grid-template-columns:1fr}.hero{padding:60px 0}
            .top-bar{padding:6px 0;font-size:.75rem}
            .top-contact{gap:8px}.top-contact a{font-size:.75rem}
            .lang-switch a{padding:4px 6px;font-size:.75rem}
            .lang-switch img{width:16px;height:10px}
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="container">
            <div class="top-contact">
                <a href="tel:+6281997674778"><i class="bi bi-telephone"></i> +62 819-9767-4778</a>
                <a href="mailto:hello@godestinationvillage.com"><i class="bi bi-envelope"></i> hello@godestinationvillage.com</a>
            </div>
            <div class="lang-switch">
                <a href="{{ url('locale/en') }}" class="{{ app()->getLocale()=='en'?'active':'' }}">
                    <img src="{{ asset('assets/customer/img/flag-uk.png') }}" alt="EN" style="width:20px;vertical-align:middle;margin-right:4px"> English
                </a> |
                <a href="{{ url('locale/id') }}" class="{{ app()->getLocale()=='id'?'active':'' }}">
                    <img src="{{ asset('assets/customer/img/flag-indonesia.png') }}" alt="ID" style="width:20px;vertical-align:middle;margin-right:4px"> Indonesia
                </a>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('assets/customer/img/logo.png') }}" alt="GODEVI">
            </a>
            <button class="hamburger" onclick="document.getElementById('navMenu').classList.toggle('open')"><i class="bi bi-list"></i></button>
            <ul class="nav-links" id="navMenu">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home')?'active':'' }}">Home</a></li>
                <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services')?'active':'' }}">Our Services</a></li>
                <li><a href="{{ route('villages.index') }}" class="{{ request()->routeIs('villages.*')?'active':'' }}">Explore Village</a></li>
                <li><a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*')?'active':'' }}">Events</a></li>
                <li><a href="{{ route('homestays.index') }}" class="{{ request()->routeIs('homestays.*')?'active':'' }}">Home Stay</a></li>
                <li><a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*')?'active':'' }}">Blog</a></li>
                <li><a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*')?'active':'' }}">Packages</a></li>
            </ul>
            <div class="nav-actions">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-red btn-sm">Login</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-outline-dark btn-sm"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</button>
                        <div class="dropdown-menu">
                            <a href="{{ route('profile') }}"><i class="bi bi-person"></i> My Account</a>
                            <a href="{{ route('bookings.my') }}"><i class="bi bi-calendar-check"></i> My Bookings</a>
                            <hr style="border-color:#eee;margin:4px 0">
                            <button onclick="event.preventDefault();document.getElementById('logoutForm').submit();"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </div>
                        <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="{{ route('home') }}" class="logo"><img src="{{ asset('assets/customer/img/logo-white.png') }}" alt="GODEVI"></a>
                    <p>GODEVI is a socially pro-active business dedicated to uplifting local communities through tourism. We create a marketplace by empowering village communities.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4>Information</h4>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('terms') }}">Terms & Service</a>
                    <a href="{{ route('founding') }}">The Founding</a>
                    <a href="{{ route('our-team') }}">Our Team</a>
                    <a href="{{ route('board-expert') }}">Board of Experts</a>
                    <a href="{{ route('our-partner') }}">Our Partner</a>
                </div>
                <div>
                    <h4>Explore</h4>
                    <a href="{{ route('events.index') }}">Events</a>
                    <a href="{{ route('homestays.index') }}">Homestay</a>
                    <a href="{{ route('packages.index') }}">Packages</a>
                    <a href="{{ route('blog.index') }}">Blog</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>
                <div>
                    <h4>Have A Question?</h4>
                    <p><i class="bi bi-geo-alt"></i> Jl Kroya No 1 Denpasar, Bali</p>
                    <p><i class="bi bi-telephone"></i> +62 819-9767-4778</p>
                    <p><i class="bi bi-envelope"></i> hello@godestinationvillage.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                Copyright @{{ date('Y') }} GoDestinationVillage. All rights reserved.
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
    // Slider
    let currentSlide=0;const slides=document.querySelectorAll('.slide');const dots=document.querySelectorAll('.dot');
    function goSlide(n){slides[currentSlide].classList.remove('active');dots[currentSlide].classList.remove('active');currentSlide=n;slides[currentSlide].classList.add('active');dots[currentSlide].classList.add('active')}
    function changeSlide(d){let n=(currentSlide+d+slides.length)%slides.length;goSlide(n)}
    if(slides.length>1){setInterval(function(){changeSlide(1)},5000)}
    // Mobile nav
    document.addEventListener('click',function(e){const nav=document.getElementById('navMenu');const btn=document.querySelector('.hamburger');if(nav&&nav.classList.contains('open')&&!nav.contains(e.target)&&!btn.contains(e.target))nav.classList.remove('open')})
    document.querySelectorAll('#navMenu a').forEach(function(l){l.addEventListener('click',function(){document.getElementById('navMenu').classList.remove('open')})})
    </script>
</body>
</html>
