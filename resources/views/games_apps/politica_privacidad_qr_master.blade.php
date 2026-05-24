<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Terms and Conditions - QR Master</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href={{ asset("img/qr_master_logo.png") }} />
    <style>
        :root {
            --primary: #00E5FF;
            --primary-dark: #0D1826;
            --dark: #000000;
            --white: #FFFFFF;
            --secondary-color: #07598C;
            --secondary: #7C3AED;
            --blue-secondary: #2A24BF;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left, #0f2a3f, var(--primary-dark));
            color: var(--white);
            line-height: 1.6;
            padding: 24px 16px 48px;
        }

        .page {
            max-width: 860px;
            margin: 0 auto;
            background: rgba(13, 24, 38, 0.92);
            border-radius: 16px;
            border: 1px solid rgba(0, 229, 255, 0.28);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.55);
            padding: 24px;
        }

        header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        h1 {
            font-size: 1.7rem;
            margin-bottom: 4px;
            color: var(--primary);
        }

        .subtitle {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.65);
        }

        h2 {
            font-size: 1.2rem;
            margin: 22px 0 8px;
            color: var(--primary);
        }

        h3 {
            font-size: 1rem;
            margin: 18px 0 6px;
            color: var(--secondary);
        }

        p {
            margin-bottom: 10px;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.88);
        }

        ul {
            margin: 6px 0 12px 20px;
            font-size: 0.94rem;
        }

        li {
            margin-bottom: 6px;
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .tag {
            display: inline-block;
            padding: 2px 8px;
            font-size: 0.75rem;
            border-radius: 999px;
            background: rgba(0, 229, 255, 0.08);
            border: 1px solid rgba(0, 229, 255, 0.45);
            color: var(--primary);
            margin-top: 4px;
        }

        .highlight-box {
            margin-top: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.12), rgba(42, 36, 191, 0.18));
            border: 1px solid rgba(124, 58, 237, 0.4);
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.9);
        }

        @media (max-width: 600px) {
            .page {
                padding: 18px 14px;
            }

            h1 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>

<body>
    <main class="page">
        <header>
            <h1>Terms and Conditions of Use</h1>
            <p class="subtitle">
                Application <strong>QR Master</strong><br />
                Last updated: November 22, 2025
            </p>
            <span class="tag">Please read before using the app</span>
        </header>

        <section>
            <h2>1. Acceptance of the Terms</h2>
            <p>
                By downloading, installing, or using the <strong>QR Master</strong> application (“the App”),
                you agree to be bound by these Terms and Conditions of Use (“Terms”). If you do not agree with
                any part of these Terms, please do not use the App.
            </p>
        </section>

        <section>
            <h2>2. Description of the Service</h2>
            <p>
                QR Master mainly allows you to:
            </p>
            <ul>
                <li>Create QR codes in different formats (for example: text, links, location, etc.).</li>
                <li>Scan QR codes using your device’s camera.</li>
                <li>Store a local history of created and scanned codes for later reference.</li>
            </ul>
            <p>
                The exact functionality may be extended or modified in future versions of the App.
            </p>
        </section>

        <section>
            <h2>3. Local Storage and Privacy</h2>
            <p>
                To prioritize your privacy and give you better control over your data, all relevant information
                (such as the history of created or scanned codes) is stored <strong>locally on your device</strong>.
                We do not use this information to build profiles in the cloud or automatically transmit it to
                external servers controlled by us.
            </p>
            <p>
                However, you are responsible for the physical security of your device and any backups you create
                (for example, system-level cloud backups).
            </p>
            <p>
                QR Master does not directly access sensitive personal data such as contacts, photos, or files
                unless you explicitly authorize it for a specific feature (e.g., access to the camera).
            </p>
        </section>

        <section>
            <h2>4. Device Permissions</h2>
            <p>The App may request the following permissions:</p>
            <ul>
                <li>
                    <strong>Camera:</strong> required to scan QR codes.
                </li>
                <li>
                    <strong>Storage / local data:</strong> to save the history of created or scanned codes.
                </li>
                <li>
                    <strong>Location (optional):</strong> only when you want to create or use QR codes related
                    to location. Location data is also handled locally and is not sent to our servers.
                </li>
            </ul>
            <p>
                By using the App, you agree to grant these permissions when necessary.
                You can revoke them at any time from your device settings, although this may limit some features.
            </p>
        </section>

        <section>
            <h2>5. Advertising and Revenue</h2>
            <p>
                To maintain and continue developing QR Master, the App displays third-party advertisements
                (for example, through Google AdMob or other ad providers).
            </p>
            <p>
                These third-party services may use device identifiers or cookies to deliver relevant ads.
                Such processing is governed by each provider’s own privacy policy, which is independent of QR Master.
            </p>
            <p>
                When available, the App may offer paid options or subscriptions to remove or reduce advertising.
                The conditions of any purchase or subscription will be clearly displayed in the app store
                or within the App.
            </p>
        </section>

        <section>
            <h2>6. Permitted Use and User Responsibilities</h2>
            <p>You agree to use QR Master responsibly and in accordance with applicable law. In particular, you must not:</p>
            <ul>
                <li>Create, scan, or share QR codes used for illegal or fraudulent activities.</li>
                <li>Use the App to distribute malware, phishing content, abusive material, or content that infringes
                    the rights of others.</li>
                <li>Attempt to decompile, modify, or reverse engineer the App.</li>
            </ul>
            <p>
                You are solely responsible for the content you encode or access through the App.
                QR Master does not verify or guarantee the safety of links or data contained in QR codes.
            </p>
        </section>

        <section>
            <h2>7. History and Data Deletion</h2>
            <p>
                QR Master provides features to manage your local history (for example, deleting individual entries
                or removing all information stored in the App).
            </p>
            <p>
                When you use these features, the data is deleted from the App’s local storage on your device.
                This action may be irreversible, and you are responsible for ensuring that you really
                want to delete the data before confirming.
            </p>
        </section>

        <section>
            <h2>8. Intellectual Property</h2>
            <p>
                The App, its visual design, logos, icons, source code, and related elements are the property
                of the QR Master developer or are used under license. Reproduction, copying, or distribution
                without prior written authorization is prohibited.
            </p>
            <p>
                The content you generate using the App (for example, text or links encoded in QR codes)
                remains your responsibility and property, unless it infringes the rights of third parties.
            </p>
        </section>

        <section>
            <h2>9. Limitation of Liability</h2>
            <p>
                QR Master is provided “as is”, without any kind of warranty, express or implied.
                We do not warrant that the App will be error-free, uninterrupted, or free from vulnerabilities.
            </p>
            <p>
                To the maximum extent permitted by applicable law, the QR Master developer will not be liable
                for any direct, indirect, incidental, special, or consequential damages arising from the use
                or inability to use the App, including loss of data, device failures, or damages caused by
                opening external links contained in QR codes.
            </p>
        </section>

        <section>
            <h2>10. Changes and Updates</h2>
            <p>
                We reserve the right to update or modify these Terms and the functionality of the App at any time.
                When significant changes are made, we will try to notify you through the App itself
                or via the app store where QR Master is distributed.
            </p>
            <p>
                Your continued use of QR Master after such changes are published constitutes acceptance
                of the updated Terms.
            </p>
        </section>

        <section>
            <h2>11. Termination of Use</h2>
            <p>
                You may stop using QR Master at any time by uninstalling the App.
                Likewise, we reserve the right to suspend or terminate access to the App for users
                who seriously violate these Terms or misuse the service.
            </p>
        </section>

        <section>
            <h2>12. Governing Law</h2>
            <p>
                These Terms will be governed by and construed in accordance with the laws of the country or region
                where the developer of the App is established, without prejudice to any mandatory consumer
                protection rules that apply in your country of residence.
            </p>
        </section>

        <section>
            <h2>13. Contact</h2>
            <p>
                If you have any questions, comments, or requests related to these Terms or to the App,
                you can contact us by email at:
                <a href="mailto:u6081997752@gmail.com">u6081997752@gmail.com</a>
            </p>

        </section>
    </main>
</body>

</html>