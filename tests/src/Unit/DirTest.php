<?php declare(strict_types = 1);

namespace h4kuna\Dir\Tests\Unit;

use Closure;
use h4kuna\Dir\Dir;
use h4kuna\Dir\Exceptions\DirIsNotReadableException;
use h4kuna\Dir\Exceptions\DirIsNotWriteableException;
use h4kuna\Dir\Exceptions\IOException;
use h4kuna\Dir\Storage\DevNull;
use h4kuna\Dir\Storage\Local;
use Nette\Utils\FileSystem;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use function fileperms;
use function touch;

final class DirTest extends TestCase
{

	private const string TEMP_DIR = __DIR__ . '/../../../var/temp';

	#[Override]
	protected function setUp(): void
	{
		FileSystem::delete(self::TEMP_DIR);
	}

	public function testDir(): void
	{
		$dir = (new Dir(self::TEMP_DIR))->dir('foo/bar');

		self::assertSame(self::TEMP_DIR . '/foo/bar', (string) $dir);
		self::assertDirectoryExists(self::TEMP_DIR . '/foo/bar');
	}

	public function testFilename(): void
	{
		$file = (new Dir(self::TEMP_DIR))->filename('foo/bar/baz', 'txt');

		self::assertSame(self::TEMP_DIR . '/foo/bar/baz.txt', $file);
		self::assertDirectoryExists(self::TEMP_DIR . '/foo/bar');
		self::assertFileDoesNotExist($file);
	}

	public function testFileInfo(): void
	{
		$fileInfo = (new Dir(self::TEMP_DIR))->fileInfo('file', 'txt');

		self::assertSame(self::TEMP_DIR . '/file.txt', $fileInfo->getPathname());
	}

	/**
	 * @param Closure(Dir): string $path
	 */
	#[DataProvider('provideSlashes')]
	public function testSlashes(
		string $expected,
		string $baseAbsolutePath,
		Closure $path,
	): void
	{
		self::assertSame($expected, $path(new Dir($baseAbsolutePath, new DevNull())));
	}

	/**
	 * @return array<string, array{string, string, Closure(Dir): string}>
	 */
	public static function provideSlashes(): array
	{
		return [
			'constructor' => ['/any/path', '/any/path/', static fn (Dir $dir): string => $dir->getDir()],
			'getDir with slash' => ['/any/path/', '/any/path/', static fn (Dir $dir): string => $dir->getDir(true)],
			'filename' => ['/any/path/a.txt', '/any/path/', static fn (Dir $dir): string => $dir->filename('a.txt')],
			'filename starts with slash' => ['/any/path/a.txt', '/any/path/', static fn (Dir $dir): string => $dir->filename('/a.txt')],
			'filename in subdirectory' => ['/any/path/foo/a.txt', '/any/path/', static fn (Dir $dir): string => $dir->filename('/foo/a', 'txt')],
			'dir' => ['/any/path/foo/bar', '/any/path/', static fn (Dir $dir): string => $dir->dir('/foo/bar/')->getDir()],
			'empty dir' => ['/any/path', '/any/path/', static fn (Dir $dir): string => $dir->dir('')->getDir()], // @phpstan-ignore argument.type (bad behavior)
			'root' => ['/', '/', static fn (Dir $dir): string => $dir->getDir()],
			'root with slash' => ['/', '/', static fn (Dir $dir): string => $dir->getDir(true)],
			'root filename' => ['/a.txt', '/', static fn (Dir $dir): string => $dir->filename('a.txt')],
			'root dir' => ['/foo', '/', static fn (Dir $dir): string => $dir->dir('foo')->getDir()],
		];
	}

	public function testCreate(): void
	{
		$dir = new Dir(self::TEMP_DIR . '/foo');

		self::assertSame($dir, $dir->create());
		self::assertDirectoryExists(self::TEMP_DIR . '/foo');
	}

	public function testCreateMode(): void
	{
		(new Dir(self::TEMP_DIR, new Local(0700)))->create();

		self::assertSame(0700, fileperms(self::TEMP_DIR) & 0777);
	}

	public function testCreateFailed(): void
	{
		$file = (new Dir(self::TEMP_DIR))->create()->filename('file');
		touch($file);

		$this->expectException(IOException::class);
		$this->expectExceptionMessage("Directory \"$file/foo\" can not be created.");
		(new Dir("$file/foo"))->create();
	}

	public function testCheck(): void
	{
		$dir = (new Dir(self::TEMP_DIR))->create();

		self::assertSame($dir, $dir->checkWriteable());
		self::assertSame($dir, $dir->checkReadable());
	}

	public function testCheckWriteableFailed(): void
	{
		$this->expectException(DirIsNotWriteableException::class);
		$this->expectExceptionMessage('Directory "/etc/foo" is not writeable.');
		(new Dir('/etc/foo'))->checkWriteable();
	}

	public function testCheckReadableFailed(): void
	{
		$this->expectException(DirIsNotReadableException::class);
		$this->expectExceptionMessage('Directory "/etc/foo" is not readable.');
		(new Dir('/etc/foo'))->checkReadable();
	}

}
