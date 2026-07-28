<?php
date_default_timezone_set("Asia/Jakarta");
$comp_model      = new SharedController;
$page_element_id = "bulanan-page-" . random_str();
$current_page    = $this->set_current_page_link();
$csrf_token      = Csrf::$token;
$can_manage_target = ACL::is_allowed("filling_kemas/manage_target");
$view_title      = $this->view_title;
$show_header     = $this->show_header;
$show_footer     = $this->show_footer;
$show_pagination = $this->show_pagination;

// ---- VIEW TOGGLE ----
$view       = (!empty($_GET['view']) && $_GET['view'] === 'tahunan') ? 'tahunan' : 'bulanan';
$is_bulanan = ($view === 'bulanan');

$month_abbr = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$month_full = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

// ---- BULANAN DATA ----
$bln_filter    = !empty($_GET['filling_kemas_bulan']) ? $_GET['filling_kemas_bulan'] : date('Y-m');
$bln_display   = date('F Y', strtotime($bln_filter . '-01'));
$year_from_bln = substr($bln_filter, 0, 4);

$chartdata_bulanan = $comp_model->barchart_targetbulanan();
$target_bulan  = $chartdata_bulanan['datasets'][0][0] ?? 0;

$progres_bln_row = $comp_model->GetModel()->rawQueryOne(
    "SELECT COUNT(*) AS total FROM filling_kemas WHERE bulan = ? AND status = 'Done'",
    [$bln_filter]
);
$progres_bulan = $progres_bln_row['total'] ?? 0;

$pct_bln_raw   = ($target_bulan > 0) ? round(($progres_bulan / $target_bulan) * 100, 1) : 0;
$pct_bln_raw   = (floor($pct_bln_raw) == $pct_bln_raw) ? (int)$pct_bln_raw : $pct_bln_raw;
$pct_bln_over  = $pct_bln_raw > 100;
$pct_bln       = min(100, $pct_bln_raw);
$pct_bln_col   = ($pct_bln >= 80) ? '#198754' : (($pct_bln >= 50) ? '#e6a817' : '#dc3545');

// Bulanan chart 1: batch done per bulan (YTD) — hanya bulan yang punya data, tapi tetap berurutan
$ytd_rows = $comp_model->GetModel()->rawQuery(
    "SELECT bulan, COUNT(*) AS total FROM filling_kemas
     WHERE LEFT(bulan, 4) = ? AND bulan <= ? AND status = 'Done'
     GROUP BY bulan ORDER BY bulan ASC",
    [$year_from_bln, $bln_filter]
);
$ytd_labels = array_map(function($r) use ($month_abbr) {
    $p = explode('-', $r['bulan']); return $month_abbr[(int)$p[1]-1] ?? $r['bulan'];
}, $ytd_rows ?: []);
$ytd_data = array_column($ytd_rows ?: [], 'total');

// Bulanan chart 2: batch per line (active only)
$line_rows_bln = $comp_model->GetModel()->rawQuery(
    "SELECT l.line AS nama, COUNT(fk.id) AS total
     FROM line l LEFT JOIN filling_kemas fk ON fk.line = l.id AND fk.bulan = ? AND fk.status = 'Done'
     WHERE l.is_active = 1
     GROUP BY l.id, l.line ORDER BY l.line",
    [$bln_filter]
);
$line_labels_bln = array_column($line_rows_bln ?: [], 'nama');
$line_data_bln   = array_column($line_rows_bln ?: [], 'total');

// Bulanan chart 3: batch per produk
$produk_rows_bln = $comp_model->GetModel()->rawQuery(
    "SELECT p.kode AS nama, COUNT(fk.id) AS total
     FROM produk p JOIN filling_kemas fk ON fk.produk = p.id AND fk.bulan = ? AND fk.status = 'Done'
     GROUP BY p.id, p.kode ORDER BY total DESC",
    [$bln_filter]
);
$produk_labels_bln = array_column($produk_rows_bln ?: [], 'nama');
$produk_data_bln   = array_column($produk_rows_bln ?: [], 'total');

// ---- TAHUNAN DATA ----
$thn_filter = !empty($_GET['filling_kemas_tahun']) ? $_GET['filling_kemas_tahun'] : date('Y');

$thn_target_row = $comp_model->GetModel()->rawQueryOne(
    "SELECT SUM(target_per_bulan) AS total FROM target_bulanan WHERE tahun_dimasukkan = ?",
    [$thn_filter]
);
$target_tahun = $thn_target_row['total'] ?? 0;

$thn_progres_row = $comp_model->GetModel()->rawQueryOne(
    "SELECT COUNT(*) AS total FROM filling_kemas WHERE LEFT(bulan, 4) = ? AND status = 'Done'",
    [$thn_filter]
);
$progres_tahun = $thn_progres_row['total'] ?? 0;

$pct_thn_raw   = ($target_tahun > 0) ? round(($progres_tahun / $target_tahun) * 100, 1) : 0;
$pct_thn_raw   = (floor($pct_thn_raw) == $pct_thn_raw) ? (int)$pct_thn_raw : $pct_thn_raw;
$pct_thn_over  = $pct_thn_raw > 100;
$pct_thn       = min(100, $pct_thn_raw);
$pct_thn_col   = ($pct_thn >= 80) ? '#198754' : (($pct_thn >= 50) ? '#e6a817' : '#dc3545');

// Tahunan: hanya bulan yang punya target dan/atau realisasi (tidak menampilkan bulan kosong),
// diurutkan Januari → Desember agar chart & tabel tetap rapi dan mudah dibaca.
$thn_target_map = [];
$thn_target_rows_all = $comp_model->GetModel()->rawQuery(
    "SELECT bulan_dimasukkan, target_per_bulan FROM target_bulanan WHERE tahun_dimasukkan = ?",
    [$thn_filter]
);
foreach ($thn_target_rows_all ?: [] as $r) {
    $thn_target_map[$r['bulan_dimasukkan']] = (float)$r['target_per_bulan'];
}

$thn_done_rows = $comp_model->GetModel()->rawQuery(
    "SELECT bulan, COUNT(*) AS total FROM filling_kemas
     WHERE LEFT(bulan, 4) = ? AND status = 'Done'
     GROUP BY bulan",
    [$thn_filter]
);
$thn_done_map = [];
foreach($thn_done_rows ?: [] as $r){ $thn_done_map[$r['bulan']] = (int)$r['total']; }

