@props(['title', 'sub' => '', 'icon' => 'sprout', 'crumb' => ''])
<section class="phero">
  <div class="container">
    <div class="crumb">
      <a href="{{ route('beranda') }}">Beranda</a> /
      <span>{{ $crumb ?: $title }}</span>
    </div>
    <h1>{{ $title }}</h1>
    @if($sub)<p>{{ $sub }}</p>@endif
  </div>
  <div class="em" aria-hidden="true"><x-icon :name="$icon" /></div>
</section>
