<?php

declare(strict_types=1);

namespace DotTest\Mail\Fixture;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

use function is_dir;
use function mkdir;
use function rmdir;
use function sprintf;
use function sys_get_temp_dir;
use function uniqid;
use function unlink;

/**
 * Creates and removes a directory on the real file system for one test.
 */
final class TemporaryDirectory
{
    /**
     * @throws RuntimeException
     */
    public static function create(): string
    {
        $path = sprintf('%s/%s', sys_get_temp_dir(), uniqid('dot-mail-test-', true));
        if (! mkdir($path, 0o777, true)) {
            throw new RuntimeException(sprintf('Cannot create "%s".', $path));
        }

        return $path;
    }

    public static function remove(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        /** @var SplFileInfo $item */
        foreach ($items as $item) {
            if ($item->isDir() && ! $item->isLink()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }

        rmdir($path);
    }
}
