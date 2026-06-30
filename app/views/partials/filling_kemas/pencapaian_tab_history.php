<!-- ═══════════════════════════════════════════
     TAB 2 : HISTORY PRODUKSI
═══════════════════════════════════════════ -->
<div class="dash-tab-pane" id="tab-history">
    <div class="card r-card mb-4">
        <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center flex-wrap" style="gap:8px;">
            <span class="font-weight-bold text-uppercase">History Produksi Based On Packaging Output</span>
            <div class="d-flex align-items-center" style="gap:10px;">
                <small class="text-muted"><?=count($all_lines)?> line &nbsp;·&nbsp; <?=$tanggal_display?></small>
                <?php if($can_manage_monitoring): ?>
                <button class="btn btn-sm btn-outline-secondary rounded" type="button"
                        data-toggle="modal" data-target="#modalMesinOff">
                    <i class="fa fa-power-off mr-1"></i> Atur Mesin Off
                </button>
                <button class="btn btn-sm btn-outline-secondary rounded" type="button"
                        data-toggle="modal" data-target="#modalTargetProduk"
                        id="btnOpenTargetModal">
                    <i class="fa fa-sliders mr-1"></i> Atur Target Produk
                </button>
                <button class="btn btn-sm btn-outline-secondary rounded" type="button"
                        data-toggle="modal" data-target="#modalTargetCapaian"
                        id="btnOpenTargetCapaianModal">
                    <i class="fa fa-bullseye mr-1"></i> Atur Target Capaian
                </button>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="tbl-wrap">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0" id="tblHistory" style="font-size:.88rem;">
                        <thead class="table-header bg-light">
                            <tr>
                                <th class="text-center" style="padding:12px 16px;width:60px;">Line</th>
                                <th class="text-center" style="padding:12px 16px;">Output</th>
                                <th class="text-center" style="padding:12px 16px;">Produk</th>
                                <th class="text-center" style="padding:12px 16px;">Target</th>
                                <th class="text-center" style="padding:12px 16px;">Capaian</th>
                                <th style="padding:12px 16px;">Ket. Mesin Off</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $batches_per_line = [];
                        foreach($all_records as $br){
                            $ln2 = $br['line_line'];
                            $batches_per_line[$ln2][] = [
                                'batch_kemas'    => $br['batch_kemas'],
                                'produk_kode'    => $br['produk_kode'],
                                'counter_pack'   => $br['counter_pack'],
                                'target_pack'    => $br['target_pack'],
                                'status'         => $br['status'],
                                'counter_harian' => $counter_harian_per_batch[$br['batch_kemas']] ?? null,
                            ];
                        }
                        ?>
                        <?php foreach($all_lines as $ln):
                            $r          = $lines_data[$ln] ?? null;
                            $stp        = ($r === null);
                            $kode       = $r ? htmlspecialchars($r['produk_kode']) : '';
                            $output_pack = $output_per_line[$ln] ?? 0;
                            $target_pack_db = $target_pack_per_line[$ln] ?? 0;
                            $batches_json = htmlspecialchars(json_encode($batches_per_line[$ln] ?? []), ENT_QUOTES);
                        ?>
                        <tr data-line="<?=$ln?>"
                            data-produk-kode="<?=$kode?>"
                            data-output="<?=$output_pack?>"
                            data-target-db="<?=$target_pack_db?>"
                            data-batches="<?=$batches_json?>"
                            style="cursor:pointer;"
                            onclick="showBatchDetail(this)">
                            <td class="align-middle text-center" style="padding:14px 16px;">
                                <div class="line-circle <?=$stp ? 'lc-stopped' : 'lc-active'?>"><?=$ln?></div>
                            </td>
                            <td class="align-middle text-center" style="padding:14px 16px;">
                                <strong><?=number_format($output_pack)?></strong>
                                <span class="text-muted" style="font-size:.8rem;">pack</span>
                            </td>
                            <td class="align-middle text-center" style="padding:14px 16px;">
                                <?php if($kode): ?>
                                    <span style="background:#f4f4f4;border:1px solid #e0e0e0;border-radius:6px;padding:3px 10px;font-size:.82rem;font-weight:700;"><?=$kode?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-center" style="padding:14px 16px;" data-line="<?=$ln?>" data-produk="<?=$kode?>">
                                <?php if($stp || !$kode): ?>
                                    <span class="text-muted">—</span>
                                <?php else: ?>
                                    <span class="target-val" id="tv-<?=$ln?>">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle text-center capaian-cell" id="cap-<?=$ln?>" style="padding:14px 16px;">
                                <span class="text-muted">—</span>
                            </td>
                            <td class="align-middle off-cell" id="off-<?=$ln?>" style="padding:14px 16px;font-size:.82rem;">
                                <span class="text-muted">—</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!-- /tab-history -->

