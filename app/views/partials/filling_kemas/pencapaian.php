<?php
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("filling_kemas/add");
$can_edit = ACL::is_allowed("filling_kemas/edit");
$can_view = ACL::is_allowed("filling_kemas/view");
$can_delete = ACL::is_allowed("filling_kemas/delete");
$can_manage_next_batch = ACL::is_allowed("filling_kemas/manage_next_batch");
$can_manage_monitoring = ACL::is_allowed("filling_kemas/manage_monitoring");
?>
<?php
date_default_timezone_set("Asia/Jakarta");

$comp_model  = new SharedController;
$page_element_id = "dashboard-page-" . random_str();
$current_page    = $this->set_current_page_link();
$csrf_token      = Csrf::$token;
$view_title      = $this->view_title;
$show_header     = $this->show_header;
$show_footer     = $this->show_footer;
$show_pagination = $this->show_pagination;

//Page Data From Controller
$view_data       = $this->view_data;
$tanggal_laporan    = $view_data->tanggal           ?? date('Y-m-d');
$tanggal_display    = date('j F Y', strtotime($tanggal_laporan));
$lines_data         = $view_data->lines_data        ?? [];
$all_records        = $view_data->records           ?? [];
$all_lines          = $view_data->all_lines         ?? [];
$db2_debug_info     = $view_data->db2_debug_info    ?? null;
$next_batch_db2     = $view_data->next_batch_db2    ?? [];
$next_batch_manual  = $view_data->next_batch_manual ?? [];
$next_batch_source  = $view_data->next_batch_source ?? [];
$next_batch_per_line      = $view_data->next_batch_per_line      ?? [];
$next_batch_item_per_line = $view_data->next_batch_item_per_line ?? [];
$running_batches          = $view_data->running_batches           ?? [];

function clean_opc_str($value, $max_len = null) {
    $clean = preg_replace('/[^\x20-\x7E]/', '', (string)$value);
    $clean = trim($clean);
    if ($max_len !== null) {
        $clean = substr(explode(' ', $clean)[0], 0, $max_len);
    }
    return $clean;
}

function getProgressColor($pct){
    if($pct >= 80) return "bg-success";
    if($pct >= 50) return "bg-warning";
    return "bg-danger";
}

// Kapasitas sachet/jam per line mengikuti rumus:
// Estimasi End = (Target Counter - Counter terkini) / (speed mesin x line sachet x efisiensi x 60 menit)
// RVS (line A,B,D,E,F,G,H,J,K,L,M,N,P,R,S,T): 80 rpm x 6 line x efisiensi 0,75 = 21.600/jam
// Line C: 80 rpm x 10 line x efisiensi 0,75 = 36.000/jam
// Line V/W: MF1/MF2 dengan 12 line dan tanpa efisiensi tambahan
function getLineCapacityPerHour($ln){
    $ln = strtoupper(trim((string)$ln));
    if($ln === 'V') return 40 * 60 * 12;
    if($ln === 'W') return 36 * 60 * 12;
    if(in_array($ln, ['MF1', 'MF2'], true)){
        $mf_speed = ['MF1' => 40, 'MF2' => 36];
        return $mf_speed[$ln] * 60 * 12;
    }
    $sachet_lines = ($ln === 'C') ? 10 : 6;
    return 80 * 60 * $sachet_lines * 0.75;
}

function calcNextBatch($r, $opc_counter = null, $ln = null){
    if(!$r) return ['jam_str' => '—', 'sisa_jam' => null];
    $target  = (int)($r['target_sachet']  ?? 0);
    $counter = ($opc_counter !== null) ? (int)$opc_counter : (int)($r['counter_sachet'] ?? 0);
    if($target <= 0 || $counter >= $target){
        return ['jam_str' => 'Selesai', 'sisa_jam' => 0];
    }
    $sisa_sachet = $target - $counter;
    $sisa_jam    = $sisa_sachet / getLineCapacityPerHour($ln);
    $sisa_detik  = round($sisa_jam * 3600);
    $jam_mulai_str = $r['tanggal_dibuat'] ?? null;
    if($jam_mulai_str){
        $jam_mulai   = strtotime($jam_mulai_str);
        $jam_selesai = $jam_mulai + $sisa_detik;
        $jam_str     = date('H:i', $jam_selesai);
        $tgl_str     = date('d M Y', $jam_selesai);
    } else {
        $ts      = time() + $sisa_detik;
        $jam_str = date('H:i', $ts);
        $tgl_str = date('d M Y', $ts);
    }
    $h = floor($sisa_jam);
    $m = round(($sisa_jam - $h) * 60);
    $sisa_label = ($h > 0 ? $h."j " : "") . $m."m";
    return ['jam_str' => $jam_str, 'tgl_str' => $tgl_str, 'sisa_label' => $sisa_label, 'sisa_jam' => $sisa_jam];
}

