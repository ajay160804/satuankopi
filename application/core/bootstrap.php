<?php

/**
 * Application Bootstrap (Composer-optional PSR-4 autoloader & .env loader)
 */

$projectRoot = dirname(__DIR__, 2);
$vendorAutoload = $projectRoot . '/vendor/autoload.php';

if (is_file($vendorAutoload)) {
	require_once $vendorAutoload;

	if (class_exists('Dotenv\\Dotenv')) {
		Dotenv\Dotenv::createImmutable($projectRoot)->safeLoad();
	}

	return;
}

require_once $projectRoot . '/application/helpers/app_helper.php';

spl_autoload_register(static function (string $class) use ($projectRoot): void {
	$prefix = 'App\\';
	$prefixLen = strlen($prefix);

	if (strncmp($class, $prefix, $prefixLen) !== 0) {
		return;
	}

	$relativeClass = substr($class, $prefixLen);
	$file = $projectRoot . '/application/' . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

	if (is_file($file)) {
		require_once $file;
	}
});

$envFile = $projectRoot . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
	$lines = file($envFile, FILE_IGNORE_NEW_LINES);
	if ($lines !== false) {
		foreach ($lines as $index => $line) {
			if ($index === 0 && substr($line, 0, 3) === "\xEF\xBB\xBF") {
				$line = substr($line, 3);
			}

			$trimmed = trim($line);
			if ($trimmed === '' || $trimmed[0] === '#') {
				continue;
			}

			if (strncmp($trimmed, 'export ', 7) === 0) {
				$trimmed = ltrim(substr($trimmed, 7));
			}

			$eqPos = strpos($trimmed, '=');
			if ($eqPos === false) {
				continue;
			}

			$key = trim(substr($trimmed, 0, $eqPos));
			if ($key === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
				continue;
			}

			$rawValue = ltrim(substr($trimmed, $eqPos + 1));
			$value = '';

			if ($rawValue !== '') {
				$quote = $rawValue[0];
				if ($quote === '"') {
					$len = strlen($rawValue);
					$escaped = false;
					for ($i = 1; $i < $len; $i++) {
						$ch = $rawValue[$i];
						if ($escaped) {
							switch ($ch) {
								case 'n':
									$value .= "\n";
									break;
								case 'r':
									$value .= "\r";
									break;
								case 't':
									$value .= "\t";
									break;
								default:
									$value .= $ch;
									break;
							}
							$escaped = false;
							continue;
						}
						if ($ch === '\\') {
							$escaped = true;
							continue;
						}
						if ($ch === '"') {
							break;
						}
						$value .= $ch;
					}
				} elseif ($quote === "'") {
					$endPos = strpos($rawValue, "'", 1);
					$value = $endPos !== false ? substr($rawValue, 1, $endPos - 1) : substr($rawValue, 1);
				} else {
					if (preg_match('/^(.*?)\s+#.*$/', $rawValue, $matches)) {
						$value = rtrim($matches[1]);
					} else {
						$value = rtrim($rawValue);
					}
				}
			}

			if (!array_key_exists($key, $_ENV) && !array_key_exists($key, $_SERVER) && getenv($key) === false) {
				$_ENV[$key] = $value;
				$_SERVER[$key] = $value;
				putenv($key . '=' . $value);
			}
		}
	}
}
