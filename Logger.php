<?php

class Logger {
    private static $logFile = 'logs.json';

    public static function log($data) {
        $entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'request' => $data
        ];

        $logs = self::getLogs();
        $logs[] = $entry;

        file_put_contents(self::$logFile, json_encode($logs, JSON_PRETTY_PRINT));
    }

    public static function getLogs() {
        if (!file_exists(self::$logFile)) {
            return [];
        }
        $content = file_get_contents(self::$logFile);
        return json_decode($content, true) ?? [];
    }
}

