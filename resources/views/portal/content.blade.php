@extends('portal.layout')
@section('title','Site content')
@section('body')
@php($names=['head'=>'Page title','portfollio'=>'Projects','ordering'=>'Order banner','whatsapp'=>'WhatsApp'])
<div class="tools"><a href="/admin/preview" target="_blank">Preview saved draft ↗</a><form method="post" action="/admin/publish" onsubmit="return confirm('Publish all saved sections to the website?')">@csrf<button>Publish all drafts</button></form></div>
<div class="tabs">@foreach($sections as $key=>$fields)<a class="{{ $section===$key?'active':'' }}" href="/admin/content/{{ $key }}">{{ $names[$key]??ucfirst($key) }}{{ array_intersect_key(array_diff_assoc($copy,$published),$fields)?' •':'' }}</a>@endforeach</div>
<form method="post" action="/admin/content/{{ $section }}" enctype="multipart/form-data">@csrf
<div class="tools"><h2>{{ $names[$section]??ucfirst($section) }}</h2><button>Save draft</button></div>
<p>Save before switching sections. A dot means unpublished changes. Repeated items in this section share the same value.</p>
@foreach($sections[$section] as $id=>$field)
<div class="card field"><label for="{{ $id }}">{{ ucfirst($field['type']) }} · {{ $loop->iteration }} @if($copy[$id]!==$published[$id])<span class="pill">Draft</span>@endif</label>
@if(in_array($field['type'],['image','cv']))
@if($field['type']==='image')<img class="thumb" src="{{ $copy[$id] }}" alt="Current image">@else<a href="{{ $copy[$id] }}">Download current CV</a>@endif
<input type="file" id="{{ $id }}" name="{{ $id }}" accept="{{ $field['type']==='image'?'image/jpeg,image/png,image/webp':'application/pdf' }}">
<small>{{ $field['type']==='image'?'WebP, PNG or JPEG up to 3 MB':'PDF up to 5 MB' }}</small>
@else<textarea name="{{ $id }}" id="{{ $id }}" rows="{{ strlen($copy[$id])>100?4:2 }}">{{ old($id,$copy[$id]) }}</textarea>@endif
@if($copy[$id]!==$field['value'])<label><input type="checkbox" name="restore_{{ $id }}" value="1"> Restore original</label>@endif</div>
@endforeach
<div class="tools sticky"><button>Save draft</button><a href="/admin/preview" target="_blank">Preview saved draft ↗</a></div></form>
@endsection