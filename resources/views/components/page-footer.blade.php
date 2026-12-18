<footer class="page-footer mt-auto py-6 border-top d-print-none">
    <div class="container-xxl d-flex flex-column flex-sm-row justify-content-between align-items-center gap-4">
        <div class="d-flex flex-wrap justify-content-center justify-content-sm-start align-items-center gap-4 text-center text-sm-start">
            @can('view-client-help')
                <a class="page-footer-email" href="{{ route('client.help') }}">Help and Feedback</a>
            @else
                <p class="text-muted mb-0">Contact Us:</p>
                <a class="page-footer-email" href="mailto:{{ $email }}">{{ $email }}</a>
            @endcan
            <span class="text-muted" aria-hidden="true">&middot;</span>
            <span class="text-muted">Powered by Information Technology Office</span>
            <span class="text-muted" aria-hidden="true">&middot;</span>
            <span class="text-muted text-nowrap" aria-label="System version">{{ config('app.version') }}</span>
        </div>
        <button type="button" class="btn btn-sm btn-light-primary align-self-center"
            data-back-to-top>
            Back to top <span aria-hidden="true">↑</span>
        </button>
    </div>
</footer>
