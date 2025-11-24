<?php
class SimpleSession {
    private $session_file = __DIR__ . '/../sessions.json';

    public function __construct() {
        if (!file_exists($this->session_file)) {
            file_put_contents($this->session_file, json_encode([]));
        }
    }

    public function set($key, $value, $ttl = 3600) {
        $sessions = json_decode(file_get_contents($this->session_file), true);
        $sessions[$key] = ['value' => $value, 'expires' => time() + $ttl];
        file_put_contents($this->session_file, json_encode($sessions));
    }

    public function get($key) {
        $sessions = json_decode(file_get_contents($this->session_file), true);
        if (isset($sessions[$key]) && $sessions[$key]['expires'] > time()) {
            return $sessions[$key]['value'];
        }
        return null;
    }

    public function delete($key) {
        $sessions = json_decode(file_get_contents($this->session_file), true);
        unset($sessions[$key]);
        file_put_contents($this->session_file, json_encode($sessions));
    }
}
?>