$thn_c1_labels  = [];
$thn_actual_d   = [];
$thn_target_d   = [];
$thn_pct_labels = [];
$thn_pct_data   = [];
$thn_summary    = [];
for ($mi = 0; $mi < 12; $mi++) {
    $bln_key    = $thn_filter . '-' . str_pad($mi + 1, 2, '0', STR_PAD_LEFT);
    $has_target = isset($thn_target_map[$bln_key]);
    $done       = $thn_done_map[$bln_key] ?? 0;
    if (!$has_target && $done === 0) continue; // bulan tanpa data sama sekali, skip biar tidak ramai

    $tgt     = $thn_target_map[$bln_key] ?? 0;
    $pct     = ($tgt > 0) ? round(($done / $tgt) * 100, 1) : 0;
    $pct_int = (floor($pct) == $pct) ? (int)$pct : $pct;

    $thn_c1_labels[]  = $month_abbr[$mi];
    $thn_target_d[]   = (floor($tgt) == $tgt) ? (int)$tgt : $tgt;
    $thn_actual_d[]   = $done;
    $thn_pct_labels[] = $month_abbr[$mi];
    $thn_pct_data[]   = $pct_int;
    $thn_summary[] = [
        'bulan'      => $month_full[$mi],
        'target'     => (int)$tgt,
        'actual'     => $done,
        'pct'        => $pct_int,
        'has_target' => $has_target,
    ];
}
$thn_pct_colors = array_map(function($v){
    return ($v >= 80) ? '#198754' : (($v >= 50) ? '#e6a817' : '#dc3545');
}, $thn_pct_data);

// Tahunan chart 2: batch per line (yearly, active only)
$thn_line_rows = $comp_model->GetModel()->rawQuery(
    "SELECT l.line AS nama, COUNT(fk.id) AS total
     FROM line l LEFT JOIN filling_kemas fk ON fk.line = l.id AND LEFT(fk.bulan, 4) = ? AND fk.status = 'Done'
     WHERE l.is_active = 1
     GROUP BY l.id, l.line ORDER BY l.line",
    [$thn_filter]
);
$thn_line_labels = array_column($thn_line_rows ?: [], 'nama');
$thn_line_data   = array_column($thn_line_rows ?: [], 'total');

// Tahunan chart 3: batch per produk (yearly)
$thn_produk_rows = $comp_model->GetModel()->rawQuery(
    "SELECT p.kode AS nama, COUNT(fk.id) AS total
     FROM produk p JOIN filling_kemas fk ON fk.produk = p.id AND LEFT(fk.bulan, 4) = ? AND fk.status = 'Done'
     GROUP BY p.id, p.kode ORDER BY total DESC",
    [$thn_filter]
);
$thn_produk_labels = array_column($thn_produk_rows ?: [], 'nama');
$thn_produk_data   = array_column($thn_produk_rows ?: [], 'total');

// Year option list
$year_options = $comp_model->GetModel()->rawQuery(
    "SELECT DISTINCT tahun AS value, tahun AS label FROM (
        SELECT tahun FROM filling_kemas
        UNION
        SELECT tahun_dimasukkan AS tahun FROM target_bulanan
    ) all_years ORDER BY tahun DESC"
) ?: [];

// Build URLs
ob_start(); print_link('filling_kemas/pencapaian_bulanan'); $page_base_url = ob_get_clean();
$url_bulanan = $page_base_url . '?view=bulanan&filling_kemas_bulan=' . urlencode($bln_filter);
$url_tahunan = $page_base_url . '?view=tahunan&filling_kemas_tahun=' . urlencode($thn_filter);

ob_start(); print_link('filling_kemas/save_target_bulanan_input'); $ajax_url_bln = ob_get_clean();
ob_start(); print_link('filling_kemas/delete_target_bulanan_input'); $ajax_url_del_bln = ob_get_clean();

// Pre-fill modal
$existing_bln_target_row = $comp_model->GetModel()->rawQueryOne(
    "SELECT target_per_bulan FROM target_bulanan WHERE bulan_dimasukkan = ?", [$bln_filter]
);
$modal_bln_target = $existing_bln_target_row ? (int)$existing_bln_target_row['target_per_bulan'] : '';
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="custom">
<style>
/* ===== PAGE LAYOUT ===== */
.pb-page { padding: 20px 0 60px; }

/* ===== PAGE HEADER ===== */
.pb-header { margin-bottom: 24px; }

/* ===== CONTROL BAR ===== */
.pb-ctrl {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 14px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
}
.pb-toggle .btn {
    font-weight: 700;
    font-size: .8rem;
    padding: 7px 20px;
    letter-spacing: .3px;
    border-radius: 6px;
    transition: all .2s ease;
}
.pb-toggle .btn-dark { background: #1a1a2e; border-color: #1a1a2e; }
.pb-toggle .btn-dark:hover { background: #2d2d44; border-color: #2d2d44; }
.pb-divider {
    width: 1px;
    height: 30px;
    background: #dee2e6;
    flex-shrink: 0;
}
.pb-month-form {
    display: flex;
    align-items: center;
    gap: 8px;
}
.pb-month-form .form-control {
    width: 160px;
    font-size: .82rem;
    border-radius: 6px;
    border: 1px solid #dee2e6;
}
.pb-month-form .btn {
    font-size: .8rem;
    padding: 6px 16px;
    font-weight: 700;
    border-radius: 6px;
}
.pb-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: .76rem;
    font-weight: 700;
    background: #1a1a2e;
    color: #fff;
    letter-spacing: .2px;
}
.pb-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }

/* ===== YEAR PILLS ===== */
.pb-year-pills { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; }
.pb-year-pill {
    padding: 6px 16px;
    border-radius: 6px;
    font-size: .8rem;
    font-weight: 700;
    border: 1.5px solid #dee2e6;
    color: #495057;
    background: #fff;
    text-decoration: none;
    display: inline-block;
    transition: all .2s ease;
}
.pb-year-pill:hover { background: #f1f3f5; color: #212529; text-decoration: none; border-color: #adb5bd; }
.pb-year-pill.active {
    background: #1a1a2e;
    color: #fff;
    border-color: #1a1a2e;
    box-shadow: 0 2px 8px rgba(26,26,46,.2);
}

/* ===== KPI CARDS ===== */
.pb-kpi-row { margin-bottom: 24px; }
.pb-kpi {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    transition: transform .2s ease, box-shadow .2s ease;
    height: 100%;
}
.pb-kpi:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,.1);
}
.pb-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.pb-kpi-label {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #6c757d;
    margin-bottom: 4px;
}
.pb-kpi-value {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.1;
}
.pb-kpi-unit {
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #adb5bd;
    letter-spacing: .5px;
}
.pb-kpi-body {
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 16px;
}
.pb-kpi-pct-body {
    padding: 18px 22px;
    text-align: center;
}
.pb-over-badge {
    font-size: .68rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    background: rgba(25,135,84,.1);
    color: #198754;
    white-space: nowrap;
}
.pb-progress-wrap {
    margin-top: 10px;
    background: #f1f3f5;
    border-radius: 20px;
    height: 8px;
    overflow: hidden;
}
.pb-progress-bar {
    height: 100%;
    border-radius: 20px;
    transition: width .8s ease;
}

