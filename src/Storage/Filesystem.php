<?php declare(strict_types = 1);

namespace h4kuna\Dir\Storage;

use Throwable;

interface Filesystem
{

	/**
	 * @throws Throwable class Dir wraps it to IOException
	 */
	public function createDir(string $path): void;

	public function isReadable(string $path): bool;

	public function isWriteable(string $path): bool;

	public function isAbsolute(string $path): bool;

}
