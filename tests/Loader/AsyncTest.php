<?php

declare(strict_types=1);

namespace WyriHaximus\StaticMap\Tests\Loader;

use Mockery;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use React\EventLoop\Loop;
use React\EventLoop\LoopInterface;
use React\EventLoop\StreamSelectLoop;
use React\Http\Browser;
use React\Http\Message\Response;
use RuntimeException;
use WyriHaximus\AsyncTestUtilities\AsyncTestCase;
use WyriHaximus\StaticMap\Loader\Async;

use function file_put_contents;
use function React\Async\await;
use function React\Promise\resolve;
use function sys_get_temp_dir;
use function tempnam;
use function unlink;

#[CoversMethod(Async::class, '__construct')]
#[CoversMethod(Async::class, 'addImage')]
#[CoversMethod(Async::class, 'readRemoteFile')]
#[CoversMethod(Async::class, 'readLocalFile')]
#[CoversMethod(Async::class, 'imageExists')]
#[CoversMethod(Async::class, 'run')]
final class AsyncTest extends AsyncTestCase
{
    #[Before]
    public function setUpLoop(): void
    {
        // @phpstan-ignore staticMethod.internal, wyrihaximus.reactphp.eventLoop.passLoopInterface
        Loop::set(new StreamSelectLoop());
    }

    #[Test]
    public function client(): void
    {
        $url = 'http://example.com/black.jpg';

        $client = Mockery::mock(Browser::class);
        $client->shouldReceive('get')->with($url)->andReturn(resolve(new Response(body: 'foo:bar')));

        $async = new Async($client);
        $image = await($async->addImage($url));
        self::assertSame('foo:bar', $image);
    }

    #[Test]
    public function constructorDefault(): void
    {
        $async = new Async();
        // @phpstan-ignore staticMethod.alreadyNarrowedType
        self::assertNotNull($async);
    }

    #[Test]
    public function addImageLocalFile(): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'image');
        // @phpstan-ignore wyrihaximus.reactphp.blocking.function.filePutContents
        file_put_contents($tempFile, 'local image content');

        try {
            $loader  = new Async();
            $content = await($loader->addImage($tempFile));
            self::assertSame('local image content', $content);
        } finally {
            unlink($tempFile);
        }
    }

    #[Test]
    public function addImageLocalFileNotFound(): void
    {
        $loader = new Async();

        self::expectException(RuntimeException::class);
        self::expectExceptionMessageIsOrContains('Unable to open file');

        // @phpstan-ignore ergebnis.noErrorSuppression
        @ $loader->addImage('/non/existent/path/to/file.jpg');
    }

    #[Test]
    public function imageExistsTrue(): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'image');
        $loader   = new Async();

        try {
            $exists = await($loader->imageExists($tempFile));
            self::assertTrue($exists);
        } finally {
            unlink($tempFile);
        }
    }

    #[Test]
    public function imageExistsFalse(): void
    {
        $loader = new Async();

        $exists = await($loader->imageExists('/non/existent/path/to/file.jpg'));
        self::assertFalse($exists);
    }

    #[Test]
    public function runMethod(): void
    {
        $originalLoop = Loop::get();
        $loop         = Mockery::spy(LoopInterface::class);

        try {
            // @phpstan-ignore staticMethod.internal, wyrihaximus.reactphp.eventLoop.passLoopInterface
            Loop::set($loop);

            new Async(Mockery::mock(Browser::class))->run();
        } finally {
            // @phpstan-ignore staticMethod.internal, wyrihaximus.reactphp.eventLoop.passLoopInterface
            Loop::set($originalLoop);
        }

        $loop->shouldHaveReceived('run')->once();
    }
}
