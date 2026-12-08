{{--
@props( ['active'=>true] )

<a {{ $attributes }} class="{{
             ( $active )
                ? 'bg-gray-900 text-white'
                : 'text-gray-300 hover:bg-gray-700 hover:text-white'

          }} rounded-md px-3 py-2 text-sm font-medium
             ">
    {{ $slot }}
</a>
--}}
@props(['namelink', 'linkList', 'linkAdd' => null, 'expanded' => false])

@php
    $menuPath = trim(parse_url((string) ($linkAdd ?? $linkList ?? ''), PHP_URL_PATH) ?: '', '/');
    $menuSection = explode('/', $menuPath)[0] ?? '';
    $menuExpanded = $expanded
        || ($menuSection !== '' && request()->is($menuSection.'/*'))
        || ($linkList === '/galleries' && request()->is('images/*'))
        || ($linkList === '/maps' && request()->is('points/*'));
@endphp

<li class="side-nav-item {{ $menuExpanded ? 'active' : '' }}">
    <a data-bs-toggle="collapse" href="#{{$namelink}}" aria-expanded="{{ $menuExpanded ? 'true' : 'false' }}" aria-controls="{{$namelink}}"
        class="side-nav-link {{ $menuExpanded ? '' : 'collapsed' }}">
        <span class="menu-icon"><i class="ti ti-files"></i></span>
        <span class="menu-text" data-lang="{{$namelink}}">{{$namelink}}</span>
        <span class="menu-arrow"></span>
    </a>
    <div class="collapse {{ $menuExpanded ? 'show' : '' }}" id="{{$namelink}}" style="">
        <ul class="sub-menu">
            <li class="side-nav-item">
                <a href="{{ url($linkList) }}" class="side-nav-link">
                    <span class="menu-text" data-lang="listar">Listar</span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ url($linkAdd) }}" class="side-nav-link">
                    <span class="menu-text" data-lang="agregar">Agregar</span>
                </a>
            </li>

        </ul>
    </div>
</li>
