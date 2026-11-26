<?php

declare(strict_types=1);

use verbb\socialshare\providers\Facebook;

use Twig\Markup;

it('uses the provider icon when no icon option is passed', function(): void {
    $provider = new Facebook();
    $button = $provider->getButton(['url' => 'https://example.test/profile']);

    expect($button->getIcon())->toBe($provider->getIcon())
        ->and((string)$button->render())->toContain($provider->getIcon());
});

it('replaces the provider icon with the icon option on buttons and share buttons', function(): void {
    $provider = new Facebook();
    $icon = new Markup('<svg data-custom-icon="1"></svg>', 'UTF-8');
    $button = $provider->getButton(['url' => 'https://example.test/profile', 'icon' => $icon]);
    $shareButton = $provider->getShareButton(['url' => 'https://example.test/article', 'icon' => '<img src="/icons/facebook.png" alt="">']);

    expect($button->getIcon())->toBe('<svg data-custom-icon="1"></svg>')
        ->and((string)$button->render())->toContain('<svg data-custom-icon="1"></svg>')->not->toContain($provider->getIcon())
        ->and($button->jsonSerialize()['icon'])->toBe('<svg data-custom-icon="1"></svg>')
        ->and((string)$shareButton->render())->toContain('<img src="/icons/facebook.png" alt="">')->not->toContain($provider->getIcon());
});
