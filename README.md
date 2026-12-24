# distill-cli: Command line tool to extract files from compressed archives

[![Tests](https://github.com/raulfraile/distill-cli/actions/workflows/tests.yml/badge.svg)](https://github.com/raulfraile/distill-cli/actions/workflows/tests.yml)
[![Latest Stable Version](https://poser.pugx.org/raulfraile/distill-cli/v/stable.png)](https://packagist.org/packages/raulfraile/distill-cli)
[![Total Downloads](https://poser.pugx.org/raulfraile/distill-cli/downloads.png)](https://packagist.org/packages/raulfraile/distill-cli)
[![Latest Unstable Version](https://poser.pugx.org/raulfraile/distill-cli/v/unstable.png)](https://packagist.org/packages/raulfraile/distill-cli)

`distill-cli` is a command line tool to extract files from compressed archives. It relies on the [raulfraile/distill](https://github.com/raulfraile/distill)
library to extract files from `zip`, `rar`, `7z`, `tar`, `tar.gz`, `tar.bz2`, `tar.xz`, `gz`, `bz2`, `xz`, `phar`, `cab`,
`iso`, `deb`, `rpm` and other formats. Some of them need PHP extensions or other commands, such as `7z` or `unrar`.

## Installation

PHP 8.2 or higher is needed.

### Phar

Download the [latest version](https://github.com/raulfraile/distill-cli/releases/latest/download/distill-cli.phar) and
make it executable:

```
$ sudo curl -fL https://github.com/raulfraile/distill-cli/releases/latest/download/distill-cli.phar -o /usr/local/bin/distill-cli
$ sudo chmod a+x /usr/local/bin/distill-cli
```

To update it, run `distill-cli self-update`, with `sudo` if it is needed to write the file.

### Composer

```
$ composer global require raulfraile/distill-cli
```

Make sure that the directory shown by `composer global config bin-dir --absolute` is in your `PATH`.

## Usage

```
$ distill-cli extract file [target]
```

Example:

```
$ distill-cli extract archive.tar.gz path/
```

The files are extracted to the current directory if there is no target. The exit code is `0` if everything is right, and
`1` otherwise.

## Releases

Change `Application::VERSION` and push a tag with the same version, such as `v2.0.0`. GitHub Actions builds the phar and
adds it to the release.

## Credits

* Raul Fraile ([@raulfraile](https://twitter.com/raulfraile))
* [All contributors](https://github.com/raulfraile/distill-cli/contributors)

## License

`distill-cli` is released under the MIT License. See the bundled LICENSE file for details.
