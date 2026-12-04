<?php
require_once dirname(__DIR__).'/bootstrap.php';
require_once dirname(__DIR__).'/Core/view.php';
require_once dirname(__DIR__).'/Models/Order.php';
$user=requireLogin(); if ($user['role']==='farmer' && $user['approval_status']!=='approved') { header('Location: /dashboard.php'); exit; }
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $error='';
if (!$id) { $orders=OrderModel::list($user); $pageTitle='Orders'; renderView('orders/list',get_defined_vars()); return; }
try { $order=OrderModel::get($id,$user); } catch(DomainException $e) { http_response_code(404); exit('Order not available.'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    checkCsrf();
    try { OrderModel::act($id,$user,(string)($_POST['action']??''),trim((string)($_POST['body']??''))); header('Location: /orders.php?id='.$id); exit; }
    catch(DomainException $e) { $error=$e->getMessage(); } catch(Throwable $e) { error_log('Order: '.$e->getMessage()); $error='Could not update order. Try again.'; }
}
$items=OrderModel::items($id); $messages=$user['role']==='admin'?[]:OrderModel::messages($id); OrderModel::markRead($id,$user,$messages); $pageTitle='Order #'.$id; renderView('orders/detail',get_defined_vars());
