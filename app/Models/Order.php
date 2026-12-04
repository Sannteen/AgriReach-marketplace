<?php
class OrderModel {
    public static function query(string $sql, array $params=[]): PDOStatement {
        $s=db()->prepare($sql); $s->execute($params); return $s;
    }
    public static function listing(int $id, bool $lock=false): array|false {
        return self::query("SELECT p.*,u.full_name AS farmer FROM products p JOIN users u ON u.id=p.farmer_id WHERE p.id=? AND p.status='available' AND u.role='farmer' AND u.is_active=1 AND u.approval_status='approved'".($lock?' FOR UPDATE':''),[$id])->fetch();
    }
    public static function checkout(int $buyer, array $cart, array $methods): void {
        if (!$cart || count($cart)>50) throw new DomainException('Cart is empty or too large.');
        $pdo=db(); $pdo->beginTransaction();
        try {
            ksort($cart); $groups=[];
            foreach ($cart as $id=>$qty) {
                $p=self::listing((int)$id,true);
                if (!$p || $qty<1 || $qty>10000 || $qty>$p['quantity']) throw new DomainException('A product is unavailable or has insufficient stock. Update your cart.');
                $p['requested']=$qty; $groups[$p['farmer_id']][]=$p;
            }
            foreach ($groups as $farmer=>$items) {
                $method=$methods[$farmer]??'';
                if (!in_array($method,['pickup','delivery'],true)) throw new DomainException('Choose a fulfilment method for every farmer.');
                foreach ($items as $p) if (!$p[$method.'_available']) throw new DomainException('Selected fulfilment method is not offered for every item from this farmer.');
                self::query('INSERT INTO orders(buyer_id,farmer_id,total,fulfilment) VALUES(?,?,0,?)',[$buyer,$farmer,$method]);
                $order=(int)$pdo->lastInsertId();
                foreach ($items as $p) self::query('INSERT INTO order_items(order_id,product_id,product_name,unit,quantity,unit_price) VALUES(?,?,?,?,?,?)',[$order,$p['id'],$p['name'],$p['unit'],$p['requested'],$p['price']]);
                self::query('UPDATE orders SET total=(SELECT SUM(quantity*unit_price) FROM order_items WHERE order_id=?) WHERE id=?',[$order,$order]);
            }
            $pdo->commit();
        } catch(Throwable $e) { $pdo->rollBack(); throw $e; }
    }
    public static function list(array $u): array {
        $where=match($u['role']) {'buyer'=>' WHERE o.buyer_id=?','farmer'=>' WHERE o.farmer_id=?',default=>''};
        return self::query('SELECT o.*,b.full_name AS buyer,f.full_name AS farmer FROM orders o JOIN users b ON b.id=o.buyer_id JOIN users f ON f.id=o.farmer_id'.$where.' ORDER BY o.id DESC',$where?[$u['id']]:[])->fetchAll();
    }
    // Count only incoming unread messages on orders belonging to this account.
    public static function unreadCounts(array $u): array {
        $owner = match($u['role']) {'buyer'=>'buyer_id','farmer'=>'farmer_id',default=>null};
        if (!$owner || ($u['role']==='farmer' && $u['approval_status']!=='approved')) return [];
        return self::query("SELECT m.order_id, COUNT(*) FROM order_messages m JOIN orders o ON o.id=m.order_id WHERE o.$owner=? AND m.sender_id<>? AND m.is_read=0 GROUP BY m.order_id", [$u['id'],$u['id']])->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    // Mark only messages actually loaded for the authorized conversation.
    public static function markRead(int $id,array $u,array $messages): void {
        if (!in_array($u['role'],['buyer','farmer'],true)) return;
        self::get($id,$u);
        $ids=[];
        foreach ($messages as $m) if ($m['sender_id']!=$u['id'] && !$m['is_read']) $ids[]=(int)$m['id'];
        if (!$ids) return;
        $slots=implode(',',array_fill(0,count($ids),'?'));
        self::query("UPDATE order_messages SET is_read=1 WHERE order_id=? AND sender_id<>? AND id IN ($slots)",array_merge([$id,$u['id']],$ids));
    }
    public static function get(int $id,array $u,bool $lock=false): array {
        $o=self::query('SELECT o.*,b.full_name AS buyer,f.full_name AS farmer FROM orders o JOIN users b ON b.id=o.buyer_id JOIN users f ON f.id=o.farmer_id WHERE o.id=?'.($lock?' FOR UPDATE':''),[$id])->fetch();
        if (!$o || ($u['role']!=='admin' && !($u['role']==='buyer' && $o['buyer_id']==$u['id']) && !($u['role']==='farmer' && $o['farmer_id']==$u['id']))) throw new DomainException('Order not available.');
        return $o;
    }
    public static function items(int $id): array { return self::query('SELECT * FROM order_items WHERE order_id=? ORDER BY product_id,id',[$id])->fetchAll(); }
    public static function messages(int $id): array { return self::query('SELECT m.*,u.full_name FROM order_messages m JOIN users u ON u.id=m.sender_id WHERE order_id=? ORDER BY m.id',[$id])->fetchAll(); }
    public static function act(int $id,array $u,string $action,string $body): void {
        $pdo=db(); $pdo->beginTransaction();
        try {
            $o=self::get($id,$u,true);
            if ($u['role']==='admin') throw new DomainException('Administrators have read-only order access.');
            if ($action==='message') {
                if ($body==='' || mb_strlen($body)>1000) throw new DomainException('Enter a message of 1–1000 characters.');
                self::query('INSERT INTO order_messages(order_id,sender_id,body) VALUES(?,?,?)',[$id,$u['id'],$body]);
            } else {
                $allowed=$u['role']==='buyer' && $o['status']==='pending' ? ['cancelled'] : ($u['role']==='farmer' ? match($o['status']) {'pending'=>['accepted','declined'],'accepted'=>['completed'],default=>[]} : []);
                if (!in_array($action,$allowed,true)) throw new DomainException('This status change is not allowed.');
                if ($action==='accepted') foreach (self::items($id) as $item) {
                    $p=self::listing((int)$item['product_id'],true);
                    if (!$p || $p['farmer_id']!=$u['id'] || $p['quantity']<$item['quantity'] || !$p[$o['fulfilment'].'_available']) throw new DomainException('Stock or fulfilment is no longer available. Decline the order or update the listing.');
                    $remaining=$p['quantity']-$item['quantity'];
                    self::query('UPDATE products SET quantity=?,status=? WHERE id=?',[$remaining,$remaining?'available':'sold_out',$p['id']]);
                }
                self::query('UPDATE orders SET status=? WHERE id=?',[$action,$id]);
            }
            $pdo->commit();
        } catch(Throwable $e) { $pdo->rollBack(); throw $e; }
    }
}
