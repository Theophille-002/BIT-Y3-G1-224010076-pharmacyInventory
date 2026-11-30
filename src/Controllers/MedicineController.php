<?php
namespace App\Controllers;
use App\Models\Medicine; use App\Models\Supplier; use App\Support\Auth; use App\Support\Database;
class MedicineController {
    public function index(): void { $q=trim($_GET['q']??''); \render('medicines/index',['title'=>'Medicines','medicines'=>(new Medicine())->all($q),'q'=>$q]); }
    public function form(): void { Auth::requireAdmin(); $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $medicine=$id?(new Medicine())->find($id):null; if ($id && !$medicine) { \flash('error','Medicine not found.'); \redirect('index.php?route=medicines'); } \render('medicines/form',['title'=>$id?'Edit medicine':'Add medicine','medicine'=>$medicine,'suppliers'=>(new Supplier())->options(),'csrf'=>\App\Support\Csrf::token()]); }
    public function save(): void { Auth::requireAdmin(); \post_only(); \verify_post_csrf();
        $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT)?:null; $d=['name'=>trim($_POST['name']??''),'category'=>trim($_POST['category']??''),'price'=>$_POST['unit_price']??'','stock'=>$_POST['stock_qty']??'','expiry'=>$_POST['expiry_date']??'','supplier'=>$_POST['supplier_id']??''];
        $errors=[]; if ($d['name']==='') $errors[]='Medicine name is required.'; if ($d['category']==='') $errors[]='Category is required.'; if (!is_numeric($d['price']) || (float)$d['price']<0) $errors[]='Enter a valid non-negative price.'; if (filter_var($d['stock'],FILTER_VALIDATE_INT)===false || (int)$d['stock']<0) $errors[]='Stock must be a non-negative whole number.'; if ($d['expiry']!=='' && !preg_match('/^\d{4}-\d{2}-\d{2}$/',$d['expiry'])) $errors[]='Enter a valid expiry date.';
        if ($errors) { \flash('error',implode(' ',$errors)); \redirect('index.php?route=medicine-form'.($id?'&id='.$id:'')); }
        (new Medicine())->save(['name'=>$d['name'],'category'=>$d['category'],'price'=>(float)$d['price'],'stock'=>(int)$d['stock'],'expiry'=>$d['expiry']?:null,'supplier'=>$d['supplier']?:null],$id);
        \flash('success',$id?'Medicine updated.':'Medicine added.'); \redirect('index.php?route=medicines');
    }
    public function delete(): void { Auth::requireAdmin(); \post_only(); \verify_post_csrf(); $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); if (!$id) { \flash('error','Invalid medicine.'); } else { try { $ok=(new Medicine())->delete($id); \flash($ok?'success':'error',$ok?'Medicine deleted.':'Medicine not found.'); } catch (\PDOException $e) { \flash('error','This medicine has sales records and cannot be deleted.'); } } \redirect('index.php?route=medicines'); }
    public function apiSearch(): void { header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); $q=trim($_GET['q']??''); echo json_encode(['data'=>(new Medicine())->searchJson($q)],JSON_UNESCAPED_UNICODE); }
}
