<?php
require_once __DIR__.'/../config.php';
if(!empty($_SESSION['admin_id'])) go('/admin/index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $s=$pdo->prepare('SELECT id,name,username,password_hash FROM admins WHERE username=? LIMIT 1');
    $s->execute([trim($_POST['username']??'')]);$admin=$s->fetch();
    if($admin && password_verify((string)($_POST['password']??''),$admin['password_hash'])){
        session_regenerate_id(true);
        $_SESSION['admin_id']=(int)$admin['id'];
        $_SESSION['admin_name']=$admin['name'];
        $_SESSION['csrf']=bin2hex(random_bytes(32));
        go('/admin/index.php');
    }
    $error='Username atau password tidak sesuai.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin PT TAN</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="login-wrap"><div class="login-box"><a class="brand" href="../index.php"><span class="brand-mark">TAN</span><span><b>PT. TRANS ANUGRAH NUSANTARA</b><small>ADMINISTRATION PORTAL</small></span></a><h1 style="margin-top:35px">Masuk Admin</h1><p style="font-size:12px;color:#718196">Kelola permohonan kerja sama dan informasi website.</p><?php if($error):?><div class="alert" style="background:#fff0f0;color:#a11"><?=e($error)?></div><?php endif;?><form method="post" action=""><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label style="font-size:11px;font-weight:700">Username</label><input name="username" required autocomplete="username"><label style="font-size:11px;font-weight:700">Password</label><input type="password" name="password" required autocomplete="current-password"><button class="btn btn-blue" style="width:100%;justify-content:center">Login Admin →</button></form><p style="font-size:10px;color:#8998a7;margin-top:22px">Akses khusus administrator perusahaan.</p></div></body></html>