<?php
namespace App\Models;
use App\Support\Database;
use PDOException;
final class Sale {
    public function all(): array { return Database::connection()->query('SELECT sa.*,m.name AS medicine_name,u.username AS cashier_name,(sa.quantity*sa.unit_price) AS line_total FROM sales sa JOIN medicines m ON m.medicine_id=sa.medicine_id JOIN users u ON u.user_id=sa.cashier_id ORDER BY sa.sale_date DESC,sa.sale_id DESC')->fetchAll(); }
    public function create(int $medicineId,int $quantity,int $cashierId): void {
        $pdo=Database::connection(); $pdo->beginTransaction();
        try {
            $s=$pdo->prepare('SELECT unit_price,stock_qty,expiry_date FROM medicines WHERE medicine_id=:id FOR UPDATE'); $s->execute(['id'=>$medicineId]); $m=$s->fetch();
            if (!$m) throw new \RuntimeException('The selected medicine does not exist.');
            if ($m['expiry_date'] !== null && $m['expiry_date'] < date('Y-m-d')) throw new \RuntimeException('This medicine has expired and cannot be sold.');
            if ($quantity<1 || $quantity>(int)$m['stock_qty']) throw new \RuntimeException('Quantity exceeds available stock.');
            $i=$pdo->prepare('INSERT INTO sales(medicine_id,quantity,unit_price,sale_date,cashier_id) VALUES(:m,:q,:p,NOW(),:c)');
            $i->execute(['m'=>$medicineId,'q'=>$quantity,'p'=>$m['unit_price'],'c'=>$cashierId]);
            $u=$pdo->prepare('UPDATE medicines SET stock_qty=stock_qty-:q WHERE medicine_id=:m'); $u->execute(['q'=>$quantity,'m'=>$medicineId]);
            $pdo->commit();
        } catch (\Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
    }
}
