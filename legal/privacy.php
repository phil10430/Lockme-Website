<?php
$noindex = true;
$pageTitle = 'Privacy Policy – LockMeBox';
require_once __DIR__ . '/../includes/legal_controller.php';
require_once __DIR__ . '/../templates/header.php';
?>

<div class="card-legal">
    <div class="card-body">

        <h1>Privacy Policy</h1>
        <p><em>Last updated: <?= htmlspecialchars(LEGAL_POLICY_DATE, ENT_QUOTES, 'UTF-8') ?></em></p>

        <h2>1. General Information</h2>
        <p>
            This Privacy Policy explains how we collect, use and protect personal data when you use our website,
            our community, our device control platform ("Control Center"), our mobile apps (iOS and Android) and
            our webshop, in accordance with the General Data Protection Regulation (GDPR).
        </p>
        <p>
            You must be at least 18 years old to create an account. The platform is intended for adults only.
        </p>

        <h2>2. Data Controller</h2>
        <p>
            <?= legalControllerAddressHtml() ?><br>
            E-mail: <?= legalContactEmailLink() ?>
        </p>
        <p>
            The Data Controller is the natural or legal person who determines the purposes and means of
            processing personal data.
        </p>

        <h2>3. Hosting and Server Logs</h2>
        <p>
            Our website and services are hosted by <strong>Hostinger International Ltd.</strong>, which processes
            personal data on our behalf as a data processor under Art. 28 GDPR on the basis of a data processing
            agreement. Data may be stored on servers within the European Economic Area (EEA). If data is
            transferred outside the EEA, appropriate safeguards such as Standard Contractual Clauses (SCC) apply.
        </p>
        <p>
            When you visit our website, the server automatically records technical data in log files: IP address,
            date and time, requested page, browser type and operating system. This is necessary to deliver the
            website and to ensure security (Art. 6(1)(f) GDPR). Log data is deleted or anonymized after a short
            period unless needed to investigate security incidents.
        </p>

        <h2>4. Data We Collect</h2>

        <h3>a) Account data</h3>
        <ul>
            <li>E-mail address, username and password (stored only as a hash)</li>
            <li>For website registrations, your confirmation that you are at least 18, together with the time you accepted the Privacy Policy and Terms and the accepted policy version</li>
            <li>Registration date, login status and, where relevant, Pro subscription status</li>
        </ul>

        <h3>b) Profile data (optional)</h3>
        <ul>
            <li>Profile picture, optional date of birth (your age may be shown if your profile is public), headline, "About me" text</li>
            <li>Country and city, pronouns, languages</li>
            <li>Role (e.g. lockee, keyholder, switch), what you are looking for, relationship status,
                availability as remote keyholder, experience level, interests</li>
            <li>Links to your social media profiles (X, Instagram, Bluesky)</li>
            <li>Profile visibility setting (private, members-only or public)</li>
            <li>Consent records for sensitive profile information and public publication, including their timestamps and consent text version</li>
        </ul>
        <p>All profile fields are voluntary. You decide what you fill in.</p>

        <h3>c) Device and lock data</h3>
        <ul>
            <li>Box ID and the link between your account and your LockMeBox</li>
            <li>Lock status, time of locking and opening, selected protection level (timer, password), remaining time,
                history of locking and unlocking events</li>
            <li>Technical device data: firmware and hardware version, usage statistics (e.g. runtime, switch cycles)</li>
            <li>Box details you enter (e.g. what the key is for) and the keyholder assigned to a lock</li>
            <li>Remote access permissions you grant to other users, and commands sent to your box through the Control Center</li>
        </ul>
        <p>
            Passwords you set for locking are processed to operate the device. Please do not reuse passwords from other services.
        </p>

        <h3>d) App data</h3>
        <ul>
            <li>Bluetooth connection data between the app and your box</li>
            <li>App status (active, signed in) so that remote control can work</li>
            <li>Login credentials stored locally on your device to keep you signed in</li>
            <li>Subscription information: purchase token, platform (Apple or Google) and product ID</li>
        </ul>

        <h3>e) Order data (webshop)</h3>
        <ul>
            <li>Name, billing and shipping address, order history</li>
            <li>Payment details, which are processed by our payment providers</li>
        </ul>

        <h3>f) Communication</h3>
        <ul>
            <li>Content of messages you send us by e-mail</li>
        </ul>

        <h2>5. Purposes and Legal Bases</h2>
        <ul>
            <li><strong>Providing the platform, accounts, device control and apps</strong> – Art. 6(1)(b) GDPR (performance of a contract)</li>
            <li><strong>Processing orders and payments</strong> – Art. 6(1)(b) GDPR; tax retention duties under Art. 6(1)(c) GDPR</li>
            <li><strong>Age verification</strong> – Art. 6(1)(f) GDPR (our interest in keeping the platform adults-only)</li>
            <li><strong>Security, abuse and fraud prevention, server logs</strong> – Art. 6(1)(f) GDPR</li>
            <li><strong>Optional profile content and community features</strong> – Art. 6(1)(a) and Art. 9(2)(a) GDPR (consent, see sections 6 and 7)</li>
            <li><strong>Optional cookies or tracking, if used</strong> – Art. 6(1)(a) GDPR</li>
        </ul>

        <h2>6. Special Categories of Personal Data</h2>
        <p>
            Information about your role, interests, relationship form, preferences and your use of the device can
            allow conclusions about your sex life or sexual orientation. This is a special category of personal data
            under Art. 9 GDPR.
        </p>
        <p>
            We process such data only if you give us your <strong>explicit consent</strong> (Art. 9(2)(a) GDPR),
            through a separate checkbox when you save profile information or confirm that you want to make your profile public.
            The time and version of this consent are recorded. Providing profile information is entirely voluntary.
            Using the device itself does not require you to fill in any profile field.
        </p>
        <p>
            You can withdraw consent to sensitive profile information at any time with effect for the future by removing
            that information from your profile or deleting your account. You can withdraw consent to public publication
            by setting your profile to private; the recorded public-consent timestamp is then cleared. Withdrawal does not
            affect the lawfulness of processing carried out before the withdrawal.
        </p>

        <h2>7. Public Profiles and Community</h2>
        <p>
            Your profile is <strong>private by default</strong>. If you switch your profile to <strong>public</strong>,
            the following information can be seen by <strong>anyone</strong> who visits the community page or opens a
            link to your profile, including people without an account and search engines:
        </p>
        <ul>
            <li>Username, profile picture, age (not your date of birth), country and city</li>
            <li>Headline, "About me" text, role, preferences, interests and languages</li>
            <li>Links to your social media profiles</li>
            <li>Whether your box is currently locked and for how long; box content is shown only while the box is locked,
                the keyholder of the lock (if that keyholder has a public profile, with a link to it),
                and the history of your locking events</li>
            <li>Whether you are a Pro member</li>
        </ul>
        <p>
            Before making your profile public, you must confirm a separate consent checkbox for publication (Art. 6(1)(a)
            and Art. 9(2)(a) GDPR). The time of publication consent is recorded. You can set your profile back to private
            at any time in your profile settings, which clears that timestamp. After that, your data is no
            longer shown on the community page. Copies that others have already made, and previews cached by
            third-party services, are outside our control.
        </p>
        <p>
            Please consider carefully what you publish. Do not include contact details, your full name or your
            address in free-text fields.
        </p>

        <h2>8. Remote Access and Other Users</h2>
        <p>
            If you grant another user remote access to your box, that user can see its status and, while your app is
            active, signed in and Pro is active, can send control commands (e.g. lock or unlock). The username of the
            person who locks your box is stored as the keyholder of that lock. You can revoke remote access at any
            time. Only grant access to people you trust.
        </p>

        <h2>9. Recipients of Data</h2>
        <ul>
            <li>Hosting provider (Hostinger International Ltd.)</li>
            <li>Payment service providers and shipping providers (webshop)</li>
            <li>Apple and Google, if you purchase or manage a subscription or install our app. They process data
                as independent controllers under their own privacy policies.</li>
            <li>E-mail service provider, if we send you system e-mails (e.g. registration, password reset)</li>
            <li>IT and infrastructure service providers acting on our behalf</li>
            <li>Other users and the public, to the extent described in sections 7 and 8</li>
        </ul>
        <p>We do not sell personal data.</p>

        <h2>10. International Data Transfers</h2>
        <p>
            If personal data is transferred outside the EEA, this happens only in compliance with GDPR, in particular
            on the basis of an adequacy decision or Standard Contractual Clauses (SCC) approved by the European Commission.
        </p>

        <h2>11. Cookies and External Resources</h2>
        <p>
            We use a <strong>session cookie</strong> that is technically necessary to keep you signed in. It does not
            track you and is deleted when the session ends or on logout (Section 25 TDDDG, Art. 6(1)(f) GDPR).
        </p>
        <p>
            Our website loads some software libraries and icon fonts from third-party servers (content delivery
            networks of jQuery, Google, jsDelivr, MaxCDN/BootstrapCDN and cdnjs). When your browser loads these
            files, your IP address is transmitted to these providers, who may be located outside the EEA. We use
            them to deliver the website efficiently (Art. 6(1)(f) GDPR).
        </p>
        <p>
            We currently do not use advertising or analytics cookies on this website. If this changes, we will
            ask for your consent beforehand.
        </p>

        <h2>12. Data Retention and Deletion</h2>
        <ul>
            <li><strong>Account, profile and lock data:</strong> stored until you delete your account.</li>
            <li><strong>Order data:</strong> stored according to legal retention periods (6–10 years under German tax and commercial law).</li>
            <li><strong>Server logs:</strong> stored for a short period only.</li>
            <li><strong>Pending or revoked remote access entries:</strong> deleted with the account.</li>
        </ul>
        <p>
            You can delete your account yourself at any time in your profile settings ("Delete Account"). This permanently
            deletes your account, profile data and profile picture, removes box assignments and permissions, and clears
            keyholder references to your account. Lock history contains box IDs rather than user IDs; removing the
            account-to-box assignment anonymizes its link to you. Order data may be retained where the law requires it.
        </p>
        <p>
            You can also request deletion by e-mail: <?= legalContactEmailLink() ?>.
        </p>

        <h2>13. Your Rights</h2>
        <ul>
            <li>Right of access (Art. 15 GDPR)</li>
            <li>Right to rectification (Art. 16 GDPR)</li>
            <li>Right to erasure (Art. 17 GDPR)</li>
            <li>Right to restriction of processing (Art. 18 GDPR)</li>
            <li>Right to data portability (Art. 20 GDPR)</li>
            <li>Right to object to processing based on legitimate interests (Art. 21 GDPR)</li>
            <li>Right to withdraw consent at any time (Art. 7(3) GDPR)</li>
        </ul>
        <p>To exercise your rights, contact us at <?= legalContactEmailLink() ?>.</p>

        <h2>14. Right to Lodge a Complaint</h2>
        <p>
            You have the right to lodge a complaint with a supervisory authority, in particular in the EU Member State
            of your residence, place of work or the place of the alleged infringement. The authority responsible for us is:
            <?= htmlspecialchars(LEGAL_AUTHORITY['name'], ENT_QUOTES, 'UTF-8') ?>,
            <a href="<?= htmlspecialchars(LEGAL_AUTHORITY['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
                <?= htmlspecialchars(LEGAL_AUTHORITY['url'], ENT_QUOTES, 'UTF-8') ?></a>.
        </p>

        <h2>15. Provision of Data</h2>
        <p>
            Account data and, for purchases, order data are required to conclude and perform a contract. Without it
            we cannot provide these services. Profile data is voluntary.
        </p>

        <h2>16. Automated Decision-Making</h2>
        <p>
            We do not use automated decision-making or profiling within the meaning of Art. 22 GDPR.
        </p>

        <h2>17. Security</h2>
        <p>
            We use appropriate technical and organizational measures, including encrypted transmission (HTTPS) and
            hashed passwords, to protect personal data against loss, misuse and unauthorized access. No system is
            completely secure, so please use a strong, unique password.
        </p>

        <h2>18. Changes to This Privacy Policy</h2>
        <p>
            We may update this policy to reflect legal or technical changes. The current version is always available
            on this page. For material changes affecting your consent we will ask you again where required.
        </p>

        <h2>19. Contact</h2>
        <p>
            For questions about this Privacy Policy or data protection, contact us at
            <?= legalContactEmailLink() ?>.
        </p>

    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>