<!-- ===== MODAL ATUR TARGET PRODUK ===== -->
<div class="modal fade" id="modalTargetProduk" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 rounded overflow-hidden"
             style="box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div>
                    <small class="d-block text-white-50 text-uppercase">History Produksi</small>
                    <h6 class="modal-title font-weight-bold mb-0">Atur Target per Produk</h6>
                    <small class="text-white-50">
                        <i class="fa fa-calendar-o mr-1"></i><?=$tanggal_display?>
                    </small>
                </div>
                <button type="button" class="close text-white m-0"
                        data-dismiss="modal" style="opacity:.8;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 py-3">
                <p class="text-muted small mb-3">
                    <i class="fa fa-info-circle mr-1"></i>
                    Target pack berlaku untuk semua line dengan produk yang sama.
                    Disimpan ke database (tabel produk, kolom <code>target_produk</code>).
                </p>
                <div id="tpLoading" class="text-center py-4 text-muted">
                    <i class="fa fa-spinner fa-spin fa-lg mb-2 d-block"></i>
                    <small>Memuat data produk...</small>
                </div>
                <div id="tpError" class="d-none">
                    <div class="alert alert-warning small py-2 mb-0">
                        <i class="fa fa-exclamation-triangle mr-1"></i>
                        <span id="tpErrorMsg">Gagal memuat data produk.</span>
                    </div>
                </div>
                <div id="tpList" class="d-none">
                    <table class="table table-sm table-borderless mb-0" style="font-size:.88rem;">
                        <thead>
                            <tr>
                                <th style="width:100px;">Kode Produk</th>
                                <th class="text-center">Target (pack)</th>
                            </tr>
                        </thead>
                        <tbody id="tpProdukBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded px-3" data-dismiss="modal">Batal</button>
                <?php if($can_manage_monitoring): ?>
                <button type="button" class="btn btn-sm btn-dark rounded px-3" id="btnSaveAllTargets" disabled>
                    <i class="fa fa-save mr-1"></i> Simpan Semua
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL ATUR TARGET CAPAIAN ===== -->
<div class="modal fade" id="modalTargetCapaian" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 rounded overflow-hidden"
             style="box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div>
                    <small class="d-block text-white-50 text-uppercase">History Produksi</small>
                    <h6 class="modal-title font-weight-bold mb-0">Target Capaian per Produk</h6>
                    <small class="text-white-50">
                        <i class="fa fa-calendar-o mr-1"></i><?=$tanggal_display?>
                    </small>
                </div>
                <button type="button" class="close text-white m-0" data-dismiss="modal" style="opacity:.8;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 py-3">
                <p class="text-muted small mb-3">
                    <i class="fa fa-info-circle mr-1"></i>
                    Target output pack per hari per produk. Dipakai sebagai pembagi untuk menghitung capaian.
                </p>
                <div id="tcLoading" class="text-center py-4 text-muted">
                    <i class="fa fa-spinner fa-spin fa-lg mb-2 d-block"></i>
                    <small>Memuat data produk...</small>
                </div>
                <div id="tcError" class="d-none">
                    <div class="alert alert-warning small py-2 mb-0">
                        <i class="fa fa-exclamation-triangle mr-1"></i>
                        <span id="tcErrorMsg">Gagal memuat data produk.</span>
                    </div>
                </div>
                <div id="tcList" class="d-none">
                    <table class="table table-sm table-borderless mb-0" style="font-size:.88rem;">
                        <thead>
                            <tr>
                                <th style="width:100px;">Kode Produk</th>
                                <th class="text-center">Target (pack/hari)</th>
                            </tr>
                        </thead>
                        <tbody id="tcProdukBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded px-3" data-dismiss="modal">Batal</button>
                <?php if($can_manage_monitoring): ?>
                <button type="button" class="btn btn-sm btn-dark rounded px-3" id="btnSaveTargetCapaian" disabled>
                    <i class="fa fa-save mr-1"></i> Simpan Semua
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL DETAIL BATCH PER LINE ===== -->
<div class="modal fade" id="modalBatchDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:620px;">
        <div class="modal-content border-0 rounded overflow-hidden"
             style="box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div>
                    <small class="d-block text-white-50 text-uppercase">History Produksi</small>
                    <h6 class="modal-title font-weight-bold mb-0" id="batchDetailTitle">Line —</h6>
                    <small class="text-white-50" id="batchDetailDate"></small>
                </div>
                <button type="button" class="close text-white m-0" data-dismiss="modal" style="opacity:.8;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div id="batchDetailBody" style="max-height:420px;overflow-y:auto;"></div>
            </div>
            <div class="modal-footer bg-white border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded px-3" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL ATUR MESIN OFF ===== -->
