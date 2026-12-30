<?php declare(strict_types = 1);

namespace h4kuna\Dir\Storage;

use Nette\IOException;
use Nette\Utils\FileSystem as NetteFileSystem;
use function is_readable;
use function is_writeable;

final class Local implements Filesystem
{

	public function __construct(private int $mode = 0777)
	{
	}

	/**
	 * @throws IOException
	 */
	public function createDir(string $path): void
	{
		NetteFileSystem::createDir($path, $this->mode);
	}

	public function isReadable(string $path): bool
	{
		return is_readable($path);
	}

	public function isWriteable(string $path): bool
	{
		return is_writeable($path);
	}

	public function isAbsolute(string $path): bool
	{
		return NetteFileSystem::isAbsolute($path);
	}

}
