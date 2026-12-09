<?php
$noindex = true;
$pageTitle = 'Imprint – LockMeBox';
require_once __DIR__ . '/../includes/legal_controller.php';
require_once __DIR__ . '/../templates/header.php';

$i = defined('LEGAL_IMPRINT') ? LEGAL_IMPRINT : [
    'site' => 'lockmebox.com',
    'legal_form' => '',
    'represented_by' => '',
    'register_court' => '',
    'register_number' => '',
    'vat_id' => '',
    'phone' => '',
    'responsible_content' => '',
];
$e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>

<div class="card-legal">
    <div class="card-body">

        <h1>Imprint</h1>
        <p>Information pursuant to § 5 DDG (Digitale-Dienste-Gesetz)</p>
        <p><strong><?= $e($i['site']) ?></strong></p>

        <h2>Provider</h2>
        <p>
            <?= legalControllerAddressHtml() ?>
            <?php if ($i['legal_form'] !== ''): ?><br><?= $e($i['legal_form']) ?><?php endif; ?>
        </p>

        <?php if ($i['represented_by'] !== ''): ?>
            <p>Represented by: <?= $e($i['represented_by']) ?></p>
        <?php endif; ?>

        <h2>Contact</h2>
        <p>
            E-mail: <?= legalContactEmailLink() ?>
            <?php if ($i['phone'] !== ''): ?><br>Phone: <?= $e($i['phone']) ?><?php endif; ?>
        </p>

        <?php if ($i['register_court'] !== '' || $i['register_number'] !== ''): ?>
            <h2>Commercial Register</h2>
            <p>
                <?php if ($i['register_court'] !== ''): ?>Register court: <?= $e($i['register_court']) ?><br><?php endif; ?>
                <?php if ($i['register_number'] !== ''): ?>Registration number: <?= $e($i['register_number']) ?><?php endif; ?>
            </p>
        <?php endif; ?>

        <?php if ($i['vat_id'] !== ''): ?>
            <h2>VAT</h2>
            <p>VAT identification number pursuant to § 27a of the German VAT Act: <?= $e($i['vat_id']) ?></p>
        <?php endif; ?>

        <?php if ($i['responsible_content'] !== ''): ?>
            <h2>Responsible for content</h2>
            <p>Pursuant to § 18 (2) MStV: <?= $e($i['responsible_content']) ?></p>
        <?php endif; ?>

        <h2>Consumer Dispute Resolution</h2>
        <p>
            We are neither willing nor obliged to participate in dispute resolution proceedings before a consumer
            arbitration board.
        </p>

        <h2>Liability for Links</h2>
        <p>
            Our website contains links to external third-party websites, over whose content we have no influence.
            We therefore cannot accept any liability for this external content. The respective provider or operator
            of the linked pages is always responsible for their content.
        </p>

        <h2>User Content</h2>
        <p>
            Profiles and texts of users are their own content. If you notice unlawful content, please tell us at
            <?= legalContactEmailLink() ?>. We will review and remove it where required.
        </p>

    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>