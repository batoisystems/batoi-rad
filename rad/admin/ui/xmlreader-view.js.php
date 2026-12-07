<?php
$maxUploadSize = ini_parse_quantity((string)ini_get('upload_max_filesize'));
?>
<script>
(() => {
    const form = document.getElementById('xmlForm');
    const loading = document.getElementById('loading');
    const result = document.getElementById('formattedXml');
    const maxUploadSize = <?php echo $maxUploadSize; ?>;
    const submit = form.querySelector('[type="submit"]');

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const file = form.elements.xmlFile.files[0];
        const sources = [file, form.elements.xmlText.value.trim(), form.elements.xmlUrl.value.trim()];
        if (sources.filter(Boolean).length !== 1) {
            result.textContent = 'Provide one XML source: a file, pasted XML, or a URL.';
            return;
        }
        if (file && maxUploadSize > 0 && file.size > maxUploadSize) {
            result.textContent = 'The file exceeds the configured upload limit.';
            return;
        }

        submit.disabled = true;
        loading.hidden = false;
        result.textContent = '';
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            if (!response.ok) throw new Error('The XML could not be formatted.');
            result.innerHTML = await response.text();
        } catch (_) {
            result.textContent = 'The XML could not be formatted.';
        } finally {
            loading.hidden = true;
            submit.disabled = false;
        }
    });
})();
</script>
