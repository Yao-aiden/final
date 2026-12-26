<?php
// Run from a disposable release directory with its own config.php and seeded schema.
if (PHP_SAPI !== 'cli') exit;
require 'config.php';
if (!LOCAL_TEST) exit('Use a local test database.');
require 'core/controller.php';
require 'core/database.php';
require 'core/pricedorders.php';
require 'models/ordercontext.php';
require 'models/orderreferences.php';
require 'models/dashboardmodel.php';
require 'models/staffmodel.php';
require 'models/customermodel.php';
require 'models/productmodel.php';

session_start();
define('BASE_URL', './');
define('IS_ADMIN', true);
define('CURRENT_STAFF', ['fld_staff_name'=>'QA','fld_staff_email'=>'qa@example.org']);
$tag = 'QA'.bin2hex(random_bytes(4));
$checks = [];
function verify($ok, $label) {
    global $checks;
    if (!$ok) throw new Exception($label);
    $checks[] = $label;
}
function render($controller, $method, ...$args) {
    ob_start();
    try {
        $controller->$method(...$args);
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}
function sales() {
    $data = (new DashboardModel())->summary();
    return array_sum(array_column($data['monthly'], 'cents'));
}
$products = new ProductModel();
$customers = new CustomerModel();
$staff = new StaffModel();
$orders = new OrderModel();
$details = new PricedDetails();
$ids = [];
$created = [];
$initial = sales();
try {
    $password = bin2hex(random_bytes(16));
    $employee = ['staff_num'=>$tag,'staff_name'=>'QA Staff','staff_phone'=>'000',
        'staff_email'=>'qa@example.org','staff_password'=>$password,'staff_role'=>'Normal Staff'];
    $staff->create($employee);
    $created[] = $staff;
    verify(!$staff->authenticate($tag, 'wrong') && $staff->authenticate($tag, $password), 'staff password');
    $employee['staff_password'] = '';
    $staff->update(['original_staff_num'=>$tag,'staff_name'=>'QA Updated'] + $employee);
    verify($staff->authenticate($tag,$password) && $staff->readById($tag)['fld_staff_name']==='QA Updated', 'staff edit');
    $customer = ['customer_num'=>$tag,'customer_name'=>'QA Customer','customer_gender'=>'Male',
        'customer_phone'=>'000','register_date'=>'2026-12-26'];
    $customers->create($customer);
    $created[] = $customers;
    $customers->update(['original_customer_num'=>$tag,'customer_name'=>'QA Client'] + $customer);
    verify($customers->readById($tag)['fld_customer_name']==='QA Client','customer edit');
    $product = ['product_num'=>$tag,'product_name'=>'QA Product','product_price'=>'12.50',
        'product_brand'=>'QA','product_condition'=>'New','product_year'=>'2026','product_quantity'=>20];
    $products->create($product);
    $created[] = $products;
    $data = ['order_date'=>'2026-12-26','staff_num'=>$tag,'customer_num'=>$tag];
    $ids[] = $orders->create($data);
    $ids[] = $orders->create($data);
    [$a,$b] = $ids;
    $orders->update(['order_num'=>$a,'order_date'=>'2026-12-25'] + $data);
    verify($orders->readById($a)['fld_order_date']==='2026-12-25','order edit');
    // The course layout is required once per PHP request. Capture the view
    // data here so several simulated tab requests can share one test process.
    $controller = new class extends FinalDetailController {
        protected function view($view, $data = []) {
            echo $data['order']['fld_order_num'];
        }
    };
    $write = function ($method, $form, ...$args) use ($controller, $a, $b) {
        render($controller,'index',$b);
        $_POST = $form;
        $_SESSION['current_order_num'] = OrderContext::resolve($method,$form,$args[0] ?? null);
        $page = render($controller,$method,...$args);
        verify($page === (string)$a,"tab $method");
    };
    $form = ['order_num'=>$a,'product_num'=>$tag,'quantity'=>3];
    $write('save',$form);
    $line = $details->readByOrder($a)[0];
    $id = $line['fld_order_detail_num'];
    verify(!$details->readByOrder($b) && sales()===$initial+3750,'order isolation and sales');
    $products->update(['original_product_num'=>$tag,'product_price'=>'18.00','product_image'=>''] + $product);
    verify((float)$products->readById($tag)['fld_product_price']===18.0,'catalogue repriced');
    foreach (['productcontroller'=>$products,'staffcontroller'=>$staff,'customercontroller'=>$customers] as $page=>$model) {
        verify(OrderReferences::inUse($page,$tag),"guard $page");
        try {
            $model->delete($tag);
            throw new Exception("Missing foreign key for $page");
        } catch (PDOException $e) {
            verify(($e->errorInfo[1] ?? 0)===1451,"restrict $page");
        }
    }
    $invoice = render(new FinalOrderController(),'invoice',$a);
    foreach (['QA Client','QA Updated','QA Product','$37.50'] as $value) {
        verify(strpos($invoice,$value)!==false,"invoice $value");
    }
    verify(sales()===$initial+3750,'unchanged sales');
    $edit = ['detail_num'=>$id,'quantity'=>4] + $form;
    $write('update',$edit);
    verify(sales()===$initial+5000,'quantity retains price');
    $other = $products->readById('P001');
    $write('update',['product_num'=>'P001'] + $edit);
    verify(sales()===$initial+4*(int)round(100*$other['fld_product_price']),'replacement price');
    $write('update',$edit);
    verify(sales()===$initial+7200,'new price on return');
    $write('delete',[],$id);
    verify(!$details->readByOrder($a) && sales()===$initial,'empty order');
} finally {
    foreach ($ids as $order) $orders->delete($order);
    foreach ($created as $model) $model->delete($tag);
    session_destroy();
}
verify(sales()===$initial,'restored sales');
echo json_encode($checks);
