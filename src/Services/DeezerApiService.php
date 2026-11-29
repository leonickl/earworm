<?php

namespace App\Services;

use Exception;

class DeezerApiService
{
    private function get(string $url): ?array
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $body = curl_exec($ch);

        if ($body === false) {
            throw new Exception('cURL error: ' . curl_error($ch));
            curl_close($ch);

            return null;
        }

        curl_close($ch);

        $data = json_decode($body, true);

        return is_array($data) ? $data : null;
    }

    public function previewByIsrc(string $isrc): ?string
    {
        $data = $this->get('https://api.deezer.com/track/isrc:' . rawurlencode($isrc));

        // Deezer returns HTTP 200 even for errors, so check the body
        if (!$data || isset($data['error']) || empty($data['preview'])) {
            return null;
        }

        return $data['preview'];
    }

    public function previewBySearch(string $artist, string $title): ?string
    {
        $data = $this->get('https://api.deezer.com/search?' . http_build_query([
            'q' => sprintf('artist:"%s" track:"%s"', $artist, $title),
        ]));

        if (!$data || empty($data['data'][0]['preview'])) {
            return null;
        }

        return $data['data'][0]['preview'];
    }

    public function preview(string $isrc, string $artist, string $title): ?string
    {
        return $this->previewByIsrc($isrc) ?? $this->previewBySearch($artist, $title);
    }
}
