# Redacted sample report, synthetic data only

## Summary
A synthetic Subscriber note feature allowed a low role user to change a site wide option and store unescaped output. This sample uses training code written for this portfolio. It is not a report about a real product or client.

## Affected lab component
Synthetic Audit Lab Vulnerable 0.1.0, disposable local WordPress instance.

## Preconditions
Authenticated Subscriber test account. No Administrator access.

## Evidence format
- Control: logged out request is rejected and the option does not change.
- Test: Subscriber request with a harmless marker changes the option.
- Result: marker is rendered by the shortcode without escaping.
- Fixed version: Subscriber is rejected with 403, Administrator with valid nonce succeeds, output is escaped.

Raw HTTP belongs in a private report with cookies, nonces, domains, and account identifiers redacted.

## Impact in the lab
Integrity impact on a site wide displayed note. Confidentiality and availability impact were not shown.

## Recommended fix
Require `manage_options`, verify a nonce, validate input type, sanitize on save, and escape on output. Retest the control and the test after the fix.
