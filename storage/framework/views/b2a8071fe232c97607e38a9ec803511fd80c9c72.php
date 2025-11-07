<!-- Global Terms Modal (included in layout) -->
<div class="modal fade" id="globalTermsModal" tabindex="-1" aria-labelledby="globalTermsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white">
                <h3 class="modal-title" id="globalTermsLabel">
                    <i class="bi bi-shield-check"></i>
                    Visiting Terms & Privacy Policy
                </h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="globalTermsLoader" class="text-center my-4">
                    <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                    <div class="mt-2">Loading terms&hellip;</div>
                </div>

                
                <div id="globalTermsContent" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-lg px-4" id="globalCloseTermsBtn">
                    <i class="bi bi-x-circle me-2"></i>Close
                </button>
                <button type="button" class="btn btn-primary btn-lg px-5" id="globalAcceptTermsBtn">
                    <i class="bi bi-check-circle me-2"></i>I Accept & Continue
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const accept = document.getElementById('globalAcceptTermsBtn');
    const close = document.getElementById('globalCloseTermsBtn');
    const modalEl = document.getElementById('globalTermsModal');
    const loader = document.getElementById('globalTermsLoader');
    const content = document.getElementById('globalTermsContent');
    const TERMS_ROUTE = <?php echo json_encode(route('terms')); ?>;

    function hideModal() {
        if (!modalEl) return;
        const m = bootstrap.Modal.getInstance(modalEl);
        if (m) m.hide();
    }

    function showModal() {
        if (!modalEl) return;
        const m = bootstrap.Modal.getOrCreateInstance(modalEl);
        m.show();
    }

    // Load the full /terms HTML into the modal body when it's shown
    async function loadTermsIntoModal() {
        if (!content || !loader) return;
        // If already loaded, don't fetch again
        if (content.dataset.loaded === '1') {
            loader.style.display = 'none';
            content.style.display = '';
            return;
        }

        loader.style.display = '';
        content.style.display = 'none';

        try {
            const res = await fetch(TERMS_ROUTE, { credentials: 'same-origin' });
            if (!res.ok) throw new Error('Failed to load terms');
            const text = await res.text();

            // If the response is a full HTML page, try to extract the main content card
            let injected = text;
            try {
                const parser = new DOMParser();
                const doc = parser.parseFromString(text, 'text/html');
                // Common containers: .card-body, .container .card-body, #main-content
                const candidate = doc.querySelector('.card-body') || doc.querySelector('#main') || doc.querySelector('.container');
                if (candidate) injected = candidate.innerHTML;
            } catch (e) {
                // parsing failed, fallback to raw text
            }

            content.innerHTML = injected;
            content.dataset.loaded = '1';
        } catch (err) {
            content.innerHTML = '<div class="alert alert-danger">Unable to load terms. Please try again later.</div>';
            console.error(err);
        } finally {
            loader.style.display = 'none';
            content.style.display = '';
        }
    }

    // When modal is shown, load terms
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            loadTermsIntoModal();
        });
    }

    if (accept) {
        accept.addEventListener('click', function() {
            const cb = document.querySelector('input[name="accept_terms"]');
            if (cb) cb.checked = true;
            hideModal();
        });
    }

    if (close) {
        close.addEventListener('click', function() {
            hideModal();
        });
    }

    // Intercept clicks to the terms route (links pointing to /terms) and show the modal instead
    document.body.addEventListener('click', function(e) {
        const a = e.target.closest('a');
        if (!a) return;
        const href = a.getAttribute('href') || '';
        if (href.endsWith('/terms') || href === TERMS_ROUTE || href === '/terms') {
            e.preventDefault();
            showModal();
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/partials/terms_modal.blade.php ENDPATH**/ ?>