/* ===== CHART CARDS ===== */
.pb-chart-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    margin-bottom: 24px;
    overflow: hidden;
}
.pb-chart-header {
    padding: 18px 22px 0;
}
.pb-chart-header h5 {
    font-size: .92rem;
    font-weight: 800;
    color: #1a1a2e;
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.pb-chart-header h5 .fa {
    font-size: .85rem;
    color: #6c757d;
}
.pb-chart-header .pb-chart-desc {
    font-size: .76rem;
    color: #868e96;
    line-height: 1.4;
}
.pb-chart-body {
    padding: 14px 22px 22px;
}
.pb-chart-divider {
    border: none;
    border-top: 1px solid #f1f3f5;
    margin: 12px 0 0;
}
.pb-chart-badge {
    font-size: .68rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 4px;
    background: #f1f3f5;
    color: #495057;
}
.pb-chart-legend {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}
.pb-legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .76rem;
    font-weight: 600;
    color: #6c757d;
}
.pb-legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 3px;
    flex-shrink: 0;
}
.pb-legend-line {
    width: 18px;
    height: 3px;
    border-radius: 2px;
    flex-shrink: 0;
}

/* ===== SUMMARY TABLE ===== */
.pb-summary-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    margin-bottom: 24px;
    overflow: hidden;
}
.pb-summary-table {
    width: 100%;
    font-size: .82rem;
    margin: 0;
}
.pb-summary-table thead th {
    background: #f8f9fa;
    font-weight: 700;
    font-size: .72rem;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #6c757d;
    padding: 10px 16px;
    border-bottom: 2px solid #e9ecef;
    border-top: none;
    white-space: nowrap;
}
.pb-summary-table tbody td {
    padding: 10px 16px;
    vertical-align: middle;
    border-color: #f1f3f5;
    color: #495057;
}
.pb-summary-table tbody tr:hover {
    background: #f8f9fa;
}
.pb-summary-table tfoot td {
    padding: 12px 16px;
    font-weight: 800;
    background: #f8f9fa;
    border-top: 2px solid #e9ecef;
    color: #1a1a2e;
}
.pb-pct-badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    color: #fff;
    min-width: 52px;
    text-align: center;
}

/* ===== MODAL ===== */
.pb-modal .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 12px 48px rgba(0,0,0,.18);
}
.pb-modal-header {
    background: #1a1a2e;
    color: #fff;
    padding: 16px 22px;
}
.pb-modal-header h6 {
    font-size: .9rem;
    font-weight: 700;
    letter-spacing: .3px;
    margin: 0;
}
.pb-modal-header .close { color: #fff; opacity: .6; text-shadow: none; }
.pb-modal-header .close:hover { opacity: 1; }
.pb-modal .modal-body { padding: 24px; }
.pb-modal .modal-footer {
    border: none;
    padding: 0 24px 24px;
    gap: 8px;
}

/* ===== TOAST ===== */
.pb-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 9999;
    min-width: 300px;
    padding: 14px 22px;
    border-radius: 10px;
    box-shadow: 0 6px 24px rgba(0,0,0,.15);
    font-weight: 600;
    font-size: .85rem;
    display: none;
    border: none;
}

/* ===== INPUT TARGET BUTTON ===== */
.pb-btn-target {
    font-size: .8rem;
    font-weight: 700;
    letter-spacing: .2px;
    padding: 7px 16px;
    border-radius: 6px;
    border: 1.5px solid #4facfe;
    color: #4facfe;
    background: transparent;
    transition: all .2s ease;
}
.pb-btn-target:hover {
    background: #4facfe;
    color: #fff;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .pb-ctrl { padding: 12px 14px; gap: 10px; }
    .pb-right { margin-left: 0; width: 100%; justify-content: flex-start; }
    .pb-kpi-value { font-size: 1.6rem; }
    .pb-kpi-body { padding: 14px 16px; gap: 12px; }
    .pb-chart-header, .pb-chart-body { padding-left: 16px; padding-right: 16px; }
    .pb-summary-table { font-size: .78rem; }
    .pb-summary-table thead th, .pb-summary-table tbody td { padding: 8px 10px; }
}
</style>