<div class="modal fade" id="modalMesinOff" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px;">
        <div class="modal-content border-0 rounded overflow-hidden"
             style="box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div>
                    <small class="d-block text-white-50 text-uppercase">History Produksi</small>
                    <h6 class="modal-title font-weight-bold mb-0">Atur Keterangan Mesin Off</h6>
                </div>
                <button type="button" class="close text-white m-0" data-dismiss="modal" style="opacity:.8;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="form-group mb-3">
                    <label class="font-weight-bold small text-uppercase text-muted mb-1">Line</label>
                    <select id="offLineSelect" class="form-control form-control-sm rounded"
                            <?php if(!$can_manage_monitoring) echo 'disabled'; ?>>
                        <?php foreach($all_lines as $ln): ?>
                            <option value="<?=$ln?>"><?=$ln?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label class="font-weight-bold small text-uppercase text-muted mb-1">Jam Off</label>
                    <div class="d-flex align-items-center" style="gap:10px;">
                        <input type="time" id="offJamStart" class="form-control form-control-sm rounded" style="width:130px;" value="08:00"
                               <?php if(!$can_manage_monitoring) echo 'disabled'; ?>>
                        <span class="text-muted font-weight-bold">—</span>
                        <input type="time" id="offJamEnd" class="form-control form-control-sm rounded" style="width:130px;" value="08:30"
                               <?php if(!$can_manage_monitoring) echo 'disabled'; ?>>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="font-weight-bold small text-uppercase text-muted mb-1">Alasan / Keterangan</label>
                    <input type="text" id="offAlasan" class="form-control form-control-sm rounded"
                           placeholder="mis: Sensor error, maintenance, dll."
                           <?php if(!$can_manage_monitoring) echo 'disabled'; ?>>
                </div>
                <?php if($can_manage_monitoring): ?>
                <button class="btn btn-sm btn-dark rounded px-3 w-100" id="btnTambahOff">
                    <i class="fa fa-plus mr-1"></i> Tambah
                </button>
                <?php endif; ?>
                <div class="mt-3" id="offListWrap">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="font-weight-bold text-uppercase text-muted">Entri Tersimpan</small>
                        <small id="offListLineName" class="font-weight-bold"></small>
                    </div>
                    <div id="offList" style="max-height:180px;overflow-y:auto;">
                        <p class="text-muted small text-center py-2 mb-0" id="offListEmpty">Belum ada entri.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top py-2 px-4">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded px-3" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
/* ═══════════════════════════════════════════════════════════════
   TARGET & KPI
═══════════════════════════════════════════════════════════════ */
var targetFaktorMap  = {};
var targetCapaianMap = {};
(function(){
    Object.keys(produkTargetsDb).forEach(function(kode){
        targetFaktorMap[kode]  = parseFloat(produkTargetsDb[kode].target_produk)  || 1.2;
        targetCapaianMap[kode] = parseFloat(produkTargetsDb[kode].target_capaian) || 31250;
    });
    Object.keys(defaultTargets).forEach(function(kode){
        if(targetFaktorMap[kode]  === undefined) targetFaktorMap[kode]  = defaultTargets[kode];
        if(targetCapaianMap[kode] === undefined) targetCapaianMap[kode] = 31250;
    });
})();

function loadTargetPack(){
    try { var r = localStorage.getItem('target_pack_v1'); if(r) return JSON.parse(r); } catch(e){}
    return {};
}
function saveTargetPack(obj){ try { localStorage.setItem('target_pack_v1', JSON.stringify(obj)); } catch(e){} }
var targetPackMap = loadTargetPack();

function capaianHtml(ratio, faktor){
    var pct = ratio.toFixed(2);
    var style, label;
    if(faktor > 0 && ratio > faktor){
        style = 'background:#e8f4fd;color:#0d6efd;border:1px solid #b6d4fe;border-radius:6px;padding:3px 10px;font-size:.82rem;font-weight:700;display:inline-block;';
        label = pct + ' <small style="font-size:.72rem;opacity:.8;">▲ </small>';
    } else if(ratio >= 1.0){
        style = 'background:#e8f5e9;color:#198754;border:1px solid #b7dfb8;border-radius:6px;padding:3px 10px;font-size:.82rem;font-weight:700;display:inline-block;';
        label = pct + ' <small style="font-size:.72rem;opacity:.8;">✓</small>';
    } else {
        style = 'background:#fff8e1;color:#856404;border:1px solid #ffe08a;border-radius:6px;padding:3px 10px;font-size:.82rem;font-weight:700;display:inline-block;';
        label = pct;
    }
    return '<span style="' + style + '">' + label + '</span>';
}

