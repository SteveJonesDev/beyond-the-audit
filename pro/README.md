# Private files for the presenter's environment (not committed)

Put these two files here. Everything in this folder except this README is git-ignored.

- `accessibility-checker-pro.zip`: the Pro plugin zip (any `*.zip` name works)
- `license-key.txt`: the license key, one line

`scripts/env-up.sh` unpacks the zip, mounts it into the wp-env site and, if a key file exists, loads it.
Without these files the site starts with the free plugin only.