<div class="container-fluid pb-page">

    <!-- ===== PAGE HEADER ===== -->
    <div class="pb-header">
        <h3 class="record-title font-weight-bold text-uppercase ml-2 mb-0">Pencapaian Bulanan &amp; Tahunan</h3>
        <p class="text-muted ml-2 mb-0">Monitoring realisasi dan target produksi filling &amp; kemas</p>
        <hr class="mt-2 mb-3">
    </div>

    <!-- ===== CONTROL BAR ===== -->
    <div class="pb-ctrl">

        <!-- View Toggle -->
        <div class="btn-group pb-toggle" role="group">
            <a href="<?php echo $url_bulanan; ?>"
               class="btn <?php echo $is_bulanan ? 'btn-dark' : 'btn-outline-secondary'; ?>">
                <i class="fa fa-calendar-o mr-1"></i> Bulanan
            </a>
            <a href="<?php echo $url_tahunan; ?>"
               class="btn <?php echo !$is_bulanan ? 'btn-dark' : 'btn-outline-secondary'; ?>">
                <i class="fa fa-calendar mr-1"></i> Tahunan
            </a>
        </div>

        <div class="pb-divider d-none d-sm-block"></div>

        <?php if ($is_bulanan): ?>

        <!-- Month Filter -->
        <form method="GET" action="<?php print_link('filling_kemas/pencapaian_bulanan') ?>" class="pb-month-form">
            <input type="hidden" name="view" value="bulanan">
            <span class="text-muted small font-weight-bold">Bulan</span>
            <input type="month" name="filling_kemas_bulan" class="form-control form-control-sm"
                   value="<?php echo htmlspecialchars($bln_filter); ?>">
            <button type="submit" class="btn btn-dark btn-sm">
                <i class="fa fa-search mr-1"></i>Tampilkan
            </button>
        </form>

        <div class="pb-right">
            <span class="pb-badge">
                <i class="fa fa-calendar-o"></i> <?php echo $bln_display; ?>
            </span>
            <?php if ($can_manage_target): ?>
            <button type="button" class="btn pb-btn-target"
                    data-toggle="modal" data-target="#modalTargetBulanan">
                <i class="fa fa-plus mr-1"></i> Input Target
            </button>
            <?php endif; ?>
        </div>

        <?php else: ?>

        <!-- Year Filter -->
        <div class="pb-year-pills">
            <span class="text-muted small font-weight-bold mr-1">Tahun</span>
            <?php foreach ($year_options as $opt):
                $yval  = $opt['value'] ?? '';
                $ylink = $page_base_url . '?view=tahunan&filling_kemas_tahun=' . urlencode($yval);
            ?>
            <a href="<?php echo $ylink; ?>"
               class="pb-year-pill <?php echo ($yval == $thn_filter) ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($yval); ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="pb-right">
            <span class="pb-badge">
                <i class="fa fa-calendar"></i> Tahun <?php echo htmlspecialchars($thn_filter); ?>
            </span>
        </div>

        <?php endif; ?>

    </div>

    <?php if ($is_bulanan): ?>
    <!-- ============================================================ -->
    <!--  BULANAN VIEW                                                -->
    <!-- ============================================================ -->

    <!-- KPI Cards -->
    <div class="row pb-kpi-row">
        <div class="col-md-4 mb-3">
            <div class="card pb-kpi">
                <div class="pb-kpi-body">
                    <div class="pb-kpi-icon text-white" style="background:linear-gradient(135deg,#4facfe,#00f2fe);">
                        <i class="fa fa-bullseye"></i>
                    </div>
                    <div>
                        <div class="pb-kpi-label">Target Bulan Ini</div>
                        <div class="pb-kpi-value" style="color:#4facfe;">
                            <?php $v=$target_bulan; echo (floor($v)==$v)?(int)$v:$v; ?>
                        </div>
                        <div class="pb-kpi-unit">Batch</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card pb-kpi">
                <div class="pb-kpi-body">
                    <div class="pb-kpi-icon text-white" style="background:linear-gradient(135deg,#06d6a0,#00f2a0);">
                        <i class="fa fa-check-square-o"></i>
                    </div>
                    <div>
                        <div class="pb-kpi-label">Progres Bulan Ini</div>
                        <div class="pb-kpi-value" style="color:#06d6a0;">
                            <?php $v=$progres_bulan; echo (floor($v)==$v)?(int)$v:$v; ?>
                        </div>
                        <div class="pb-kpi-unit">Batch Done</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card pb-kpi">
                <div class="pb-kpi-pct-body">
                    <div class="pb-kpi-label">Persentase Pencapaian</div>
                    <div class="d-flex align-items-baseline justify-content-center" style="gap:8px;">
                        <div class="pb-kpi-value" style="color:<?php echo $pct_bln_col; ?>;">
                            <?php echo $pct_bln; ?>%
                        </div>
                        <?php if ($pct_bln_over): ?>
                        <span class="pb-over-badge">
                            <i class="fa fa-arrow-up mr-1"></i><?php echo $pct_bln_raw; ?>%
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="pb-progress-wrap">
                        <div class="pb-progress-bar" style="width:<?php echo $pct_bln; ?>%;background:<?php echo $pct_bln_col; ?>;"></div>
                    </div>
                    <div class="pb-kpi-unit mt-2">dari <?php $v=$target_bulan; echo (floor($v)==$v)?(int)$v:$v; ?> batch target</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart 1: Batch Done YTD -->
    <div class="card pb-chart-card">
        <div class="pb-chart-header">
            <div class="d-flex align-items-start justify-content-between flex-wrap">
                <div>
                    <h5><i class="fa fa-bar-chart"></i> Total Batch Selesai per Bulan — <?php echo $year_from_bln; ?></h5>
                    <div class="pb-chart-desc">Dari Januari <?php echo $year_from_bln; ?> hingga <?php echo $bln_display; ?>. Total batch <strong>Done</strong> per bulan.</div>
                </div>
                <span class="pb-chart-badge">YTD</span>
            </div>
            <hr class="pb-chart-divider">
        </div>
        <div class="pb-chart-body">
            <canvas id="chart_ytd_bln" height="85"></canvas>
        </div>
    </div>

    <!-- Chart 2 & 3 -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card pb-chart-card h-100" style="margin-bottom:0;">
                <div class="pb-chart-header">
                    <h5><i class="fa fa-server"></i> Batch per Line Produksi</h5>
                    <div class="pb-chart-desc"><?php echo $bln_display; ?> — Distribusi batch <strong>Done</strong> per line.</div>
                    <hr class="pb-chart-divider">
                </div>
                <div class="pb-chart-body">
                    <canvas id="chart_line_bln"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card pb-chart-card h-100" style="margin-bottom:0;">
                <div class="pb-chart-header">
                    <h5><i class="fa fa-archive"></i> Batch per Produk (Top)</h5>
                    <div class="pb-chart-desc"><?php echo $bln_display; ?> — Distribusi batch <strong>Done</strong> per produk.</div>
                    <hr class="pb-chart-divider">
                </div>
                <div class="pb-chart-body">
                    <canvas id="chart_produk_bln"></canvas>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- ============================================================ -->
    <!--  TAHUNAN VIEW                                                -->
    <!-- ============================================================ -->

    <!-- KPI Cards -->
    <div class="row pb-kpi-row">
        <div class="col-md-4 mb-3">
            <div class="card pb-kpi">
                <div class="pb-kpi-body">
                    <div class="pb-kpi-icon text-white" style="background:linear-gradient(135deg,#ff6b35,#ffad76);">
                        <i class="fa fa-bullseye"></i>
                    </div>
                    <div>
                        <div class="pb-kpi-label">Target Tahunan</div>
                        <div class="pb-kpi-value" style="color:#ff6b35;">
                            <?php $v=$target_tahun; echo (floor($v)==$v)?(int)$v:$v; ?>
                        </div>
                        <div class="pb-kpi-unit">Batch</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card pb-kpi">
                <div class="pb-kpi-body">
                    <div class="pb-kpi-icon text-white" style="background:linear-gradient(135deg,#06d6a0,#00f2a0);">
                        <i class="fa fa-check-square-o"></i>
                    </div>
                    <div>
                        <div class="pb-kpi-label">Progres Tahunan</div>
                        <div class="pb-kpi-value" style="color:#06d6a0;">
                            <?php $v=$progres_tahun; echo (floor($v)==$v)?(int)$v:$v; ?>
                        </div>
                        <div class="pb-kpi-unit">Batch Done</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card pb-kpi">
                <div class="pb-kpi-pct-body">
                    <div class="pb-kpi-label">Persentase Pencapaian</div>
                    <div class="d-flex align-items-baseline justify-content-center" style="gap:8px;">
                        <div class="pb-kpi-value" style="color:<?php echo $pct_thn_col; ?>;">
                            <?php echo $pct_thn; ?>%
                        </div>
                        <?php if ($pct_thn_over): ?>
                        <span class="pb-over-badge">
                            <i class="fa fa-arrow-up mr-1"></i><?php echo $pct_thn_raw; ?>%
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="pb-progress-wrap">
                        <div class="pb-progress-bar" style="width:<?php echo $pct_thn; ?>%;background:<?php echo $pct_thn_col; ?>;"></div>
                    </div>
                    <div class="pb-kpi-unit mt-2">dari <?php $v=$target_tahun; echo (floor($v)==$v)?(int)$v:$v; ?> batch target</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Table -->
    <?php if (!empty($thn_summary)): ?>
    <div class="card pb-summary-card">
        <div class="pb-chart-header">
            <h5><i class="fa fa-table"></i> Ringkasan Bulanan — <?php echo htmlspecialchars($thn_filter); ?></h5>
            <div class="pb-chart-desc">Rincian target vs realisasi per bulan selama tahun <?php echo htmlspecialchars($thn_filter); ?>.</div>
            <hr class="pb-chart-divider">
        </div>
        <div style="overflow-x:auto;">
            <table class="pb-summary-table">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th class="text-center">Target</th>
                        <th class="text-center">Aktual</th>
                        <th class="text-center">Selisih</th>
                        <th class="text-center">Pencapaian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sum_target = 0;
                    $sum_actual = 0;
                    foreach ($thn_summary as $s):
                        $selisih = $s['actual'] - $s['target'];
                        $sum_target += $s['target'];
                        $sum_actual += $s['actual'];
                        $pct_color = ($s['pct'] >= 80) ? '#198754' : (($s['pct'] >= 50) ? '#e6a817' : '#dc3545');
                    ?>
                    <tr>
                        <td class="font-weight-bold"><?php echo $s['bulan']; ?></td>
                        <td class="text-center"><?php echo $s['has_target'] ? number_format($s['target']) : '<span class="text-muted">–</span>'; ?></td>
                        <td class="text-center font-weight-bold"><?php echo number_format($s['actual']); ?></td>
                        <td class="text-center">
                            <?php if (!$s['has_target']): ?>
                                <span class="text-muted">–</span>
                            <?php elseif ($selisih > 0): ?>
                                <span style="color:#198754;">+<?php echo number_format($selisih); ?></span>
                            <?php elseif ($selisih < 0): ?>
                                <span style="color:#dc3545;"><?php echo number_format($selisih); ?></span>
                            <?php else: ?>
                                <span style="color:#6c757d;">0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if (!$s['has_target']): ?>
                                <span class="pb-pct-badge" style="background:#e9ecef;color:#868e96;" title="Target belum diinput">N/A</span>
                            <?php else: ?>
                                <span class="pb-pct-badge" style="background:<?php echo $pct_color; ?>;">
                                    <?php echo $s['pct']; ?>%
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="text-center"><?php echo number_format($sum_target); ?></td>
                        <td class="text-center"><?php echo number_format($sum_actual); ?></td>
                        <td class="text-center">
                            <?php
                            $sum_sel = $sum_actual - $sum_target;
                            if ($sum_sel > 0): ?>
                                <span style="color:#198754;">+<?php echo number_format($sum_sel); ?></span>
                            <?php elseif ($sum_sel < 0): ?>
                                <span style="color:#dc3545;"><?php echo number_format($sum_sel); ?></span>
                            <?php else: ?>
                                <span>0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php
                            $sum_pct = ($sum_target > 0) ? round(($sum_actual / $sum_target) * 100, 1) : 0;
                            $sum_pct = (floor($sum_pct) == $sum_pct) ? (int)$sum_pct : $sum_pct;
                            $sum_pct_col = ($sum_pct >= 80) ? '#198754' : (($sum_pct >= 50) ? '#e6a817' : '#dc3545');
                            ?>
                            <span class="pb-pct-badge" style="background:<?php echo $sum_pct_col; ?>;">
                                <?php echo $sum_pct; ?>%
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Chart 1: Target vs Actual -->
    <div class="card pb-chart-card">
        <div class="pb-chart-header">
            <div class="d-flex align-items-start justify-content-between flex-wrap" style="gap:12px;">
                <div>
                    <h5><i class="fa fa-line-chart"></i> Target vs Aktual Batch per Bulan — <?php echo $thn_filter; ?></h5>
                    <div class="pb-chart-desc">Batang = Aktual, Garis = Target. Perbandingan target vs realisasi per bulan, Januari–Desember.</div>
                </div>
                <div class="pb-chart-legend">
                    <span class="pb-legend-item">
                        <span class="pb-legend-line" style="background:#ff6b35;"></span> Target
                    </span>
                    <span class="pb-legend-item">
                        <span class="pb-legend-dot" style="background:rgba(6,214,160,.8);"></span> Aktual
                    </span>
                </div>
            </div>
            <hr class="pb-chart-divider">
        </div>
        <div class="pb-chart-body">
            <canvas id="chart_thn_c1" height="85"></canvas>
        </div>
    </div>

    <!-- Chart: Persentase Pencapaian per Bulan -->
    <div class="card pb-chart-card">
        <div class="pb-chart-header">
            <div class="d-flex align-items-start justify-content-between flex-wrap" style="gap:12px;">
                <div>
                    <h5><i class="fa fa-area-chart"></i> Tren Persentase Pencapaian per Bulan — <?php echo $thn_filter; ?></h5>
                    <div class="pb-chart-desc">
                        Realisasi batch Done vs target bulanan dalam persen.
                        <span style="color:#198754;font-weight:700;">Hijau</span> &ge; 80%,
                        <span style="color:#e6a817;font-weight:700;">Kuning</span> 50–79%,
                        <span style="color:#dc3545;font-weight:700;">Merah</span> &lt; 50%.
                    </div>
                </div>
                <span class="pb-chart-badge">Target = 100%</span>
            </div>
            <hr class="pb-chart-divider">
        </div>
        <div class="pb-chart-body">
            <canvas id="chart_thn_pct" height="80"></canvas>
        </div>
    </div>

    <!-- Chart 2 & 3 -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card pb-chart-card h-100" style="margin-bottom:0;">
                <div class="pb-chart-header">
                    <h5><i class="fa fa-server"></i> Batch per Line Produksi</h5>
                    <div class="pb-chart-desc">Tahun <?php echo $thn_filter; ?> — Total batch <strong>Done</strong> per line.</div>
                    <hr class="pb-chart-divider">
                </div>
                <div class="pb-chart-body">
                    <canvas id="chart_line_thn"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card pb-chart-card h-100" style="margin-bottom:0;">
                <div class="pb-chart-header">
                    <h5><i class="fa fa-archive"></i> Batch per Produk (Top)</h5>
                    <div class="pb-chart-desc">Tahun <?php echo $thn_filter; ?> — Total batch <strong>Done</strong> per produk.</div>
                    <hr class="pb-chart-divider">
                </div>
                <div class="pb-chart-body">
                    <canvas id="chart_produk_thn"></canvas>
                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>

