<?php
/**
 * Lightweight native .env loader (no external dependencies).
 * May be required from index.php before BASEPATH is defined.
 */

if ( ! function_exists('load_env_file'))
{
	/**
	 * Lightweight native .env loader (no external dependencies).
	 */
	function load_env_file($path)
	{
		if ( ! is_file($path) || ! is_readable($path))
		{
			return FALSE;
		}

		$lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		if ($lines === FALSE)
		{
			return FALSE;
		}

		foreach ($lines as $line)
		{
			$line = trim($line);
			if ($line === '' || strpos($line, '#') === 0)
			{
				continue;
			}

			if (strpos($line, '=') === FALSE)
			{
				continue;
			}

			list($name, $value) = explode('=', $line, 2);
			$name = trim($name);
			$value = trim($value);

			if ($name === '')
			{
				continue;
			}

			// Strip matching surrounding quotes
			$len = strlen($value);
			if ($len >= 2 && (
				($value[0] === '"' && $value[$len - 1] === '"') ||
				($value[0] === "'" && $value[$len - 1] === "'")
			))
			{
				$value = substr($value, 1, -1);
			}

			if ( ! array_key_exists($name, $_ENV))
			{
				$_ENV[$name] = $value;
			}
			if ( ! array_key_exists($name, $_SERVER))
			{
				$_SERVER[$name] = $value;
			}
			if (getenv($name) === FALSE)
			{
				putenv($name . '=' . $value);
			}
		}

		return TRUE;
	}
}

if ( ! function_exists('env'))
{
	/**
	 * Fetch an environment variable with optional default.
	 */
	function env($key, $default = NULL)
	{
		if (array_key_exists($key, $_ENV))
		{
			$value = $_ENV[$key];
		}
		elseif (array_key_exists($key, $_SERVER))
		{
			$value = $_SERVER[$key];
		}
		else
		{
			$value = getenv($key);
			if ($value === FALSE)
			{
				return $default;
			}
		}

		if ($value === '')
		{
			return $default;
		}

		switch (strtolower((string) $value))
		{
			case 'true':
			case '(true)':
				return TRUE;
			case 'false':
			case '(false)':
				return FALSE;
			case 'null':
			case '(null)':
				return NULL;
			default:
				return $value;
		}
	}
}
