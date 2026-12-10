let currentDetailsBoxId = null;
let boxImagePreviewUrl = null;
let optimizedBoxImage = null;
let imageProcessingId = 0;

const MAX_BOX_IMAGE_BYTES = 500 * 1024;
const MAX_BOX_IMAGE_DIMENSION = 512;
const SUPPORTED_BOX_IMAGE_TYPES = new Set([
  'image/jpeg',
  'image/png',
  'image/webp',
  'image/heic',
  'image/heif',
  'image/heic-sequence',
  'image/heif-sequence'
]);

function loadImage(file) {
  const url = URL.createObjectURL(file);
  return new Promise((resolve, reject) => {
    const image = new Image();
    image.onload = () => {
      URL.revokeObjectURL(url);
      resolve(image);
    };
    image.onerror = () => {
      URL.revokeObjectURL(url);
      reject(new Error('Could not read this image.'));
    };
    image.src = url;
  });
}

async function optimizeBoxImage(file) {
  const image = await loadImage(file);
  const scale = Math.min(1, MAX_BOX_IMAGE_DIMENSION / image.naturalWidth, MAX_BOX_IMAGE_DIMENSION / image.naturalHeight);
  const canvas = document.createElement('canvas');
  canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
  canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
  const context = canvas.getContext('2d');
  if (!context) throw new Error('Could not process this image.');
  context.drawImage(image, 0, 0, canvas.width, canvas.height);

  try {
    for (const type of ['image/webp', 'image/jpeg']) {
      for (const quality of [0.85, 0.7, 0.55, 0.4]) {
        const blob = await new Promise(resolve => canvas.toBlob(resolve, type, quality));
        if (!blob || !['image/webp', 'image/jpeg', 'image/png'].includes(blob.type)) continue;
        if (blob.size <= MAX_BOX_IMAGE_BYTES) return blob;
      }
    }
  } finally {
    canvas.width = 0;
    canvas.height = 0;
  }

  throw new Error('Could not reduce the image to 500 KB. Please choose another picture.');
}

function restoreOriginalImagePreview(preview, removeInput) {
  const originalSrc = preview.dataset.originalSrc || '';
  if (!removeInput.checked && originalSrc) {
    preview.src = originalSrc;
    preview.hidden = false;
  } else {
    preview.removeAttribute('src');
    preview.hidden = true;
  }
}

function normalizeBoxImagePath(value) {
  if (typeof value !== 'string') return '';
  try {
    const url = new URL(value, location.origin);
    const relativePath = url.pathname.replace(/^\/+/, '');
    return url.origin === location.origin
      && /^uploads\/box_details\/[a-z0-9][a-z0-9._-]{0,127}\.(?:jpe?g|png|webp)$/i.test(relativePath)
      ? '/' + relativePath
      : '';
  } catch {
    return '';
  }
}

