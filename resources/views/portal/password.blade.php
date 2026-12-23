@extends('portal.layout')
@section('title','Change password')
@section('body')
<form class="card narrow" method="post">@csrf
@if(auth()->user()->must_change)<p>Set your own password before managing the website.</p>@endif
<label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
<label>New password<input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></label>
<small>Use at least 12 characters, including letters and numbers.</small>
<label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
<button>Update password</button></form>
@endsection