<?php

namespace App\Services;

use App\Models\Business;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class BusinessResearchService
{
    /**
     * Run source inspection, optional web search, and cross-source conflict detection.
     *
     * @return array<string, mixed>
     */
    public function run(Business $business): array
    {
        $business->loadMissing('files');

        $sources = [];
        $foundPhones = [];
        $foundEmails = [];
        $accessibleSnippets = [];

        if (filled($business->phone)) {
            $foundPhones[] = ['value' => trim((string) $business->phone), 'source' => 'Submitted Business Form'];
        }
        if (filled($business->email)) {
            $foundEmails[] = ['value' => trim((string) $business->email), 'source' => 'Submitted Business Form'];
        }

        foreach ($business->files as $file) {
            if ($file->file_type === 'pdf' && filled($file->extracted_text)) {
                $this->collectContactsFromText(
                    (string) $file->extracted_text,
                    'PDF: '.$file->original_name,
                    $foundPhones,
                    $foundEmails
                );
            }
        }

        $urlMap = [
            'Website URL' => $business->website_url,
            'Google Business Profile' => $business->google_business_url,
            'Instagram' => $business->instagram_url,
            'Facebook' => $business->facebook_url,
            'LinkedIn' => $business->linkedin_url,
        ];

        foreach ($urlMap as $label => $url) {
            if (blank($url)) {
                continue;
            }

            $result = $this->inspectUrl($label, (string) $url);
            $sources[] = $result['source_entry'];

            if ($result['text'] !== '') {
                $accessibleSnippets[] = [
                    'label' => $label,
                    'url' => $url,
                    'text' => $result['text'],
                ];
                $this->collectContactsFromText($result['text'], $label, $foundPhones, $foundEmails);
            }
        }

        $searchResult = $this->searchWeb($business);
        foreach ($searchResult['snippets'] as $snippet) {
            $accessibleSnippets[] = $snippet;
            $this->collectContactsFromText($snippet['text'], 'Web Search', $foundPhones, $foundEmails);
        }

        $conflicts = [];
        $phoneConflict = $this->detectConflict('phone', $foundPhones, true);
        if ($phoneConflict !== null) {
            $conflicts[] = $phoneConflict;
        }
        $emailConflict = $this->detectConflict('email', $foundEmails, false);
        if ($emailConflict !== null) {
            $conflicts[] = $emailConflict;
        }

        $missingInfo = $this->detectMissingInfo($business);
        $candidates = $searchResult['candidates'];
        $needsClarification = ! empty($conflicts) || count($candidates) > 1;

        $status = $needsClarification
            ? 'needs_clarification'
            : ($searchResult['ran_live_search'] || ! empty($sources) ? 'researched' : 'local_only');

        $summary = [
            'ran_at' => now()->toDateTimeString(),
            'sources' => $sources,
            'accessible_snippets' => $accessibleSnippets,
            'disambiguation_candidates' => $candidates,
            'selected_candidate_index' => null,
            'conflicts' => $conflicts,
            'missing_info' => $missingInfo,
            'web_search_ran' => $searchResult['ran_live_search'],
            'web_search_note' => $searchResult['note'],
        ];

        $business->update([
            'research_status' => $status,
            'research_summary' => $summary,
        ]);

        return $summary;
    }

    /**
     * Apply user-confirmed resolutions for conflicts and duplicate business names.
     *
     * @param  array<string, string>  $resolvedFields
     */
    public function resolveClarifications(Business $business, array $resolvedFields, ?string $selectedCandidate): void
    {
        $summary = $business->research_summary ?? [];
        $updates = [];

        if (filled($resolvedFields['phone'] ?? null)) {
            $updates['phone'] = trim((string) $resolvedFields['phone']);
        }
        if (filled($resolvedFields['email'] ?? null)) {
            $updates['email'] = trim((string) $resolvedFields['email']);
        }

        $remainingConflicts = [];
        foreach (($summary['conflicts'] ?? []) as $conflict) {
            $field = $conflict['field'] ?? '';
            if (! isset($resolvedFields[$field]) || blank($resolvedFields[$field])) {
                $remainingConflicts[] = $conflict;
            }
        }
        $summary['conflicts'] = $remainingConflicts;

        if ($selectedCandidate !== null) {
            if ($selectedCandidate === 'none') {
                $summary['disambiguation_candidates'] = [];
                $summary['selected_candidate_index'] = null;
            } elseif (is_numeric($selectedCandidate)) {
                $idx = (int) $selectedCandidate;
                $summary['selected_candidate_index'] = $idx;
                $cand = $summary['disambiguation_candidates'][$idx] ?? null;
                if (is_array($cand)) {
                    if (blank($business->address) && filled($cand['address'] ?? null)) {
                        $updates['address'] = $cand['address'];
                    }
                    if (blank($business->phone) && filled($cand['phone'] ?? null)) {
                        $updates['phone'] = $cand['phone'];
                    }
                }
                $summary['disambiguation_candidates'] = [];
            }
        }

        $updates['research_summary'] = $summary;
        $updates['research_status'] = empty($remainingConflicts) ? 'researched' : 'needs_clarification';

        $business->update($updates);
    }

    /**
     * @return array{source_entry: array<string, string>, text: string}
     */
    private function inspectUrl(string $label, string $url): array
    {
        if (! $this->isSafePublicUrl($url)) {
            return [
                'source_entry' => [
                    'label' => $label,
                    'url' => $url,
                    'status' => 'failed',
                    'note' => 'Skipped unsafe or non-public URL.',
                ],
                'text' => '',
            ];
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $isSocialPlatform = str_contains($host, 'instagram.com')
            || str_contains($host, 'facebook.com')
            || str_contains($host, 'fb.com')
            || str_contains($host, 'linkedin.com');

        try {
            $response = Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; DemoSite/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                ->get($url);

            $status = $response->status();
            $effectiveUri = (string) $response->effectiveUri();
            $body = $response->body();

            $hitLoginWall = str_contains($effectiveUri, '/accounts/login')
                || str_contains($effectiveUri, '/login')
                || str_contains($effectiveUri, '/authwall')
                || str_contains($effectiveUri, '/checkpoint');

            if (in_array($status, [401, 403, 429], true) || $hitLoginWall) {
                return [
                    'source_entry' => [
                        'label' => $label,
                        'url' => $url,
                        'status' => 'blocked',
                        'note' => 'Platform blocked automated scraping (HTTP '.$status.' or login wall). Paste verified bio/hours in Owner Notes or upload a screenshot/PDF instead.',
                    ],
                    'text' => '',
                ];
            }

            if (! $response->successful() || trim($body) === '') {
                return [
                    'source_entry' => [
                        'label' => $label,
                        'url' => $url,
                        'status' => $isSocialPlatform ? 'blocked' : 'failed',
                        'note' => 'Received HTTP '.$status.' with no readable content.',
                    ],
                    'text' => '',
                ];
            }

            $extracted = $this->extractHtmlMetadata($body);
            if ($extracted === '' && $isSocialPlatform) {
                return [
                    'source_entry' => [
                        'label' => $label,
                        'url' => $url,
                        'status' => 'blocked',
                        'note' => 'Social site returned a JavaScript/login shell with no public metadata. Please paste key info in Owner Notes.',
                    ],
                    'text' => '',
                ];
            }

            return [
                'source_entry' => [
                    'label' => $label,
                    'url' => $url,
                    'status' => 'ok',
                    'note' => $extracted !== '' ? 'Extracted page metadata and visible details.' : 'Page responded OK but contained minimal text.',
                ],
                'text' => $extracted,
            ];
        } catch (Throwable $e) {
            Log::info('URL inspection failed', ['url' => $url, 'error' => $e->getMessage()]);

            return [
                'source_entry' => [
                    'label' => $label,
                    'url' => $url,
                    'status' => $isSocialPlatform ? 'blocked' : 'failed',
                    'note' => 'Could not fetch URL: '.$e->getMessage(),
                ],
                'text' => '',
            ];
        }
    }

    /**
     * @return array{ran_live_search: bool, note: string, candidates: array<int, array<string, string>>, snippets: array<int, array<string, string>>}
     */
    private function searchWeb(Business $business): array
    {
        $serperKey = config('services.web_search.serper_api_key');

        if (blank($serperKey)) {
            return [
                'ran_live_search' => false,
                'note' => 'Web search skipped because SERPER_API_KEY is not configured. Research used submitted details, uploaded PDFs, and accessible URLs.',
                'candidates' => [],
                'snippets' => [],
            ];
        }

        try {
            $query = trim($business->name.' '.$business->city);
            $response = Http::timeout(10)
                ->withHeaders(['X-API-KEY' => (string) $serperKey])
                ->post('https://google.serper.dev/search', [
                    'q' => $query,
                    'num' => 5,
                ]);

            if (! $response->successful()) {
                return [
                    'ran_live_search' => false,
                    'note' => 'Web search API returned HTTP '.$response->status().'. Proceeding with supplied data only.',
                    'candidates' => [],
                    'snippets' => [],
                ];
            }

            $json = $response->json() ?? [];
            $candidates = [];
            $snippets = [];

            foreach (array_slice($json['places'] ?? [], 0, 4) as $place) {
                $candidates[] = [
                    'title' => (string) ($place['title'] ?? ''),
                    'snippet' => trim((string) (($place['address'] ?? '').' '.($place['phoneNumber'] ?? ''))),
                    'address' => (string) ($place['address'] ?? ''),
                    'phone' => (string) ($place['phoneNumber'] ?? ''),
                ];
            }

            foreach (array_slice($json['organic'] ?? [], 0, 4) as $item) {
                $text = trim((string) (($item['title'] ?? '').' - '.($item['snippet'] ?? '')));
                if ($text !== '') {
                    $snippets[] = [
                        'label' => 'Web Search',
                        'url' => (string) ($item['link'] ?? ''),
                        'text' => $text,
                    ];
                }
            }

            return [
                'ran_live_search' => true,
                'note' => 'Live web search completed via Serper for "'.$query.'".',
                'candidates' => count($candidates) > 1 ? $candidates : [],
                'snippets' => $snippets,
            ];
        } catch (Throwable $e) {
            return [
                'ran_live_search' => false,
                'note' => 'Web search failed ('.$e->getMessage().'). Proceeding with supplied data only.',
                'candidates' => [],
                'snippets' => [],
            ];
        }
    }

    private function extractHtmlMetadata(string $html): string
    {
        $parts = [];

        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
            $parts[] = html_entity_decode(trim(strip_tags($m[1])), ENT_QUOTES | ENT_HTML5);
        }

        if (preg_match_all('/<meta[^>]+(?:name|property)=["\'](?:description|og:title|og:description)["\'][^>]+content=["\']([^"\']+)["\']/is', $html, $matches)) {
            foreach ($matches[1] as $meta) {
                $parts[] = html_entity_decode(trim($meta), ENT_QUOTES | ENT_HTML5);
            }
        }

        $bodyClean = (string) preg_replace('/<(script|style|noscript)[^>]*>.*?<\/\1>/is', ' ', $html);
        $visible = trim((string) preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($bodyClean), ENT_QUOTES | ENT_HTML5)));
        if ($visible !== '') {
            $parts[] = mb_substr($visible, 0, 1800);
        }

        return trim(implode("\n", array_filter(array_unique($parts))));
    }

    /**
     * @param  array<int, array{value: string, source: string}>  $phones
     * @param  array<int, array{value: string, source: string}>  $emails
     */
    private function collectContactsFromText(string $text, string $source, array &$phones, array &$emails): void
    {
        if (preg_match_all('/(?:\+?\d[\d\s\-()]{8,16}\d)/', $text, $phoneMatches)) {
            foreach (array_slice($phoneMatches[0], 0, 5) as $rawPhone) {
                $digits = preg_replace('/\D+/', '', $rawPhone);
                if ($digits !== null && strlen($digits) >= 10 && strlen($digits) <= 13) {
                    $phones[] = ['value' => trim($rawPhone), 'source' => $source];
                }
            }
        }

        if (preg_match_all('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text, $emailMatches)) {
            foreach (array_slice($emailMatches[0], 0, 4) as $email) {
                $emails[] = ['value' => strtolower(trim($email)), 'source' => $source];
            }
        }
    }

    /**
     * @param  array<int, array{value: string, source: string}>  $entries
     * @return array<string, mixed>|null
     */
    private function detectConflict(string $field, array $entries, bool $isPhone): ?array
    {
        $unique = [];
        foreach ($entries as $entry) {
            $key = $isPhone
                ? substr((string) preg_replace('/\D+/', '', $entry['value']), -10)
                : strtolower(trim($entry['value']));

            if ($key === '') {
                continue;
            }

            if (! isset($unique[$key])) {
                $unique[$key] = $entry;
            }
        }

        if (count($unique) < 2) {
            return null;
        }

        return [
            'field' => $field,
            'options' => array_values($unique),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function detectMissingInfo(Business $business): array
    {
        $missing = [];
        if (blank($business->phone)) {
            $missing[] = 'Phone number';
        }
        if (blank($business->email)) {
            $missing[] = 'Email address';
        }
        if (blank($business->address)) {
            $missing[] = 'Street address';
        }
        $hasPdf = $business->files->where('file_type', 'pdf')->isNotEmpty();
        if (! $hasPdf && blank($business->owner_notes)) {
            $missing[] = 'Pricing / menu details';
        }
        if ($business->files->where('file_type', 'image')->isEmpty()) {
            $missing[] = 'Gallery photos';
        }

        return $missing;
    }

    private function isSafePublicUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return false;
        }

        $ip = gethostbyname($host);
        if ($ip !== $host && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }

        return true;
    }
}