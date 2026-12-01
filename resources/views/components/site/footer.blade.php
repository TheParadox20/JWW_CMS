@props(['current' => null])

<footer class="site-footer">
    <a class="brand" href="{{ $current === 'home' ? '#home' : route('home') }}"><span class="brand-mark">JW<span>.</span></span><span class="brand-name">JACQUELINE WANJIKU<br />WAIHENYA</span></a>
    <p>JUSTICE - SERVICE - COURAGE</p>
    <nav class="footer-social" aria-label="Social media">
        <a href="https://www.facebook.com/jacqueline.waihenya" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.51 1.49-3.9 3.78-3.9 1.09 0 2.23.2 2.23.2v2.46H15.2c-1.25 0-1.64.78-1.64 1.58V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12Z"/></svg><span class="sr-only">Facebook</span></a>
        <a href="https://www.instagram.com/jacqueline.waihenya" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg><span class="sr-only">Instagram</span></a>
        <a href="https://x.com/WaihenyaJW" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.25l-4.9-7.45L5.53 22H2.4l7.24-8.28L1.8 2h6.4l4.43 6.76L18.9 2Zm-1.1 18h1.73L7.25 3.9H5.4L17.8 20Z"/></svg><span class="sr-only">X</span></a>
        <a href="https://www.linkedin.com/in/fcs-jacqueline-waihenya-chartered-arbitrator-chartered-mediator-llm-8a624b52" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5.2 3a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4ZM3.3 8.8h3.8V21H3.3V8.8Zm6.1 0H13v1.7h.1a4 4 0 0 1 3.6-2c3.9 0 4.6 2.5 4.6 5.8V21h-3.8v-5.9c0-1.4 0-3.2-2-3.2s-2.3 1.5-2.3 3.1v6H9.4V8.8Z"/></svg><span class="sr-only">LinkedIn</span></a>
    </nav>
    <a class="footer-privacy" href="{{ route('privacy') }}">Privacy policy</a>
    <span>© <span id="year">{{ now()->year }}</span> JACQUELINE WANJIKU WAIHENYA</span>
</footer>
