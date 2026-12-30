<?php declare(strict_types = 1);

namespace h4kuna\Dir\Tests\Unit;

require __DIR__ . '/../../bootstrap.php';

use h4kuna\Dir\Dir;
use h4kuna\Dir\Storage\DevNull;
use h4kuna\Dir\TempDir;
use Tester\Assert;
use Tester\TestCase;
use function sys_get_temp_dir;

final class DevNullTest extends TestCase
{

	public function testBasic(): void
	{
		$dir = new Dir('/any/path', new DevNull());

		// make nothing
		$dir->create()
			->checkWriteable()
			->checkReadable();

		Assert::same('/any/path', $dir->getDir());
		$foo = $dir->dir('foo');
		Assert::same('/any/path/foo', $foo->getDir());

		Assert::same('/any/path/bar/file.json', $dir->filename('bar/file', 'json'));
		Assert::same('/any/path/file.json', $dir->fileInfo('file', 'json')->getPathname());
	}

	public function testTempDir(): void
	{
		$sysTempDir = sys_get_temp_dir() . '/h4kuna';

		Assert::same("$sysTempDir/a.txt", (new TempDir('', new DevNull()))->filename('a.txt'));
		Assert::same("$sysTempDir/cache", (new TempDir('cache', new DevNull()))->getDir());
		Assert::same('/any/path', (new TempDir('/any/path', new DevNull()))->getDir());
	}

}

(new DevNullTest())->run();
