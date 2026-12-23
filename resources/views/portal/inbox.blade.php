@extends('portal.layout')
@section('title','Inquiries')
@section('body')
@forelse($messages as $m)<article class="card"><small>{{ $m->service }} · {{ $m->created_at }} UTC · {{ $m->status }}</small><h2>{{ $m->subject }}</h2><div>{{ $m->name }} · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a> {{ $m->phone }}</div><p class="brief">{{ $m->message }}</p>
@if($m->status==='pending')<form method="post" action="/admin/inbox/{{ $m->id }}">@csrf<button>Mark as read</button></form>@endif</article>
@empty<p>Your inbox is empty.</p>@endforelse
<div class="tools">@if($messages->previousPageUrl())<a href="{{ $messages->previousPageUrl() }}">Previous</a>@endif @if($messages->nextPageUrl())<a href="{{ $messages->nextPageUrl() }}">Next</a>@endif</div>
@endsection