function renderHistoryTargets(){
    var totalCapaian = 0;
    var totalTarget  = 0;
    $('#tblHistory tbody tr').each(function(){
        var ln     = $(this).data('line');
        var kode   = $(this).data('produk-kode');
        var output = parseFloat($(this).data('output')) || 0;
        if(!kode) return;
        var faktor    = parseFloat(targetFaktorMap[kode]) || 0;
        var tgtCapaian = parseFloat(targetCapaianMap[kode]) || 31250;
        var $tv  = $('#tv-' + ln);
        var $cap = $('#cap-' + ln);
        if($tv.length) $tv.text(faktor > 0 ? faktor.toFixed(1) : '—');
        if(!$cap.length) return;
        if(output <= 0){ $cap.html('<span class="text-muted">—</span>'); return; }
        var ratio = output / tgtCapaian;
        $cap.html(capaianHtml(ratio, faktor));
        totalCapaian += ratio;
        if(faktor > 0) totalTarget += faktor;
    });
    $('#kpiTotalProduksi').text(totalCapaian.toFixed(2));
    $('#kpiTarget').text(totalTarget.toFixed(1));
}

/* ═══════════════════════════════════════════════════════════════
   MESIN OFF
═══════════════════════════════════════════════════════════════ */
var offMap = <?= json_encode($mesin_off_db) ?>;

function renderOffCells(){
    <?php foreach($all_lines as $ln): ?>
    renderOffCell('<?=$ln?>');
    <?php endforeach; ?>
}
function mergedOffList(ln){
    var db3  = (breakdownByLine[ln] || []).map(function(o){
        return { jam_start: o.jam_start, jam_end: o.jam_end, breakdown: o.breakdown, lost_time: o.lost_time, source: 'system' };
    });
    var manual = (offMap[ln] || []).map(function(o){
        return { jam_start: o.start, jam_end: o.end, breakdown: o.alasan, lost_time: calcLostTimeHM(o.start, o.end), source: 'manual' };
    });
    return db3.concat(manual);
}
function calcLostTimeHM(start, end){
    if(!start || !end) return '—';
    var s = start.split(':'), e = end.split(':');
    var diff = (parseInt(e[0])*60 + parseInt(e[1])) - (parseInt(s[0])*60 + parseInt(s[1]));
    if(diff <= 0) return '—';
    var h = Math.floor(diff/60), m = diff % 60;
    return (h > 0 ? h+'j ' : '') + m+' mnt';
}
function renderOffCell(ln){
    var list  = mergedOffList(ln);
    var $cell = $('#off-' + ln);
    if(!$cell.length) return;
    if(!list.length){ $cell.html('<span class="text-muted">—</span>'); return; }
    var first   = list[0];
    var preview = escHtml(first.jam_start) + '&ndash;' + escHtml(first.jam_end);
    var desc    = first.breakdown || '';
    if(desc.length > 22) desc = desc.substring(0, 22) + '…';
    var html = '<span style="background:#fff3cd;border:1px solid #ffc107;border-radius:4px;'
             + 'padding:1px 6px;font-size:.76rem;font-weight:600;color:#856404;white-space:nowrap;">'
             + list.length + ' mesin off</span>';
    html += ' <small class="text-muted" style="font-size:.76rem;">'
          + preview + (desc ? ' &middot; ' + escHtml(desc) : '')
          + (list.length > 1 ? ' <span style="color:#aaa;">+' + (list.length-1) + ' lainnya</span>' : '')
          + '</small>';
    $cell.html(html);
}

function renderOffList(ln){
    var list = offMap[ln] || [];
    $('#offListLineName').text('Line ' + ln);
    var $list = $('#offList');
    if(!list.length){ $list.html('<p class="text-muted small text-center py-2 mb-0">Belum ada entri.</p>'); return; }
    var html = '<table class="table table-sm table-borderless mb-0" style="font-size:.82rem;">';
    html += '<thead><tr><th>Jam</th><th>Alasan</th><th></th></tr></thead><tbody>';
    list.forEach(function(o){
        html += '<tr>'
              + '<td class="text-nowrap">' + escHtml(o.start) + '–' + escHtml(o.end) + '</td>'
              + '<td>' + escHtml(o.alasan) + '</td>'
              + '<td><button class="btn btn-sm btn-link text-danger p-0" onclick="hapusOff(\'' + escHtml(ln) + '\',' + o.id + ')"><i class="fa fa-trash"></i></button></td>'
              + '</tr>';
    });
    html += '</tbody></table>';
    $list.html(html);
}

