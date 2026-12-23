@extends('portal.layout')
@section('title','Order #'.$order->id)
@section('body')
<div class="tools"><a href="/admin/orders">← All orders</a><span class="pill">{{ $order->status }}</span></div>
<div class="columns"><div class="card"><small>{{ $order->tracking }}</small><h2>{{ $order->service }}</h2><b>{{ $order->name }}</b><a href="mailto:{{ $order->email }}">{{ $order->email }}</a><p class="brief">{{ $order->brief }}</p>
@if($document)
<a href="/admin/orders/{{ $order->id }}/document" download><i class="bi bi-file-earmark-arrow-down"></i> Download brief · {{ strtoupper(pathinfo($document, PATHINFO_EXTENSION)) }} · {{ number_format(filesize($document)/1024, 1) }} KB</a>
<small>Customer upload. Check the file before opening it.</small>
@endif
</div>
<div class="card"><h2>Progress &amp; email</h2>
@foreach($events as $event)<div class="step"><div><b>{{ $event->status }}</b><small>{{ $event->created_at }} UTC</small><small>Email · {{ $event->delivery }}</small></div>
@if(in_array($event->delivery,['Failed','Waiting'])||($event->delivery==='Sending'&&strtotime($event->updated_at)<time()-600))
<form method="post" action="/admin/retry/{{ $event->id }}">@csrf<button>Retry</button></form>@endif</div>@endforeach
@php($next=config('orders.states')[array_search($order->status,config('orders.states'))+1]??null)
@if($next)<form method="post" onsubmit="return confirm('Update this order and email the customer?')">@csrf<input type="hidden" name="status" value="{{ $next }}"><button>Mark {{ $next }} &amp; email</button></form>@endif
<small>Accepted means the mail server accepted the message. Inbox delivery may take longer.</small></div></div>
@endsection
