window.openProfileShareDialog = function () {
    const url = new URL(window.profileShareUrl, location.origin).href;
    const name = window.profileShareName || 'My';
    const text = 'View ' + name + '\'s LockMeBox profile';

    document.getElementById('shareDialogTitle').textContent = 'Share ' + name + '\'s profile';
    document.getElementById('shareLinkInput').value = url;
    document.getElementById('shareCopiedMsg').style.display = 'none';
    document.getElementById('sharePublicWarning').style.display =
        window.profileVisibility === 'public' ? 'none' : 'block';

    document.getElementById('shareTwitterLink').href =
        'https://twitter.com/intent/tweet?text=' + encodeURIComponent(text) + '&url=' + encodeURIComponent(url);
    document.getElementById('shareBlueskyLink').href =
        'https://bsky.app/intent/compose?text=' + encodeURIComponent(text + ' ' + url);

    document.getElementById('shareDialog').showModal();
};

window.copyTextToClipboard = async function (text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        try {
            await navigator.clipboard.writeText(text);
            return;
        } catch (error) {
            // Fall back to the selection-based copy path when clipboard permissions are unavailable.
        }
    }

    const input = document.createElement('textarea');
    input.value = text;
    input.style.position = 'fixed';
    input.style.left = '-9999px';
    input.style.opacity = '0';
    document.body.appendChild(input);
    input.focus();
    input.select();
    const copied = document.execCommand('copy');
    input.remove();
    if (!copied) throw new Error('Clipboard copy was rejected.');
};

window.copyShareLink = async function () {
    const input = document.getElementById('shareLinkInput');
    const message = document.getElementById('shareCopiedMsg');

    try {
        await window.copyTextToClipboard(input.value);
        message.textContent = 'Link copied.';
    } catch (error) {
        message.textContent = 'Could not copy the link. Select and copy the URL above.';
    }
    message.style.display = 'block';
    setTimeout(function () { message.style.display = 'none'; }, 3000);
};
