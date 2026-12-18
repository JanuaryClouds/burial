@props(['faqs'])

<section class="mb-5" aria-labelledby="faq-heading">
    <h2 class="h3 mb-4" id="faq-heading">Frequently Asked Questions</h2>

    @forelse ($faqs as $faq)
        <details class="mb-3 border rounded bg-body">
            <summary class="p-3 fw-semibold text-break">{{ $faq->question }}</summary>
            <p class="px-3 pb-3 mb-0" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $faq->answer }}</p>
        </details>
    @empty
        <p>No frequently asked questions are available yet.</p>
    @endforelse
</section>
