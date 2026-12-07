<script>
const searchInput = document.getElementById('asset-search');
const feedbackContainer = document.getElementById('asset-feedback');
const presetSearch = <?php echo json_encode($filters['q'] ?? ''); ?>;
const adminBaseUrl = '<?php echo $this->runData['route']['rad_admin_url']; ?>';
let assetData = [];
let assetLookup = new Map();

async function refreshViews() {
    const url = '<?php print $fetchUrl;?>';
    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('Unable to fetch assets.');
        }
        const files = await response.json();
        if (files.error) {
            assetData = [];
            assetLookup = new Map();
            renderAssets([]);
            return;
        }
        assetData = Array.isArray(files) ? files : [];
        assetLookup = new Map(assetData.map(file => [file.relative, file]));
        applyAssetFilter();
    } catch (error) {
        console.error('Fetch failed: ', error);
        assetData = [];
        assetLookup = new Map();
        renderAssets([]);
        showFeedback(error.message || 'Unable to load assets.', 'danger');
    }
}

function applyAssetFilter() {
    const term = searchInput ? searchInput.value.toLowerCase() : '';
    const filtered = assetData.filter(file => {
        const haystack = (file.name + ' ' + (file.relative || '')).toLowerCase();
        return haystack.includes(term);
    });
    renderAssets(filtered);
}

function renderAssets(files) {
    const folderContainer = document.querySelector('#folder-view .file-browser');
    const tableBody = document.querySelector('#list-view tbody');
    if (!folderContainer || !tableBody) {
        return;
    }

    if (!files.length) {
        folderContainer.innerHTML = '<div class="uif-alert uif-alert-warning rad-mb-0">No files found.</div>';
        tableBody.innerHTML = '';
        return;
    }

    const folderViewHtml = files.map(file => `
        <div class="uif-card uif-mb-3 rad-h-full">
            <div class="uif-card-body uif-text-center uif-flex uif-flex-col">
                <div class="file-icon uif-mb-2 uif-text-muted">${file.icon}</div>
                <p class="file-name uif-mb-1"><a href="${file.link}">${escapeHtml(file.name)}</a></p>
                <div class="uif-text-sm uif-text-muted uif-mb-1">${file.isDir ? 'Folder' : (file.extension || 'File')} · ${file.sizeReadable || ''}</div>
                <div class="uif-text-sm uif-text-muted uif-mb-2">${file.lastUpdated || ''}</div>
                <div class="uif-flex uif-flex-wrap uif-gap-1 uif-justify-center rad-mt-auto">
                    ${renderActionButtons(file, 'card')}
                </div>
            </div>
        </div>
    `).join('');

    const listViewHtml = files.map(file => `
        <tr>
            <td class="uif-text-muted">${file.icon}</td>
            <td><a href="${file.link}">${escapeHtml(file.name)}</a></td>
            <td>${file.isDir ? 'Folder' : (file.extension || 'File')}</td>
            <td data-bytes="${file.size || 0}">${file.sizeReadable || '—'}</td>
            <td data-sort="${file.lastUpdatedRaw || 0}">${file.lastUpdated || ''}</td>
            <td>${renderActionButtons(file, 'list')}</td>
        </tr>
    `).join('');

    folderContainer.innerHTML = folderViewHtml;
    tableBody.innerHTML = listViewHtml;
    sortAssets();
}

