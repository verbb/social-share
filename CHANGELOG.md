# Changelog

## 2.1.2 - 2026-12-28

### Changed
- Updated the minimum Auth requirement to `2.2.1`.
- Updated the frontend build toolchain to Vite 8.4.6.

### Fixed
- Fixed the GraphQL `params` argument for share buttons losing the name of each parameter. Give each one as `name=value`, such as `via=verbb`.
- Fixed an error when rendering a button with a `style` string in `buttonAttributes`.

## 2.1.1 - 2026-12-19

### Changed
- Updating now adds Auth’s new index to its token table, so finding a connected account’s token stays fast on sites with many stored tokens.
- Update the minimum Auth requirement to `2.2.0`.

## 2.1.0 - 2026-12-11

### Added
- Added the option to set the Instagram provider’s Graph API version with `config.graphApiVersion` in `config/social-share.php`.

### Changed
- Facebook share counts now use Meta’s Graph API v26.0, instead of Meta’s oldest supported version.

### Fixed
- Fixed the Yammer share button linking to Yummly.

### Deprecated
- Deprecated the Koo, Pocket, Skype and Yammer share buttons, as those services have shut down or no longer accept shared links. They’re no longer returned by `craft.socialShare.getShareButtonProviders()`, and rendering one by its handle outputs a button without a link and logs a deprecation warning.

## 2.0.19 - 2026-11-29

### Added
- Added the `icon` render option to buttons and share buttons, for replacing the provider's icon with your own markup. ([#2](https://github.com/verbb/social-share/issues/2))

## 2.0.18 - 2026-11-01

### Fixed
- Fixed Facebook and Twitter provider settings not showing a warning when their Client ID or Client Secret is set in the `config/social-share.php` file.
- Fixed a failed provider connection redirecting back without showing an error.

## 2.0.17 - 2026-10-22

### Changed
- Updated the frontend build toolchain to Vite 8.3.4.

## 2.0.16 - 2026-10-17

### Fixed
- Fixed errors rendering Envato, Mailchimp and Twitter provider settings.

## 2.0.15 - 2026-10-15

### Changed
- Updated Craft API usage to avoid deprecated calls.

## 2.0.14 - 2026-10-07

### Changed
- Require Verbb Base 3.0.20 or later so shared control-panel layouts use the current asset bundle namespace. ([verbb-base#3](https://github.com/verbb/verbb-base/issues/3))

## 2.0.13 - 2026-10-05

### Added
- Added a standalone Craft integration test harness and regression coverage for count, provider and share-button behavior.

### Changed
- Updated the required version of `verbb/base` to 3.0.19.
- Replaced the CodeKit stylesheet build with Vite and moved web assets to `src/web`.

### Fixed
- Replaced inline share-button JavaScript with CSP-compatible frontend behavior.
- Reduced Facebook share-count requests by caching app access tokens.
- Fixed SMS and email share links encoding spaces incorrectly.
- Fixed failed count scrapes emitting PHP deprecation warnings and normalized cache duration values.
- Fixed incorrect follower-count and OAuth provider documentation.
- Stopped unsupported Reddit, Spotify and Yummly count requests from triggering outbound calls.
- Fixed the post-connect redirect for OAuth providers.
- Fixed minimum share counts hiding freshly fetched counts.
- Fixed multiple moderate-severity resource consumption vulnerabilities.
- Fixed a low-severity resource consumption vulnerability.
- Fixed social count requests potentially waiting indefinitely for third-party providers.
- Fixed a low-severity share URL generation vulnerability.
- Fixed a low-severity sensitive information exposure vulnerability.

## 2.0.12 - 2026-09-30

### Changed
- Mailchimp and Envato follower counts now require API credentials from the site’s own provider accounts.
- Route plugin settings through the plugin’s authorized settings controller.

### Fixed
- Fixed a moderate-severity resource consumption vulnerability.
- Fixed an information disclosure vulnerability.
- Fixed a source credential exposure vulnerability.
- Fixed authorization and request assignment for provider management. ([GHSA-2wpf-qvw6-47gq](https://github.com/verbb/social-share/security/advisories/GHSA-2wpf-qvw6-47gq))
- Fixed OAuth callback transaction validation.
- Fixed authorization for connecting and disconnecting OAuth providers. ([GHSA-2wpf-qvw6-47gq](https://github.com/verbb/social-share/security/advisories/GHSA-2wpf-qvw6-47gq))
- Fixed OAuth callback redirects being evaluated as Twig templates.

### Removed
- Removed Behance and Vimeo follower counts, and LinkedIn and X (Twitter) share counts because their upstream APIs no longer support them.

## 2.0.11 - 2026-09-20

### Fixed
- Fix saving provider settings after settings layout changes.

## 2.0.10 - 2026-09-14

### Changed
- Align documentation filenames with page titles and update internal links.
- Updated documentation for clearer, more consistent guidance.
- Clarified optional PHP configuration with focused examples and linkable setting details.

### Fixed
- Fix the providers admin table after settings normalization.

## 2.0.9 - 2026-09-13

### Changed
- Normalize plugin settings.

## 2.0.8 - 2026-05-03

### Changed
- Bump `verbb/auth` to allow `firebase/php-jwt` 7.x.

## 2.0.7 - 2026-02-07

### Fixed
- Fix a redirect error when connecting to a provider in the control panel.
- Fix an error when creating a new provider.

## 2.0.6 - 2025-11-06

### Fixed
- Fix WhatsApp share link including `+` character for a custom text link.

## 2.0.5 - 2025-07-18

### Changed
- Update English translations.
- Bump `verbb/auth`.

## 2.0.4 - 2025-03-04

### Added
- Add Bluesky provider.

## 2.0.3 - 2024-12-04

### Added
- Add `Provider::getButtonAttributes()` to modify button HTML attributes.

### Fixed
- Fix Print button not working correctly.

## 2.0.2 - 2024-09-07

### Fixed
- Fix an issue when rendering share buttons and some attributes not being present.

## 2.0.1 - 2024-05-29

### Added
- Add support for `headlessMode` redirect URIs.

### Changed
- Update English translations.

## 2.0.0 - 2024-05-13

### Changed
- Now requires PHP `8.2.0+`.
- Now requires Craft `5.0.0+`.

## 1.0.10 - 2026-05-03

### Changed
- Bump `verbb/auth` to allow `firebase/php-jwt` 7.x.

## 1.0.9 - 2025-07-18

### Changed
- Update English translations.
- Bump `verbb/auth`.

## 1.0.8 - 2025-03-04

### Added
- Add Bluesky provider.

## 1.0.7 - 2024-12-04

### Added
- Add `Provider::getButtonAttributes()` to modify button HTML attributes.

### Fixed
- Fix Print button not working correctly.

## 1.0.6 - 2024-05-29

### Changed
- Update English translations.

## 1.0.5 - 2024-04-29

### Added
- Add support for `headlessMode` redirect URIs.

### Changed
- Update English translations.

## 1.0.4 - 2024-04-05

### Added
- Add improved session-handling for authorization and callback methods, to improve failed sessions in some cases.

## 1.0.3 - 2023-09-13

### Added
- Add X (Twitter).

## 1.0.2 - 2023-08-31

### Fixed
- Fix an error when trying to use OAuth for some providers.

## 1.0.1 - 2023-05-27

### Fixed
- Fix Redirect URI not working correctly for multi-sites.

## 1.0.0 - 2023-02-01

### Added
- Initial release