$('#modalMesinOff').on('show.bs.modal', function(){
    var ln = $('#offLineSelect').val();
    renderOffList(ln);
});
$('#offLineSelect').on('change', function(){ renderOffList($(this).val()); });

$('#btnTambahOff').on('click', function(){
    var ln     = $('#offLineSelect').val();
    var start  = $('#offJamStart').val();
    var end    = $('#offJamEnd').val();
    var alasan = $('#offAlasan').val().trim();
    if(!start || !end){ alert('Isi jam mulai dan selesai.'); return; }
    if(start >= end){ alert('Jam selesai harus lebih dari jam mulai.'); return; }
    if(!alasan){ alert('Isi keterangan alasan.'); return; }
    var existing = mergedOffList(ln);
    var conflict = existing.filter(function(o){
        if(o.jam_start === '—' || o.jam_end === '—') return false;
        return start < o.jam_end && end > o.jam_start;
    });
    if(conflict.length){
        var c = conflict[0];
        alert('Waktu ' + start + '–' + end + ' bentrok dengan entri yang sudah ada:\n' + c.jam_start + '–' + c.jam_end + ' (' + c.breakdown + ')');
        return;
    }
    var $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...');
    $.ajax({
        url   : '<?php print_link("filling_kemas/save_mesin_off_harian") ?>',
        method: 'POST',
        data  : { tanggal: tanggalLaporan, line: ln, jam_start: start, jam_end: end, keterangan: alasan, csrf_token: csrfToken },
        dataType: 'json'
    }).done(function(resp){
        if(resp && resp.status === 'ok'){
            if(!offMap[ln]) offMap[ln] = [];
            offMap[ln].push({ id: resp.id, start: start, end: end, alasan: alasan });
            $('#offAlasan').val('');
            renderOffList(ln);
            renderOffCells();
        } else {
            alert('Gagal menyimpan: ' + (resp.message || 'Error'));
        }
    }).fail(function(){
        alert('Gagal menyimpan ke database.');
    }).always(function(){
        $btn.prop('disabled', false).html('<i class="fa fa-plus mr-1"></i> Tambah');
    });
});

function hapusOff(ln, entryId){
    if(!offMap[ln]) return;
    $.ajax({
        url   : '<?php print_link("filling_kemas/delete_mesin_off_harian") ?>',
        method: 'POST',
        data  : { id: entryId, csrf_token: csrfToken },
        dataType: 'json'
    }).done(function(resp){
        if(resp && resp.status === 'ok'){
            offMap[ln] = offMap[ln].filter(function(o){ return o.id !== entryId; });
            renderOffList(ln);
            renderOffCells();
        } else {
            alert('Gagal menghapus: ' + (resp.message || 'Error'));
        }
    }).fail(function(){
        alert('Gagal menghapus dari database.');
    });
}

/* ═══════════════════════════════════════════════════════════════
   MODAL ATUR TARGET PRODUK
═══════════════════════════════════════════════════════════════ */
var storageKeyTargetLine = 'target_line_pack_' + tanggalLaporan;

function loadTargetLine() {
    try { var r = localStorage.getItem(storageKeyTargetLine); if (r) return JSON.parse(r); } catch(e) {}
    return {};
}
function saveTargetLine(obj) {
    try { localStorage.setItem(storageKeyTargetLine, JSON.stringify(obj)); } catch(e) {}
}
var targetLineMap = loadTargetLine();

$('#modalTargetProduk').on('hidden.bs.modal', function() {
    $('#tpLoading').removeClass('d-none');
    $('#tpError').addClass('d-none');
    $('#tpList').addClass('d-none');
    $('#tpProdukBody').empty();
    $('#btnSaveAllTargets').prop('disabled', true);
});

