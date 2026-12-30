<?php declare(strict_types = 1);

namespace h4kuna\Dir\Storage;

use Nette\Utils\FileSystem as NetteFileSystem;
use Override;

final readonly class DevNull implements Filesystem
{

	#[Override]
	public function createDir(string $path): void
	{
	}

	#[Override]
	public function isReadable(string $path): bool
	{
		return true;
	}

	#[Override]
	public function isWriteable(string $path): bool
	{
		return true;
	}

	#[Override]
	public function isAbsolute(string $path): bool
	{
		return NetteFileSystem::isAbsolute($path);
	}

}
