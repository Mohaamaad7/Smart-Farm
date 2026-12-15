{{-- "Don't have an account? Create one" / "Already have an account? Sign in" line under the auth form.
     Expects: $text, $label, $url --}}
<p class="rfm-auth__switch">
    {{ $text }}
    <a href="{{ $url }}">{{ $label }}</a>
</p>
