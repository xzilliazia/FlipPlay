<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;

class JwtTokenService
{
    private const TTL_SECONDS = 3600;

    /**
     * @return array{token: string, expires_in: int}
     */
    public function issue(User $user): array
    {
        $secret = $this->secret();
        $issuedAt = now()->timestamp;
        $expiresAt = $issuedAt + self::TTL_SECONDS;
        $tokenId = (string) Str::uuid();

        ApiToken::create([
            'id' => $tokenId,
            'user_id' => $user->id,
            'expires_at' => now()->addSeconds(self::TTL_SECONDS),
        ]);

        $header = $this->encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
        $payload = $this->encode(json_encode([
            'sub' => $user->id,
            'jti' => $tokenId,
            'iat' => $issuedAt,
            'exp' => $expiresAt,
        ], JSON_THROW_ON_ERROR));
        $unsignedToken = "{$header}.{$payload}";

        return [
            'token' => $unsignedToken.'.'.$this->encode(hash_hmac('sha256', $unsignedToken, $secret, true)),
            'expires_in' => self::TTL_SECONDS,
        ];
    }

    /**
     * @return array{user: User, token_id: string}|null
     */
    public function authenticate(?string $token): ?array
    {
        if ($token === null || strlen($token) > 4096) {
            return null;
        }

        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$headerPart, $payloadPart, $signaturePart] = $parts;
        $header = $this->decode($headerPart);
        $payload = $this->decode($payloadPart);
        $unsignedToken = "{$headerPart}.{$payloadPart}";

        if (
            $header === null
            || $payload === null
            || ($header['alg'] ?? null) !== 'HS256'
            || ($header['typ'] ?? null) !== 'JWT'
            || ! hash_equals($this->encode(hash_hmac('sha256', $unsignedToken, $this->secret(), true)), $signaturePart)
            || ! is_int($payload['exp'] ?? null)
            || $payload['exp'] <= now()->timestamp
            || ! is_string($payload['jti'] ?? null)
            || filter_var($payload['sub'] ?? null, FILTER_VALIDATE_INT) === false
        ) {
            return null;
        }

        $tokenRecord = ApiToken::query()
            ->with('user')
            ->whereKey($payload['jti'])
            ->where('user_id', (int) $payload['sub'])
            ->where('expires_at', '>', now())
            ->first();

        if ($tokenRecord === null || $tokenRecord->user === null) {
            return null;
        }

        return [
            'user' => $tokenRecord->user,
            'token_id' => $tokenRecord->id,
        ];
    }

    private function encode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decode(string $value): ?array
    {
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        if ($decoded === false) {
            return null;
        }

        try {
            $data = json_decode($decoded, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        return is_array($data) ? $data : null;
    }

    private function secret(): string
    {
        $secret = config('app.key');

        if (! is_string($secret) || $secret === '') {
            throw new RuntimeException('APP_KEY must be configured before using JWT authentication.');
        }

        return $secret;
    }
}
