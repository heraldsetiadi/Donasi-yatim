<?php
declare(strict_types=1);

final class AuditLogger
{
    private const ALLOWED_ROLES = ['donatur', 'admin', 'bendahara', 'pimpinan'];

    public function __construct(
        private PDO $pdo,
        private array $trustedProxies = []
    ) {}

    public function log(
        int $userId,
        string $userRole,
        string $action,
        ?string $distributionId = null,
        ?array $metadata = null,
        ?array $geo = null,
        ?array $gps = null
    ): void {
        if (!in_array($userRole, self::ALLOWED_ROLES, true)) {
            $userRole = 'admin';
        }

        $ip = $this->resolveClientIp();
        $userAgent = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
        $device = $this->parseDevice($userAgent);

        $gpsLat = (isset($gps['lat']) && is_numeric($gps['lat']) && abs((float)$gps['lat']) <= 90)
            ? (float)$gps['lat']
            : null;
        $gpsLng = (isset($gps['lng']) && is_numeric($gps['lng']) && abs((float)$gps['lng']) <= 180)
            ? (float)$gps['lng']
            : null;

        $distributionId = ($distributionId !== null && trim($distributionId) !== '')
            ? mb_substr(trim($distributionId), 0, 20)
            : null;

        $sql = 'INSERT INTO donation_usage_logs (
            occurred_at, user_id, user_role, action, distribution_id,
            ip_address, country_code, city, user_agent,
            device_type, os_name, browser_name, gps_lat, gps_lng, metadata
        ) VALUES (
            UTC_TIMESTAMP(6), :user_id, :user_role, :action, :distribution_id,
            :ip_address, :country_code, :city, :user_agent,
            :device_type, :os_name, :browser_name, :gps_lat, :gps_lng, :metadata
        )';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':user_id'         => $userId,
            ':user_role'       => $userRole,
            ':action'          => mb_substr(strtoupper(trim($action)), 0, 50),
            ':distribution_id' => $distributionId,
            ':ip_address'      => $ip,
            ':country_code'    => isset($geo['country_code']) ? strtoupper(substr((string)$geo['country_code'], 0, 2)) : null,
            ':city'            => isset($geo['city']) ? mb_substr((string)$geo['city'], 0, 100) : null,
            ':user_agent'      => mb_substr($userAgent, 0, 1000),
            ':device_type'     => $device['device_type'],
            ':os_name'         => $device['os_name'],
            ':browser_name'    => $device['browser_name'],
            ':gps_lat'         => $gpsLat,
            ':gps_lng'         => $gpsLng,
            ':metadata'        => $metadata !== null ? json_encode($metadata, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }

    private function resolveClientIp(): string
    {
        $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        if (!empty($this->trustedProxies) && in_array($remoteAddr, $this->trustedProxies, true)) {
            $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
            if ($forwarded !== '') {
                foreach (explode(',', $forwarded) as $part) {
                    $candidate = trim($part);
                    if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                        return $candidate;
                    }
                }
            }
        }

        return filter_var($remoteAddr, FILTER_VALIDATE_IP) ? $remoteAddr : '0.0.0.0';
    }

    private function parseDevice(string $ua): array
    {
        $deviceType = 'desktop';
        if (preg_match('/ipad|tablet/i', $ua)) {
            $deviceType = 'tablet';
        } elseif (preg_match('/mobile|android|iphone/i', $ua)) {
            $deviceType = 'mobile';
        }

        $os = 'Unknown';
        if (preg_match('/windows/i', $ua)) $os = 'Windows';
        elseif (preg_match('/android/i', $ua)) $os = 'Android';
        elseif (preg_match('/iphone|ipad|ios/i', $ua)) $os = 'iOS';
        elseif (preg_match('/mac os|macintosh/i', $ua)) $os = 'macOS';
        elseif (preg_match('/linux/i', $ua)) $os = 'Linux';

        $browser = 'Unknown';
        if (preg_match('/edg\//i', $ua)) $browser = 'Edge';
        elseif (preg_match('/opr\/|opera/i', $ua)) $browser = 'Opera';
        elseif (preg_match('/chrome\/|crios\//i', $ua)) $browser = 'Chrome';
        elseif (preg_match('/firefox\/|fxios\//i', $ua)) $browser = 'Firefox';
        elseif (preg_match('/safari\//i', $ua)) $browser = 'Safari';

        return [
            'device_type'  => $deviceType,
            'os_name'      => $os,
            'browser_name' => $browser,
        ];
    }
}