$('#modalTargetProduk').on('show.bs.modal', function() {
    var produkSet = {};
    $('#tblHistory tbody tr').each(function() {
        var kode = $(this).data('produk-kode');
        if (kode) produkSet[kode] = true;
    });
    var kodes = Object.keys(produkSet).sort();
    $('#tpLoading').addClass('d-none');
    if (kodes.length === 0) {
        $('#tpError').removeClass('d-none');
        $('#tpErrorMsg').text('Tidak ada produk aktif pada tanggal ini.');
        $('#btnSaveAllTargets').prop('disabled', true);
        return;
    }
    var rows = '';
    kodes.forEach(function(kode) {
        var val = targetFaktorMap[kode] !== undefined ? parseFloat(targetFaktorMap[kode]) : 1.2;
        rows += '<tr>'
              + '<td class="align-middle py-2"><span style="background:#f4f4f4;border:1px solid #e0e0e0;border-radius:6px;padding:3px 10px;font-size:.82rem;font-weight:700;">'
              + escHtml(kode) + '</span></td>'
              + '<td class="text-center py-2">'
              + '<input type="number" step="0.01" min="0" class="form-control form-control-sm tp-produk-input text-center"'
              + ' data-kode="' + escHtml(kode) + '" value="' + val.toFixed(2) + '"'
              + ' style="width:90px;margin:auto;">'
              + '</td></tr>';
    });
    $('#tpProdukBody').html(rows);
    $('#tpList').removeClass('d-none');
    $('#btnSaveAllTargets').prop('disabled', false);
});

$('#btnSaveAllTargets').on('click', function() {
    var valid = true;
    var newMap = {};
    var updates = [];
    $('.tp-produk-input').each(function() {
        var kode = $(this).data('kode');
        var v    = parseFloat($(this).val());
        if (isNaN(v) || v < 0) { $(this).addClass('is-invalid'); valid = false; }
        else { $(this).removeClass('is-invalid'); newMap[kode] = v; updates.push({ kode: kode, value: v }); }
    });
    if (!valid) return;
    var $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...');
    $.ajax({
        url     : '<?php print_link("filling_kemas/save_target_produk") ?>',
        method  : 'POST',
        data    : { updates: JSON.stringify(updates), csrf_token: csrfToken },
        dataType: 'json'
    }).done(function(resp){
        if(resp && resp.status === 'ok'){
            $.extend(targetFaktorMap, newMap);
            Object.keys(newMap).forEach(function(k){
                if(!produkTargetsDb[k]) produkTargetsDb[k] = {};
                produkTargetsDb[k].target_produk = newMap[k];
            });
            renderHistoryTargets();
            $btn.html('<i class="fa fa-check mr-1"></i> Tersimpan');
            setTimeout(function(){
                $('#modalTargetProduk').modal('hide');
                $btn.html('<i class="fa fa-save mr-1"></i> Simpan Semua').prop('disabled', false);
            }, 800);
        } else {
            alert('Gagal menyimpan: ' + (resp && resp.message ? resp.message : 'Error'));
            $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Simpan Semua');
        }
    }).fail(function(){
        alert('Gagal menyimpan ke database.');
        $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Simpan Semua');
    });
});

/* ═══════════════════════════════════════════════════════════════
   MODAL ATUR TARGET CAPAIAN
═══════════════════════════════════════════════════════════════ */
$('#modalTargetCapaian').on('hidden.bs.modal', function() {
    $('#tcLoading').removeClass('d-none');
    $('#tcError').addClass('d-none');
    $('#tcList').addClass('d-none');
    $('#tcProdukBody').empty();
    $('#btnSaveTargetCapaian').prop('disabled', true);
});

$('#modalTargetCapaian').on('show.bs.modal', function() {
    var produkSet = {};
    $('#tblHistory tbody tr').each(function() {
        var kode = $(this).data('produk-kode');
        if (kode) produkSet[kode] = true;
    });
    var kodes = Object.keys(produkSet).sort();
    $('#tcLoading').addClass('d-none');
    if (kodes.length === 0) {
        $('#tcError').removeClass('d-none');
        $('#tcErrorMsg').text('Tidak ada produk aktif pada tanggal ini.');
        $('#btnSaveTargetCapaian').prop('disabled', true);
        return;
    }
    var rows = '';
    kodes.forEach(function(kode) {
        var val = targetCapaianMap[kode] !== undefined ? parseFloat(targetCapaianMap[kode]) : 31250;
        rows += '<tr>'
              + '<td class="align-middle py-2"><span style="background:#f4f4f4;border:1px solid #e0e0e0;border-radius:6px;padding:3px 10px;font-size:.82rem;font-weight:700;">'
              + escHtml(kode) + '</span></td>'
              + '<td class="text-center py-2">'
              + '<input type="number" step="1" min="0" class="form-control form-control-sm tc-produk-input text-center"'
              + ' data-kode="' + escHtml(kode) + '" value="' + val + '"'
              + ' style="width:110px;margin:auto;">'
              + '</td></tr>';
    });
    $('#tcProdukBody').html(rows);
    $('#tcList').removeClass('d-none');
    $('#btnSaveTargetCapaian').prop('disabled', false);
});

