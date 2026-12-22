![whataddress](./assets/screenshot-1.jpg)

# whataddress - Address Lookup for WooCommerce

The whataddress Plugin enhances WooCommerce checkout by providing fast and accurate address and what3words autocomplete, improving user experience and reducing delivery errors.

## What is whataddress?

whataddress is a software that allows you to look up and validate addresses, postcodes and coordinates. It is designed to be integrated into your address capture flow, for example on e-commerce checkout pages. whataddress is uniquely designed to return a valid address as fast as possible.

## Why use WhatAddress?

Improves quality of address data

- If addresses aren’t checked and validated then there is no guarantee they can be used successfully for deliveries or geolocating.
- Poor addresses = missed or failed deliveries, costing businesses money and creating poor customer experience.

## Easy to set up and run

- 3p per address flat fee - choose pre-paid packs from £10.
- Plugins available for BigCommerce and WooCommerce
- Documentation for API set-up: click [here](https://developer.what3words.com/whataddress)

## Simplify your user experience

- Address validation makes address-entry quicker, easier and less error-prone.
- whataddress UI is specifically designed to match a customer with their deliverable address as quickly as possible

## Key Features

- Suggest validated addresses at checkout as customers type a street name, postcode or full address
- Let customers look up their delivery address using a what3words address
- Automatically fill the checkout address fields with a validated address when customers select a suggestion

## More about what3words

Find our full developer documentation here:
[https://developer.what3words.com/tutorial/whataddress-autocomplete-woocommerce](https://developer.what3words.com/tutorial/whataddress-autocomplete-woocommerce)

You can learn more about our privacy policy here:
[https://what3words.com/whataddress/privacy](https://what3words.com/whataddress/privacy)

## Versioning

- **Single source of truth:** The plugin version is set in `whataddress/whataddress.php` in two places (WordPress header `Version:` and constant `WHATADDRESS_VERSION`) and in `whataddress/README.txt` as `Stable tag:`. Keep these in sync.
- **Releases:** Use [semantic versioning](https://semver.org/) (e.g. `2.0.1`). To release:
  1. Bump the version in the plugin file and README.txt (or rely on the release workflow to set it from the tag).
  2. Commit, push, then create and push a tag: `git tag v2.0.1 && git push origin v2.0.1`
- The workflow [release.yaml](.github/workflows/release.yaml) runs on tag push and sets the version in the plugin and readme from the tag; add publish steps (e.g. WordPress.org SVN) there as needed.

## Get in touch with us

Have any questions? Want to learn more about how the whataddress plugin works? Get in touch with us at [support@what3words.com](mailto:support@what3words.com).
