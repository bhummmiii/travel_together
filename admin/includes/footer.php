</main><!-- end admin-content -->

<script src="<?= SITE_URL ?>/assets/vendor/jquery/jquery.min.js"></script>
<script src="<?= SITE_URL ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/vendor/quill/js/quill.min.js"></script>
<script src="<?= SITE_URL ?>/assets/vendor/chartjs/chart.umd.min.js"></script>

<script>
// Auto-dismiss alerts
document.querySelectorAll('.alert-dismissible').forEach(el => {
    setTimeout(() => {
        const a = bootstrap.Alert.getOrCreateInstance(el);
        if (a) a.close();
    }, 5000);
});

// Initialize Quill if container exists
if (document.getElementById('quillEditor')) {
    var quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Write package details, itinerary...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'clean'],
                [{ 'color': [] }, { 'background': [] }],
            ]
        }
    });
    // Sync to hidden input on form submit
    document.querySelector('form')?.addEventListener('submit', function() {
        const hidden = document.getElementById('PackageDetails');
        if (hidden) hidden.value = quill.root.innerHTML;
    });
    // Pre-fill if editing
    const existingContent = document.getElementById('PackageDetails')?.value;
    if (existingContent) quill.root.innerHTML = existingContent;
}
</script>

<?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>
