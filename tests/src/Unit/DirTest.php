<?php declare(strict_types = 1);

namespace h4kuna\Dir\Tests\Unit;

require __DIR__ . '/../../bootstrap.php';

use h4kuna\Dir\Dir;
use h4kuna\Dir\Exceptions\DirIsNotReadableException;
use h4kuna\Dir\Exceptions\DirIsNotWriteableException;
use h4kuna\Dir\Exceptions\IOException;
use h4kuna\Dir\Storage\DevNull;
use h4kuna\Dir\TempDir;
use SplFileInfo;
use Tester\Assert;
use Tester\TestCase;
use function exec;
use function is_dir;
use function is_file;
use function sys_get_temp_dir;
use function touch;

final class DirTest extends TestCase
{

	private const TEMP_DIR = __DIR__ . '/../../temp';


	protected function setUp(): void
	{
		$tempDir = self::TEMP_DIR;
		exec("rm -rf '$tempDir/'*");
	}

	public function testBasic(): void
	{
		$tempDir = new TempDir(self::TEMP_DIR);
		$barDir = $tempDir->dir('foo/bar');
		Assert::true(is_dir("$tempDir/foo/bar"));

		$file = $barDir->filename('baz', 'txt');
		touch($file);
		Assert::true(is_file($file));

		Assert::same("$tempDir/foo/bar", (string) $barDir);
	}

	public function testFilenameOnly(): void
	{
		$tempDir = new TempDir(self::TEMP_DIR);

		$file = $tempDir->filename('foo/bar/baz', 'txt');
		Assert::true(is_dir("$tempDir/foo/bar"));
		touch($file);
		Assert::true(is_file($file));

		Assert::same("$tempDir/foo/bar/baz.txt", $file);
	}

	/**
	 * @dataProvider provideSlashes
	 */
	public function testSlashes(
		string $expected,
		string $path,
	): void
	{
		Assert::same($expected, $path);
	}

	/**
	 * @return array<string, array{string, string}>
	 */
	protected function provideSlashes(): array
	{
		$dir = new Dir('/any/path/', new DevNull());
		$root = new Dir('/', new DevNull());

		return [
			'constructor' => ['/any/path', $dir->getDir()],
			'getDir with slash' => ['/any/path/', $dir->getDir(true)],
			'filename' => ['/any/path/a.txt', $dir->filename('a.txt')],
			'filename starts with slash' => ['/any/path/a.txt', $dir->filename('/a.txt')],
			'filename in subdirectory' => ['/any/path/foo/a.txt', $dir->filename('/foo/a', 'txt')],
			'dir' => ['/any/path/foo/bar', $dir->dir('/foo/bar/')->getDir()],
			'empty dir' => ['/any/path', $dir->dir('')->getDir()], // @phpstan-ignore argument.type (bad behavior)
			'root' => ['/', $root->getDir()],
			'root with slash' => ['/', $root->getDir(true)],
			'root filename' => ['/a.txt', $root->filename('a.txt')],
			'root dir' => ['/foo', $root->dir('foo')->getDir()],
		];
	}

	public function testCreate(): void
	{
		$dir = new Dir(self::TEMP_DIR . '/foo/foo');
		$clone = $dir->create();
		Assert::same(self::TEMP_DIR . '/foo/foo', $clone->getDir());
		Assert::same(self::TEMP_DIR . '/foo/foo/', $clone->getDir(true));
		Assert::same($dir, $clone);
	}

	public function testCreateFailed(): void
	{
		$file = (new TempDir(self::TEMP_DIR))->create()->filename('file');
		touch($file);

		$dir = new Dir("$file/foo");
		Assert::exception(static fn () => $dir->create(), IOException::class, "Directory \"$file/foo\" can not be created.");
	}

	public function testSysTempDir(): void
	{
		$tempDir = new TempDir();
		$sysTempDir = sys_get_temp_dir() . '/h4kuna';
		Assert::same($sysTempDir, $tempDir->getDir());

		Assert::same("$sysTempDir/foo/bar/baz.txt", $tempDir->filename('foo/bar/baz', 'txt'));
		Assert::true(is_dir("$sysTempDir/foo/bar"));
	}

	public function testSysTempDirSub(): void
	{
		$tempDir = new TempDir('bar');
		$sysTempDir = sys_get_temp_dir() . '/h4kuna';

		$tempDir->filename('foo/bar/baz', 'txt');
		Assert::true(is_dir("$sysTempDir/bar/foo/bar"));
	}

	public function testCheckWritealbe(): void
	{
		$dir = new Dir('/etc/foo');
		Assert::exception(static fn () => $dir->checkWriteable(), DirIsNotWriteableException::class, 'Directory "/etc/foo" is not writeable.');

		$dir = new Dir(self::TEMP_DIR);
		Assert::same($dir, $dir->checkWriteable());
	}

	public function testCheckReadable(): void
	{
		$dir = new Dir('/etc/foo');
		Assert::exception(static fn () => $dir->checkReadable(), DirIsNotReadableException::class, 'Directory "/etc/foo" is not readable.');

		$dir = new Dir(self::TEMP_DIR);
		Assert::same($dir, $dir->checkReadable());
	}

	public function testFileInfo(): void
	{
		$dir = new Dir(self::TEMP_DIR);
		$fileInfo = $dir->fileInfo('file');

		Assert::type(SplFileInfo::class, $fileInfo);
		Assert::same(self::TEMP_DIR . '/file', $fileInfo->getPathname());
	}

}

(new DirTest())->run();
