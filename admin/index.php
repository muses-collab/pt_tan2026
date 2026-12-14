<?php
require_once __DIR__.'/../config.php';admin_only();
function table_exists($pdo, $table) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.tables
        WHERE table_schema = DATABASE()
        AND table_name = ?
    ");
    $stmt->execute([$table]);

    return (int) $stmt->fetchColumn() > 0;
}




$total=(int)$pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
$new=(int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='baru'")->fetchColumn();
$processed=(int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='diproses'")->fetchColumn();
$partner=(int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE inquiry_type='partnership'")->fetchColumn();
$quotes=table_exists($pdo,'quotations')?(int)$pdo->query('SELECT COUNT(*) FROM quotations')->fetchColumn():0;
$byStatus=$pdo->query('SELECT status,COUNT(*) total FROM inquiries GROUP BY status')->fetchAll();
$byMonth=$pdo->query("SELECT DATE_FORMAT(created_at,'%b %Y') bulan,COUNT(*) total FROM inquiries WHERE created_at>=DATE_SUB(CURDATE(),INTERVAL 6 MONTH) GROUP BY YEAR(created_at),MONTH(created_at) ORDER BY YEAR(created_at),MONTH(created_at)")->fetchAll();
$latest=$pdo->query('SELECT created_at,inquiry_type,name,company,email,phone,status FROM inquiries ORDER BY created_at DESC LIMIT 6')->fetchAll();
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard Admin PT TAN</title><link rel="stylesheet" href="../assets/css/style.css"><script src="https://cdn.jsdelivr.net/npm/chart.js"></script><style>
.admin-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.admin-card{background:#fff;border-radius:13px;padding:22px;box-shadow:0 8px 25px #102d4510;border:1px solid #edf1f4}.admin-card span{font-size:11px;color:#788b9d}.admin-card strong{display:block;font-size:31px;color:#102f4b;margin-top:10px}.admin-card small{display:block;color:#bd8b48;font-size:10px;margin-top:4px}.dash-grid{display:grid;grid-template-columns:1.15fr 1fr;gap:18px;margin-top:20px}.dash-panel{background:#fff;border-radius:13px;padding:22px;box-shadow:0 8px 25px #102d4510}.dash-panel h3{margin:0 0 17px;color:#163650;font-size:14px}.dash-panel canvas{max-height:255px}.dash-table{width:100%;border-collapse:collapse;font-size:11px}.dash-table th,.dash-table td{text-align:left;padding:11px 8px;border-bottom:1px solid #edf1f4}.dash-table th{color:#8091a1}.status-pill{display:inline-block;padding:5px 9px;border-radius:20px;background:#eaf2f8;color:#275b7d;font-size:10px}.admin-side nav a{display:block}.admin-main{min-width:0}@media(max-width:900px){.admin-cards{grid-template-columns:repeat(2,1fr)}.dash-grid{grid-template-columns:1fr}}@media(max-width:560px){.admin-cards{grid-template-columns:1fr 1fr}.admin-card{padding:15px}.admin-card strong{font-size:24px}}
</style></head><body class="admin-body"><div class="admin-shell"><aside class="admin-side"><a class="brand brand-light" href="../index.php"><span class="brand-mark">TAN</span><span><b>PT TAN</b><small>ADMIN PORTAL</small></span></a><h3>MENU UTAMA</h3><nav><a href="index.php">▦ Dashboard</a><a href="inquiries.php">✉ Permohonan Masuk</a><a href="quotations.php">▤ Penawaran</a><a href="../index.php" target="_blank">↗ Lihat Website</a><a href="logout.php">⇥ Keluar</a></nav></aside><main class="admin-main"><div class="admin-top"><div><span class="eyebrow">OVERVIEW / PT TAN</span><h1>Dashboard</h1></div><span style="font-size:12px;color:#718196">Halo, <?=e($_SESSION['admin_name']??'Administrator')?></span></div>
<div class="admin-cards"><div class="admin-card"><span>Total Permohonan</span><strong><?=$total?></strong><small>Semua permohonan</small></div><div class="admin-card"><span>Permohonan Baru</span><strong><?=$new?></strong><small>Perlu ditindaklanjuti</small></div><div class="admin-card"><span>Sedang Diproses</span><strong><?=$processed?></strong><small>Dalam penanganan</small></div><div class="admin-card"><span>Penawaran</span><strong><?=$quotes?></strong><small><?=table_exists($pdo,'quotations')?'Data surat penawaran':'Modul belum tersedia di database'?></small></div></div>
<div class="dash-grid"><section class="dash-panel"><h3>Permohonan berdasarkan status</h3><?php if(!$total):?><p style="font-size:11px;color:#8797a6">Grafik akan terisi otomatis setelah ada permohonan masuk.</p><?php endif;?><canvas id="statusChart"></canvas></section><section class="dash-panel"><h3>Tren permohonan 6 bulan terakhir</h3><canvas id="monthChart"></canvas></section></div>
<section class="dash-panel" style="margin-top:18px"><h3>Aktivitas terbaru</h3><div style="overflow:auto"><table class="dash-table"><thead><tr><th>Tanggal</th><th>Perusahaan</th><th>Kontak</th><th>Jenis</th><th>Status</th></tr></thead><tbody><?php foreach($latest as $r):?><tr><td><?=e($r['created_at'])?></td><td><b><?=e($r['company'])?></b></td><td><?=e($r['name'])?><br><?=e($r['phone'])?></td><td><?=e($r['inquiry_type'])?></td><td><span class="status-pill"><?=e($r['status'])?></span></td></tr><?php endforeach;?><?php if(!$latest):?><tr><td colspan="5">Belum ada permohonan yang masuk.</td></tr><?php endif;?></tbody></table></div><a class="btn btn-blue" style="margin-top:16px" href="inquiries.php">Kelola Permohonan →</a></section>
</main></div><script>
const statusLabels=<?=json_encode(array_column($byStatus,'status'))?>,statusValues=<?=json_encode(array_map('intval',array_column($byStatus,'total')) )?>;
new Chart(document.getElementById('statusChart'),{type:'doughnut',data:{labels:statusLabels,datasets:[{data:statusValues,backgroundColor:['#1c5b83','#e34d42','#e7a64f','#2b9b78'],borderWidth:0}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});
new Chart(document.getElementById('monthChart'),{type:'bar',data:{labels:<?=json_encode(array_column($byMonth,'bulan'))?>,datasets:[{label:'Permohonan',data:<?=json_encode(array_map('intval',array_column($byMonth,'total')))?>,backgroundColor:'#1d628d',borderRadius:7}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script></body></html>