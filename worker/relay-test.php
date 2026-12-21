<?php
require __DIR__ . '/../core/relay.php';
define('LOCAL_TEST', false);
define('RELAY_URL', 'https://example.org');
define('TURNSTILE_SECRET', 'fixture');
$_SESSION = [];
function check($value) {
    if (!$value) throw new RuntimeException('Relay test failed');
}
$key = hash_hmac('sha256', 'uiflow-relay-v1', TURNSTILE_SECRET);
$nonce = Relay::challenge();
$tag = hash_hmac('sha256', 'login:' . $nonce . ':' . hash('sha256', 'token'), $key);
check(Relay::enabled());
check(!Relay::verify('token', 'other', $tag));
check(Relay::verify('token', $nonce, $tag));
check(!Relay::verify('token', $nonce, $tag));
check(!Relay::verify('token', Relay::challenge(), $tag));
$_SESSION['challenges'][$nonce] = time() - 301;
check(!Relay::verify('token', $nonce, $tag));
$sales = Relay::sales(['monthly' => [], 'products' => []], 123, 'testhash');
$body = json_encode(['monthly'=>'one month','products'=>'summary']);
$proof = hash_hmac('sha256','insights:testhash:' . $body,$key);
check(Relay::insights('testhash',$body,$proof)['monthly']==='one month');
check(Relay::insights('changedhash',$body,$proof)===null);
check(hash_equals($sales['tag'], hash_hmac('sha256','sales:' . $sales['body'],$key)));
echo "PHP relay checks passed\n";
