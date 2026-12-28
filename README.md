# __Scene Release Parser__

![Made with PHP](https://img.shields.io/static/v1?label&message=PHP&color=777BB3&logo=php&logoColor=fff)
![Packagist package version](https://img.shields.io/packagist/v/propz/release-parser?color=777BB3&label=Packagist)
![Minimum PHP version: 7.4.0](https://img.shields.io/packagist/dependency-v/propz/release-parser/php?color=777BB3&label=PHP)

## __A library for parsing scene release names into simpler, reusable data.__

_Like it? I'd appreciate the support :)_

[![Watch on Twitch](https://img.shields.io/static/v1?label=Watch%20on&message=Twitch&color=bf94ff&logo=twitch&logoColor=fff)](https://propz.de/twitch/)
[![Sub on YouTube](https://img.shields.io/static/v1?label=Sub%20on&message=YouTube&color=ff0000&logo=youtube&logoColor=fff)](https://propz.de/youtube/)
[![Join on Discord](https://img.shields.io/static/v1?label=Join%20on&message=Discord&color=7289da&logo=discord&logoColor=fff)](https://propz.de/discord/)
[![Donate on Ko-Fi](https://img.shields.io/static/v1?label=Donate%20on&message=Ko-Fi&color=ff5f5f&logo=kofi&logoColor=fff)](https://propz.de/kofi/)

### __Description__

This library parses scene release names and splits the data into smaller, simpler, human readable and therefore more reusable data.

The applied rules are mostly based on studying the [existing collection of Scene rules](https://scenerules.org/) and other release examples from a PreDB, since a lot of releases are not named correctly (specially older ones).

The approach was to implement an algorithm that can really parse a variety of scene releases from all decades. The main test file covers some more complex names.

### __Instructions__

I assume you already know some PHP and [composer](https://getcomposer.org/) is already installed on your computer. The next steps are:

› Install the library via composer ___OR___ download the [latest release](https://github.com/pr0pz/scene-release-parser-php/releases/latest);
```sh
$ composer require propz/release-parser
```

› Include the composer autoloader file into your project:\
```php
require_once __DIR__ . '/vendor/autoload.php';
```
› Pass the release name and an optional section hint to the constructor or `parse()`.\
› Use `getAll()` for all attributes or `get('name')` for one attribute.

`get('type')` returns the broad release type. `get('section')` returns the PreDB section derived from the final attributes and the hint. For example, a TV release can have the section `TV-WEB-HD-X264`. If no rule applies, the parser keeps the supplied section or returns `PRE` when none was supplied.

__Example:__

```php
<?php
// Include main composer autoloader file ...
require_once __DIR__ . '/vendor/autoload.php';

// Create class
$release = new \ReleaseParser\ReleaseParser( '24.S02E02.9.00.Uhr.bis.10.00.Uhr.German.DL.TV.Dubbed.DVDRip.SVCD.READ.NFO-c0nFuSed', 'tv' );

// See whats inside
print_r( $release->getAll() );

=> (
    [release] => 24.S02E02.9.00.Uhr.bis.10.00.Uhr.German.DL.TV.Dubbed.DVDRip.SVCD.READ.NFO-c0nFuSed
    [title] => 24
    [title_extra] => 9 00 Uhr bis 10 00 Uhr
    [group] => c0nFuSed
    [year] =>
    [date] =>
    [season] => 2
    [episode] => 2
    [disc] =>
    [flags] => Array
        (
            [0] => READNFO
            [1] => TV Dubbed
        )

    [source] => DVDRip
    [format] => SVCD
    [resolution] =>
    [audio] =>
    [device] =>
    [os] =>
    [version] =>
    [language] => Array
        (
            [de] => German
            [multi] => Multilingual
        )

    [country] =>
    [type] => TV
    [section] => TV
)

// Other examples
echo $release->get( 'source' );
DVDRip

echo $release->get( 'format' );
SVCD

print_r( $release->get( 'flags' ) );
Array
(
    [0] => READNFO
    [1] => TV Dubbed
)

```

### __Validating a group name__

Use `hasValidGroup()` to check the most recently parsed release. It returns `false` on an empty parser or when the group is `NOGRP`.

Use `ReleaseParser::isValidGroup($name)` to check a group name without parsing a release. Pass the name alone, without the leading hyphen. Both checks use the same rules and require no database lookup.

```php
use ReleaseParser\ReleaseParser;

$parser = new ReleaseParser( 'Casino.Inc-iND', 'MP3' );
$parser->hasValidGroup(); // true (iND)

ReleaseParser::isValidGroup( 'PiRaTeS[TGx]' ); // true
ReleaseParser::isValidGroup( 'RELiABLE]' );    // false
```

Names can contain letters, digits, internal dots and underscores, and one non-empty pair of square brackets. At least one letter or digit is required. From 20 characters onward, a name can have at most four parts separated by runs of dots or underscores.

Parentheses are allowed only in `(eMission)`, `(eMission)_VINYL`, `(c)rime`, `(32)`, `(64)`, `(NmE)` and `WATCHi(N)T`. The parser matches these full names case-insensitively and preserves their original spelling.

### __Found any Bugs?__

If you find any bugs/errors, feel free to [post an issue](https://github.com/pr0pz/scene-release-parser-php/issues).

### __Similar projects and inspirations__
- [pr0pz/scene-release-parser](https://github.com/pr0pz/scene-release-parser) - Identical to this project but in JavaScript
- [matiassingers/scene-release](https://github.com/matiassingers/scene-release) (JavaScript)
- [thcolin/scene-release-parser-php](https://github.com/thcolin/scene-release-parser-php) (PHP)
- [majestixx/scene-release-parser-php-lib](https://github.com/majestixx/scene-release-parser-php-lib) (PHP)


### __License__

![License: MIT](https://img.shields.io/packagist/l/propz/release-parser)

_That's it!_

___Be excellent to each other. And, Party on, dudes!___
