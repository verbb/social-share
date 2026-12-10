<?php

declare(strict_types=1);

use verbb\socialshare\providers\Kooapp;
use verbb\socialshare\providers\Pocket;
use verbb\socialshare\providers\Skype;
use verbb\socialshare\providers\Yammer;
use verbb\socialshare\SocialShare;

dataset('retired share providers', [
    'skype' => [Skype::class, 'skype'],
    'pocket' => [Pocket::class, 'pocket'],
    'kooapp' => [Kooapp::class, 'kooapp'],
    'yammer' => [Yammer::class, 'yammer'],
]);

it('leaves retired services out of the share button providers', function(string $class, string $handle): void {
    $handles = array_map(
        static fn($provider): string => $provider->getHandle(),
        SocialShare::$plugin->getProviders()->getAllShareButtonProviders(),
    );

    expect($class::supportsShareButton())->toBeFalse()
        ->and($handles)->not->toContain($handle)
        ->and(SocialShare::$plugin->getProviders()->getProviderByHandle($handle))->toBeInstanceOf($class);
})->with('retired share providers');

it('still renders retired services by handle without a link, and logs a deprecation', function(string $class, string $handle): void {
    $deprecator = Craft::$app->getDeprecator();
    $key = 'social-share.provider.' . $handle;
    $button = SocialShare::$plugin->getService()->getShareButton($handle, [
        'url' => 'https://example.test/article',
        'text' => 'Article',
    ]);
    $attributes = $button->getButtonAttributes();
    $logged = array_filter($deprecator->getRequestLogs(), static fn($log): bool => $log->key === $key);

    expect($attributes['href'])->toBeNull()
        ->and($attributes)->not->toHaveKey('data-url')
        ->and((string)$button->render())->toContain('<a')
        ->and($logged)->not->toBeEmpty();
})->with('retired share providers');

it('no longer sends Yammer shares to Yummly', function(): void {
    $html = (string)(new Yammer())->renderShareButton(['url' => 'https://example.test/article']);

    expect($html)->not->toContain('yummly.com');
});