if(!isset($_SESSION['offlog'])){
    $_SESSION['offlog'] = [
        ["line"=>"D","start"=>"10:30","end"=>"11:20","reason"=>"Maintenance"]
    ];
}
function getOffDetail($line){
    $list = [];
    foreach($_SESSION['offlog'] as $o){
        if($o['line'] == $line)
            $list[] = $o['start']." - ".$o['end']." (".$o['reason'].")";
    }
    return count($list) ? implode("<br>", $list) : "-";
}

$total_produksi = $view_data->total_produksi ?? 0;
$target_kpi     = $view_data->target_kpi     ?? 0;
$batch_selesai  = $view_data->batch_selesai  ?? 0;
$pct_kpi        = ($target_kpi > 0) ? round(($total_produksi / $target_kpi) * 100, 1) : 0;
$line_stopped   = count(array_filter($all_lines, function($ln) use ($lines_data){
    return !isset($lines_data[$ln]);
}));

$kpi_list = [
    ["label"=>"Total Produksi","value_id"=>"kpiTotalProduksi","value_init"=>"—","sub"=>"Based on packaging output","icon"=>"fa-cubes","color"=>"#212529","danger"=>false],
    ["label"=>"Target",        "value_id"=>"kpiTarget",       "value_init"=>"—","sub"=>"Based on packaging output",  "icon"=>"fa-bullseye","color"=>"#212529","danger"=>false],
    ["label"=>"Batch in progress", "value_id"=>"kpiBatchSelesai", "value_init"=>$batch_selesai,"sub"=>"Batch yang sedang diproses","icon"=>"fa-check-circle","color"=>"#212529","danger"=>false],
    ["label"=>"Line Stopped",  "value_id"=>"kpiLineStopped",  "value_init"=>$line_stopped, "sub"=>"Line tidak aktif",      "icon"=>"fa-exclamation-triangle","color"=>"#dc3545","danger"=>true],
];

$is_today = ($tanggal_laporan === date('Y-m-d'));

$target_per_produk_default = [
    'PEBJF' => 1.2,
    'PEBJE' => 1.2,
    'PEGAB' => 1.2,
    'PEGMC' => 1.2,
];
$target_per_produk_json = json_encode($target_per_produk_default);

$output_per_line           = $view_data->output_per_line           ?? null;
$target_pack_per_line      = $view_data->target_pack_per_line      ?? null;
$counter_harian_per_batch  = $view_data->counter_harian_per_batch  ?? [];
$breakdown_by_line         = $view_data->breakdown_by_line         ?? [];
$next_batch_per_line       = $view_data->next_batch_per_line       ?? [];
$next_batch_item_per_line  = $view_data->next_batch_item_per_line  ?? [];
$mesin_off_db              = $view_data->mesin_off_db              ?? [];
$produk_targets_db         = $view_data->produk_targets_db         ?? [];
$mon_all_produk            = $view_data->mon_all_produk            ?? [];
$nb_produk_kode_map        = array_column($mon_all_produk, 'kode', 'id');
$mon_all_shift             = $view_data->mon_all_shift             ?? [];
$mon_batching_db           = $view_data->mon_batching_db           ?? [];
$mon_br_db                 = $view_data->mon_br_db                 ?? [];
$mon_tipping_db            = $view_data->mon_tipping_db            ?? [];
$mon_tipping_api_db        = $view_data->mon_tipping_api_db        ?? [];
$mon_spare_api_db          = $view_data->mon_spare_api_db          ?? [];
$mon_rm_tip_db             = $view_data->mon_rm_tip_db             ?? [];
$mon_rm_tim_db             = $view_data->mon_rm_tim_db             ?? [];
$mon_spare_db              = $view_data->mon_spare_db              ?? [];
$opc_per_line              = $view_data->opc_per_line             ?? [];
$discharge_per_line        = $view_data->discharge_per_line       ?? [];
$mon_batching_js = array_map(function($r) use ($nb_produk_kode_map){
    $p = $r['produk'] ?: (isset($r['produk_id']) && $r['produk_id'] ? ($nb_produk_kode_map[(int)$r['produk_id']] ?? '') : '');
    return ['p'=>$p,'s'=>(int)$r['shift_id'],'a'=>$r['aktual']];
}, $mon_batching_db);
$mon_br_js = array_map(function($r) use ($nb_produk_kode_map){
    $p = $r['produk'] ?: (isset($r['produk_id']) && $r['produk_id'] ? ($nb_produk_kode_map[(int)$r['produk_id']] ?? '') : '');
    return ['br'=>$r['aktual'],'p'=>$p];
}, $mon_br_db);
$mon_tipping_js     = array_map(function($r){ return ['produk'=>$r['produk']??'','shift'=>$r['shift_name']??'','shift_id'=>(int)($r['shift_id']??0),'aktual'=>$r['aktual']??'','note'=>$r['note']??'']; }, $mon_tipping_db);
$mon_tipping_api_js = array_map(function($r){ return ['id'=>(int)($r['id']??0),'produk'=>$r['produk']??'','aktual'=>$r['aktual']??'','note'=>$r['note']??'','shift_id'=>(int)($r['shift_id']??0),'shift'=>$r['shift_name']??'']; }, $mon_tipping_api_db);
$mon_spare_api_js   = array_map(function($r){ return ['id'=>(int)($r['id']??0),'produk'=>$r['produk']??'','aktual'=>$r['aktual']??'','note'=>$r['note']??'']; }, $mon_spare_api_db);
$mon_rm_tip_js   = array_map(function($r){ return ['produk'=>$r['produk']??'','shift'=>$r['shift_name']??'','shift_id'=>(int)($r['shift_id']??0),'aktual'=>$r['aktual']??'','note'=>$r['note']??'']; }, $mon_rm_tip_db);
$mon_rm_tim_js   = array_map(function($r){ return ['produk'=>$r['produk']??'','shift'=>$r['shift_name']??'','shift_id'=>(int)($r['shift_id']??0),'aktual'=>$r['aktual']??'','note'=>$r['note']??'']; }, $mon_rm_tim_db);
$mon_spare_js    = array_map(function($r){ return ['produk'=>$r['produk']??'','aktual'=>$r['aktual']??'','note'=>$r['note']??'']; }, $mon_spare_db);

