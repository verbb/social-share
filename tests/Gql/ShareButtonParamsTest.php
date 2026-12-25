<?php

declare(strict_types=1);

use craft\helpers\Gql;

afterEach(function(): void {
    Craft::$app->getGql()->setActiveSchema(null);
});

it('adds named params to share URLs', function(): void {
    $query = '{ socialShare {
        shareButtons(handle: ["twitter", "pinterest"], url: "https://example.test", params: ["via=verbb", "media=https://example.test/a.jpg?size=2"]) { url }
        shareButton(handle: ["twitter"], url: "https://example.test", params: ["via=verbb"]) { url }
    } }';
    $result = Craft::$app->getGql()->executeQuery(Gql::createFullAccessSchema(), $query);

    expect($result['errors'] ?? [])->toBe([]);

    $urls = array_column($result['data']['socialShare']['shareButtons'], 'url');
    $urls[] = $result['data']['socialShare']['shareButton']['url'];

    foreach ($urls as $url) {
        parse_str((string)parse_url($url, PHP_URL_QUERY), $params);

        expect($params['via'])->toBe('verbb')->and($params)->not->toHaveKey(0);
    }

    parse_str((string)parse_url($urls[1], PHP_URL_QUERY), $params);

    expect($params['media'])->toBe('https://example.test/a.jpg?size=2');
});
