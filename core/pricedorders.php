<?php
require_once 'controllers/ordercontroller.php';
require_once 'controllers/orderdetailcontroller.php';
require_once 'models/priceddetails.php';

// Substitute the Final model only where the original controllers request order details.
trait UsesPricedDetails {
    protected function model($model) {
        return $model === 'orderdetailmodel' ? new PricedDetails() : parent::model($model);
    }
}

class FinalOrderController extends OrderController {
    use UsesPricedDetails;
}
class FinalDetailController extends OrderDetailController {
    use UsesPricedDetails;
}
