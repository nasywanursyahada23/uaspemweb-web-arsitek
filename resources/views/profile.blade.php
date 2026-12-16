@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Profile')

@section('content')
    @include('partials.profile.header')
    @include('partials.profile.latarbelakang')
    @include('partials.profile.visimisi')
    @include('partials.profile.alurmember')
    @include('partials.cta')
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const items = document.querySelectorAll('.profile-reveal');

        if (!('IntersectionObserver' in window)) {
            items.forEach((el) => el.classList.remove('opacity-0', 'translate-y-3', 'translate-y-4'));
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-3', 'translate-y-4');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        items.forEach((el) => observer.observe(el));
    });
</script>