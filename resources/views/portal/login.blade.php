@extends('portal.layout')
@section('title','Admin sign in')
@section('body')
<form class="card" method="post" action="/admin/login">@csrf
<label>Email address<input type="email" name="email" autocomplete="username" required></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<button>Sign in →</button></form>
@endsection