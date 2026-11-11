import './bootstrap';
import { fabric } from 'fabric';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swal from 'sweetalert2';
import Chart from 'chart.js/auto';
import { jsPDF } from 'jspdf';
import { initHero3D } from './hero-3d.js';
import { Customizer3D, READY_THEMES } from './customizer-3d.js';
import { CampusDropEditor } from './editor-2d.js';

gsap.registerPlugin(ScrollTrigger);

// Expose globals for Blade views
window.fabric = fabric;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.Swal = Swal;
window.Chart = Chart;
window.jsPDF = jsPDF;
window.initHero3D = initHero3D;
window.Customizer3D = Customizer3D;
window.READY_THEMES = READY_THEMES;
window.CampusDropEditor = CampusDropEditor;

// Custom Toast Helper
window.showToast = (icon, title) => {
    const isDark = document.documentElement.classList.contains('dark');
    Swal.fire({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        icon: icon,
        title: title,
        background: isDark ? '#0F172A' : '#FFFFFF',
        color: isDark ? '#F8FAFC' : '#0F172A',
        customClass: {
            popup: isDark ? 'border border-slate-700/60 shadow-2xl rounded-2xl' : 'border border-slate-200 shadow-xl rounded-2xl',
        }
    });
};

// Dark / Light Theme Toggle Engine
window.toggleTheme = () => {
    const html = document.documentElement;
    const isDark = html.classList.contains('dark');
    const nextTheme = isDark ? 'light' : 'dark';
    if (isDark) {
        html.classList.remove('dark');
        html.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.add('dark');
        html.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
    }
    window.dispatchEvent(new CustomEvent('theme-changed', {
        detail: { theme: nextTheme, isDark: nextTheme === 'dark' }
    }));
    document.dispatchEvent(new CustomEvent('theme-changed', {
        detail: { theme: nextTheme, isDark: nextTheme === 'dark' }
    }));
};

// Initialize Theme on Page Load
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'light') {
        document.documentElement.classList.remove('dark');
        document.documentElement.setAttribute('data-theme', 'light');
    } else if (savedTheme === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.setAttribute('data-theme', 'dark');
    }

    // Hero Entry Animation if hero elements exist
    const heroHeadline = document.getElementById('hero-headline');
    if (heroHeadline) {
        gsap.from('#hero-headline', {
            opacity: 0,
            y: 40,
            duration: 1,
            ease: 'power3.out',
        });
        gsap.from('#hero-subtext', {
            opacity: 0,
            y: 30,
            duration: 1,
            delay: 0.2,
            ease: 'power3.out',
        });
        gsap.from('#hero-cta-group', {
            opacity: 0,
            y: 20,
            duration: 0.8,
            delay: 0.4,
            ease: 'power3.out',
        });
    }

    // Interactive 3D Card Hover Tilt Effects
    document.querySelectorAll('.card-tilt').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -7;
            const rotateY = ((x - centerX) / centerX) * 7;
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)';
        });
    });

    // Auto-init hero 3D canvas if present
    if (document.getElementById('hero-3d-canvas')) {
        initHero3D('hero-3d-canvas');
    }
});
