# StaticMap

[![Build Status](https://travis-ci.org/WyriHaximus/StaticMap.png)](https://travis-ci.org/WyriHaximus/StaticMap)
[![Latest Stable Version](https://poser.pugx.org/WyriHaximus/StaticMap/v/stable.png)](https://packagist.org/packages/WyriHaximus/StaticMap)
[![Total Downloads](https://poser.pugx.org/WyriHaximus/StaticMap/downloads.png)](https://packagist.org/packages/WyriHaximus/StaticMap)
Static Google Maps clone in PHP

## Getting started

### 1. Requirements

This package requires the following PHP extension, which Composer does not install:

- `ext-gd`

### 2. Installation

To install via [Composer](http://getcomposer.org/), use the command below, it will automatically detect the latest version and bind it with `~`.

```
composer require wyrihaximus/staticmap
```

### 3. Example

```php
<?php

use Imagine\Gd\Imagine;
use Imagine\Image\Box;
use WyriHaximus\StaticMap;

require 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

$width = 256;
$height = 256;
$zoom = 7;
$latitude = 0;
$longitude = 0;

$renderer = new StaticMap\Renderer(
    new Imagine(),
    $zoom,
    new Box($width, $height),
    new StaticMap\LatLng($latitude, $longitude),
    new StaticMap\Tiles('http://example.com/tiles/' . $zoom . '/{x}/{y}.png')
);

header('Content-Type: image/png');
echo $renderer->generate()->get('png', array(
    'quality' => 9,
));
```

### 4. Blips

Blips mark locations on the map. Add one with:

```php
<?php
use WyriHaximus\StaticMap\Blip;
use WyriHaximus\StaticMap\LatLng;

$renderer->addBlip(Blip::create(new LatLng(123, 456), 'http://static.wyrimaps.net/icons/blip.png'));
```

To add a marker at the center of the map:

```php
<?php

$renderer->addCenterBlip();
```

## License

<!-- vale proselint.CurlyQuotes = NO -->
The MIT License (MIT)

Copyright © 2026 Cees-Jan Kiewiet

<!-- vale write-good = NO -->
Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

<!-- vale neighbor.AllCapsProse = NO -->
THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
<!-- vale proselint.CurlyQuotes = yes -->
<!-- vale neighbor.AllCapsProse = yes -->
<!-- vale write-good = yes -->
