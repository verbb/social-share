<?php
namespace verbb\socialshare\providers;

use verbb\socialshare\base\OAuthProvider;
use verbb\socialshare\helpers\ProviderHttp;
use verbb\socialshare\helpers\ProviderLog;

use Craft;

use Throwable;

use GuzzleHttp\Client;
use verbb\auth\providers\Facebook as InstagramProvider;

class Instagram extends OAuthProvider
{
    // Static Methods
    // =========================================================================

    public static function hasSettings(): bool
    {
        return true;
    }

    public static function supportsFollowersCount(): bool
    {
        return true;
    }

    public static function getOAuthProviderClass(): string
    {
        return InstagramProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $handle = 'instagram';


    // Public Methods
    // =========================================================================

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();
        // Meta supports each Graph API version for about two years, then quietly serves calls to it with the next oldest
        // version. Pin a current version, but let a `config.graphApiVersion` override move a site to a newer one.
        $config['graphApiVersion'] = $this->config['graphApiVersion'] ?? 'v26.0';

        return $config;
    }

    public function getAuthorizationUrlOptions(): array
    {
        return [
            'scope' => [
                'instagram_basic',
                'pages_read_engagement',
                'pages_show_list',
            ],
        ];
    }

    public function getSettingsHtml(): ?string
    {
        return Craft::$app->getView()->renderTemplate('social-share/providers/instagram', [
            'provider' => $this,
        ]);
    }

    public function getClient(): Client
    {
        return ProviderHttp::withTimeouts(parent::getClient());
    }

    public function getFollowersCount(string $account): ?int
    {
        if (!$this->isConfigured() || !$this->isConnected()) {
            return null;
        }

        try {
            $count = null;

            $response = $this->request('GET', 'me/accounts', [
                'query' => ['fields' => 'instagram_business_account'],
            ]);

            $pages = $response['data'] ?? [];

            foreach ($pages as $page) {
                $instagramAccountId = $page['instagram_business_account']['id'] ?? null;

                if ($instagramAccountId) {
                    $response = $this->request('GET', $instagramAccountId, [
                        'query' => ['fields' => 'followers_count'],
                    ]);

                    $count = $response['followers_count'] ?? null;

                    break;
                }
            }

            return $count;
        } catch (Throwable $e) {
            ProviderLog::apiError($this, $e);
        }

        return null;
    }

}
