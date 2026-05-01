@if(!empty($breadcrumbs))
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        @foreach($breadcrumbs as $label => $url)
            @if($url)
                <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
            @else
                <li class="breadcrumb-item active">{{ $label }}</li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
