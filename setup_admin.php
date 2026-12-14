<?php
require_once __DIR__.'/config.php';
$count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && $count===0){
    csrf_check();
    $name=trim($_POST['name']??'');
    $username=trim($_POST['username']??'');
    $password=(string)($_POST['password']??'');
    $confirm=(string)($_POST['confirm']??'');
    if($name==='') $error='Nama administrator wajib diisi.';
    elseif(!preg_match('/^[A-Za-z0-9_.-]{4,40}$/',$username)) $error='Username harus 4–40 karakter, gunakan huruf, angka, titik, garis bawah, atau tanda hubung.';
    elseif(strlen($password)<12) $error='Password minimal 12 karakter.';
    elseif($password!==$confirm) $error='Konfirmasi password tidak sama.';
    else{
        try{
            $s=$pdo->prepare('INSERT INTO admins(name,username,password_hash) VALUES(?,?,?)');
            $s->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT)]);
            $count=1;
        }catch(Throwable $e){$error='Akun tidak berhasil dibuat. Periksa tabel admins dan coba lagi.';}
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Aktivasi Admin PT TAN</title><link rel="stylesheet" href="<?=e(url('assets/css/style.css'))?>"><style>
body{min-height:100vh;display:grid;place-items:center;padding:20px;background:linear-gradient(135deg,#071d32,#14527b);font-family:Arial,sans-serif}.setup-card{width:min(480px,100%);background:#fff;padding:34px;border-radius:18px;box-shadow:0 25px 75px #00182b77}.setup-logo{width:58px;height:58px;display:grid;place-items:center;border-radius:15px;background:linear-gradient(135deg,#153f60,#071c31);color:white;font-weight:900;font-size:20px}.setup-card h1{color:#112f49;font-size:25px}.setup-card p{font-size:13px;line-height:1.7;color:#718294}.setup-card label{display:block;font-size:12px;font-weight:700;margin:14px 0 6px;color:#344b60}.setup-card input{width:100%;padding:13px;border:1px solid #d9e2ea;border-radius:8px}.setup-card button,.setup-card .go{display:block;width:100%;margin-top:20px;padding:14px;border:0;border-radius:8px;background:#174d72;color:#fff;text-align:center;text-decoration:none;font-weight:800;cursor:pointer}.error{padding:12px;background:#fff0ef;color:#a32d28;border-radius:7px;font-size:12px}.success{padding:13px;background:#e8f7ef;color:#17653d;border-radius:8px;font-size:13px}
</style></head><body><main class="setup-card"><div class="setup-logo">TAN</div><p style="letter-spacing:2px;font-weight:800;color:#b78338">ADMINISTRATION SETUP</p><h1>Buat Akun Administrator</h1>
<?php if($count>0):?><div class="success">Akun administrator sudah tersedia di database. Halaman pembuatan akun pertama dikunci demi keamanan.</div><a class="go" href="<?=e(url('admin/login.php'))?>">Lanjut ke Login Admin</a><p>Jika Anda sudah memiliki akun, masuk menggunakan username dan password tersebut. Hapus file <b>setup_admin.php</b> setelah proses selesai.</p>
<?php else: ?><p>Buat akun admin pertama untuk mengelola dashboard PT TRANS ANUGRAH NUSANTARA. Tentukan sendiri username dan password.</p><?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?><form method="post" action=""><?=csrf_field()?><label>Nama administrator</label><input name="name" required maxlength="120"><label>Username</label><input name="username" required minlength="4" maxlength="40" autocomplete="username"><label>Password (minimal 12 karakter)</label><input type="password" name="password" required minlength="12" autocomplete="new-password"><label>Ulangi password</label><input type="password" name="confirm" required minlength="12" autocomplete="new-password"><button type="submit">Buat Akun Admin</button></form><?php endif;?></main></body></html>