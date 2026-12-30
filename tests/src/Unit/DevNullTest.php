<?php declare(strict_types = 1);

namespace h4kuna\Dir\Tests\Unit;

use h4kuna\Dir\Dir;
use h4kuna\Dir\Storage\DevNull;
use PHPUnit\Framework\TestCase;

final class DevNullTest extends TestCase
{

	public function testNothingIsCreated(): void
	{
		$dir = new Dir('/any/path', new DevNull());
		$dir->create()
			->checkWriteable()
			->checkReadable();

		self::assertSame('/any/path/foo', $dir->dir('foo')->getDir());
		self::assertSame('/any/path/bar/file.json', $dir->filename('bar/file', 'json'));
		self::assertDirectoryDoesNotExist('/any/path');
	}

}
