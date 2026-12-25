# Twitter

Twitter supports share buttons and follower counts. Share counts aren't available.

Follower counts require credentials from a Twitter developer application with access to the API used by your account. Store each value in an environment variable so it isn't written directly to project config.

1. Open **Settings → Social Share → Providers → Twitter** in the Craft control panel.
2. Select the environment variable containing your **Client ID**.
3. Select the environment variable containing your **Client Secret**.
4. Save the provider.

Your Twitter developer account and access level determine whether follower requests are permitted.

## Twitter or X

There are two providers for this platform. Use the `x` handle for buttons with the X name and icon, or `twitter` for the older Twitter ones.

```twig
{{ craft.socialShare.renderShareButton('x') }}
```

Each has its own settings, so to fetch follower counts with the `x` handle, add your credentials to the **X** provider as well.
