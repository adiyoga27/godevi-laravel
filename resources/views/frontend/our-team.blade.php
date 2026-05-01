@extends('layouts.app')
@section('content')

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Team</span>
            <h1 class="section-title">Meet Our Team</h1>
            <p class="section-subtitle">Passionate professionals dedicated to creating unforgettable travel experiences.</p>
        </div>

        <div class="card-grid">
            @foreach ($members as $member)
                <div class="card">
                    <img src="{{ asset('storage/our_teams/' . $member->photo) }}" alt="{{ $member->name }}" style="width:100%;height:280px;object-fit:cover;">
                    <div class="card-body" style="text-align:center;">
                        <h3 class="card-title">{{ $member->name }}</h3>
                        <p class="card-meta">( {{ $member->position }} )</p>
                        <div class="description" style="color:var(--gray);font-size:14px;line-height:1.6;margin:12px 0;">
                            {!! $member->bio !!}
                        </div>
                        <div class="card-footer" style="justify-content:center;">
                            @if (!empty($member->phone))
                                <a href="tel:{{ $member->phone }}" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxs-phone-call'></i></a>
                            @endif
                            @if (!empty($member->whatsapp))
                                <a href="https://wa.me/{{ $member->whatsapp }}" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-whatsapp'></i></a>
                            @endif
                            @if (!empty($member->facebook))
                                <a href="{{ $member->facebook }}" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-facebook'></i></a>
                            @endif
                            @if (!empty($member->instagram))
                                <a href="{{ $member->instagram }}" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-instagram'></i></a>
                            @endif
                            @if (!empty($member->twitter))
                                <a href="{{ $member->twitter }}" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-twitter'></i></a>
                            @endif
                            @if (!empty($member->linkedin))
                                <a href="{{ $member->linkedin }}" target="_blank" style="color:var(--gray);margin:0 6px;"><i class='bx bxl-linkedin'></i></a>
                            @endif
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
                readMoreLink.style.color = "var(--secondary)";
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