if($output_per_line === null){
    $output_per_line = [];
    foreach($all_records as $r){
        $ln = $r['line_line'];
        $output_per_line[$ln] = ($output_per_line[$ln] ?? 0) + (int)$r['counter_pack'];
    }
}
if($target_pack_per_line === null){
    $target_pack_per_line = [];
    foreach($all_records as $r){
        $ln = $r['line_line'];
        $target_pack_per_line[$ln] = ($target_pack_per_line[$ln] ?? 0) + (int)$r['target_pack'];
    }
}

?>

<style>
/* ── Base ── */
.line-row  { cursor: pointer; }
.prog-anim { transition: width .55s ease; }
.tbl-wrap  { border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.06); }
.card.r-card { border:none; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
.card.r-card .card-header { border-radius:8px 8px 0 0; border-bottom:1px solid #f0f0f0; background:#f8f9fa; }
.kpi-icon { width:42px;height:42px;border-radius:8px;background:#f4f4f4;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0; }
.kpi-icon.danger-icon { background:#fff0f0; }
.history-scroll-wrap { max-height:400px; overflow-y:auto; }
.history-scroll-wrap thead th { position:sticky;top:0;z-index:2;background:#f8f9fa !important; }
.line-circle {
    display:inline-flex;align-items:center;justify-content:center;
    width:40px;height:40px;border-radius:50%;font-size:15px;font-weight:700;flex-shrink:0;
}
.lc-active  { background:#212529;color:#fff;border:none; }
.lc-stopped { background:transparent;color:#dc3545;border:2px solid #dc3545; }
.modal-detail-table td,.modal-detail-table th { padding:8px 16px;font-size:.85rem; }
.stat-box { background:#f8f9fa;border-radius:6px;padding:8px 12px;text-align:center;flex:1; }
.stat-box .stat-val { font-size:1.1rem;font-weight:700; }
.stat-box .stat-lbl { font-size:.72rem;color:#888;text-transform:uppercase; }
.next-batch-pill { display:inline-flex;align-items:center;gap:6px;background:#212529;color:#fff;border-radius:20px;padding:2px 10px;font-size:.78rem;font-weight:600; }
.next-batch-pill.done { background:#198754; }
.next-batch-pill.na   { background:#adb5bd; }
.next-kode-pill { display:inline-flex;align-items:center;gap:5px;background:#e9ecef;color:#495057;border-radius:20px;padding:2px 10px;font-size:.78rem;font-weight:600; }

/* ── TAB NAVIGATION ── */
.dash-nav {
    display: flex; align-items: center; gap: 4px;
    border-bottom: 2px solid #e9ecef; margin-bottom: 24px;
    overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none;
}
.dash-nav::-webkit-scrollbar { display: none; }
.dash-nav-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 18px; border: none; background: transparent;
    color: #6c757d; font-size: .82rem; font-weight: 600;
    letter-spacing: .4px; text-transform: uppercase; cursor: pointer;
    border-bottom: 3px solid transparent; margin-bottom: -2px;
    white-space: nowrap; transition: color .15s, border-color .15s; border-radius: 0;
}
.dash-nav-btn:hover { color: #212529; }
.dash-nav-btn.active {
    background: #212529; color: #fff;
    border-radius: 6px 6px 0 0; border-bottom-color: #212529;
}
.dash-nav-btn .nav-icon { font-size: 13px; }

/* ── TAB PANES ── */
.dash-tab-pane { display: none; }
.dash-tab-pane.active { display: block; }

/* Modal target produk */
.produk-target-row { display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #f3f3f3; }
.produk-target-row:last-child { border-bottom:none; }
.produk-kode-badge { display:inline-block;background:#212529;color:#fff;border-radius:6px;padding:3px 10px;font-size:.8rem;font-weight:700;min-width:70px;text-align:center;letter-spacing:.5px; }
.modal-target-input { width:90px;border:1px solid #dee2e6;border-radius:6px;padding:4px 8px;font-size:.85rem;font-weight:600;text-align:right; }
.modal-target-input:focus { outline:none;border-color:#212529;box-shadow:0 0 0 2px rgba(33,37,41,.12); }

/* ── Monitoring shared ── */
.mon-wrap { padding: 0 0 2rem; }
.mon-topbar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1rem; gap: 8px; flex-wrap: wrap;
}
.mon-grid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;
}
@media (max-width: 1199px) { .mon-grid { grid-template-columns: minmax(0, 1fr); } }
.mon-card {
    border: none; border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,.06); overflow: hidden; background: #fff;
}
.mon-card.mon-card-manual {
    box-shadow: 0 2px 8px rgba(0,0,0,.06); border: 1px solid #e9ecef;
}
.mon-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 8px 14px; border-radius: 8px 8px 0 0;
    border-bottom: 1px solid #f0f0f0; background: #f8f9fa;
}
.mon-card-header-left { display: flex; align-items: center; gap: 8px; }
.mon-card-title {
    font-size: .78rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .4px; color: #212529; margin: 0;
}
.mon-card-total {
    font-size: .78rem; color: #6c757d; display: flex; align-items: baseline; gap: 3px;
}
.mon-card-total strong { font-size: .92rem; color: #212529; font-weight: 700; }
.mon-tbl thead th {
    background: #f8f9fa; font-size: .72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .4px;
    color: #6c757d; padding: 6px 10px;
    border-bottom: 1px solid #dee2e6; text-align: left;
    white-space: nowrap; overflow: hidden;
}
.mon-tbl thead th.tc { text-align: center; }
.mon-tbl tbody td {
    padding: 7px 10px; border-bottom: 1px solid #f0f0f0;
    vertical-align: middle; overflow: hidden; color: #212529;
}
.mon-tbl tbody tr:last-child td { border-bottom: none; }
.mon-tbl tfoot td {
    background: #f8f9fa; border-top: 2px solid #dee2e6;
    font-size: .78rem; font-weight: 700; padding: 6px 10px; color: #495057;
}
.mon-tbl td.tc, .mon-tbl tfoot td.tc { text-align: center; }
.mon-tbl td.muted { color: #6c757d; }
.mon-tbl td.num { font-weight: 700; text-align: center; font-variant-numeric: tabular-nums; }
.mon-add-btn {
    width: 100%; background: none;
    border: none; border-top: 1px dashed #dee2e6;
    color: #adb5bd; font-size: .78rem; padding: 6px;
    cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;
    font-family: inherit;
}
.mon-add-btn:hover { background: #f8f9fa; color: #6c757d; }
.mon-empty-row td {
    text-align: center; color: #adb5bd; font-style: italic;
    padding: 14px 10px !important; border-bottom: none !important;
}
</style>

<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="custom">

<div class="container-fluid pt-3 pb-5">

    <!-- HEADER -->
    <div class="row mb-1">
        <div class="col-12 my-2">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="record-title font-weight-bold text-uppercase ml-2">PENCAPAIAN HARIAN PRODUKSI</h3>
                <h5 class="record-title font-weight-bold mb-0" id="liveClock"></h5>
            </div>
            <hr class="mt-2 mb-3">
        </div>
    </div>

    <!-- DATE PICKER -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                <label class="mr-2 text-muted font-weight-bold mb-0">Tanggal Laporan :</label>
                <div class="dropdown">
                    <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownTanggal"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-calendar mr-1"></i> Tanggal
                    </button>
                    <div class="dropdown-menu p-3" aria-labelledby="dropdownTanggal">
                        <form method="get" action="<?php print_link('filling_kemas/pencapaian') ?>">
                            <div class="form-group">
                                <label for="tanggal" class="mb-2">Pilih Tanggal</label>
                                <input type="date" id="tanggal" name="tanggal" class="form-control"
                                       value="<?=$tanggal_laporan?>">
                            </div>
                            <div class="form-group text-center mb-0">
                                <button type="submit" class="btn btn-dark">Enter</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php if(!$is_today): ?>
                    <span class="badge badge-warning px-3 py-2">
                        <i class="fa fa-history mr-1"></i>
                        Menampilkan: <strong><?=$tanggal_display?></strong>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- KPI CARDS -->
    <div class="row mb-4">
        <?php foreach($kpi_list as $k): ?>
        <div class="col-6 col-md-3 mb-3">
            <div class="card r-card h-100">
                <div class="card-body py-3 px-3 d-flex align-items-center" style="gap:12px;">
                    <div class="kpi-icon <?=$k['danger']?'danger-icon':''?>">
                        <i class="fa <?=$k['icon']?>" style="color:<?=$k['color']?>;"></i>
                    </div>
                    <div>
                        <p class="text-muted font-weight-bold text-uppercase mb-1 small"><?=$k['label']?></p>
                        <h4 class="font-weight-bold mb-0 <?=$k['danger']?'text-danger':''?>"
                            id="<?=$k['value_id']?>"><?=$k['value_init']?></h4>
                        <small class="text-muted"><?=$k['sub']?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- TAB NAVIGATION -->
    <nav class="dash-nav" id="dashNav">
        <button class="dash-nav-btn active" data-target="tab-pencapaian">
            <span class="nav-icon"><i class="fa fa-list"></i></span> Pencapaian Line
        </button>
        <button class="dash-nav-btn" data-target="tab-history">
            <span class="nav-icon"><i class="fa fa-history"></i></span> History Produksi
        </button>
        <button class="dash-nav-btn" data-target="tab-monitoring">
            <span class="nav-icon"><i class="fa fa-eye"></i></span> Monitoring
        </button>
    </nav>

    <!-- Shared JS variables (must load before tab includes) -->
    <script>
    var tanggalLaporan  = '<?= $tanggal_laporan ?>';
    var csrfToken       = '<?= $csrf_token ?>';
    var defaultTargets  = <?= $target_per_produk_json ?>;
    var breakdownByLine = <?= json_encode($breakdown_by_line) ?>;
    var produkTargetsDb = <?= json_encode($produk_targets_db) ?>;
    function escHtml(s){
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function fmt(n){ return parseInt(n||0).toLocaleString('id-ID'); }
    </script>

    <?php include __DIR__ . '/pencapaian_tab_line.php'; ?>
    <?php include __DIR__ . '/pencapaian_tab_history.php'; ?>
    <?php include __DIR__ . '/pencapaian_tab_monitoring.php'; ?>

</div>
</section>

<script>
/* ── TAB NAVIGATION ── */
$(document).on('click', '#dashNav .dash-nav-btn', function(){
    var target = $(this).data('target');
    $('#dashNav .dash-nav-btn').removeClass('active');
    $(this).addClass('active');
    $('.dash-tab-pane').removeClass('active');
    $('#' + target).addClass('active');
    if(target === 'tab-history')   { renderHistoryTargets(); renderOffCells(); }
    if(target === 'tab-monitoring'){ monInitIfNeeded(); }
});

/* ── Clock ── */
(function tick(){
    var el = document.getElementById("liveClock");
    if(el){
        var now = new Date();
        el.innerHTML = now.toLocaleDateString("id-ID",{weekday:"long",day:"numeric",month:"long",year:"numeric"})
                     + " &nbsp;|&nbsp; " + now.toLocaleTimeString("id-ID");
    }
    setTimeout(tick, 1000);
})();

/* ── Breakdown filter ── */
$("#breakdownFilter").change(function(){
    var v = $(this).val();
    $(".row-packaging").toggleClass("d-none", v !== "packaging");
    $(".row-filling").toggleClass("d-none", v !== "filling");
});

/* ── Init ── */
$(document).ready(function(){
    renderHistoryTargets();
    renderOffCells();
});
</script>
