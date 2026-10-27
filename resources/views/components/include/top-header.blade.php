@props([
    'marquee' => false,
    'disclaimer' => '',
])
<div class="top-strip">
    @if ($marquee)
        <marquee>
            {!! $disclaimer !!}
        </marquee>
    @else
        {!! $disclaimer !!}
    @endif
</div>
