@extends('portal.layout')
@section('title',$home?'Overview':'Orders')
@section('body')
@if($home)
<div class="stats">@foreach(config('orders.states') as $j=>$s)<a class="card" href="/admin/orders?status={{ urlencode($s) }}"><i class="bi bi-{{ ['hourglass-split','layers','check2-circle'][$j] }}"></i>{{ $s }}<strong>{{ $counts[$s]??0 }}</strong></a>@endforeach
<a class="card" href="/admin/inbox"><i class="bi bi-envelope"></i>Unread inquiries<strong>{{ $unread }}</strong></a></div>
<div class="tools"><h2>Latest orders</h2><a href="/admin/orders">All orders →</a></div>
@else
<form class="tools"><input name="q" placeholder="Search name, ID or email" aria-label="Search" value="{{ request('q') }}"><select name="status" aria-label="Status"><option value="">All statuses</option>@foreach(config('orders.states') as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select><button>Filter</button><a href="/admin/orders">Clear</a></form>
@endif
@if($failed->count())<div class="notice error">Email needs attention @foreach($failed as $id)<a href="/admin/orders/{{ $id }}">#{{ $id }}</a> @endforeach</div>@endif
<div class="card tablewrap"><table><thead><tr><th>Customer</th><th>Project</th><th>Status</th><th>Received · UTC</th><th></th></tr></thead><tbody>
@forelse($orders as $o)<tr><td><a href="/admin/orders/{{ $o->id }}">{{ $o->name }}</a><small>{{ $o->email }}</small></td><td>{{ $o->service }}<small>{{ $o->tracking }}</small></td><td><span class="pill s{{ array_search($o->status,config('orders.states')) }}">{{ $o->status }}</span></td><td>{{ substr($o->created_at,0,10) }}</td><td><a href="/admin/orders/{{ $o->id }}">Open →</a></td></tr>
@empty<tr><td colspan="5">No orders here yet. <a href="/order">View order form ↗</a></td></tr>@endforelse
</tbody></table></div>
<div class="tools">@if($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">← Previous</a>@endif @if($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">Next →</a>@endif</div>
@endsection