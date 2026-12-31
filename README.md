# HTTP Client Common

> **se7enxweb/client-common** is a maintained copy of `php-http/client-common` 2.7.5 for projects on Symfony 3.4.
> The original accepts `symfony/options-resolver` from 4.0.15 on. This copy accepts 3.4.20 and later as well, so
> that these projects get the security corrections of 2.7.5:
> [GHSA-c864-42vw-6fh2](https://github.com/php-http/client-common/security/advisories/GHSA-c864-42vw-6fh2) (cookies
> for other domains) and GHSA-rgp7-38fv-5m7h (credentials after a redirection).
>
> What differs from 2.7.5:
>
> - `composer.json`: the name of the package, `replace`, and `symfony/options-resolver` `^3.4.20` is allowed
> - tests: the suite also runs with options-resolver 3.4, and a test for the two corrections was added
> - a daily check for new advisories of the original package
>
> The code in `src/` is the same, file by file. The PHP namespace is the same too, so nothing changes in your code.
> The package replaces `php-http/client-common` 2.7.5; the two cannot be installed together. Projects on
> Symfony 4.4 or later take the original.

[![Latest Version](https://img.shields.io/github/release/php-http/client-common.svg?style=flat-square)](https://github.com/php-http/client-common/releases)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Build Status](https://github.com/php-http/client-common/actions/workflows/tests.yml/badge.svg)](https://github.com/php-http/client-common/actions/workflows/tests.yml)
[![Code Coverage](https://img.shields.io/scrutinizer/coverage/g/php-http/client-common.svg?style=flat-square)](https://scrutinizer-ci.com/g/php-http/client-common)
[![Quality Score](https://img.shields.io/scrutinizer/g/php-http/client-common.svg?style=flat-square)](https://scrutinizer-ci.com/g/php-http/client-common)
[![Total Downloads](https://img.shields.io/packagist/dt/php-http/client-common.svg?style=flat-square)](https://packagist.org/packages/php-http/client-common)

**Common HTTP Client implementations and tools for HTTPlug.**


## Install

Via Composer

``` bash
$ composer require se7enxweb/client-common
```


## Usage

This package provides common tools for HTTP Clients:

- BatchClient to handle sending requests in parallel
- A convenience client with HTTP method names as class methods
- Emulator, decorator layers for sync/async clients


## Documentation

Please see the [official documentation](http://docs.php-http.org/en/latest/components/client-common.html).


## Testing

``` bash
$ composer test
```


## Contributing

Please see our [contributing guide](http://docs.php-http.org/en/latest/development/contributing.html).


## Security

If you discover any security related issues, please contact us at [security@php-http.org](mailto:security@php-http.org).
That address belongs to the original package, where the code comes from.


## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.


## COPYRIGHT

Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.

Copyright (c) 2015-2016 PHP HTTP Team <team@php-http.org>
