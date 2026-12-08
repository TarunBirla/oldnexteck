@props(['items' => [], 'dark' => false])

@if(!empty($items))
<nav class="nxt-breadcrumbs" aria-label="Breadcrumb" style="display:flex; align-items:center; flex-wrap:wrap; gap:0.45rem; font-size:0.84rem; margin-bottom:1.25rem; color:{{ $dark ? '#94A3B8' : '#64748B' }}; font-family:var(--wp-font-display, 'Plus Jakarta Sans', sans-serif);">
    @foreach($items as $index => $item)
        @if($index > 0)
            <span aria-hidden="true" style="opacity:0.55;">/</span>
        @endif
        @if(!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" style="color:{{ $dark ? '#CBD5E1' : '#334155' }}; text-decoration:none; font-weight:500;">{{ $item['name'] }}</a>
        @else
            <span aria-current="page" style="color:{{ $dark ? '#38BDF8' : '#382356' }}; font-weight:600;">{{ $item['name'] }}</span>
        @endif
    @endforeach
</nav>
@endif
