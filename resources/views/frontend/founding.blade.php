@extends('layouts.app')
@section('content')
    <div class="page-title-area ptb-100">
        <div class="container">
            <div class="page-title-content">
                <h1>Founding</h1>
                <ul>
                    <li class="item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="item"><a href="#"><i class='bx bx-chevrons-right'></i>Founding</a></li>
                </ul>
            </div>
        </div>
        <div class="bg-image">
            <img src="{{ asset('assets/customer/img/page-title-area/founding-timenile.jpg') }}" alt="Demo Image" style="background-repeat: no-repeat;
            background-size: auto;">
        </div>
    </div>

    <section id="team" class="team-section ptb-100">
        <div class="container">
            <div class="row">
                <div class="team3">
                    <div class="row">
                        @foreach ($members as $member)
                            <div class="col-lg-4 mb-4">
                                <div class="item-single ">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <img src="{{ asset('storage/founding/' . $member->photo) }}" alt="wrapkit"
                                                class="img-fluid" />
                                        </div>
                                        <div class="col-md-12">
                                            <center>
                                                <h5 class="mt-4 font-weight-medium mb-0">{{ $member->name }}</h5>
                                                <h6 class="subtitle">( {{ $member->position }} )</h6>
                                            </center>
                                            <div class="ml-4 mr-4 description">
                                                {!! $member->bio !!}
                                            </div>
                                            <br>
                                            <center>
                                                <div class="social-link">
                                                    @if (!empty($member->phone))
                                                        <a href="tel:{{ $member->phone }}" target="_blank"><i
                                                                class='bx bxs-phone-call'></i></a>
                                                    @endif
                                                    @if (!empty($member->whatsapp))
                                                        <a href="https://wa.me/{{ $member->whatsapp }}" target="_blank"><i
                                                                class='bx bxl-whatsapp'></i></a>
                                                    @endif
                                                    @if (!empty($member->facebook))
                                                        <a href="{{ $member->facebook }}" target="_blank"><i
                                                                class='bx bxl-facebook'></i></a>
                                                    @endif
                                                    @if (!empty($member->instagram))
                                                        <a href="{{ $member->instagram }}" target="_blank"><i
                                                                class='bx bxl-instagram'></i></a>
                                                    @endif
                                                    @if (!empty($member->twitter))
                                                        <a href="{{ $member->twitter }}" target="_blank"><i
                                                                class='bx bxl-twitter'></i></a>
                                                    @endif
                                                    @if (!empty($member->linkedin))
                                                        <a href="{{ $member->linkedin }}" target="_blank"><i
                                                                class='bx bxl-linkedin'></i></a>
                                                    @endif
                                                </div>
                                            </center>
                                            <br>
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
@endsection

@section('js')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var paragraphs = document.querySelectorAll(".description");
        paragraphs.forEach(function(paragraph) {
            var text = paragraph.textContent;
            var truncatedText = text.slice(0, 200);
            var lastSpaceIndex = truncatedText.lastIndexOf(" ");
            var isFullText = false;
            if (text.length > 200) {
                var truncatedContent = truncatedText.slice(0, lastSpaceIndex) + "...";
                paragraph.textContent = truncatedContent;
                var readMoreLink = document.createElement("a");
                readMoreLink.textContent = "Read More";
                readMoreLink.setAttribute("href", "#");
                readMoreLink.style.color = "red";
                readMoreLink.addEventListener("click", function(e) {
                    e.preventDefault();
                    if (isFullText) {
                        paragraph.textContent = truncatedContent + " ";
                        readMoreLink.textContent = "Read More";
                        isFullText = false;
                    } else {
                        paragraph.textContent = text;
                        readMoreLink.textContent = "Hide More";
                        isFullText = true;
                    }
                });
                paragraph.appendChild(readMoreLink);
            }
        });
    });
</script>
@endsection
