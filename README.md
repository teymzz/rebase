# spoova/rebase

Composer plugin that bootstraps `spoova/mi` when it is pulled in as a
transitive dependency for any package that requires `spoova/rebase`.

## Important: enable this plugin explicitly

Composer 2.x requires every plugin to be explicitly allowed before it can run, as a security measure against untrusted code executing during 
`composer install`/`update`.

If you see a warning like:

```Composer\Plugin\PluginInterface plugin spoova/rebase handles events but is currently not allowed to run.```

...or a plugin prompt asking whether to trust `spoova/rebase`, you need to allow it. Either:

**Answer "y" (yes)** to the interactive prompt Composer shows during install/update, or

**Add it explicitly** to your root project's `composer.json`:

```json
{
    "config": {
        "allow-plugins": {
            "spoova/rebase": true
        }
    }
}
```

or run:

```bash
composer config allow-plugins.spoova/rebase true
```

## Why this is needed

`spoova/rebase` runs on the `post-autoload-dump` event to relocate `spoova/mi` from `vendor/spoova/mi` to your project root, since `spoova/mi` is designed to run from the root of an application, not from inside `vendor/`. This only happens once, automatically, after `composer install` or `composer update` — you do not need to run anything manually.

If `spoova/rebase` is *not* allowed to run, `spoova/mi` will remain sitting inside `vendor/spoova/mi` and will not function correctly, since it expects to be relocated to the project root first.

## Note for CI / non-interactive environments

If your CI pipeline runs `composer install` non-interactively, the allow-plugins prompt will not appear and the plugin will silently be skipped unless it's pre-approved. Add the `config.allow-plugins` block above directly to your `composer.json` (not just your local machine) so CI environments pick it up automatically.

## Relationship to spoova/mi

- If you require `spoova/mi` **directly**, or use `composer create-project spoova/mi`, its own `post-autoload-dump` script handles bootstrapping — `spoova/rebase` isn't involved at all in that case.

- If `spoova/mi` is pulled in **transitively** (through this package or any other package that requires it), `spoova/rebase` is what triggers the same bootstrap logic on your behalf.