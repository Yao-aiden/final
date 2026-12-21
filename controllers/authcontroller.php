<?php
require_once __DIR__ . '/../core/relay.php';
class AuthController extends Controller {
    private function verifyCaptcha($token) {
        if (!is_string($token) || $token === '' || strlen($token) > 2048 ||
            TURNSTILE_SECRET === '' || TURNSTILE_SITE === '') return false;

        if (Relay::enabled()) {
            return Relay::verify($token, $_POST['challenge'] ?? '', $_POST['proof'] ?? '');
        }

        $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($curl, [
            CURLOPT_POSTFIELDS => http_build_query(['secret' => TURNSTILE_SECRET, 'response' => $token]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10
        ]);
        $result = json_decode(curl_exec($curl) ?: '{}', true);
        curl_close($curl);
        if (($result['success'] ?? false) !== true) return false;
        $test = $result['metadata']['result_with_testing_key'] ?? false;
        if (LOCAL_TEST) return $test;
        return !$test && ($result['hostname'] ?? '') === TURNSTILE_HOST
            && ($result['action'] ?? '') === 'uiflow_login';
    }

    public function login() {
        $error = '';
        $id = trim($_POST['staff_num'] ?? '');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->verifyCaptcha($_POST['cf-turnstile-response'] ?? '')) {
                $error = 'Verification failed. Please try again.';
            } else {
                $staff = $this->model('staffmodel');
                if ($staff->authenticate($id, $_POST['password'] ?? '')) {
                    session_regenerate_id(true);
                    $_SESSION = ['staff_id' => $staff->readById($id)['fld_staff_num']];
                    header('Location: ' . BASE_URL, true, 303);
                    exit;
                }
                $error = 'Incorrect staff ID or password.';
            }
        }
        $this->view('login', ['error' => $error, 'id' => $id]);
    }

    public function logout() {
        $_SESSION = [];
        setcookie(session_name(), '', time() - 3600, session_get_cookie_params()['path']);
        session_destroy();
        header('Location: ' . BASE_URL . 'authcontroller/login', true, 303);
        exit;
    }
}
