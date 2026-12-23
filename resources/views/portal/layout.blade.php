<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>@yield('title') · Candy Code & Coffee</title><link rel="icon" href="/brand/favicon.svg"><link rel="apple-touch-icon" href="/brand/apple-touch-icon.png"><link rel="stylesheet" href="/templates/assets/vendor/bootstrap-icons/bootstrap-icons.css"><link rel="stylesheet" href="/workspace.css?v=3"></head>
@php($studio=request()->is('admin','admin/*')&&!request()->is('admin/login'))
<body class="workspace {{ $studio?'staff':'customer' }}">
@if($studio)
<aside id="rail"><a class="brand" href="/admin"><img class="cc-logo" src="/brand/candycode-dark.svg" alt="CandyCode Coffee"></a><small>WORKSPACE</small>
@foreach([''=>'grid|Overview','orders'=>'bag|Orders','inbox'=>'envelope|Inquiries','content'=>'layout-text-window|Site content','password'=>'shield-lock|Password'] as $uri=>$pair)
@php([$icon,$label]=explode('|',$pair))
<a class="{{ $uri? (request()->is('admin/'.$uri.'*')?'active':''):(request()->is('admin')?'active':'') }}" href="/admin{{ $uri?'/'.$uri:'' }}"><i class="bi bi-{{ $icon }}"></i>{{ $label }}</a>
@endforeach
<a href="/" target="_blank">View website ↗</a></aside>
<header><button class="quiet" aria-label="Toggle sidebar" aria-controls="rail" onclick="document.body.classList.toggle('toggle')"><i class="bi bi-list"></i></button><span class="spacer"></span><span class="avatar">US</span><b>Admin</b><form method="post" action="/admin/logout">@csrf<button class="quiet">Sign out <i class="bi bi-box-arrow-right"></i></button></form></header>
@else
<header><a class="brand" href="/"><img class="cc-logo" src="/brand/candycode-dark.svg" alt="CandyCode Coffee"></a><span class="spacer"></span><a href="/track">Track order</a><a class="btn" href="/order">Place your order</a></header>
@endif
<main>
@if(!$studio)<div class="eyeline">Candy Code &amp; Coffee</div>@endif
<h1>@yield('title')</h1>
@if(session('ok'))<div class="notice" role="status">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="notice error" role="alert">@foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>@endif
@yield('body')
@if(!$studio)<footer><a href="/">← Portfolio</a><a href="mailto:info@candycodecoffee.site">info@candycodecoffee.site</a></footer>@endif
</main></body></html>
