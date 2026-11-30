<?php declare(strict_types=1);

namespace EasyWeek\Booking\Csp;

/**
 * Adds hosts to the script and frame directives of an existing Content-Security-Policy.
 */
final class ContentSecurityPolicy
{
    /**
     * Directive to extend and the directives a browser falls back to when it is missing.
     */
    private const DIRECTIVES = [
        'script-src' => ['default-src'],
        'script-src-elem' => [],
        'frame-src' => ['child-src', 'default-src'],
    ];

    /**
     * @param list<string> $origins
     */
    public static function allow(string $policy, array $origins): string
    {
        $directives = self::parse($policy);

        foreach (self::DIRECTIVES as $name => $fallbacks) {
            // A missing directive inherits from its fallback, so the copy keeps what was allowed before.
            $source = null;
            foreach ([$name, ...$fallbacks] as $candidate) {
                if (isset($directives[$candidate])) {
                    $source = $candidate;

                    break;
                }
            }

            // Neither the directive nor a fallback: the policy does not restrict this resource type.
            if ($source === null) {
                continue;
            }

            $sources = $directives[$source];

            $sources = array_values(array_filter($sources, static fn (string $source): bool => $source !== '\'none\''));
            foreach ($origins as $origin) {
                if (!\in_array($origin, $sources, true)) {
                    $sources[] = $origin;
                }
            }

            $directives[$name] = $sources;
        }

        $parts = [];
        foreach ($directives as $name => $sources) {
            $parts[] = trim($name . ' ' . implode(' ', $sources));
        }

        return implode('; ', $parts);
    }

    /**
     * @return array<string, list<string>>
     */
    private static function parse(string $policy): array
    {
        $directives = [];

        foreach (explode(';', $policy) as $directive) {
            $tokens = preg_split('/\s+/', trim($directive), -1, \PREG_SPLIT_NO_EMPTY);
            if ($tokens === false || $tokens === []) {
                continue;
            }

            $name = strtolower(array_shift($tokens));
            // Browsers ignore a repeated directive, the first one counts.
            if (!isset($directives[$name])) {
                $directives[$name] = $tokens;
            }
        }

        return $directives;
    }
}
