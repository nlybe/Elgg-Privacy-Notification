# Privacy Notification Plugin - Change Log

## 7.11 (Dec 2026)

- Upgraded for Elgg 7.x compatibility (requires PHP 8.3); Elgg 6.x is no longer supported
- The privacy page text is read from the new external pages of Elgg 7

## 6.10 (Dec 2026)

- Upgraded for Elgg 6.x compatibility; requires DataTables API 6.x.
- Security: the admin user lists are now restricted to admins.
- Security: acceptance can only be changed by admins and the user themselves; a valid invite link can only accept.
- Security: invite links are signed by the plugin instead of using Elgg invite codes. Invite links sent with earlier versions no longer work.
- Converted the JavaScript to an ES module.
- Fixed searching in the admin user lists.
- Fixed the redirect to the privacy notification after login.
- Fixed the privacy notification page being displayed without the site layout, which left the accept button disabled.

## 5.9 (Jan 2025)

- Use the externalpages privacy text if the custom privacy text has not be set.
- Resolved removed function issue
- Minor improvements and code cleanup

## 5.8.1 (Dec 2023)

- Replaced deprecated **elgg_register_plugin_hook_handler** with **elgg_register_event_handler**

## 5.8 (July 2023)

- Upgraded for Elgg 5.x compatibility

## 4.7 (July 2023)

- Upgrade for Elgg 4.3.x compatibility, removed depracated code
- Disabled the button for account removal since the **account_removal** plugin is not available.
- Code cleanup

## 3.6 (Mar 2019)

- Fixed issues on list of users accepted ot not accepted

## 3.5 (Dec 2018)

- Upgraded to be compatible with Elgg 3.x

## 2.3.4 (July 2018)

- Added option to anonymize users who haven't accept the privacy notification, if enabled in settings

## 2.3.3 (Apr 2018)

- Updated: code improvements for using server-side options that DataTables provides through datatable-api plugin

## 2.3.2 (Apr 2018)

- Added option to accept the privacy policy when user is not logged-in, by using an invite URL.
- Small improvements in admin section.

## 2.3.1 (Mar 2018)

- Fixed: Check if user accepted If privacy notice is enabled on registration.

## 2.3.0 (March 2018)

- Initial release
