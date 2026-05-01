@extends('layouts.app')
@section('content')

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Contact</span>
            <h1 class="section-title">Get In Touch</h1>
            <p class="section-subtitle">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>

        <div  style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;">

            <div>
                <div class="card" style="padding:32px;">
                    <h3 style="margin-bottom:24px;font-size:22px;">Contact Info</h3>

                    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:20px;">
                        <i class="bi bi-geo-alt" style="font-size:24px;color:var(--red);flex-shrink:0;margin-top:2px;"></i>
                        <div>
                            <h4 style="font-weight:600;margin-bottom:4px;">Address</h4>
                            <p style="color:var(--gray);">Jl Kroya No 1 Denpasar, Bali</p>
                        </div>
                    </div>

                    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:20px;">
                        <i class="bi bi-telephone" style="font-size:24px;color:var(--red);flex-shrink:0;margin-top:2px;"></i>
                        <div>
                            <h4 style="font-weight:600;margin-bottom:4px;">Phone</h4>
                            <p style="color:var(--gray);"><a href="tel:+6281997674778" style="color:var(--red);">+62 819-9767-4778</a></p>
                        </div>
                    </div>

                    <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:20px;">
                        <i class="bi bi-envelope" style="font-size:24px;color:var(--red);flex-shrink:0;margin-top:2px;"></i>
                        <div>
                            <h4 style="font-weight:600;margin-bottom:4px;">Email</h4>
                            <p style="color:var(--gray);"><a href="mailto:hello@godestinationvillage.com" style="color:var(--red);">hello@godestinationvillage.com</a></p>
                        </div>
                    </div>
                </div>

                <div class="card" style="padding:32px;margin-top:24px;">
                    <h3 style="margin-bottom:20px;font-size:22px;">Social Media</h3>
                    <div style="display:flex;gap:16px;flex-wrap:wrap;">
                        <a href="https://www.facebook.com/godestinationvillage/" target="_blank" class="btn btn-outline" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/godestinationvillage/" target="_blank" class="btn btn-outline" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://www.youtube.com/channel/UCule1cMKmK4RKh_n-Rrx81A" target="_blank" class="btn btn-outline" style="width:48px;height:48px;padding:0;display:flex;align-items:center;justify-content:center;border-radius:50%;">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card" style="padding:32px;">
                <h3 style="margin-bottom:24px;font-size:22px;">Send Us A Message</h3>
                <form action="{{ route('contact') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-input" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Your Email</label>
                        <input type="email" name="email" class="form-input" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-input" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Your Message</label>
                        <textarea name="message" class="form-input" rows="5" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-red" style="width:100%;">Send Message</button>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection
