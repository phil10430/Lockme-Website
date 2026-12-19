document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('userDetailsForm');
    const dialog = document.getElementById('userDetailsDialog');

    if (!form) return;

    const avatar = document.getElementById('userAvatar');
    const toggle = document.getElementById('profileVisibilityToggle');
    const hiddenInput = document.getElementById('profileVisibilityValue');
    const error = document.getElementById('userDetailsError');

    // ==========================================
    // HELPERS
    // ==========================================

    function showError(message) {
        if (!error) {
            alert(message);
            return;
        }
        error.textContent = message;
        error.style.display = 'block';
    }

    function clearError() {
        if (!error) return;
        error.style.display = 'none';
        error.textContent = '';
    }

    function closeDialog() {
        if (!dialog) return;
        try {
            if (dialog.matches(':popover-open')) {
                dialog.hidePopover();
            } else if (typeof dialog.close === 'function' && dialog.open) {
                dialog.close();
            }
        } catch (_) { /* ignorieren */ }
    }

    // ==========================================
    // PROFILE VISIBILITY
    // ==========================================

    function syncProfileVisibility() {
        if (!toggle || !hiddenInput) return;

        const visibility =
            window.profileVisibility === 'members_only'
                ? 'members_only'
                : 'private';

        toggle.value = visibility;
        hiddenInput.value = visibility;
    }

    // Gespeicherten Status beim Laden setzen
    syncProfileVisibility();

    // Beim Öffnen des Dialogs erneut synchronisieren
    dialog?.addEventListener('beforetoggle', (event) => {
        if (event.newState === 'open') {
            syncProfileVisibility();
        }
    });

    // Beim Umschalten nur den Formularwert ändern
    toggle?.addEventListener('change', () => {
        if (hiddenInput) {
            hiddenInput.value = toggle.value === 'members_only'
                ? 'members_only'
                : 'private';
        }
    });

    // ==========================================
    // AVATAR PREVIEW + AUTOMATIC DOWNSCALING
    // ==========================================

    const AVATAR_MAX_INPUT_BYTES = 60 * 1024 * 1024; // Originaldatei bis 60 MB
    const AVATAR_MAX_DIMENSION   = 512;              // längste Seite in px
    const AVATAR_QUALITY         = 0.85;

    async function downscaleImage(file) {
        let bitmap;

        try {
            // Maße ermitteln
            const probe = await createImageBitmap(file);
            const scale = Math.min(1, AVATAR_MAX_DIMENSION / Math.max(probe.width, probe.height));
            const w = Math.max(1, Math.round(probe.width * scale));
            const h = Math.max(1, Math.round(probe.height * scale));
            probe.close?.();

            // Direkt in Zielgröße dekodieren (spart Speicher)
            bitmap = await createImageBitmap(file, {
                resizeWidth: w,
                resizeHeight: h,
                resizeQuality: 'high',
                imageOrientation: 'from-image'
            });
        } catch {
            // Fallback für ältere Browser
            bitmap = await loadViaImgElement(file);
        }

        const canvas = document.createElement('canvas');
        canvas.width = bitmap.width;
        canvas.height = bitmap.height;

        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';               // JPEG kennt keine Transparenz
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        bitmap.close?.();

        const blob = await new Promise((resolve) =>
            canvas.toBlob(resolve, 'image/jpeg', AVATAR_QUALITY)
        );
        if (!blob) throw new Error('Could not process image.');

        const baseName = file.name.replace(/\.[^.]+$/, '') || 'avatar';
        return new File([blob], `${baseName}.jpg`, { type: 'image/jpeg' });
    }

    function loadViaImgElement(file) {
        return new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => {
                URL.revokeObjectURL(url);
                const scale = Math.min(1, AVATAR_MAX_DIMENSION / Math.max(img.naturalWidth, img.naturalHeight));
                const c = document.createElement('canvas');
                c.width = Math.max(1, Math.round(img.naturalWidth * scale));
                c.height = Math.max(1, Math.round(img.naturalHeight * scale));
                c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
                resolve(c); // Canvas hat width/height und lässt sich zeichnen
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                reject(new Error('Image load failed'));
            };
            img.src = url;
        });
    }

    let avatarProcessing = null; // Promise, damit Save auf die Verkleinerung wartet

    avatar?.addEventListener('change', function () {
        const input = this;
        const file = input.files?.[0];
        if (!file) return;

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Only JPG, PNG or WebP images are allowed.');
            input.value = '';
            return;
        }

        if (file.size > AVATAR_MAX_INPUT_BYTES) {
            alert('Image is too large (max. 60 MB).');
            input.value = '';
            return;
        }

        const submitBtn = form.querySelector('[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        avatarProcessing = (async () => {
            try {
                const resized = await downscaleImage(file);

                // Verkleinerte Datei ins Input setzen, damit FormData sie mitsendet
                const dt = new DataTransfer();
                dt.items.add(resized);
                input.files = dt.files;

                const preview = document.getElementById('userAvatarPreview');
                if (preview) {
                    if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
                    const url = URL.createObjectURL(resized);
                    preview.dataset.objectUrl = url;
                    preview.src = url;
                    preview.style.display = 'block';
                }
            } catch (e) {
                console.error(e);
                alert('Could not process the image. Please try another file.');
                input.value = '';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                avatarProcessing = null;
            }
        })();
    });

    // ==========================================
    // SAVE PROFILE
    // ==========================================

    form.addEventListener('submit', async (ev) => {
        ev.preventDefault();

        clearError();

        // Warten, bis die Bildverkleinerung fertig ist
        if (avatarProcessing) await avatarProcessing;

        // Sichtbarkeit vor dem Speichern synchronisieren
        if (toggle && hiddenInput) {
            hiddenInput.value = toggle.value === 'members_only'
                ? 'members_only'
                : 'private';
        }

        const data = new FormData(form);
        data.set('saveUserDetails', '1');

        const button = form.querySelector('[type="submit"]');

        if (button) {
            button.disabled = true;
        }

        try {
            const res = await fetch(location.href, {
                method: 'POST',
                body: data,
                credentials: 'same-origin'
            });

            let result;
            try {
                result = await res.json();
            } catch {
                throw new Error('Server error (invalid response). Upload may be too large.');
            }

            if (!res.ok || !result.success) {
                throw new Error(result.message || 'Save failed.');
            }

            // Gespeicherten Status übernehmen
            window.profileVisibility = hiddenInput?.value || 'private';

            // Dialog schließen und Seite neu laden:
            // - Badge, Username und Avatar werden aktualisiert
            closeDialog();
            location.reload();

        } catch (e) {
            showError(e.message);
        } finally {
            if (button) {
                button.disabled = false;
            }
        }
    });

    // ==========================================
    // CANCEL / CLOSE
    // ==========================================

    dialog?.addEventListener('close', () => {
        // Nicht gespeicherte Änderungen am Toggle verwerfen
        syncProfileVisibility();
    });
});