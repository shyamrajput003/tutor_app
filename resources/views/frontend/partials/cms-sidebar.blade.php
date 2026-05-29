@php
    $current = $activeSlug ?? '';
    $links = [
        'privacy-policy' => ['label' => 'Privacy & Policy', 'route' => route('privacy-policy'), 'icon' => 'fa-shield-halved'],
        'terms-conditions' => ['label' => 'Terms & Conditions', 'route' => route('terms-conditions'), 'icon' => 'fa-file-contract'],
        'refund-policy' => ['label' => 'Refund Policy', 'route' => route('refund-policy'), 'icon' => 'fa-rotate-left'],
        'faq' => ['label' => 'FAQ', 'route' => route('faq'), 'icon' => 'fa-circle-question'],
    ];
@endphp
<aside class="cms-sidebar">
    <div class="cms-sidebar__title">Legal & Help</div>
    <ul class="cms-sidebar__nav">
        @foreach($links as $slug => $link)
            <li>
                <a href="{{ $link['route'] }}" class="{{ $current === $slug ? 'active' : '' }}">
                    <i class="fas {{ $link['icon'] }}"></i>
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</aside>
