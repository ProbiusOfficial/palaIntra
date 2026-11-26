# Security Notice

These labs are intentionally insecure. They contain deliberate vulnerabilities, weak credentials, and misconfigured services for training purposes.

## Do not expose them to the internet

Run the labs only on:

- a local machine,
- a disposable training VM, or
- an isolated network behind a VPN.

The Docker networks marked `internal: true` limit outbound traffic, but the entry-point containers still publish host ports. Anyone who can reach those ports can attack the lab, and some labs run privileged containers.

## Credentials and flags

- All credentials in this repository are lab defaults, not production secrets.
- Real event flags must never be committed. Set your own values in `.env`; `.env` is git-ignored.
- If you use these labs for a live event, build from a private fork and rotate every credential before deployment.

## Reporting

If you find a security issue in this repository that is not an intentional lab vulnerability, report it privately to the maintainer instead of opening a public issue.
