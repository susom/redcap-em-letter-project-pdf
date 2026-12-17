# Security hardening — December 2026

`GetLetter.php` is a no-auth page. It returned the letter PDF for any `record` passed in the URL.

## Changes

* `redcap_survey_complete()` now redirects the respondent to a **signed, expiring** link
  (`&exp=<unix time>&sig=<HMAC-SHA256>`). The HMAC covers project id, record and expiry; the key is REDCap's
  `$salt` plus the module prefix. The link is valid for 24 hours.
* `GetLetter.php` without a REDCap login (NOAUTH) requires a valid signature for the requested record and returns
  403 otherwise.
* The staff project link "ADMIN: Letter PDF" is now `GetLetter.php`, an authenticated page under the framework's
  link check, instead of `GetLetter.php?NOAUTH`.

## Verification (local REDCap 17.6.7, throwaway project, fake records)

| Case | Before | After |
|---|---|---|
| `GetLetter?record=<any>` with no signature | letter PDF | 403 |
| forged signature / signature for another record / expired signature | n/a | 403 |
| signed link as produced by `redcap_survey_complete()` | PDF | PDF |
