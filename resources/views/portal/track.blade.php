@extends('portal.layout')
@section('title',($receipt??false)?'Order received':'Track your order')
@section('body')
@isset($order)
<div class="card"><small>TRACKING ID</small><h2 class="code">{{ $order->tracking }}</h2><p>{{ $order->service }}</p>
@if($receipt)<p>Save this ID. {{ match($events->first()->delivery){'Accepted'=>'Check your inbox and spam folder for your confirmation.', 'Waiting','Sending'=>'Your confirmation is being prepared. You can track your order immediately.',default=>'You can track your order here even if your email hasn’t arrived.'} }}</p>@endif
@foreach(config('orders.states') as $state)
<div class="step {{ isset($events[$state])?'done':'' }}"><i class="bi bi-{{ isset($events[$state])?'check-circle-fill':'circle' }}"></i><div><b>{{ $state }}</b><small>{{ $events[$state]->created_at??'Upcoming' }}{{ isset($events[$state])?' UTC':'' }}</small></div></div>
@endforeach
<a href="/track">Track another order →</a></div>
@else
<p>Enter the ID from your confirmation and the email you used to place your order.</p>
<form class="card" method="post" action="/track">@csrf
<label>Tracking ID<input name="tracking" required maxlength="40" placeholder="CCC-…" autocomplete="off"></label>
<label>Order email<input name="email" required type="email" autocomplete="email"></label><button>Check progress →</button></form>
@endisset
@endsection