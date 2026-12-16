<?php

declare(strict_types=1);

namespace WyriHaximus\StaticMap\Tests\Loader;

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use WyriHaximus\AsyncTestUtilities\AsyncTestCase;
use WyriHaximus\StaticMap\Loader\Simple;
use WyriHaximus\StaticMap\Tests\TilesTest;

use function React\Async\await;

#[CoversMethod(Simple::class, 'addImage')]
#[CoversMethod(Simple::class, 'imageExists')]
final class SimpleTest extends AsyncTestCase
{
    #[Test]
    public function addImage(): void
    {
        $fileName = TilesTest::getBaseTilesPath() . 'black.jpg';

        self::assertStringEqualsFile($fileName, await(new Simple()->addImage($fileName)));
    }

    #[Test]
    public function addImageNotFound(): void
    {
        self::expectException(RuntimeException::class);
        self::expectExceptionMessageIsOrContains('Unable to open file');

        // @phpstan-ignore ergebnis.noErrorSuppression
        @ new Simple()->addImage('/non/existent/path/to/file.jpg');
    }

    /** @return iterable<array{0: string, 1: bool}> */
    public static function imageExistsProvider(): iterable
    {
        yield [TilesTest::getBaseTilesPath() . 'black.jpg', true];
        yield ['/non/existent/path/to/file.jpg', false];
    }

    #[Test]
    #[DataProvider('imageExistsProvider')]
    public function imageExists(string $fileName, bool $exists): void
    {
        self::assertSame($exists, await(new Simple()->imageExists($fileName)));
    }
}
