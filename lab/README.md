# Synthetic lab

Purpose: show the difference between a suspicious code pattern and a proven, bounded finding.

Exercise:
1. Install only the synthetic vulnerable plugin in a disposable local WordPress lab.
2. Create Administrator and Subscriber test accounts.
3. As Subscriber, attempt the AJAX action with a harmless marker.
4. Record request, response, stored option result, and rendered output.
5. Repeat as a logged out visitor as the negative control.
6. Replace it with the fixed plugin and repeat both cases.
7. Expected fixed result: Subscriber and visitor are rejected, Administrator with a valid nonce succeeds, output is escaped.

Do not use real customer data, real orders, production credentials, or a public site.
