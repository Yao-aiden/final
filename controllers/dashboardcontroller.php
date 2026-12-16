<?php
require_once __DIR__ . '/../core/gemini.php';

class DashboardController extends Controller {
    public function index() {
        $summary = $this->model('dashboardmodel')->summary();
        $insights = null;
        $notice = '';
        $key = defined('GEMINI_API_KEY') ? GEMINI_API_KEY : getenv('GEMINI_API_KEY');
        $model = defined('GEMINI_MODEL') ? GEMINI_MODEL : 'gemini-3.1-flash-lite';

        if ($summary['monthly']) {
            // Keep staff, customers and individual orders out of the API request.
            $data = ['monthly' => [], 'products' => []];
            foreach ($summary['monthly'] as $row) {
                $data['monthly'][] = [
                    'month' => $row['month'], 'sales' => $row['cents'] / 100, 'units' => $row['units']
                ];
            }
            foreach ($summary['products'] as $row) {
                $data['products'][] = ['id' => $row['id'], 'units' => $row['units']];
            }
            $hash = hash('sha256', json_encode([$model, $data]));
            if (!$key) {
                $notice = 'Gemini is not configured. The tables show current order data.';
            } elseif (($_SESSION['analysis']['hash'] ?? '') === $hash) {
                $insights = $_SESSION['analysis']['insights'];
            } else {
                try {
                    $insights = Gemini::analyse($data, $key, $model);
                    $_SESSION['analysis'] = ['hash' => $hash, 'insights' => $insights];
                } catch (RuntimeException $error) {
                    $notice = $error->getMessage();
                }
            }
        }

        $this->view('dashboard', [
            'months' => $summary['monthly'], 'products' => $summary['products'],
            'incomplete' => $summary['incomplete'], 'insights' => $insights, 'notice' => $notice
        ]);
    }
}
