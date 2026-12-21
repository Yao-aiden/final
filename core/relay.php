<?php
class Relay {
    public static function enabled() {
        return !LOCAL_TEST && defined('RELAY_URL') && RELAY_URL !== '';
    }

    private static function sign($message) {
        $key = hash_hmac('sha256', 'uiflow-relay-v1', TURNSTILE_SECRET);
        return hash_hmac('sha256', $message, $key);
    }

    public static function challenge() {
        $nonce = bin2hex(random_bytes(24));
        $recent = array_slice($_SESSION['challenges'] ?? [], -4, null, true);
        $recent[$nonce] = time();
        $_SESSION['challenges'] = $recent;
        return $nonce;
    }

    public static function verify($token, $nonce, $proof) {
        if (!is_string($nonce) || !isset($_SESSION['challenges'][$nonce])) return false;
        $age = time() - $_SESSION['challenges'][$nonce];
        unset($_SESSION['challenges'][$nonce]);
        return $age >= 0 && $age <= 300 && is_string($proof) &&
            hash_equals(self::sign('login:' . $nonce . ':' . hash('sha256', $token)), $proof);
    }

    public static function insights($hash, $body, $tag) {
        if (!is_string($body) || !is_string($tag) || strlen($body) > 20000 ||
            !hash_equals(self::sign('insights:' . $hash . ':' . $body), $tag)) return null;
        $output = json_decode($body, true);
        return is_string($output['monthly'] ?? null) && is_string($output['products'] ?? null) ? $output : null;
    }

    public static function sales($data, $timestamp, $hash) {
        $body = json_encode(['hash' => $hash, 'time' => $timestamp, 'data' => $data], JSON_THROW_ON_ERROR);
        return ['body' => $body, 'tag' => self::sign('sales:' . $body)];
    }
}
