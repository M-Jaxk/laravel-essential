@props(['active'=>false])
@if ($active)
  <a {{ $attributes->merge(["class" => "no-underline"]) }}>
    {{ $slot }}
  </a>
@endif