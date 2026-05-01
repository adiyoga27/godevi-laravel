@extends('layouts.app')
@section('content')

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Account</span>
            <h1 class="section-title">Your Profile</h1>
            <p class="section-subtitle">Manage your personal information and preferences.</p>
        </div>

        <div class="card reveal" style="max-width:700px;margin:0 auto;padding:40px;">
            {!! Form::open(['url' => route('profile.update'), 'method' => 'put', 'files' => true]) !!}
            {{ csrf_field() }}

            <div style="text-align:center;margin-bottom:24px;">
                <img src="{{ auth()->user()->avatar ? asset('storage/users/' . auth()->user()->avatar) : asset('assets/customer/img/users.png') }}"
                    id="imgPlaceholder"
                    style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin:0 auto 16px;display:block;border:3px solid var(--border);"
                    alt="">
                <input type="file" name="uploadfile" id="chooseFile" style="display:none;" />
                <label for="chooseFile" class="btn btn-outline-dark btn-sm" style="cursor:pointer;">Change Photo</label>
            </div>

            <div class="form-group">
                <label class="form-label">Customer Name</label>
                <input type="text" name="name" class="form-input" value="{{ $user->name }}">
                <input type="hidden" name="customerid" value="{{ $user->id }}">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" value="{{ $user->email }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-input" value="{{ $user->phone }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Country</label>
                <select name="country" class="form-input">
                    <option value="{{ $user->country }}" selected>{{ $user->country }}</option>
                    <option value="United States">United States</option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="Afghanistan">Afghanistan</option>
                    <option value="Albania">Albania</option>
                    <option value="Algeria">Algeria</option>
                    <option value="Argentina">Argentina</option>
                    <option value="Australia">Australia</option>
                    <option value="Austria">Austria</option>
                    <option value="Bangladesh">Bangladesh</option>
                    <option value="Belgium">Belgium</option>
                    <option value="Brazil">Brazil</option>
                    <option value="Cambodia">Cambodia</option>
                    <option value="Canada">Canada</option>
                    <option value="China">China</option>
                    <option value="Colombia">Colombia</option>
                    <option value="Denmark">Denmark</option>
                    <option value="Egypt">Egypt</option>
                    <option value="Finland">Finland</option>
                    <option value="France">France</option>
                    <option value="Germany">Germany</option>
                    <option value="Greece">Greece</option>
                    <option value="India">India</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="Ireland">Ireland</option>
                    <option value="Italy">Italy</option>
                    <option value="Japan">Japan</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Mexico">Mexico</option>
                    <option value="Netherlands">Netherlands</option>
                    <option value="New Zealand">New Zealand</option>
                    <option value="Norway">Norway</option>
                    <option value="Pakistan">Pakistan</option>
                    <option value="Philippines">Philippines</option>
                    <option value="Poland">Poland</option>
                    <option value="Portugal">Portugal</option>
                    <option value="Russia">Russian Federation</option>
                    <option value="Saudi Arabia">Saudi Arabia</option>
                    <option value="Singapore">Singapore</option>
                    <option value="South Africa">South Africa</option>
                    <option value="South Korea">Korea, Republic of</option>
                    <option value="Spain">Spain</option>
                    <option value="Sweden">Sweden</option>
                    <option value="Switzerland">Switzerland</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Turkey">Turkey</option>
                    <option value="United Arab Emirates">United Arab Emirates</option>
                    <option value="Vietnam">Viet Nam</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-input" value="{{ $user->address }}">
            </div>

            <hr style="border-color:var(--border);margin:24px 0;">

            <p style="font-size:13px;color:var(--gray);margin-bottom:16px;">*Please check your form, because the order cannot be changed</p>
            <button type="submit" class="btn btn-red" style="width:100%;">Update Profile</button>

            {!! Form::close() !!}
        </div>
    </div>
</section>

@endsection

@section('js')
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imgPlaceholder').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#chooseFile").change(function() {
        readURL(this);
    });
</script>
@endsection
