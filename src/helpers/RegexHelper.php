<?php

namespace paxxion\craftredirector\helpers;

/**
 * Compiles, validates and runs the regular expressions written by users
 * (regex redirects and excluded 404 patterns).
 *
 * Patterns are written without delimiters and are case insensitive: they're
 * wrapped in backticks, so a `/` doesn't need escaping.
 */
class RegexHelper
{
    /**
     * Wraps a user pattern in delimiters, escaping any backtick in it
     * (a backtick would otherwise end the pattern early).
     */
    public static function compile(string $pattern): string
    {
        return '`' . preg_replace('/(?<!\\\\)`/', '\\`', $pattern) . '`i';
    }

    /**
     * Whether the user pattern is a valid regular expression.
     */
    public static function isValid(string $pattern): bool
    {
        if (trim($pattern) === '') {
            return false;
        }

        // `@` keeps the "compilation failed" warning from becoming an exception
        return @preg_match(self::compile($pattern), '') !== false;
    }

    /**
     * Matches the user pattern against the subject.
     *
     * Returns null when the pattern is invalid, so callers can skip it and go on
     * with the next one instead of stopping.
     *
     * @return bool|null true on match, false on no match, null if the pattern is invalid
     */
    public static function match(string $pattern, string $subject, ?array &$matches = null): ?bool
    {
        $result = @preg_match(self::compile($pattern), $subject, $matches);

        if ($result === false) {
            return null;
        }

        return $result === 1;
    }
}
