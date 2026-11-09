<?php

declare(strict_types=1);

/*
 * This file is part of StaticMap and 90% based on \Imagine\Image\Point.
 *
 * © 2014 Cees-Jan Kiewiet
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace WyriHaximus\StaticMap\Loader;

use React\Promise\PromiseInterface;
use RuntimeException;

use function file_exists;
use function file_get_contents;
use function React\Promise\resolve;

/** @api */
final class Simple implements LoaderInterface
{
    /**
     * Load file from $url.
     *
     * @param string $url Image URL.
     *
     * @return PromiseInterface<string>
     */
    public function addImage(string $url): PromiseInterface
    {
        // @phpstan-ignore wyrihaximus.reactphp.blocking.function.fileGetContents
        $contents = file_get_contents($url);
        if ($contents === false) {
            throw new RuntimeException('Unable to open file');
        }

        return resolve($contents);
    }

    /**
     * Check if $url exists.
     *
     * @param string $url Image URL.
     *
     * @return PromiseInterface<bool>
     */
    public function imageExists(string $url): PromiseInterface
    {
        // @phpstan-ignore wyrihaximus.reactphp.blocking.function.fileExists
        return resolve(file_exists($url));
    }

    /**
     * Nothing to do.
     */
    public function run(): void
    {
    }
}