function renderActionButtons(file, variant) {
    const actions = [];
    if (file.isDir) {
        actions.push({ action: 'open', icon: 'folder-open', label: 'Open' });
        actions.push({ action: 'rename', icon: 'input', label: 'Rename' });
        actions.push({ action: 'move', icon: 'move', label: 'Move' });
        actions.push({ action: 'archive', icon: 'archive', label: 'Archive' });
    } else {
        if (file.isTextEditable) {
            actions.push({ action: 'edit', icon: 'edit', label: 'Edit' });
        }
        actions.push({ action: 'preview', icon: 'eye', label: 'Preview' });
        actions.push({ action: 'download', icon: 'download', label: 'Download' });
        actions.push({ action: 'rename', icon: 'input', label: 'Rename' });
        actions.push({ action: 'move', icon: 'move', label: 'Move' });
        actions.push({ action: 'archive', icon: 'archive', label: 'Archive' });
    }

    const btnClass = variant === 'list' ? 'btn btn-sm btn-light border asset-action' : 'btn btn-sm btn-outline-secondary asset-action';
    return actions.map(action => `
        <button type="button"
            class="${btnClass}"
            data-action="${action.action}"
            data-path="${escapeHtml(file.relative)}"
            title="${action.label}">
            <span data-uif-icon="${action.icon}" aria-hidden="true"></span>
        </button>
    `).join('');
}

function escapeHtml(str) {
    if (!str) {
        return '';
    }
    return str.replace(/[&<>"']/g, function (m) {
        return ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[m];
    });
}

function encodePathForUrl(path) {
    if (!path) {
        return '';
    }
    return path.split('/').map(encodeURIComponent).join('/');
}

const assetHeaders = [...document.querySelectorAll('#list-view th[data-sort]')];
const assetSortText = new Intl.Collator(undefined, { numeric: true, sensitivity: 'base' });
let sortHeader = assetHeaders.find(header => header.dataset.sort === 'name');
let sortAscending = true;

function sortAssets() {
    const body = document.querySelector('#list-view tbody');
    if (!body || !sortHeader) return;
    const index = sortHeader.cellIndex;
    const field = sortHeader.dataset.sort;
    const rows = [...body.rows].sort((left, right) => {
        const a = left.cells[index];
        const b = right.cells[index];
        let comparison;
        if (field === 'size' || field === 'updated') {
            comparison = Number(a.dataset.sort || a.dataset.bytes || 0) - Number(b.dataset.sort || b.dataset.bytes || 0);
        } else if (field === 'icon') {
            comparison = assetSortText.compare(a.querySelector('[data-uif-icon]')?.dataset.uifIcon || '', b.querySelector('[data-uif-icon]')?.dataset.uifIcon || '');
        } else {
            comparison = assetSortText.compare(a.textContent.trim(), b.textContent.trim());
        }
        return sortAscending ? comparison : -comparison;
    });
    body.append(...rows);
    assetHeaders.forEach(header => {
        const active = header === sortHeader;
        header.setAttribute('aria-sort', active ? (sortAscending ? 'ascending' : 'descending') : 'none');
        header.querySelector('.sort-icon').textContent = active ? (sortAscending ? '↑' : '↓') : '';
    });
}

function showFeedback(message, tone = 'info') {
    if (!feedbackContainer) return;
    feedbackContainer.innerHTML = '<div class="uif-alert rad-alert-dismissible" role="status"><span></span><button type="button" class="rad-close" data-rad-close aria-label="Close"><span data-uif-icon="close" aria-hidden="true"></span></button></div>';
    const alert = feedbackContainer.firstElementChild;
    alert.classList.add('uif-alert-' + tone);
    alert.firstElementChild.textContent = message;
}

async function performMutation(url, payload, successMessage) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (!response.ok) {
            throw new Error('Request failed.');
        }
        const data = await response.json();
        if (data && data.success !== false) {
            showFeedback(successMessage, 'success');
            refreshViews();
        } else {
            throw new Error(data && data.message ? data.message : 'Action failed.');
        }
    } catch (error) {
        showFeedback(error.message || 'Action failed.', 'danger');
    }
}

