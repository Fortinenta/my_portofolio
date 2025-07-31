@extends('layouts.app')

@section('content')
    <x-header :personal="$personalData" />

    <main>
        <x-hero :personal="$personalData" />
        <x-about :personal="$personalData" :education="$education" />
        <x-experience :experiences="$experiences" />
        <x-projects :projects="$projects" />
        <x-skills :skills="$skills" />
        <x-certifications :certifications="$certifications" />
        <x-education :education="$education" />
        <x-contact :personal="$personalData" />
    </main>

    <x-footer :personal="$personalData" />
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Script for typewriter effect
    const typewriterElement = document.getElementById('typewriter');
    if(typewriterElement) {
        const roles = JSON.parse(typewriterElement.getAttribute('data-roles'));
        let roleIndex = 0;
        let charIndex = 0;
        let isDeleting = false;

        function type() {
            const currentRole = roles[roleIndex];
            if (isDeleting) {
                typewriterElement.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typewriterElement.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
            }

            if (!isDeleting && charIndex === currentRole.length) {
                setTimeout(() => isDeleting = true, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
            }

            setTimeout(type, isDeleting ? 50 : 150);
        }
        type();
    }

    // Script for parallax effect on hero section
    const heroSection = document.getElementById('hero');
    if(heroSection) {
        heroSection.addEventListener('mousemove', function (e) {
            const { clientX, clientY } = e;
            const { offsetWidth, offsetHeight } = heroSection;
            const xPos = (clientX / offsetWidth - 0.5) * 40;
            const yPos = (clientY / offsetHeight - 0.5) * 40;

            const orbs = heroSection.querySelectorAll('.orb');
            orbs.forEach(orb => {
                const speed = orb.getAttribute('data-speed') || 1;
                orb.style.transform = `translate(${xPos * speed}px, ${yPos * speed}px)`;
            });
        });
    }

    // Script for scroll-triggered animations for experience items
    const experienceItems = document.querySelectorAll('.experience-item');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });

    experienceItems.forEach(item => {
        observer.observe(item);
    });
});
</script>
@endpush
