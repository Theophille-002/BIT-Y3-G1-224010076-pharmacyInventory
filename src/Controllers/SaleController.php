<?php
namespace App\Controllers;
use App\Models\Sale; use App\Models\Medicine; use App\Support\Auth;
class SaleController {
    public function index(): void { \render('sales/index',['title'=>'Sales','sales'=>(new Sale())->all(),'medicines'=>(new Medicine())->all()]); }
    public function create(): void { \post_only(); \verify_post_csrf(); $medicine=filter_input(INPUT_POST,'medicine_id',FILTER_VALIDATE_INT); $quantity=filter_input(INPUT_POST,'quantity',FILTER_VALIDATE_INT); if (!$medicine||!$quantity||$quantity<1) { \flash('error','Choose a medicine and enter a quantity greater than zero.'); \redirect('index.php?route=sales'); } try { (new Sale())->create($medicine,$quantity,(int)Auth::user()['user_id']); \flash('success','Sale recorded and medicine stock updated.'); } catch (\Throwable $e) { \flash('error',$e instanceof \RuntimeException?$e->getMessage():'The sale could not be recorded.'); } \redirect('index.php?route=sales'); }
}
