<?php
declare(strict_types=1);
require __DIR__.'/app/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['ok'=>false]);exit;}
$secret=(string)($config['payments']['paystack_secret_key']??'');$raw=file_get_contents('php://input')?:'';$signature=(string)($_SERVER['HTTP_X_PAYSTACK_SIGNATURE']??'');
if($secret===''||$signature===''||!hash_equals(hash_hmac('sha512',$raw,$secret),$signature)){http_response_code(401);echo json_encode(['ok'=>false]);exit;}
$event=json_decode($raw,true);if(($event['event']??'')!=='charge.success'){http_response_code(200);echo json_encode(['ok'=>true]);exit;}
$data=$event['data']??[];$reference=(string)($data['reference']??'');$amount=(int)($data['amount']??0);$currency=(string)($data['currency']??'');
if($reference===''||$currency!=='NGN'){http_response_code(200);echo json_encode(['ok'=>true]);exit;}
try{
 $pdo->beginTransaction();
 $payment=db_one($pdo,'SELECT p.*,i.amount invoice_amount,i.amount_paid FROM payments p JOIN invoices i ON i.id=p.invoice_id AND i.school_id=p.school_id WHERE p.reference=? FOR UPDATE',[$reference]);
 if($payment&&$payment['status']==='pending'&&$amount===(int)round((float)$payment['amount']*100)){
  $pdo->prepare("UPDATE payments SET status='successful',paid_at=NOW() WHERE id=? AND school_id=? AND status='pending'")->execute([$payment['id'],$payment['school_id']]);
  $paid=(float)$payment['amount_paid']+(float)$payment['amount'];$status=$paid>=(float)$payment['invoice_amount']?'paid':'partial';
  $pdo->prepare('UPDATE invoices SET amount_paid=?,status=? WHERE id=? AND school_id=?')->execute([$paid,$status,$payment['invoice_id'],$payment['school_id']]);
 }
 $pdo->commit();echo json_encode(['ok'=>true]);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log($e->getMessage());http_response_code(500);echo json_encode(['ok'=>false]);}
