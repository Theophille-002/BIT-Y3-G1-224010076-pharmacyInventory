<?php
namespace App\Controllers;
use App\Support\Database;
use App\Models\Medicine;
class DashboardController {
    public function index(): void {
        $pdo=Database::connection();
        $sales=(int)$pdo->query('SELECT COUNT(*) FROM sales WHERE DATE(sale_date)=CURDATE()')->fetchColumn();
        $value=(float)$pdo->query('SELECT COALESCE(SUM(quantity*unit_price),0) FROM sales WHERE DATE(sale_date)=CURDATE()')->fetchColumn();
        \render('dashboard/index',['title'=>'Dashboard','medicineCount'=>(new Medicine())->count(),'lowStock'=>(new Medicine())->lowStock(),'todaySales'=>$sales,'todayValue'=>$value]);
    }
}
