<?php

declare(strict_types=1);

/*
 * This file is part of StaticMap.
 *
 * © 2013 Cees-Jan Kiewiet
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace WyriHaximus\StaticMap;

use Imagine\Image\Box;
use Imagine\Image\ImageInterface;
use Imagine\Image\ImagineInterface;
use React\Promise\PromiseInterface;
use WyriHaximus\StaticMap\Loader\LoaderInterface;
use WyriHaximus\StaticMap\Loader\Simple;

/**
 * Renderer using given Imagine instance.
 *
 * @api
 */
final class Renderer
{
    /**
     * Property containing the image under construction
     */
    private ImageInterface $resultImage;

    /**
     * LatLng center Point
     */
    private readonly Point $centerPoint;

    /**
     * Array with blips (points of interest)
     *
     * @var array<Blip>
     */
    private array $blips = [];

    private readonly LoaderInterface $loader;

    /** @phpstan-ignore ergebnis.noConstructorParameterWithDefaultValue, ergebnis.noParameterWithNullableTypeDeclaration, ergebnis.noParameterWithNullDefaultValue */
    public function __construct(
        private readonly ImagineInterface $imagine,
        private readonly int $zoom,
        private readonly Box $size,
        private readonly LatLng $center,
        private readonly Tiles $tiles,
        LoaderInterface|null $loader = null,
    ) {
        $this->centerPoint = Geo::calculatePoint($this->center, $this->zoom);

        if (! $loader instanceof LoaderInterface) {
            $loader = new Simple();
        }

        $this->loader = $loader;

        $this->tiles->setLoader($this->loader);
    }

    /**
     * Generate the static map image and add blips to it if any are found
     *
     * @return ImageInterface The resulting image
     */
    public function generate(): ImageInterface
    {
        $box = Geo::calculateBox($this->size, $this->centerPoint);

        $this->resultImage = $this->imagine->create($box->base);
        $jj                = 0;

        $xStart = $box->tiles->start->x;
        $xStop  = $box->tiles->stop->x;
        $yStart = $box->tiles->start->y;
        $yStop  = $box->tiles->stop->y;

        for ($i = $yStart - 1; $i < $yStop; $i++) {
            $ii = 0;
            for ($j = $xStart - 1; $j < $xStop; $j++) {
                $this->addTile(
                    $this->tiles->getTile($j, $i),
                    new Point($ii * Geo::TILE_SIZE, $jj * Geo::TILE_SIZE),
                );
                $ii++;
            }

            $jj++;
        }

        $this->loader->run();

        $this->resultImage->crop($box->crop, $this->size);

        foreach ($this->blips as $blip) {
            $this->drawBlip($blip);
        }

        $this->loader->run();

        return $this->resultImage;
    }

    /**
     * Add a blip to the center of the image.
     *
     * @param string|null $image File path, or null to use the default.
     *
     * @phpstan-ignore ergebnis.noParameterWithNullableTypeDeclaration, ergebnis.noParameterWithNullDefaultValue
     */
    public function addCenterBlip(string|null $image = null): void
    {
        $this->addBlip(Blip::create($this->center, $image));
    }

    /**
     * Add a blip the collection of blips to be drawn.
     *
     * @param Blip $blip Added a Blip to the list of blips for on the map.
     */
    public function addBlip(Blip $blip): void
    {
        $this->blips[] = $blip;
    }

    /**
     * Add a tile to the base image.
     *
     * @param PromiseInterface<string> $promise Asynchronous result of the tile lookup.
     * @param Point                    $point   Destination coordinates for the tile.
     */
    private function addTile(PromiseInterface $promise, Point $point): void
    {
        $promise->then(
            fn (string $fileName): PromiseInterface => $this->loader->addImage($fileName),
        )->then(
            function (string $image) use ($point): void {
                $this->drawImage($image, $point);
            },
        );
    }

    /**
     * Draw a blip on the image.
     *
     * @param Blip $blip Marker to render on the map.
     */
    private function drawBlip(Blip $blip): void
    {
        $this->loader->addImage($blip->image)->then(
            function (string $image) use ($blip): void {
                $this->drawImage($image, $blip->calculatePosition($this->centerPoint, $this->size, $this->zoom));
            },
        );
    }

    /**
     * Draw an image on the result.
     *
     * @param string $image Encoded file contents.
     * @param Point  $point Destination coordinates.
     */
    private function drawImage(string $image, Point $point): void
    {
//        try {
            $this->resultImage->paste(
                $this->imagine->load($image),
                $point,
            );
//        } catch (Throwable) {
//            // Ignore exceptions caused by an out-of-bounds paste.
//        }
    }
}