$('#btnSaveTargetCapaian').on('click', function() {
    var valid = true;
    var newMap = {};
    var updates = [];
    $('.tc-produk-input').each(function() {
        var kode = $(this).data('kode');
        var v    = parseFloat($(this).val());
        if (isNaN(v) || v <= 0) { $(this).addClass('is-invalid'); valid = false; }
        else { $(this).removeClass('is-invalid'); newMap[kode] = v; updates.push({ kode: kode, value: v }); }
    });
    if (!valid) return;
    var $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...');
    $.ajax({
        url     : '<?php print_link("filling_kemas/save_target_capaian") ?>',
        method  : 'POST',
        data    : { updates: JSON.stringify(updates), csrf_token: csrfToken },
        dataType: 'json'
    }).done(function(resp){
        if(resp && resp.status === 'ok'){
            $.extend(targetCapaianMap, newMap);
            Object.keys(newMap).forEach(function(k){
                if(!produkTargetsDb[k]) produkTargetsDb[k] = {};
                produkTargetsDb[k].target_capaian = newMap[k];
            });
            renderHistoryTargets();
            $btn.html('<i class="fa fa-check mr-1"></i> Tersimpan');
            setTimeout(function(){
                $('#modalTargetCapaian').modal('hide');
                $btn.html('<i class="fa fa-save mr-1"></i> Simpan').prop('disabled', false);
            }, 800);
        } else {
            alert('Gagal menyimpan: ' + (resp && resp.message ? resp.message : 'Error'));
            $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Simpan');
        }
    }).fail(function(){
        alert('Gagal menyimpan ke database.');
        $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Simpan');
    });
});

