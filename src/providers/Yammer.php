<?php
namespace verbb\socialshare\providers;

use verbb\socialshare\base\Provider;

use Craft;

class Yammer extends Provider
{
    // Static Methods
    // =========================================================================

    public static function supportsShareButton(): bool
    {
        // Yammer is now Viva Engage, and Microsoft no longer supports sharing a link to it (this used to link to
        // Yummly by mistake). Leave it out of the share button providers, so templates that loop through them stop
        // showing it. Rendering it by handle still works, so existing templates don't break.
        return false;
    }


    // Properties
    // =========================================================================

    public static string $handle = 'yammer';


    // Public Methods
    // =========================================================================

    public function getShareUrl(string $url, ?string $text = null, array $params = []): ?string
    {
        // There's nothing left to share to, so the button renders without a link.
        Craft::$app->getDeprecator()->log('social-share.provider.yammer', 'The `yammer` Social Share provider is deprecated, because Microsoft no longer supports sharing links to Yammer (now Viva Engage). Its share button no longer links anywhere, so remove it from your templates.');

        return null;
    }
}
