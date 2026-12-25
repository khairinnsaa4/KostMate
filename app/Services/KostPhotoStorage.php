<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Exception\ConfigurationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class KostPhotoStorage
{
    public function upload(UploadedFile $file, int $kostId): string
    {
        $cloudinary = $this->client();
        $path = $file->getRealPath();
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('The uploaded image file is unavailable.');
        }

        $response = $cloudinary->uploadApi()->upload($path, [
            'public_id' => "kostmate/kost_{$kostId}/".Str::uuid(),
            'overwrite' => false,
            'resource_type' => 'image',
        ]);

        $publicId = $response['public_id'] ?? null;
        $cloudName = $cloudinary->configuration->cloud->cloudName;

        if (! is_string($publicId) || $publicId === '' || ! is_string($cloudName) || $cloudName === '') {
            throw new RuntimeException('Cloudinary returned an incomplete image reference.');
        }

        return "cloudinary://{$cloudName}/{$publicId}";
    }

    public function delete(string $reference): void
    {
        $parts = parse_url($reference);
        $cloudName = $parts['host'] ?? null;
        $publicId = ltrim($parts['path'] ?? '', '/');

        if (($parts['scheme'] ?? null) !== 'cloudinary' || ! $cloudName || ! $publicId) {
            throw new InvalidArgumentException('Invalid Cloudinary image reference.');
        }

        $cloudinary = $this->client();
        if ($cloudinary->configuration->cloud->cloudName !== $cloudName) {
            throw new ConfigurationException('The image belongs to a different Cloudinary cloud.');
        }

        $response = $cloudinary->uploadApi()->destroy($publicId);
        if (! in_array($response['result'] ?? null, ['ok', 'not found'], true)) {
            throw new RuntimeException('Cloudinary did not confirm image deletion.');
        }
    }

    public static function deliveryUrl(string $reference): string
    {
        $parts = parse_url($reference);
        $cloudName = $parts['host'] ?? null;
        $publicId = ltrim($parts['path'] ?? '', '/');

        if (($parts['scheme'] ?? null) !== 'cloudinary' || ! $cloudName || ! $publicId) {
            throw new InvalidArgumentException('Invalid Cloudinary image reference.');
        }

        $encodedPublicId = implode('/', array_map('rawurlencode', explode('/', $publicId)));

        return "https://res.cloudinary.com/{$cloudName}/image/upload/{$encodedPublicId}";
    }

    private function client(): Cloudinary
    {
        $url = config('services.cloudinary.url');
        if (! is_string($url) || trim($url) === '') {
            throw new ConfigurationException('CLOUDINARY_URL is not configured.');
        }

        return new Cloudinary($url);
    }
}
