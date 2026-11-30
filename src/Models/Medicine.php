<?php
namespace App\Models;
use App\Support\Database;
final class Medicine {
    public function all(string $search=''): array {
        $sql='SELECT m.*, s.name AS supplier_name FROM medicines m LEFT JOIN suppliers s ON s.supplier_id=m.supplier_id';
        $params=[]; if ($search!=='') { $sql.=' WHERE m.name LIKE :q OR m.category LIKE :q OR s.name LIKE :q'; $params['q']='%'.$search.'%'; }
        $sql.=' ORDER BY m.name'; $st=Database::connection()->prepare($sql); $st->execute($params); return $st->fetchAll();
    }
    public function find(int $id): ?array { $s=Database::connection()->prepare('SELECT * FROM medicines WHERE medicine_id=:id'); $s->execute(['id'=>$id]); return $s->fetch()?:null; }
    public function save(array $d, ?int $id=null): void {
        if ($id) $sql='UPDATE medicines SET name=:name,category=:category,unit_price=:price,stock_qty=:stock,expiry_date=:expiry,supplier_id=:supplier WHERE medicine_id=:id';
        else $sql='INSERT INTO medicines(name,category,unit_price,stock_qty,expiry_date,supplier_id) VALUES(:name,:category,:price,:stock,:expiry,:supplier)';
        $d['supplier'] = $d['supplier'] ?: null; if ($id) $d['id']=$id;
        $s=Database::connection()->prepare($sql); $s->execute($d);
    }
    public function delete(int $id): bool { $s=Database::connection()->prepare('DELETE FROM medicines WHERE medicine_id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
    public function count(): int { return (int)Database::connection()->query('SELECT COUNT(*) FROM medicines')->fetchColumn(); }
    public function lowStock(): array { return Database::connection()->query('SELECT * FROM medicines WHERE stock_qty <= 10 ORDER BY stock_qty, name')->fetchAll(); }
    public function searchJson(string $q): array { $s=Database::connection()->prepare('SELECT medicine_id,name,category,unit_price,stock_qty,expiry_date FROM medicines WHERE name LIKE :q OR category LIKE :q ORDER BY name LIMIT 10'); $s->execute(['q'=>'%'.$q.'%']); return $s->fetchAll(); }
}
