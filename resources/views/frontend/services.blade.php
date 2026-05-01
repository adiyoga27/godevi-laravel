@extends('layouts.app')
@section('content')

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">@lang('Our Services')</span>
            <h1 class="section-title">@lang('What We Offer')</h1>
            <p class="section-subtitle">@lang('Subtitle Our Services')</p>
        </div>

        <div class="card-grid">
            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a data-toggle="modal" data-target="#perencanaan" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/perencanaan.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Tourism Planning, Strategy and Revitalization')</h3>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a href="{{ route('portfolio') }}" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/portofolio.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Portofolio')</h3>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a data-toggle="modal" data-target="#projectmanagement" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/kajian.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Project Management')</h3>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a data-toggle="modal" data-target="#pengembangansdm" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/sdm.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Human Resources Development')</h3>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a data-toggle="modal" data-target="#branding" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/branding.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Destination Branding and Digital Marketing')</h3>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a data-toggle="modal" data-target="#tren" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/tren.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Consumer Trend and Tourism Insight')</h3>
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a data-toggle="modal" data-target="#internship" style="color:inherit;text-decoration:none;">
                        <img src="{{ asset('assets/customer/img/etc/internship.png') }}" style="width:130px;height:130px;object-fit:contain;margin:0 auto 16px;display:block;" alt="">
                        <h3 class="card-title">@lang('Internship Program')</h3>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
