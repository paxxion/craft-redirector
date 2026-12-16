# Release Notes for Redirector

## 1.0.10 - 2026-12-16

### Changed
- Changing the URL of a disabled or pending entry now creates a redirect from its old URL too
- Only 404 errors are now redirected or logged in the Audit; other errors (500, database, template errors) are left to Craft's error handler
- RegEx redirects are now saved exactly as written: a `/` is no longer added at the start or removed at the end, so patterns anchored with `^` (e.g. `^/old/(.*)$`) work. Existing redirects are unchanged
- RegEx redirects, CSV imports and excluded 404 patterns are now validated: an invalid regular expression can't be saved

### Fixed
- Fixed an error when a new entry was saved outside the control panel with `devMode` on ([#1](https://github.com/paxxion/craft-redirector/issues/1))
- Fixed the CSV export of Redirects and Audit failing when the list was sorted by site
- Fixed an invalid regular expression stopping every other RegEx redirect and the Audit logging (a 500 error with `devMode` on); invalid patterns are now skipped and logged
- Fixed an empty excluded 404 pattern excluding every 404 from the Audit
- Fixed settings not saved without any message when they were invalid

### Security
- Every control panel action now requires the “Redirector → Enable” permission; before, it only hid the navigation item
- Fixed an SQL injection in the sorting of the Redirects and Audit lists: only known columns and directions are accepted now, and list filters only accept their allowed values
- The AI actions (verify connection, generate and upload knowledge base) now accept only POST requests with a CSRF token; before, a link opened by a control panel user could run them

## 1.0.7 - 2026-02-05

### Fixed
- Fix composer.json

## 1.0.6 - 2025-11-21

### Fixed
- Fixed UI
- Fixed last referrer logic

## 1.0.5 - 2025-11-13

### Added
- AI-powered suggestions using OpenAI gpt-5-nano model (API key must be provided)

## 1.0.4 - 2025-11-06

### Fixed
- Fixed csv import

## 1.0.3 - 2025-11-06

### Fixed
- Fixed an error occuring while generating automatic redirect on an entry save

## 1.0.2 - 2025-11-05

### Fixed
- Fixes after handle update

## 1.0.1 - 2025-11-05

### Updated
- Updated handle

## 1.0.0 - 2025-11-05

### Added
- Initial release