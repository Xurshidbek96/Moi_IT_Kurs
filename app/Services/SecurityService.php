<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SecurityService
{
    /**
     * Generate a secure random token.
     *
     * @param int $length
     * @return string
     */
    public function generateSecureToken(int $length = 32): string
    {
        return Str::random($length);
    }

    /**
     * Hash a password securely.
     *
     * @param string $password
     * @return string
     */
    public function hashPassword(string $password): string
    {
        return Hash::make($password);
    }

    /**
     * Verify a password against its hash.
     *
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return Hash::check($password, $hash);
    }

    /**
     * Sanitize user input to prevent XSS attacks.
     *
     * @param string $input
     * @return string
     */
    public function sanitizeInput(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate file upload security.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param array $allowedTypes
     * @param int $maxSize
     * @return array
     */
    public function validateFileUpload($file, array $allowedTypes = [], int $maxSize = 2048): array
    {
        $errors = [];

        // Check file size (in KB)
        if ($file->getSize() > $maxSize * 1024) {
            $errors[] = "File size exceeds maximum allowed size of {$maxSize}KB";
        }

        // Check file type
        if (!empty($allowedTypes) && !in_array($file->getClientOriginalExtension(), $allowedTypes)) {
            $errors[] = "File type not allowed. Allowed types: " . implode(', ', $allowedTypes);
        }

        // Check MIME type
        $allowedMimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];

        $extension = $file->getClientOriginalExtension();
        if (isset($allowedMimes[$extension]) && $file->getMimeType() !== $allowedMimes[$extension]) {
            $errors[] = "File MIME type does not match extension";
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Log security events.
     *
     * @param string $event
     * @param array $data
     * @return void
     */
    public function logSecurityEvent(string $event, array $data = []): void
    {
        Log::channel('security')->info($event, array_merge($data, [
            'timestamp' => Carbon::now()->toISOString(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => auth()->id(),
        ]));
    }

    /**
     * Check if IP is in whitelist.
     *
     * @param string $ip
     * @param array $whitelist
     * @return bool
     */
    public function isIpWhitelisted(string $ip, array $whitelist = []): bool
    {
        if (empty($whitelist)) {
            return true;
        }

        foreach ($whitelist as $allowedIp) {
            if ($this->ipMatches($ip, $allowedIp)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if IP matches pattern (supports CIDR notation).
     *
     * @param string $ip
     * @param string $pattern
     * @return bool
     */
    private function ipMatches(string $ip, string $pattern): bool
    {
        if ($ip === $pattern) {
            return true;
        }

        if (strpos($pattern, '/') !== false) {
            list($subnet, $mask) = explode('/', $pattern);
            return (ip2long($ip) & ~((1 << (32 - $mask)) - 1)) === ip2long($subnet);
        }

        return false;
    }

    /**
     * Generate CSRF token.
     *
     * @return string
     */
    public function generateCsrfToken(): string
    {
        return csrf_token();
    }

    /**
     * Validate CSRF token.
     *
     * @param string $token
     * @return bool
     */
    public function validateCsrfToken(string $token): bool
    {
        return hash_equals(session()->token(), $token);
    }

    /**
     * Encrypt sensitive data.
     *
     * @param string $data
     * @return string
     */
    public function encryptData(string $data): string
    {
        return encrypt($data);
    }

    /**
     * Decrypt sensitive data.
     *
     * @param string $encryptedData
     * @return string|null
     */
    public function decryptData(string $encryptedData): ?string
    {
        try {
            return decrypt($encryptedData);
        } catch (\Exception $e) {
            $this->logSecurityEvent('Decryption failed', ['error' => $e->getMessage()]);
            return null;
        }
    }
}