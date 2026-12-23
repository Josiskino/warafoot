{{-- $field is the prefix the controller expects: "actcomment" or "actcommentReply". --}}
<form action="{{ $action }}" method="POST" class="form">
    @csrf
    @if (! session()->has('warauser'))
        <div class="form-row">
            <label>Votre nom <input type="text" name="{{ $field }}_name" value="{{ old($field.'_name') }}" autocomplete="name" required></label>
            <label>Votre email (facultatif) <input type="email" name="{{ $field }}_email" value="{{ old($field.'_email') }}" autocomplete="email"></label>
        </div>
    @endif
    <label>Votre message <textarea name="{{ $field }}_content" rows="5" required>{{ old($field.'_content') }}</textarea></label>
    <button type="submit" class="btn">{{ $submit }}</button>
</form>
