<?php

declare(strict_types=1);

namespace SharpAPI\ContentSummarize;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Summarize text content using AI - generates concise summaries of longer texts
 *
 * @package SharpAPI\ContentSummarize
 * @api
 */
class SummarizeTextClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentSummarize/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Summarize text content using AI - generates concise summaries of longer texts
     *
     * @param string $content The text content to process
     * @param string $language Output language (default: English)
     * @param string|null $voiceTone Optional tone of voice
     * @param int|null $maxLength Optional maximum length
     * @param string|null $context Optional additional context
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function summarizeText(
        string $content,
        string $language = 'English',
        ?string $voiceTone = null,
        ?int $maxLength = null,
        ?string $context = null
    ): string {
        $response = $this->makeRequest('POST', '/content/summarize', array_filter([
            'content' => $content,
            'language' => $language,
            'voice_tone' => $voiceTone,
            'max_length' => $maxLength,
            'context' => $context
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
