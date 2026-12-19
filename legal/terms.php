<?php
$noindex = true;
$pageTitle = 'Terms of Use – LockMeBox';
require_once __DIR__ . '/../includes/legal_controller.php';
require_once __DIR__ . '/../templates/header.php';
$termsDate = defined('LEGAL_TERMS_DATE') ? LEGAL_TERMS_DATE : LEGAL_POLICY_DATE;
?>

<div class="card-legal">
    <div class="card-body">
        <h1>Terms of Use</h1>
        <p><em>Last updated: <?= htmlspecialchars($termsDate, ENT_QUOTES, 'UTF-8') ?></em></p>

        <h2>1. Scope</h2>
        <p>
            These Terms of Use govern access to and use of the LockMeBox platform, including the website, the
            community, the Control Center and the mobile apps (iOS and Android), provided by KinkyStuffMade.
        </p>
        <p>
            They do not govern the purchase of products in the webshop, which is subject to separate terms.
        </p>

        <h2>2. Provider</h2>
        <p>
            <?= legalControllerAddressHtml() ?><br>
            E-mail: <?= legalContactEmailLink() ?>
        </p>

        <h2>3. Service Description</h2>
        <p>
            We provide a platform that lets users connect to and control compatible devices (e.g. Bluetooth-enabled
            LockMeBox hardware), share the status of their device, create an optional members-only profile, and give other
            users remote access to their device. Some features require an account, some require a Pro subscription.
        </p>

        <h2>4. Eligibility (18+)</h2>
        <p>
            You must be at least 18 years old to create an account and use the platform. By registering you confirm
            that you are an adult. We may request proof of age and may suspend or delete accounts if the age
            requirement is not met or the information you provided is false.
        </p>

        <h2>5. User Account</h2>
        <ul>
            <li>You must provide accurate information and keep it up to date.</li>
            <li>Keep your login credentials confidential and do not share your account.</li>
            <li>You are responsible for all activities under your account.</li>
            <li>Notify us without delay if you suspect unauthorized access.</li>
            <li>You can delete your account at any time in your profile settings.</li>
        </ul>

        <h2>6. Community and Members-Only Profiles</h2>
        <p>
            New profiles are members-only by default. Existing private profiles may be switched to members-only, after
            which the visibility setting cannot be changed back. Members-only profile information is visible only to
            logged-in members, as described in our <a href="/legal/privacy.php">Privacy Policy</a>.
        </p>
        <p>
            You are responsible for the content you post (profile picture, texts, links). You grant us a
            non-exclusive, worldwide, revocable right to store and display this content on the platform for as long as
            your profile is visible to members. The right ends when you remove the content or delete your account.
        </p>
        <p>You must not post or do any of the following:</p>
        <ul>
            <li>Content showing or involving persons under 18, or content that sexualizes minors</li>
            <li>Images, texts or data of other persons without their consent, including personal contact details</li>
            <li>Unlawful, violent, discriminatory, hateful or harassing content</li>
            <li>Pressure, coercion, threats or blackmail against other users</li>
            <li>Impersonation, false identities or misleading information</li>
            <li>Advertising, spam or links to harmful or illegal sites</li>
            <li>Content that infringes the rights of third parties</li>
        </ul>

        <h2>7. Remote Access and Keyholding</h2>
        <p>
            You can grant other registered users remote access to your box. A keyholder can then see the status of
            your box and, while your app is active, signed in and Pro is active, send control commands such as
            locking and unlocking.
        </p>
        <ul>
            <li>Grant access only to people you know and trust. We do not verify the identity or intentions of users.</li>
            <li>You can revoke remote access at any time in your profile. Revoking takes effect immediately for new commands.</li>
            <li>Any lock or unlock is carried out voluntarily and at your own responsibility. Everything that happens
                between users is a matter between those users.</li>
            <li>Keyholders must respect the agreements and limits of the lockee, and must not use access against the lockee's will.</li>
            <li>Remote control depends on internet connection, the app and the device. It can fail or be delayed.</li>
        </ul>

        <h2>8. Safety</h2>
        <p>
            The device must be used responsibly. We recommend that you always keep a way to open the device in an emergency
            (for example the emergency procedure described in the product documentation), never lock the device
            when you are impaired or unwell, and never rely on remote control or the app as the only way to open the device.
            Use of the device and the platform is at your own risk. Do not use the device in situations where a failure
            could endanger you or others.
        </p>

        <h2>9. Permitted Use</h2>
        <ul>
            <li>No misuse or abuse of the platform or its interfaces</li>
            <li>No attempts to bypass security, access other accounts or devices, or interfere with the functionality</li>
            <li>No automated scraping of profiles or data</li>
            <li>No unlawful use of the service</li>
        </ul>

        <h2>10. Reporting, Moderation and Suspension</h2>
        <p>
            If you notice content or behavior that violates these Terms, tell us at <?= legalContactEmailLink() ?>.
            We may remove content, set profiles to private, suspend or delete accounts if these Terms are violated or
            if required by law. Where reasonable we inform you beforehand and give you the chance to respond. Your
            statutory rights remain unaffected.
        </p>

        <h2>11. Availability</h2>
        <p>
            We strive for high availability but do not guarantee uninterrupted or error-free operation. Maintenance,
            technical problems and third-party services (hosting, app stores, connectivity) can limit availability.
        </p>

        <h2>12. Device Functionality</h2>
        <p>
            Device performance depends on external factors such as hardware condition, battery level, connectivity,
            environment and proper usage. We do not guarantee compatibility with all devices or environments.
        </p>

        <h2>13. Liability</h2>
        <p>
            We are liable without limitation for intent and gross negligence, for injury to life, body or health,
            and under the Product Liability Act.
        </p>
        <p>
            In cases of slight negligence we are only liable for the breach of essential contractual obligations
            (cardinal obligations), and limited to foreseeable, typical damages.
        </p>
        <p>
            We are not responsible for content posted by users or for actions of users towards each other, including
            actions of keyholders. Mandatory statutory liability remains unaffected.
        </p>

        <h2>14. Data Protection</h2>
        <p>
            Information on how personal data is processed can be found in our <a href="/legal/privacy.php">Privacy Policy</a>.
        </p>

        <h2>15. Subscriptions and Auto-Renewal (iOS and Android Apps)</h2>
        <p>If you subscribe to the Pro service via the iOS or Android app, the following applies:</p>
        <ul>
            <li><strong>Renewal:</strong> The subscription renews automatically at the end of each billing period (yearly) unless you cancel before the renewal date.</li>
            <li><strong>Free trial:</strong> We offer a 14-day free trial. If you do not cancel before the trial ends, the subscription renews and you are charged the subscription price.</li>
            <li><strong>Price:</strong> The current price is shown before you complete your purchase.</li>
            <li><strong>Payment:</strong> Payment is processed by Apple or Google. Their terms apply in addition.</li>
        </ul>

        <h2>16. Cancellation and Management</h2>
        <ul>
            <li><strong>iOS:</strong> Settings → [Your Name] → Subscriptions → select the subscription → Cancel Subscription.</li>
            <li><strong>Android:</strong> Google Play → Profile icon → Payments &amp; subscriptions → Subscriptions → select the subscription → Cancel.</li>
        </ul>
        <p>
            Cancellation takes effect at the end of the current billing period. You keep access until then.
            After expiry your account reverts to the free plan. Deleting your account does not cancel a store
            subscription, please cancel it in the store.
        </p>

        <h2>17. Refunds</h2>
        <p>
            Refunds for purchases in the App Store or Google Play are handled by Apple or Google according to their
            refund policies: <a href="https://support.apple.com/contact" target="_blank" rel="noopener">support.apple.com/contact</a>
            and <a href="https://support.google.com/googleplay" target="_blank" rel="noopener">support.google.com/googleplay</a>.
            Statutory rights of consumers remain unaffected.
        </p>

        <h2>18. Changes to the Service and to these Terms</h2>
        <p>
            We may change or discontinue parts of the service if this is reasonable for users. We may change these
            Terms or the subscription terms with reasonable prior notice (for example by e-mail or in the app).
            If you do not object within the notice period and continue to use the service, the changes apply. We
            will point this out in the notice. Changes that affect the main obligations of the contract require your consent.
        </p>

        <h2>19. Applicable Law and Dispute Resolution</h2>
        <p>
            These Terms are governed by the laws of the Federal Republic of Germany. If you are a consumer in the
            European Union, mandatory consumer protection laws of your country of residence remain unaffected.
        </p>
        <p>
            We are neither willing nor obliged to participate in dispute resolution proceedings before a consumer
            arbitration board.
        </p>

        <h2>20. Contact</h2>
        <p>E-mail: <?= legalContactEmailLink() ?></p>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>