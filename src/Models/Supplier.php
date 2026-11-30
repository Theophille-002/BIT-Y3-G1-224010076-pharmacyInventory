<?php
namespace App\Models;
use App\Support\Database;
final class Supplier {
    public function all(): array { return Database::connection()->query('SELECT s.*, COUNT(m.medicine_id) AS medicine_count FROM suppliers s LEFT JOIN medicines m ON m.supplier_id=s.supplier_id GROUP BY s.supplier_id ORDER BY s.name')->fetchAll(); }
    public function find(int $id): ?array { $s=Database::connection()->prepare('SELECT * FROM suppliers WHERE supplier_id=:id'); $s->execute(['id'=>$id]); return $s->fetch()?:null; }
    public function save(array $d, ?int $id=null): void {
        if ($id) $sql='UPDATE suppliers SET name=:name,contact_person=:contact,phone=:phone,email=:email WHERE supplier_id=:id';
        else $sql='INSERT INTO suppliers(name,contact_person,phone,email) VALUES(:name,:contact,:phone,:email)';
        if ($id) $d['id']=$id; $s=Database::connection()->prepare($sql); $s->execute($d);
    }
    public function delete(int $id): bool { $s=Database::connection()->prepare('DELETE FROM suppliers WHERE supplier_id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
    public function options(): array { return Database::connection()->query('SELECT supplier_id,name FROM suppliers ORDER BY name')->fetchAll(); }
}
