<?php declare(strict_types = 1);

namespace h4kuna\Dir\Tests\Unit;

use h4kuna\Dir\Storage\DevNull;
use h4kuna\Dir\Storage\Filesystem;
use h4kuna\Dir\Storage\Local;
use h4kuna\Dir\TempDir;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use function sys_get_temp_dir;

final class TempDirTest extends TestCase
{

	#[DataProvider('provideGetDir')]
	public function testGetDir(
		string $expected,
		string $path,
		Filesystem $filesystem,
	): void
	{
		self::assertSame($expected, (new TempDir($path, $filesystem))->getDir());
	}

	/**
	 * @return array<string, array{string, string, Filesystem}>
	 */
	public static function provideGetDir(): array
	{
		$sysTempDir = sys_get_temp_dir() . '/h4kuna';

		return [
			'local, default' => [$sysTempDir, '', new Local()],
			'local, relative' => ["$sysTempDir/cache", 'cache', new Local()],
			'local, absolute' => ['/any/path', '/any/path', new Local()],
			'dev null, default' => [$sysTempDir, '', new DevNull()],
			'dev null, relative' => ["$sysTempDir/cache", 'cache', new DevNull()],
			'dev null, absolute' => ['/any/path', '/any/path', new DevNull()],
		];
	}

	public function testFilename(): void
	{
		$sysTempDir = sys_get_temp_dir() . '/h4kuna';

		self::assertSame("$sysTempDir/foo/baz.txt", (new TempDir())->filename('foo/baz', 'txt'));
		self::assertDirectoryExists("$sysTempDir/foo");
	}

}
