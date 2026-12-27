<?php
/**
 * Elgg Privacy Notification plugin
 * @package privacy_notification
 */

use PrivacyNotification\PrivacyNotificationOptions;

if (!elgg_is_logged_in()) {
    
    $user_guid = get_input('user_guid');
    $token = get_input('pn_token');

    $user = get_entity($user_guid?$user_guid:0);
    if (PrivacyNotificationOptions::privacyNotificationIsSet() && PrivacyNotificationOptions::hasAcceptPN($user)) {
        pn_forward(elgg_get_site_url());
    }

    if ($user instanceof \ElggUser && PrivacyNotificationOptions::isValidInviteToken($user, $token)) {
        $vars['user_guid'] = $user_guid;
        $vars['pn_token'] = $token;
        $content = elgg_view_form('privacy_notification/acceptance', [], $vars);
    } else {
        // just show the privacy notifications
        $content = PrivacyNotificationOptions::getPrivacyNotificationText();
    }
} 
else if (
        PrivacyNotificationOptions::privacyNotificationIsSet() &&
        !PrivacyNotificationOptions::hasAcceptPN()) {

    $content = elgg_view_form('privacy_notification/acceptance', [], $vars);
} 
else {
    pn_forward(elgg_get_site_url());
}

// only the content is needed when loaded in the lightbox of the registration form
if (get_input('s')) {
    echo $content;
    return;
}

$title = elgg_echo('privacy_notification:index:title');

$body = elgg_view_layout('default', [
    'title' => $title,
    'content' => $content,
    'filter' => false,
    'sidebar' => false,
]);

echo elgg_view_page($title, $body);