function handleAssetAction(action, path) {
    const file = assetLookup.get(path);
    switch (action) {
        case 'open':
            if (file && file.link) {
                window.location.href = file.link;
            }
            break;
        case 'download':
            window.location.href = `${adminBaseUrl}/uiassets/download/${encodePathForUrl(path)}`;
            break;
        case 'preview':
            window.open(`${adminBaseUrl}/uiassets/preview/${encodePathForUrl(path)}`, '_blank');
            break;
        case 'edit':
            window.location.href = `${adminBaseUrl}/uiassets/editfile?path=${encodeURIComponent(path)}`;
            break;
        case 'rename': {
            const newName = prompt('Enter new file name', file ? file.name : '');
            if (!newName) { return; }
            const parent = path.lastIndexOf('/') !== -1 ? path.substring(0, path.lastIndexOf('/')) : '';
            const newPath = parent ? `${parent}/${newName.trim()}` : newName.trim();
            performMutation(`${adminBaseUrl}/uiassets/rename`, { path, newPath }, 'Item renamed successfully.');
            break;
        }
        case 'move': {
            const destination = prompt('Move to folder (relative to /assets)', '');
            if (destination === null) { return; }
            performMutation(`${adminBaseUrl}/uiassets/move`, { path, destination: destination.trim() }, 'Item moved successfully.');
            break;
        }
        case 'archive':
            performMutation(`${adminBaseUrl}/uiassets/archive`, { path }, 'Item moved to trash.');
            break;
        default:
            break;
    }
}

document.addEventListener('click', function (event) {
    const actionBtn = event.target.closest('.asset-action');
    if (!actionBtn) {
        return;
    }
    event.preventDefault();
    const action = actionBtn.getAttribute('data-action');
    const path = actionBtn.getAttribute('data-path');
    if (action && path) {
        handleAssetAction(action, path);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    if (searchInput) {
        searchInput.value = presetSearch || '';
        searchInput.addEventListener('input', applyAssetFilter);
    }
    assetHeaders.forEach(header => header.querySelector('button').addEventListener('click', () => {
        sortAscending = sortHeader === header ? !sortAscending : true;
        sortHeader = header;
        sortAssets();
    }));
    refreshViews();
});

document.addEventListener('DOMContentLoaded', function () {
    let uploadProgress = document.getElementById('progress-bar');
    let uploadMessage = document.getElementById('upload-message');
    const MAX_UPLOAD_BYTES = 50 * 1024 * 1024;

    function handleFiles(files) {
        if (!files.length) {
            return;
        }

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (file.name.startsWith('.')) {
                showFeedback('Hidden files cannot be uploaded.', 'warning');
                return;
            }
            if (file.size > MAX_UPLOAD_BYTES) {
                showFeedback(`"${file.name}" exceeds the 50MB upload limit.`, 'danger');
                return;
            }
        }

        let formData = new FormData();
        for (let i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        let xhr = new XMLHttpRequest();
        xhr.open('POST', '<?php print $uploadUrl;?>', true);
        const csrf = document.querySelector('meta[name="rad-csrf"]')?.content;
        if (csrf) xhr.setRequestHeader('X-CSRF-Token', csrf);
        if (uploadProgress) {
            uploadProgress.value = 0;
        }

        xhr.upload.addEventListener('progress', function (e) {
            if (e.lengthComputable) {
                let percentComplete = (e.loaded / e.total) * 100;
                if (uploadProgress) {
                    uploadProgress.value = percentComplete;
                }
            }
        });

        xhr.addEventListener('load', function () {
            if (xhr.status === 200) {
                if (uploadMessage) {
                    uploadMessage.innerHTML = 'Files uploaded successfully!';
                }
                showFeedback('Files uploaded successfully.', 'success');
                refreshViews();
            } else {
                if (uploadMessage) {
                    uploadMessage.innerHTML = 'An error occurred. Please try again.';
                }
                showFeedback(xhr.responseText || 'Upload failed.', 'danger');
            }
        });

        xhr.addEventListener('error', function () {
            if (uploadMessage) {
                uploadMessage.innerHTML = 'An error occurred while uploading. Please try again.';
            }
            showFeedback('Upload failed. Please try again.', 'danger');
        });

        xhr.send(formData);
    }

    let inputElement = document.getElementById('fileElem');
    if (inputElement) {
        inputElement.addEventListener('change', function () {
            handleFiles(this.files);
            this.value = '';
        });
    }
});
</script>