</div>

<?php if ($can_manage_target): ?>
<!-- ===== MODAL: INPUT TARGET BULANAN ===== -->
<div class="modal fade pb-modal" id="modalTargetBulanan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:440px;">
        <div class="modal-content">
            <div class="pb-modal-header d-flex align-items-center justify-content-between">
                <h6><i class="fa fa-bullseye mr-2"></i>Input Target Bulanan</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label class="small font-weight-bold text-muted text-uppercase" style="letter-spacing:.4px;font-size:.72rem;">
                        <i class="fa fa-calendar mr-1"></i>Bulan
                    </label>
                    <input type="month" id="tb_bulan" class="form-control"
                           value="<?php echo htmlspecialchars($bln_filter); ?>"
                           style="font-size:.88rem;border-radius:8px;">
                    <small class="text-muted mt-1 d-block">Pilih bulan untuk target yang akan diinput.</small>
                </div>
                <div class="form-group mb-1">
                    <label class="small font-weight-bold text-muted text-uppercase" style="letter-spacing:.4px;font-size:.72rem;">
                        <i class="fa fa-hashtag mr-1"></i>Target Batch
                    </label>
                    <div class="input-group">
                        <input type="number" id="tb_target" class="form-control"
                               min="1" step="1"
                               value="<?php echo htmlspecialchars($modal_bln_target); ?>"
                               placeholder="Contoh: 120"
                               style="font-size:.88rem;border-radius:8px 0 0 8px;">
                        <div class="input-group-append">
                            <span class="input-group-text" style="font-size:.82rem;background:#f8f9fa;border-radius:0 8px 8px 0;">batch</span>
                        </div>
                    </div>
                    <small class="text-muted mt-1 d-block">Jika sudah ada target, nilai lama akan diperbarui.</small>
                </div>
                <div id="tb_alert" class="alert mt-3 mb-0 py-2" style="display:none;font-size:.84rem;border-radius:8px;"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" id="btnDeleteTargetBulanan" class="btn btn-outline-danger btn-sm px-3 mr-auto" style="font-weight:600;border-radius:6px;">
                    <i class="fa fa-trash mr-1"></i>Hapus Target
                </button>
                <button type="button" class="btn btn-light btn-sm px-4" data-dismiss="modal" style="font-weight:600;border-radius:6px;">
                    Batal
                </button>
                <button type="button" id="btnSaveTargetBulanan" class="btn btn-primary btn-sm px-4" style="font-weight:700;border-radius:6px;">
                    <i class="fa fa-save mr-1"></i>Simpan Target
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

