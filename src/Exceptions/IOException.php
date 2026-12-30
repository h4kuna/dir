<?php declare(strict_types = 1);

namespace h4kuna\Dir\Exceptions;

use RuntimeException;
use Throwable;
use function sprintf;

class IOException extends RuntimeException
{

	final protected function __construct(
		string $message,
		?Throwable $previous,
	)
	{
		parent::__construct($message, 0, $previous);
	}

	public static function forCreateDir(
		string $path,
		Throwable $previous,
	): self
	{
		return new self(sprintf('Directory "%s" can not be created.', $path), $previous);
	}

}
