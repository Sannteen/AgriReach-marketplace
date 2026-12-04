<?php
require_once dirname(__DIR__).'/bootstrap.php';
require_once dirname(__DIR__).'/Core/view.php';
require_once dirname(__DIR__).'/Models/Order.php';
$user=requireLogin(); if ($user['role']!=='buyer') { http_response_code(403); exit('Buyer access required.'); }
$cart=$_SESSION['cart']??[]; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    try {
        $action=$_POST['action']??'';
        if ($action==='checkout') { OrderModel::checkout((int)$user['id'],$cart,is_array($_POST['method']??null)?$_POST['method']:[]); unset($_SESSION['cart']); flash('Order requests sent.'); header('Location: /orders.php'); exit; }
        $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); $qty=filter_input(INPUT_POST,'quantity',FILTER_VALIDATE_INT);
        if (!$id || $id<1) throw new DomainException('Invalid product.');
        if ($action==='remove') unset($cart[$id]);
        elseif (in_array($action,['add','update'],true)) {
            $p=OrderModel::listing($id); $qty=$qty?:0;
            if ($action==='add') $qty+=($cart[$id]??0);
            if (!$p || $qty<1 || $qty>10000 || $qty>$p['quantity'] || (!isset($cart[$id]) && count($cart)>=50)) throw new DomainException('Invalid quantity or product unavailable.');
            $cart[$id]=$qty;
        } else throw new DomainException('Invalid action.');
        $_SESSION['cart']=$cart; header('Location: /cart.php'); exit;
    } catch(DomainException $e) { $error=$e->getMessage(); } catch(Throwable $e) { error_log('Cart: '.$e->getMessage()); $error='Could not process cart. Try again.'; }
}
$groups=[]; $unavailable=[]; $total=0;
foreach ($cart as $id=>$qty) { $p=OrderModel::listing((int)$id); if (!$p || $qty>$p['quantity']) { $unavailable[]=$id; continue; } $p['requested']=$qty; $groups[$p['farmer_id']][]=$p; $total+=$qty*$p['price']; }
$pageTitle='My Cart'; renderView('orders/cart',get_defined_vars());