</section>

<script>
(function () {

    // ---- Global plugin: value labels on bar/horizontalBar, plus optional point labels on line charts ----
    if (!window.__pencBulananLabelsPlugin) {
    window.__pencBulananLabelsPlugin = true;
    Chart.plugins.register({
        afterDatasetsDraw: function(chart) {
            if(!chart.ctx) return;
            var ctx  = chart.ctx;
            var isHB = chart.config.type === 'horizontalBar';

            if(chart.options.showDataLabels){
                chart.data.datasets.forEach(function(dataset, i) {
                    var meta = chart.getDatasetMeta(i);
                    if(meta.hidden) return;
                    if(meta.type === 'line') return;
                    meta.data.forEach(function(bar, index) {
                        var value = dataset.data[index];
                        if(value === null || value === undefined || +value === 0) return;
                        if(!bar || !bar._model) return;
                        var m = bar._model;
                        ctx.save();
                        if(isHB) {
                            var bw = m.x - m.base;
                            if(bw > 38) {
                                ctx.fillStyle = 'rgba(255,255,255,.95)';
                                ctx.font = 'bold 10px -apple-system, BlinkMacSystemFont, sans-serif';
                                ctx.textAlign = 'right';
                                ctx.textBaseline = 'middle';
                                ctx.fillText(value, m.x - 5, m.y);
                            } else {
                                ctx.fillStyle = '#4a5568';
                                ctx.font = 'bold 10px -apple-system, BlinkMacSystemFont, sans-serif';
                                ctx.textAlign = 'left';
                                ctx.textBaseline = 'middle';
                                ctx.fillText(value, m.x + 4, m.y);
                            }
                        } else {
                            ctx.fillStyle = '#4a5568';
                            ctx.font = '600 10px -apple-system, BlinkMacSystemFont, sans-serif';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'bottom';
                            ctx.fillText(value, m.x, m.y - 4);
                        }
                        ctx.restore();
                    });
                });
            }

            // Point value labels for line datasets that opt in (dataset.showValueLabel = true)
            chart.data.datasets.forEach(function(dataset, i) {
                if(!dataset.showValueLabel) return;
                var meta = chart.getDatasetMeta(i);
                if(meta.hidden) return;
                meta.data.forEach(function(point, index) {
                    var value = dataset.data[index];
                    if(value === null || value === undefined) return;
                    if(!point || !point._model) return;
                    var m = point._model;
                    ctx.save();
                    ctx.fillStyle = '#1a1a2e';
                    ctx.font = 'bold 10px -apple-system, BlinkMacSystemFont, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    ctx.fillText(value + (dataset.labelSuffix || ''), m.x, m.y - 10);
                    ctx.restore();
                });
            });
        }
    });
    }

    // ---- Shared palette ----
    var palette = [
        '#4facfe','#06d6a0','#f7b731','#ff6b35','#a55eea',
        '#fd9644','#45aaf2','#2bcbba','#fd79a8','#26de81',
        '#6c5ce7','#00b894','#e17055','#0984e3','#fdcb6e'
    ];

    // ---- Shared tooltip style ----
    var ttBase = {
        mode: 'label',
        backgroundColor: 'rgba(26,26,46,.92)',
        titleFontSize: 12,
        titleFontColor: '#fff',
        titleFontStyle: '700',
        bodyFontSize: 11,
        bodyFontColor: 'rgba(255,255,255,.85)',
        padding: 12,
        cornerRadius: 8,
        caretSize: 6,
        xPadding: 14,
        yPadding: 10
    };

    // ---- Shared scale style ----
    var scalesVert = {
        xAxes: [{ gridLines: { display: false, drawBorder: false }, ticks: { fontSize: 11, fontColor: '#868e96', fontStyle: '600' } }],
        yAxes: [{ ticks: { beginAtZero: true, fontSize: 11, fontColor: '#868e96' }, gridLines: { color: 'rgba(0,0,0,.04)', drawBorder: false, zeroLineColor: 'rgba(0,0,0,.06)' } }]
    };
    var scalesHoriz = {
        xAxes: [{ ticks: { beginAtZero: true, fontSize: 11, fontColor: '#868e96' }, gridLines: { color: 'rgba(0,0,0,.04)', drawBorder: false, zeroLineColor: 'rgba(0,0,0,.06)' } }],
        yAxes: [{ gridLines: { display: false, drawBorder: false }, ticks: { fontSize: 11, fontColor: '#868e96', fontStyle: '600' } }]
    };

    <?php if ($is_bulanan): ?>

    // ---- Chart 1: YTD Batch ----
    (function(){
        var ctx = document.getElementById('chart_ytd_bln').getContext('2d');
        var grad = ctx.createLinearGradient(0, 0, 0, 300);
        grad.addColorStop(0,   'rgba(79,172,254,.85)');
        grad.addColorStop(1,   'rgba(79,172,254,.2)');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_values($ytd_labels)); ?>,
                datasets: [{
                    label: 'Batch Done',
                    data: <?php echo json_encode(array_values($ytd_data)); ?>,
                    backgroundColor: grad,
                    hoverBackgroundColor: 'rgba(79,172,254,1)',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                showDataLabels: true,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return items[0].xLabel; },
                        label: function(item){ return '  Batch Done : ' + item.yLabel + ' batch'; }
                    }
                }),
                scales: scalesVert,
                animation: { duration: 900, easing: 'easeOutQuart' }
            }
        });
    })();

    // ---- Chart 2: Batch per Line ----
    (function(){
        var labels = <?php echo json_encode($line_labels_bln); ?>;
        var data   = <?php echo json_encode($line_data_bln); ?>;
        var colors = labels.map(function(_, i){ return palette[i % palette.length]; });
        new Chart(document.getElementById('chart_line_bln'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Batch Done',
                    data: data,
                    backgroundColor: colors,
                    hoverBackgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                showDataLabels: true,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return 'Line ' + items[0].xLabel; },
                        label: function(item){ return '  Batch Done : ' + item.yLabel + ' batch'; }
                    }
                }),
                scales: scalesVert,
                animation: { duration: 800, easing: 'easeOutQuart' }
            }
        });
    })();

    // ---- Chart 3: Batch per Produk (Horizontal Bar) ----
    (function(){
        var labels = <?php echo json_encode($produk_labels_bln); ?>;
        var data   = <?php echo json_encode($produk_data_bln); ?>;
        var colors = labels.map(function(_, i){ return palette[i % palette.length]; });
        new Chart(document.getElementById('chart_produk_bln'), {
            type: 'horizontalBar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Batch Done',
                    data: data,
                    backgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                showDataLabels: true,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return items[0].yLabel; },
                        label: function(item){ return '  Batch Done : ' + item.xLabel + ' batch'; }
                    }
                }),
                scales: scalesHoriz,
                animation: { duration: 800, easing: 'easeOutQuart' }
            }
        });
    })();

    <?php else: ?>

    // ---- Tahunan Chart 1: Target vs Aktual ----
    (function(){
        var ctx = document.getElementById('chart_thn_c1').getContext('2d');
        var grad = ctx.createLinearGradient(0, 0, 0, 300);
        grad.addColorStop(0,   'rgba(6,214,160,.85)');
        grad.addColorStop(1,   'rgba(6,214,160,.15)');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_values($thn_c1_labels)); ?>,
                datasets: [
                    {
                        type: 'line',
                        label: 'Target',
                        data: <?php echo json_encode(array_values($thn_target_d)); ?>,
                        borderColor: '#ff6b35',
                        backgroundColor: 'transparent',
                        pointBackgroundColor: '#ff6b35',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        borderWidth: 2.5,
                        fill: false,
                        lineTension: 0.3,
                        spanGaps: false
                    },
                    {
                        label: 'Aktual',
                        data: <?php echo json_encode(array_values($thn_actual_d)); ?>,
                        backgroundColor: grad,
                        hoverBackgroundColor: 'rgba(6,214,160,1)'
                    }
                ]
            },
            options: {
                responsive: true,
                showDataLabels: true,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return items[0].xLabel; },
                        label: function(item, data){
                            var lbl = data.datasets[item.datasetIndex].label;
                            if(item.yLabel === null || item.yLabel === undefined) return '  ' + lbl + ' belum diinput';
                            return '  ' + lbl + ' : ' + item.yLabel + ' batch';
                        }
                    }
                }),
                scales: scalesVert,
                animation: { duration: 1000, easing: 'easeOutQuart' }
            }
        });
    })();

    // ---- Tahunan Chart: Persentase Pencapaian per Bulan ----
    (function(){
        var labels = <?php echo json_encode($thn_pct_labels); ?>;
        var data   = <?php echo json_encode($thn_pct_data); ?>;
        var colors = <?php echo json_encode($thn_pct_colors); ?>;
        new Chart(document.getElementById('chart_thn_pct'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Garis Target 100%',
                        data: labels.map(function(){ return 100; }),
                        borderColor: 'rgba(173,181,189,.5)',
                        borderDash: [6,4],
                        borderWidth: 1.5,
                        pointRadius: 0,
                        fill: false
                    },
                    {
                        label: 'Pencapaian (%)',
                        data: data,
                        borderColor: '#4facfe',
                        backgroundColor: 'rgba(79,172,254,.08)',
                        pointBackgroundColor: colors,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        borderWidth: 2.5,
                        fill: true,
                        lineTension: 0.3,
                        spanGaps: false,
                        showValueLabel: true,
                        labelSuffix: '%'
                    }
                ]
            },
            options: {
                responsive: true,
                showDataLabels: false,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return items[0].xLabel; },
                        label: function(item){
                            if(item.datasetIndex !== 1) return '';
                            if(item.yLabel === null || item.yLabel === undefined) return '  Target belum diinput';
                            return '  Pencapaian : ' + item.yLabel + '%';
                        }
                    }
                }),
                scales: {
                    xAxes: scalesVert.xAxes,
                    yAxes: [{ ticks: { beginAtZero: true, suggestedMax: 120, fontSize: 11, fontColor: '#868e96', callback: function(v){ return v + '%'; } }, gridLines: { color: 'rgba(0,0,0,.04)', drawBorder: false, zeroLineColor: 'rgba(0,0,0,.06)' } }]
                },
                animation: { duration: 900, easing: 'easeOutQuart' }
            }
        });
    })();

    // ---- Tahunan Chart 2: Batch per Line ----
    (function(){
        var labels = <?php echo json_encode($thn_line_labels); ?>;
        var data   = <?php echo json_encode($thn_line_data); ?>;
        var colors = labels.map(function(_, i){ return palette[i % palette.length]; });
        new Chart(document.getElementById('chart_line_thn'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Batch Done',
                    data: data,
                    backgroundColor: colors,
                    hoverBackgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                showDataLabels: true,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return 'Line ' + items[0].xLabel; },
                        label: function(item){ return '  Batch Done : ' + item.yLabel + ' batch'; }
                    }
                }),
                scales: scalesVert,
                animation: { duration: 800, easing: 'easeOutQuart' }
            }
        });
    })();

    // ---- Tahunan Chart 3: Batch per Produk ----
    (function(){
        var labels = <?php echo json_encode($thn_produk_labels); ?>;
        var data   = <?php echo json_encode($thn_produk_data); ?>;
        var colors = labels.map(function(_, i){ return palette[i % palette.length]; });
        new Chart(document.getElementById('chart_produk_thn'), {
            type: 'horizontalBar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Batch Done',
                    data: data,
                    backgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                showDataLabels: true,
                legend: { display: false },
                tooltips: $.extend(true, {}, ttBase, {
                    callbacks: {
                        title: function(items){ return items[0].yLabel; },
                        label: function(item){ return '  Batch Done : ' + item.xLabel + ' batch'; }
                    }
                }),
                scales: scalesHoriz,
                animation: { duration: 800, easing: 'easeOutQuart' }
            }
        });
    })();

    <?php endif; ?>

    // ============================
    //  MODAL AJAX
    // ============================
    var _csrfToken    = '<?php echo $csrf_token; ?>';
    var _ajaxUrlBln   = '<?php echo $ajax_url_bln; ?>';
    var _ajaxUrlDelBln = '<?php echo $ajax_url_del_bln; ?>';
    var _pageBaseUrl  = '<?php echo $page_base_url; ?>';

    function showToast(msg, type) {
        var cls = type === 'success' ? 'alert-success' : 'alert-danger';
        var $t = $('<div class="alert pb-toast ' + cls + '">' + msg + '</div>');
        $('body').append($t);
        $t.fadeIn(200);
        setTimeout(function(){ $t.fadeOut(400, function(){ $t.remove(); }); }, 3000);
    }

    function showModalAlert($el, msg, type) {
        $el.removeClass('alert-success alert-danger').addClass('alert-' + type)
           .html(msg).show();
    }

    $('#btnSaveTargetBulanan').on('click', function(){
        var bulan  = $('#tb_bulan').val().trim();
        var target = $('#tb_target').val().trim();
        var $btn   = $(this);
        var $alert = $('#tb_alert');
        $alert.hide();
        if(!bulan){
            showModalAlert($alert, '<i class="fa fa-exclamation-circle mr-1"></i>Pilih bulan terlebih dahulu.', 'danger');
            return;
        }
        if(!target || parseFloat(target) <= 0){
            showModalAlert($alert, '<i class="fa fa-exclamation-circle mr-1"></i>Target harus angka positif.', 'danger');
            return;
        }
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i>Menyimpan...');
        $.ajax({
            url: _ajaxUrlBln,
            method: 'POST',
            dataType: 'json',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: { bulan: bulan, target: target, csrf_token: _csrfToken },
            success: function(res){
                if(res && res.status === 'ok'){
                    $('#modalTargetBulanan').modal('hide');
                    showToast('<i class="fa fa-check-circle mr-1"></i>Target bulanan berhasil disimpan!', 'success');
                    // Redirect ke bulan yang baru saja disimpan (bukan sekadar reload halaman
                    // saat ini), karena user bisa memilih bulan lain di modal selain yang sedang dilihat.
                    setTimeout(function(){
                        window.location.href = _pageBaseUrl + '?view=bulanan&filling_kemas_bulan=' + encodeURIComponent(res.bulan);
                    }, 1600);
                } else {
                    showModalAlert($alert, 'Gagal menyimpan.', 'danger');
                    $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i>Simpan Target');
                }
            },
            error: function(xhr){
                var msg = 'Terjadi kesalahan saat menyimpan.';
                try { var r = JSON.parse(xhr.responseText); msg = r.message || msg; } catch(e){}
                showModalAlert($alert, '<i class="fa fa-times-circle mr-1"></i>' + msg, 'danger');
                $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i>Simpan Target');
            }
        });
    });

    $('#btnDeleteTargetBulanan').on('click', function(){
        var bulan  = $('#tb_bulan').val().trim();
        var $btn   = $(this);
        var $alert = $('#tb_alert');
        $alert.hide();
        if(!bulan){
            showModalAlert($alert, '<i class="fa fa-exclamation-circle mr-1"></i>Pilih bulan terlebih dahulu.', 'danger');
            return;
        }
        if(!confirm('Hapus target bulan ' + bulan + '? Tindakan ini tidak bisa dibatalkan.')) return;
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i>Menghapus...');
        $.ajax({
            url: _ajaxUrlDelBln,
            method: 'POST',
            dataType: 'json',
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: { bulan: bulan, csrf_token: _csrfToken },
            success: function(res){
                if(res && res.status === 'ok'){
                    $('#modalTargetBulanan').modal('hide');
                    showToast('<i class="fa fa-check-circle mr-1"></i>Target bulanan berhasil dihapus!', 'success');
                    setTimeout(function(){
                        window.location.href = _pageBaseUrl + '?view=bulanan&filling_kemas_bulan=' + encodeURIComponent(bulan);
                    }, 1600);
                } else {
                    showModalAlert($alert, (res && res.message) ? res.message : 'Gagal menghapus.', 'danger');
                    $btn.prop('disabled', false).html('<i class="fa fa-trash mr-1"></i>Hapus Target');
                }
            },
            error: function(xhr){
                var msg = 'Terjadi kesalahan saat menghapus.';
                try { var r = JSON.parse(xhr.responseText); msg = r.message || msg; } catch(e){}
                showModalAlert($alert, '<i class="fa fa-times-circle mr-1"></i>' + msg, 'danger');
                $btn.prop('disabled', false).html('<i class="fa fa-trash mr-1"></i>Hapus Target');
            }
        });
    });

    $('#modalTargetBulanan').on('hidden.bs.modal', function(){
        $('#tb_alert').hide();
        $('#btnSaveTargetBulanan').prop('disabled', false).html('<i class="fa fa-save mr-1"></i>Simpan Target');
        $('#btnDeleteTargetBulanan').prop('disabled', false).html('<i class="fa fa-trash mr-1"></i>Hapus Target');
    });

})();
</script>