/* ── Detail batch per line (popup dari history table) ── */
function showBatchDetail(row){
    var $row    = $(row);
    var ln      = $row.data('line');
    var batches = $row.data('batches') || [];
    if(typeof batches === 'string'){
        try { batches = JSON.parse(batches); } catch(e){ batches = []; }
    }

    $('#batchDetailTitle').text('Line ' + ln + ' — Detail');
    $('#batchDetailDate').text('<?=$tanggal_display?>');

    var batchHtml = '';
    if(!batches.length){
        batchHtml = '<div class="text-center text-muted py-4"><i class="fa fa-inbox fa-2x mb-2 d-block"></i>Tidak ada batch hari ini</div>';
    } else {
        batches.forEach(function(b, i){
            var statusClass = b.status === 'Done'    ? 'badge-success'
                            : b.status === 'Halfway' ? 'badge-warning'
                            : b.status === 'Ongoing' ? 'badge-primary'
                            : 'badge-secondary';
            var statusLabel = b.status === 'Done'    ? 'Selesai'
                            : b.status === 'Halfway' ? 'Halfway'
                            : b.status === 'Ongoing' ? 'Ongoing'
                            : b.status;
            var pct = b.target_pack > 0
                    ? Math.min(100, Math.round(b.counter_pack / b.target_pack * 100))
                    : 0;
            var barColor = pct >= 80 ? '#198754' : pct >= 50 ? '#fd7e14' : '#dc3545';

            batchHtml += '<div style="padding:14px 20px;'
                  + (i > 0 ? 'border-top:1px solid #f3f3f3;' : '') + '">'
                  +   '<div class="d-flex justify-content-between align-items-center mb-2">'
                  +     '<div>'
                  +       '<span style="background:#212529;color:#fff;border-radius:6px;padding:2px 9px;font-size:.78rem;font-weight:700;margin-right:6px;">'
                  +         escHtml(b.produk_kode)
                  +       '</span>'
                  +       '<span style="font-size:.85rem;font-weight:600;color:#212529;">'
                  +         escHtml(b.batch_kemas)
                  +       '</span>'
                  +     '</div>'
                  +     '<span class="badge badge-pill ' + statusClass + ' px-3">' + statusLabel + '</span>'
                  +   '</div>'
                  +   '<div style="display:flex;align-items:center;gap:10px;">'
                  +     '<div style="flex:1;background:#e9ecef;border-radius:4px;height:6px;overflow:hidden;">'
                  +       '<div style="width:' + pct + '%;height:100%;background:' + barColor + ';border-radius:4px;"></div>'
                  +     '</div>'
                  +     '<span style="font-size:.78rem;color:#666;min-width:80px;text-align:right;">'
                  +       parseInt(b.counter_pack).toLocaleString('id-ID') + ' / '
                  +       parseInt(b.target_pack).toLocaleString('id-ID') + ' pack'
                  +     '</span>'
                  +   '</div>'
                  + '</div>';
        });
    }

    var offList = mergedOffList(ln);
    var offHtml = '<div style="border-top:2px solid #e9ecef;padding:12px 20px 4px;">'
                + '<div style="font-size:.72rem;font-weight:700;text-transform:uppercase;color:#888;letter-spacing:.05em;margin-bottom:8px;">'
                + '<i class="fa fa-power-off mr-1"></i>Keterangan Mesin Off</div>';

    if(!offList.length){
        offHtml += '<div class="text-muted text-center py-3" style="font-size:.82rem;">Tidak ada data mesin off</div>';
    } else {
        offHtml += '<div style="overflow-x:auto;">'
                 + '<table style="width:100%;border-collapse:collapse;font-size:.82rem;">'
                 + '<thead><tr style="background:#f8f9fa;border-bottom:2px solid #dee2e6;">'
                 + '<th style="padding:6px 10px;font-weight:700;text-align:center;white-space:nowrap;">Jam Start</th>'
                 + '<th style="padding:6px 10px;font-weight:700;text-align:center;white-space:nowrap;">Jam End</th>'
                 + '<th style="padding:6px 10px;font-weight:700;">Breakdown</th>'
                 + '<th style="padding:6px 10px;font-weight:700;text-align:center;white-space:nowrap;">Lost Time</th>'
                 + '<th style="padding:6px 10px;font-weight:700;text-align:center;white-space:nowrap;">Sumber</th>'
                 + '</tr></thead><tbody>';
        offList.forEach(function(o, i){
            var srcBadge = o.source === 'manual'
                ? '<span style="background:#e3f2fd;color:#1565c0;border:1px solid #90caf9;border-radius:3px;padding:1px 5px;font-size:.7rem;font-weight:600;white-space:nowrap;">Manual</span>'
                : '<span style="background:#e8f5e9;color:#2e7d32;border:1px solid #a5d6a7;border-radius:3px;padding:1px 5px;font-size:.7rem;font-weight:600;white-space:nowrap;">System</span>';
            offHtml += '<tr style="border-bottom:1px solid #f0f0f0;' + (i % 2 === 1 ? 'background:#fafafa;' : '') + '">'
                     + '<td style="padding:7px 10px;text-align:center;font-weight:600;white-space:nowrap;">' + escHtml(o.jam_start) + '</td>'
                     + '<td style="padding:7px 10px;text-align:center;font-weight:600;white-space:nowrap;">' + escHtml(o.jam_end) + '</td>'
                     + '<td style="padding:7px 10px;">' + escHtml(o.breakdown) + '</td>'
                     + '<td style="padding:7px 10px;text-align:center;font-weight:600;color:#dc3545;white-space:nowrap;">' + escHtml(o.lost_time) + '</td>'
                     + '<td style="padding:7px 10px;text-align:center;">' + srcBadge + '</td>'
                     + '</tr>';
        });
        offHtml += '</tbody></table></div>';

        var totalSec = 0;
        offList.forEach(function(o){
            var lt = o.lost_time || '';
            var mHms = lt.match(/^(\d{1,2}):(\d{2}):(\d{2})$/);
            if(mHms){ totalSec += parseInt(mHms[1])*3600 + parseInt(mHms[2])*60 + parseInt(mHms[3]); return; }
            var mJm = lt.match(/(?:(\d+)j\s*)?(\d+)\s*mnt/);
            if(mJm){ totalSec += (parseInt(mJm[1]||0)*3600) + (parseInt(mJm[2]||0)*60); }
        });
        var totalLostLabel = null;
        if(totalSec > 0){
            var tth = Math.floor(totalSec/3600),
                ttm = Math.floor((totalSec%3600)/60),
                tts = totalSec % 60;
            totalLostLabel = (tth > 0 ? tth+'j ' : '') + ttm+' mnt' + (tts > 0 ? ' '+tts+'d' : '');
            offHtml += '<div style="text-align:right;font-size:.78rem;font-weight:700;color:#dc3545;padding:4px 10px 8px;">'
                     + 'Total lost time: ' + totalLostLabel + '</div>';
        }
    }
    offHtml += '</div>';

    $('#batchDetailBody').html(batchHtml + offHtml);

    var $footer = $('#modalBatchDetail .modal-footer');
    $footer.find('.total-lost-badge').remove();
    if(totalLostLabel){
        $footer.prepend(
            '<span class="total-lost-badge mr-auto" style="'
            + 'display:inline-flex;align-items:center;gap:6px;'
            + 'background:#fff0f0;border:1px solid #f5c2c7;border-radius:6px;'
            + 'padding:4px 12px;font-size:.82rem;font-weight:700;color:#dc3545;">'
            + '<i class="fa fa-clock-o mr-1"></i>'
            + 'Total Lost Time: ' + totalLostLabel
            + '</span>'
        );
    }

    $('#modalBatchDetail').modal('show');
}
</script>
