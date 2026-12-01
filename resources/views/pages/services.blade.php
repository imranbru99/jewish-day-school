@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Menorahlane offers Shul Admissions Tour, Day School Enrollment, Hebrew & Talmud Block, Family Shabbat Conference, After-School Club, and Summer Camp Shalom across Brooklyn, Manhattan, Queens, Staten Island & NYC Metro.</p>
        <div class="grid-3">
            @foreach([
                ['shul-admissions-tour','Shul Admissions Tour','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['day-school-enrollment','Day School Enrollment','https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80'],
                ['hebrew-talmud-block','Hebrew & Talmud Block','https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80'],
                ['family-shabbat-conference','Family Shabbat Conference','https://images.unsplash.com/photo-1544776191772-fa72bf94003b?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-club','After-School Club','https://images.unsplash.com/photo-1587651257900-6c2171637c51?auto=format&fit=crop&w=1600&q=80'],
                ['summer-camp-shalom','Summer Camp Shalom','https://images.unsplash.com/photo-1523245800774-8f2160e47475?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
