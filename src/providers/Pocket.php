<?php
namespace verbb\socialshare\providers;

use verbb\socialshare\base\Provider;

use Craft;

class Pocket extends Provider
{
    // Static Methods
    // =========================================================================

    public static function supportsShareButton(): bool
    {
        // Pocket shut down in July 2025. Leave it out of the share button providers, so templates that loop through them stop
        // showing it. Rendering it by handle still works, so existing templates don't break.
        return false;
    }


    // Properties
    // =========================================================================

    public static string $handle = 'pocket';


    // Public Methods
    // =========================================================================

    public function getShareUrl(string $url, ?string $text = null, array $params = []): ?string
    {
        // There's nothing left to share to, so the button renders without a link.
        Craft::$app->getDeprecator()->log('social-share.provider.pocket', 'The `pocket` Social Share provider is deprecated, because Pocket has shut down. Its share button no longer links anywhere, so remove it from your templates.');

        return null;
    }
}
