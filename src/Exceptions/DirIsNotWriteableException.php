<?php declare(strict_types = 1);

namespace h4kuna\Dir\Exceptions;

use function sprintf;

final class DirIsNotWriteableException extends IOException
{

	public static function forPath(string $path): self
	{
		return new self(sprintf('Directory "%s" is not writeable.', $path), null);
	}

}
