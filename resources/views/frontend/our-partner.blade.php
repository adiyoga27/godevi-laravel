@extends('layouts.app')
@section('content')

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Partners</span>
            <h1 class="section-title">Trusted Partners</h1>
            <p class="section-subtitle">Travel has helped us to understand the meaning of life and it has helped us become better people. Each time we travel, we see the world with new eyes.</p>
        </div>

        <div class="card-grid">

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/inbistohpati.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="Tohpati Business Incubator">
                    <h3 class="card-title">Tohpati Business Incubator</h3>
                    <div class="card-footer" style="justify-content:center;margin-top:12px;">
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-facebook'></i></a>
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-twitter'></i></a>
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-linkedin'></i></a>
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-instagram'></i></a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/dewibali.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="Bali Tourism Village Communication Forum">
                    <h3 class="card-title">Bali Tourism Village Communication Forum</h3>
                    <div class="card-footer" style="justify-content:center;margin-top:12px;">
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-facebook'></i></a>
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-twitter'></i></a>
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-linkedin'></i></a>
                        <a href="#" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-instagram'></i></a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/HMPIndonesia.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="Himpunan Mahasiswa Pariwisata Indonesia">
                    <h3 class="card-title"><a href="https://hmpiofficial.org" style="color:inherit;text-decoration:none;">Himpunan Mahasiswa Pariwisata Indonesia</a></h3>
                </div>
            </div>

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/ezeego.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="EZZEGO.APP">
                    <h3 class="card-title"><a href="https://EzeeGo.app" style="color:inherit;text-decoration:none;">EZZEGO.APP</a></h3>
                </div>
            </div>

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/IPBI.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="Institut Pariwisata dan Bisnis Internasional">
                    <h3 class="card-title"><a href="https://www.ipb-intl.ac.id" style="color:inherit;text-decoration:none;">Institut Pariwisata dan Bisnis Internasional</a></h3>
                </div>
            </div>

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/unud.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="Universitas Udayana">
                    <h3 class="card-title"><a href="https://www.unud.ac.id" style="color:inherit;text-decoration:none;">Universitas Udayana</a></h3>
                </div>
            </div>

            <div class="card">
                <div style="text-align:center;padding:24px;">
                    <img src="{{ asset('assets/customer/frontdata/images/BUHSA.png') }}" style="max-width:100%;height:120px;object-fit:contain;margin-bottom:16px;" alt="Buleleng Homestay Association">
                    <h3 class="card-title"><a href="https://www.instagram.com/buleleng_homestay" style="color:inherit;text-decoration:none;">Buleleng Homestay Association</a></h3>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
