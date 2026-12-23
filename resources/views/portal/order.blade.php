@extends('portal.layout')
@section('title','Place your order')
@section('body')
<p>Tell me what you need. I’ll review your brief and confirm the scope and price with you. No payment is taken here.</p>
<form class="card" method="post" enctype="multipart/form-data" action="/order">@csrf
<input type="hidden" name="submission" value="{{ $submission }}"><input hidden name="website" tabindex="-1" autocomplete="off">
<div class="columns"><label>Your name<input name="name" required minlength="2" maxlength="100" autocomplete="name" value="{{ old('name') }}"></label>
<label>Email for updates<input name="email" required type="email" maxlength="150" autocomplete="email" value="{{ old('email') }}"></label></div>
<label>Service<select name="service" required><option value="">Select a service</option>@foreach(config('orders.services') as $s)<option @selected(old('service')===$s)>{{ $s }}</option>@endforeach</select></label>
<label>Project brief<textarea required name="brief" rows="6" minlength="15" maxlength="4000" placeholder="Your goals, key features and preferred delivery date">{{ old('brief') }}</textarea></label>
<div class="brief-upload">
    <label for="attachment"><i class="bi bi-paperclip"></i> Project document <span>(optional)</span></label>
    <input type="file" name="attachment" id="attachment" accept=".pdf,.docx,.txt" aria-describedby="file-help">
    <small id="file-help">One PDF, Word (.docx) or text (.txt) file, up to 5 MB. Only the site administrator can download it.</small>
    <button type="button" id="clear-file" hidden>Remove attachment</button>
</div>
<script>
const upload = document.getElementById('attachment');
const clearFile = document.getElementById('clear-file');
upload.addEventListener('change', () => {
    const file = upload.files[0];
    clearFile.hidden = !file;
    upload.setCustomValidity(file && file.size > 5242880 ? 'Choose a file no larger than 5 MB.' : '');
    if (file) upload.reportValidity();
});
clearFile.addEventListener('click', () => {
    upload.value = '';
    upload.setCustomValidity('');
    clearFile.hidden = true;
    upload.focus();
});
</script>
<small>You’ll receive a tracking ID and email updates for each stage. Please leave out passwords and payment details.</small>
<button onclick="if(this.form.checkValidity()){this.textContent='Submitting…'}">Submit order →</button></form>
@endsection