window.openBoxDetailsDialog = function (boxId) {
  currentDetailsBoxId = String(boxId);
  const details = (window.boxDetails && window.boxDetails[currentDetailsBoxId]) || {};
  const form = document.getElementById('boxDetailsForm');
  const preview = document.getElementById('detailsBoxImagePreview');
  const removeLabel = document.getElementById('detailsRemoveImageLabel');
  const removeInput = document.getElementById('detailsRemoveImage');
  imageProcessingId++;
  optimizedBoxImage = null;
  const imagePath = normalizeBoxImagePath(details.box_content);

  form.reset();
  form.querySelector('[type="submit"]').disabled = false;
  if (boxImagePreviewUrl) URL.revokeObjectURL(boxImagePreviewUrl);
  boxImagePreviewUrl = null;
  document.getElementById('detailsBoxName').textContent = currentDetailsBoxId;
  document.getElementById('detailsError').textContent = '';
  document.getElementById('detailsError').style.display = 'none';
  preview.dataset.originalSrc = imagePath;
  if (imagePath) preview.src = imagePath;
  else preview.removeAttribute('src');
  preview.hidden = !imagePath;
  removeLabel.hidden = !imagePath;
  removeInput.checked = false;
  document.getElementById('boxDetailsDialog').showModal();
};

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('boxDetailsForm');
  if (!form) return;

  const input = document.getElementById('detailsBoxImage');
  const preview = document.getElementById('detailsBoxImagePreview');
  const removeInput = document.getElementById('detailsRemoveImage');
  const error = document.getElementById('detailsError');
  const submitButton = form.querySelector('[type="submit"]');

  input.addEventListener('change', async () => {
    const file = input.files?.[0];
    if (!file) return;
    const requestId = ++imageProcessingId;
    optimizedBoxImage = null;
    removeInput.checked = false;
    submitButton.disabled = false;
    if (boxImagePreviewUrl) URL.revokeObjectURL(boxImagePreviewUrl);
    boxImagePreviewUrl = null;
    restoreOriginalImagePreview(preview, removeInput);

    if (file.type && !SUPPORTED_BOX_IMAGE_TYPES.has(file.type)) {
      error.textContent = 'Choose a JPG, PNG, WebP or HEIC/HEIF image.';
      error.style.display = 'block';
      input.value = '';
      return;
    }
    submitButton.disabled = true;
    error.textContent = '';
    error.style.display = 'none';
    try {
      const optimizedImage = await optimizeBoxImage(file);
      if (requestId !== imageProcessingId) return;
      optimizedBoxImage = optimizedImage;
      boxImagePreviewUrl = URL.createObjectURL(optimizedImage);
      preview.src = boxImagePreviewUrl;
      preview.hidden = false;
    } catch (processingError) {
      if (requestId !== imageProcessingId) return;
      input.value = '';
      restoreOriginalImagePreview(preview, removeInput);
      error.textContent = processingError.message;
      error.style.display = 'block';
    } finally {
      if (requestId === imageProcessingId) submitButton.disabled = false;
    }
  });

  removeInput.addEventListener('change', () => {
    imageProcessingId++;
    optimizedBoxImage = null;
    submitButton.disabled = false;
    if (removeInput.checked) {
      input.value = '';
      if (boxImagePreviewUrl) URL.revokeObjectURL(boxImagePreviewUrl);
      boxImagePreviewUrl = null;
      const originalSrc = preview.dataset.originalSrc || '';
      if (originalSrc) preview.src = originalSrc;
      else preview.removeAttribute('src');
      preview.hidden = true;
    } else {
      const originalSrc = preview.dataset.originalSrc || '';
      if (originalSrc) preview.src = originalSrc;
      else preview.removeAttribute('src');
      preview.hidden = !originalSrc;
    }
  });

  document.getElementById('boxDetailsDialog').addEventListener('close', () => {
    imageProcessingId++;
    optimizedBoxImage = null;
    if (boxImagePreviewUrl) URL.revokeObjectURL(boxImagePreviewUrl);
    boxImagePreviewUrl = null;
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    error.textContent = '';
    error.style.display = 'none';
    if (input.files?.length && !optimizedBoxImage) {
      error.textContent = 'Please wait until the image is ready, then save again.';
      error.style.display = 'block';
      return;
    }
    const data = new FormData(form);
    if (optimizedBoxImage) {
      const extension = { 'image/webp': 'webp', 'image/jpeg': 'jpg', 'image/png': 'png' }[optimizedBoxImage.type];
      data.set('box_image', optimizedBoxImage, `locked-content.${extension}`);
    }
    data.set('saveBoxDetails', '1');
    data.set('boxId', currentDetailsBoxId);
    const csrfToken = window.remoteAccessConfig?.csrfToken;
    submitButton.disabled = true;

    try {
      if (!csrfToken) throw new Error('Could not verify the request. Please reload the page.');
      data.set('csrf_token', csrfToken);
      const response = await fetch(location.href, {
        method: 'POST',
        body: data,
        credentials: 'same-origin'
      });
      let result;
      try {
        result = await response.json();
      } catch {
        throw new Error('Server error (invalid response).');
      }
      if (!response.ok || !result.success) throw new Error(result.message || 'Save failed.');
      location.reload();
    } catch (saveError) {
      error.textContent = saveError.message;
      error.style.display = 'block';
    } finally {
      submitButton.disabled = false;
    }
  });
});
