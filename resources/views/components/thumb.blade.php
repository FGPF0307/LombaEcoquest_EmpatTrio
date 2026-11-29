@props(['folder', 'slug' => null, 'db' => null, 'icon' => 'image', 'alt' => ''])
@php $src = img_file($folder, $slug) ?? $db ?? img_file($folder, 'default'); @endphp
@if($src)
  <img class="card-img" src="{{ $src }}" alt="{{ $alt }}" loading="lazy">
@else
  <div class="card-img card-img--empty" role="img" aria-label="{{ $alt }}">
    <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! config('icons.' . $icon, '') !!}</svg>
  </div>
@endif
