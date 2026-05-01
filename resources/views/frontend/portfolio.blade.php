@extends('layouts.app')
@section('content')
    <div class="page-title-area ptb-100">
        <div class="container">
            <div class="page-title-content">
                <h1>Portofolio</h1>
                <ul>
                    <li class="item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="item"><a href="#"><i class='bx bx-chevrons-right'></i>Portofolio</a></li>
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
                @foreach ($items as $item)
                    <div class="col-md-6 mb-4">
                        <div class="item-single ">
                            <div class="row">
                                <div class="col-md-12">
                                    <img src="{{ asset('storage/portfolio/' . $item->attachment) }}" alt="wrapkit"
                                        class="img-fluid" />
                                </div>
                                <div class="col-md-12">
                                    <center>
                                        <h5 class="mt-4 font-weight-medium mb-0">{{ $item->title }}</h5>
                                        <h6 class="subtitle">( {{ $item->dates }} )</h6>
                                    </center>
                                    <div class="ml-4 mr-4 description">
                                        {!! $item->description !!}
                                    </div>
                                    <br>
                                    <center>
                                        <div class="social-link">
                                            @if (!empty($item->attachment))
                                                <a href="{{ asset('storage/portfolio/' . $item->attachment) }}" target="_blank">
                                                    <i class='bx bxs-download'></i> Download</a>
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
