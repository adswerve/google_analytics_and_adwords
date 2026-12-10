<?php

declare(strict_types=1);

namespace Adswerve\GoogleAnalyticsAndAdwords\Evaluation;

/**
 * Validates Google tag service IDs (GA4, Universal Analytics, Google Ads, Floodlight/DC).
 */
class ServiceIdEvaluation
{
    public const PATTERN = '/^(G-[A-Za-z0-9]+|UA-\d+-\d+|AW-\d+|DC-\d+)$/';

    public static function isValid(string $value): bool
    {
        return preg_match(self::PATTERN, trim($value)) === 1;
    }

    public function returnFieldJS(): string
    {
        return 'return /^(G-[A-Za-z0-9]+|UA-\\d+-\\d+|AW-\\d+|DC-\\d+)$/.test(value.trim()) ? value.trim() : "";';
    }

    /**
     * @param string $value
     * @param string $is_in
     * @param bool $set
     * @return string
     */
    public function evaluateFieldValue($value, $is_in, &$set): string
    {
        $trimmed = trim((string)$value);
        if (self::isValid($trimmed)) {
            return $trimmed;
        }
        $set = false;
        return '';
    }
}
