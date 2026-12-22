# WordPress and WooCommerce audit checklist

## Authorization and scope
- [ ] Written permission, owner, domains, subdomains, test window, emergency contact
- [ ] Out of scope assets and prohibited actions recorded
- [ ] Backup verified before active testing
- [ ] Test accounts only, no real customer data

## Inventory
- [ ] WordPress, PHP, theme, plugin, and custom code versions
- [ ] Active, inactive, abandoned, and premium components
- [ ] Administrators, stale accounts, 2FA, sessions, third party access

## Code review
- [ ] AJAX and REST handlers mapped by role and authentication state
- [ ] Capability checks match the business action
- [ ] Nonce or equivalent CSRF control where state changes
- [ ] Input type validation before comparison, storage, or payment logic
- [ ] Strict comparison for signatures and secrets
- [ ] Output escaping for stored and reflected values
- [ ] Object ownership checks on every ID based read and write
- [ ] File upload type, destination, execution, and deletion controls
- [ ] Sibling code paths compared for inconsistent controls

## WooCommerce
- [ ] Account, order, download, coupon, and checkout ownership
- [ ] Payment confirmation amount and currency verified against order
- [ ] Webhook signature type and value verified before completion
- [ ] Vendor, staff, customer, and guest capabilities separated

## Proof quality
- [ ] Exact installation and configuration steps
- [ ] Raw request and response with secrets redacted
- [ ] One variable changed between control and test
- [ ] Negative control proves the protection works elsewhere
- [ ] Final business impact shown, not only a suspicious line
- [ ] Latest released version retested
- [ ] Duplicate and known issue risk recorded honestly
