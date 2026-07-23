<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the helper functions in includes/db.php.
 *
 * Covers the environment loader, the CSRF token verification helper and the
 * XSS sanitisation helper. These functions previously had no test coverage.
 */
final class DbHelpersTest extends TestCase
{
    /** @var string[] Temp files created during a test, cleaned up in tearDown. */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
        $this->tempFiles = [];
    }

    private function makeEnvFile(string $contents): string
    {
        $path = tempnam(sys_get_temp_dir(), 'env_');
        file_put_contents($path, $contents);
        $this->tempFiles[] = $path;

        return $path;
    }

    private function uniqueKey(string $prefix): string
    {
        return $prefix . '_' . strtoupper(bin2hex(random_bytes(4)));
    }

    // ---------------------------------------------------------------------
    // sanitize_html
    // ---------------------------------------------------------------------

    public function testSanitizeHtmlEscapesTags(): void
    {
        $this->assertSame(
            '&lt;script&gt;alert(1)&lt;/script&gt;',
            sanitize_html('<script>alert(1)</script>')
        );
    }

    public function testSanitizeHtmlEscapesQuotes(): void
    {
        $this->assertSame(
            '&quot;quoted&quot; &amp; &#039;single&#039;',
            sanitize_html('"quoted" & \'single\'')
        );
    }

    public function testSanitizeHtmlHandlesNull(): void
    {
        $this->assertSame('', sanitize_html(null));
    }

    public function testSanitizeHtmlLeavesPlainTextUnchanged(): void
    {
        $this->assertSame('Kashmiri Walnuts', sanitize_html('Kashmiri Walnuts'));
    }

    // ---------------------------------------------------------------------
    // verify_csrf_token
    // ---------------------------------------------------------------------

    public function testVerifyCsrfTokenReturnsTrueForMatchingToken(): void
    {
        $_SESSION['csrf_token'] = 'known-token-value';
        $this->assertTrue(verify_csrf_token('known-token-value'));
    }

    public function testVerifyCsrfTokenReturnsFalseForMismatchedToken(): void
    {
        $_SESSION['csrf_token'] = 'known-token-value';
        $this->assertFalse(verify_csrf_token('wrong-token'));
    }

    public function testVerifyCsrfTokenReturnsFalseWhenSessionTokenMissing(): void
    {
        unset($_SESSION['csrf_token']);
        $this->assertFalse(verify_csrf_token('any-token'));
    }

    public function testVerifyCsrfTokenIsCaseSensitive(): void
    {
        $_SESSION['csrf_token'] = 'AbCdEf';
        $this->assertFalse(verify_csrf_token('abcdef'));
    }

    // ---------------------------------------------------------------------
    // load_env_file
    // ---------------------------------------------------------------------

    public function testLoadEnvFileReturnsFalseForMissingFile(): void
    {
        $this->assertFalse(load_env_file('/path/that/does/not/exist.env'));
    }

    public function testLoadEnvFileParsesKeyValuePairs(): void
    {
        $key = $this->uniqueKey('DEENZ_TEST');
        $path = $this->makeEnvFile("{$key}=hello-world\n");

        $this->assertTrue(load_env_file($path));
        $this->assertSame('hello-world', getenv($key));
        $this->assertSame('hello-world', $_ENV[$key]);
        $this->assertSame('hello-world', $_SERVER[$key]);
    }

    public function testLoadEnvFileTrimsSurroundingQuotes(): void
    {
        $key = $this->uniqueKey('DEENZ_QUOTED');
        $path = $this->makeEnvFile("{$key}=\"quoted value\"\n");

        $this->assertTrue(load_env_file($path));
        $this->assertSame('quoted value', getenv($key));
    }

    public function testLoadEnvFileSkipsCommentsAndBlankLines(): void
    {
        $key = $this->uniqueKey('DEENZ_REAL');
        $contents = "# this is a comment\n\n{$key}=value123\n";
        $path = $this->makeEnvFile($contents);

        $this->assertTrue(load_env_file($path));
        $this->assertSame('value123', getenv($key));
    }

    public function testLoadEnvFileKeepsValuesContainingEquals(): void
    {
        $key = $this->uniqueKey('DEENZ_EQ');
        $path = $this->makeEnvFile("{$key}=a=b=c\n");

        $this->assertTrue(load_env_file($path));
        $this->assertSame('a=b=c', getenv($key));
    }

    public function testLoadEnvFileDoesNotOverrideExistingEnv(): void
    {
        $key = $this->uniqueKey('DEENZ_EXISTING');
        $_SERVER[$key] = 'original';

        $path = $this->makeEnvFile("{$key}=from-file\n");
        $this->assertTrue(load_env_file($path));

        // Existing value in $_SERVER must be preserved.
        $this->assertSame('original', $_SERVER[$key]);
        $this->assertFalse(getenv($key));
    }
}
