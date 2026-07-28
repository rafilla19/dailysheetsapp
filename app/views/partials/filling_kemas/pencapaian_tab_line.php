<!-- ═══════════════════════════════════════════
     TAB 1 : PENCAPAIAN LINE
═══════════════════════════════════════════ -->
<div class="dash-tab-pane active" id="tab-pencapaian">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card r-card">
                <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center flex-wrap" style="gap:8px;">
                    <span class="font-weight-bold text-uppercase">Pencapaian Line Produksi</span>
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <small class="text-muted d-none d-md-inline"><i class="fa fa-hand-pointer-o mr-1"></i>Klik baris untuk detail</small>
                        <?php if($can_manage_next_batch): ?>
                        <button class="btn btn-sm btn-outline-secondary rounded" type="button"
                                data-toggle="modal" data-target="#modalNextBatch">
                            <i class="fa fa-edit mr-1"></i> Atur Next Batch
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="tbl-wrap">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-sm text-center mb-0">
                                <thead class="table-header bg-light">
                                    <tr>
                                        <th>Line</th>
                                        <th>Produk</th>
                                        <th>Batch Running</th>
                                        <th>Pencapaian</th>
                                        <th>Perkiraan Selesai</th>
                                        <th>Sisa Waktu</th>
                                        <th>Next Batch</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach($all_lines as $ln):
                                    $r            = $lines_data[$ln] ?? null;
                                    $opc          = $opc_per_line[$ln] ?? null;
                                    $discharge    = $discharge_per_line[$ln] ?? null;
                                    $stp          = ($r === null);
                                    $m_target_sachet  = $r ? (int)($r['target_sachet'] ?? 0) : 0;
                                    $m_target_pack    = $r ? (int)($r['target_pack']   ?? 0) : 0;
                                    $m_counter_pack   = $r ? (int)($r['counter_pack']  ?? 0) : 0;
                                    $m_counter_sachet = $opc ? (int)($opc['counter_sachet'] ?? 0) : ($r ? (int)($r['counter_sachet'] ?? 0) : 0);
                                    $pct_filling  = ($m_target_sachet > 0) ? round(($m_counter_sachet / $m_target_sachet) * 100, 2) : ($r ? (float)($r['sachet_percentage_final'] ?? 0) : 0);
                                    $pct_packing  = $r ? (float)($r['percentage_pack_final'] ?? 0) : 0;
                                    $pbar         = getProgressColor($pct_filling);
                                    $opc_counter  = $opc ? ($opc['counter_sachet'] ?? null) : null;
                                    // Produk & Batch Running: sumber utama = Batch Reporter (discharging monitor / ibc_center),
                                    // fallback ke data manual filling_kemas kalau line belum punya mapping train atau API gagal.
                                    $produk_label = $discharge ? htmlspecialchars($discharge['produk'] ?? '') : ($r ? htmlspecialchars($r['produk_kode']) : '');
                                    if ($produk_label === '') $produk_label = '—';
                                    $batch_running_label = $discharge ? htmlspecialchars($discharge['batch_running'] ?? '') : ($r ? htmlspecialchars($r['batch_ruah'] ?? '') : '');
                                    if ($batch_running_label === '') $batch_running_label = '—';
                                    // Batch Ruah & Batch Kemas (modal detail): sumber utama = Batch Reporter
                                    // (batching_batch_no / discharging_batch_no), fallback ke data manual filling_kemas.
                                    $batch_ruah_label  = $discharge ? htmlspecialchars($discharge['batch_ruah'] ?? '') : ($r ? htmlspecialchars($r['batch_ruah'] ?? '') : '');
                                    if ($batch_ruah_label === '') $batch_ruah_label = '—';
                                    $batch_kemas_label = $discharge ? htmlspecialchars($discharge['batch_running'] ?? '') : ($r ? htmlspecialchars($r['batch_kemas'] ?? '') : '');
                                    if ($batch_kemas_label === '') $batch_kemas_label = '—';
                                    $nb           = calcNextBatch($r, $opc_counter, $ln);
                                    $next_kode    = $next_batch_per_line[$ln] ?? null;
                                    $m_status     = $r ? htmlspecialchars($r['status']) : 'STOPPED';
                                    $m_tgl_dibuat = $r['tanggal_dibuat'] ?? '';
                                ?>
                                <tr class="line-row"
                                    data-toggle="modal" data-target="#modalLineDetail"
                                    data-line="<?=$ln?>"
                                    data-produk="<?=$produk_label?>"
                                    data-batch-ruah="<?=$batch_ruah_label?>"
                                    data-batch-kemas="<?=$batch_kemas_label?>"
                                    data-filling="<?=$pct_filling?>"
                                    data-packing="<?=$pct_packing?>"
                                    data-status="<?=$m_status?>"
                                    data-pbar="<?=$pbar?>"
                                    data-tanggal="<?=$tanggal_display?>"
                                    data-counter-sachet="<?=$m_counter_sachet?>"
                                    data-target-sachet="<?=$m_target_sachet?>"
                                    data-counter-pack="<?=$m_counter_pack?>"
                                    data-target-pack="<?=$m_target_pack?>"
                                    data-tgl-dibuat="<?=$m_tgl_dibuat?>"
                                    data-nb-jam="<?=htmlspecialchars($nb['jam_str'])?>"
                                    data-nb-tgl="<?=htmlspecialchars($nb['tgl_str'] ?? '')?>"
                                    data-nb-sisa="<?=htmlspecialchars($nb['sisa_label'] ?? '—')?>"
                                    data-next-kode="<?=htmlspecialchars($next_kode)?>">

                                    <td class="align-middle text-center" style="padding:10px 16px;">
                                        <div class="line-circle <?=$stp ? 'lc-stopped' : 'lc-active'?>">
                                            <?=$ln?>
                                        </div>
                                    </td>

<td class="align-middle text-muted opc-produk"><?=$produk_label?></td>

<td class="align-middle opc-batch">
    <?php if($batch_running_label && $batch_running_label !== '—'): ?>
        <span style="background:#f4f4f4;border:1px solid #e0e0e0;border-radius:6px;
                     padding:3px 10px;font-size:.82rem;font-weight:700;letter-spacing:.3px;">
            <?=$batch_running_label?>
        </span>
    <?php else: ?>
        <span class="text-muted">—</span>
    <?php endif; ?>
</td>

                                    <td class="align-middle opc-pencapaian" style="min-width:160px;">
                                        <?php if($stp || $pct_filling == 0): ?>
                                            <span class="text-muted">—</span>
                                        <?php else: ?>
                                            <div class="progress rounded mb-1" style="height:6px;">
                                                <div class="progress-bar opc-pbar <?=$pbar?>" style="width:<?=$pct_filling?>%"></div>
                                            </div>
                                            <small class="text-muted"><strong class="text-dark opc-pct"><?=$pct_filling?>%</strong></small>
                                        <?php endif; ?>
                                    </td>

                                    <td class="align-middle">
                                        <?php if($stp): ?>
                                            <span class="text-muted estimate-pill">—</span>
                                        <?php elseif($nb['sisa_jam'] === 0): ?>
                                            <span class="next-batch-pill estimate-pill done"><i class="fa fa-check mr-1"></i>Selesai</span>
                                        <?php elseif($nb['jam_str'] === '—'): ?>
                                            <span class="next-batch-pill estimate-pill na">—</span>
                                        <?php else: ?>
                                            <span class="next-batch-pill estimate-pill">
                                                <i class="fa fa-clock-o"></i><?=$nb['jam_str']?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="align-middle">
                                        <?php if($stp || !isset($nb['sisa_label'])): ?>
                                            <span class="text-muted estimate-sisa">—</span>
                                        <?php elseif($nb['sisa_jam'] === 0): ?>
                                            <span class="text-success font-weight-bold estimate-sisa">0m</span>
                                        <?php else: ?>
                                            <small class="text-muted font-weight-bold estimate-sisa"><?=$nb['sisa_label']?></small>
                                        <?php endif; ?>
                                    </td>

                                    <td class="align-middle">
                                        <?php if($next_kode):
                                            $nb_src  = $next_batch_source[$ln]    ?? 'auto';
                                            $nb_item = $next_batch_item_per_line[$ln] ?? null;
                                            if(!$nb_item && $nb_src === 'manual'){
                                                $nb_pid  = $next_batch_manual[$ln]['produk_id'] ?? null;
                                                $nb_item = $nb_pid ? ($nb_produk_kode_map[$nb_pid] ?? null) : null;
                                            } ?>
                                            <span class="next-kode-pill"><i class="fa fa-arrow-right mr-1"></i><?=htmlspecialchars($next_kode)?></span>
                                            <?php if($nb_item): ?>
                                            <div class="mt-1"><small class="text-muted" style="font-size:.72rem;"><?=htmlspecialchars($nb_item)?></small></div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- /tab-pencapaian -->

<!-- ===== MODAL DETAIL LINE ===== -->
<div class="modal fade" id="modalLineDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px;">
        <div class="modal-content border-0 rounded overflow-hidden"
             style="box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div>
                    <small class="d-block text-white-50 text-uppercase">Detail Line Produksi</small>
                    <h6 class="modal-title font-weight-bold mb-0" id="mTitle">Line —</h6>
                </div>
                <div class="d-flex align-items-center ml-auto" style="gap:10px;">
                    <span id="mStatusBadge" class="badge badge-pill badge-light border text-dark px-3 py-1">—</span>
                    <button type="button" class="close text-white m-0" data-dismiss="modal" style="opacity:.8;">
                        <span>&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body p-0 bg-white">
                <table class="table table-borderless table-sm mb-0 modal-detail-table">
                    <tbody>
                        <tr style="border-bottom:1px solid #f3f3f3;">
                            <th class="px-4 py-2 text-muted bg-light" style="width:38%;">Line</th>
                            <td class="px-4 py-2 font-weight-bold" id="mLine">—</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f3f3f3;">
                            <th class="px-4 py-2 text-muted bg-light">Kode Produk</th>
                            <td class="px-4 py-2 font-weight-bold" id="mProduk">—</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f3f3f3;">
                            <th class="px-4 py-2 text-muted bg-light">Batch Ruah</th>
                            <td class="px-4 py-2 font-weight-bold" id="mBatchRuah">—</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f3f3f3;">
                            <th class="px-4 py-2 text-muted bg-light">Batch Kemas</th>
                            <td class="px-4 py-2 font-weight-bold" id="mBatchKemas">—</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f3f3f3;">
                            <th class="px-4 py-2 text-muted bg-light">Mulai Produksi</th>
                            <td class="px-4 py-2 font-weight-bold" id="mTglDibuat">—</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f3f3f3;">
                            <th class="px-4 py-2 text-muted bg-light">Next Batch</th>
                            <td class="px-4 py-2 font-weight-bold" id="mNextKode">—</td>
                        </tr>
                    </tbody>
                </table>
                <div class="px-4 py-3 border-top">
                    <p class="text-muted font-weight-bold text-uppercase mb-2 small">Realisasi vs Target</p>
                    <div class="d-flex" style="gap:8px;flex-wrap:wrap;">
                        <div class="stat-box"><div class="stat-val" id="mCounterSachet">0</div><div class="stat-lbl">Counter Sachet</div></div>
                        <div class="stat-box"><div class="stat-val" id="mTargetSachet">0</div><div class="stat-lbl">Target Sachet</div></div>
                        <div class="stat-box"><div class="stat-val" id="mCounterPack">0</div><div class="stat-lbl">Counter Pack</div></div>
                        <div class="stat-box"><div class="stat-val" id="mTargetPack">0</div><div class="stat-lbl">Target Pack</div></div>
                    </div>
                </div>
                <div class="px-4 py-3 border-top bg-light">
                    <p class="text-muted font-weight-bold text-uppercase mb-3 small">Progress Produksi</p>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="font-weight-bold text-dark">Progres Filling (Sachet)</small>
                            <small class="font-weight-bold" id="mFillingPct">0%</small>
                        </div>
                        <div class="progress rounded" style="height:8px;">
                            <div class="progress-bar prog-anim bg-secondary" id="mFillingBar" style="width:0%"></div>
                        </div>
                        <small class="text-muted" id="mFillingDetail"></small>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="font-weight-bold text-dark">Progres Packing</small>
                            <small class="font-weight-bold" id="mPackingPct">0%</small>
                        </div>
                        <div class="progress rounded" style="height:8px;">
                            <div class="progress-bar prog-anim bg-dark" id="mPackingBar" style="width:0%"></div>
                        </div>
                        <small class="text-muted" id="mPackingDetail"></small>
                    </div>
                </div>
                <div class="px-4 py-3 border-top d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted font-weight-bold text-uppercase mb-1 small">Perkiraan Selesai</p>
                        <div id="mNextBatch">—</div>
                        <small class="text-muted" id="mNextBatchTgl"></small>
                    </div>
                    <div class="text-right">
                        <p class="text-muted font-weight-bold text-uppercase mb-1 small">Sisa Waktu</p>
                        <strong id="mSisaWaktu" class="text-dark">—</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top py-2 px-4">
                <small class="text-muted mr-auto">Data per <span id="mTanggal"><?=$tanggal_display?></span></small>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded px-3" data-dismiss="modal">
                    <i class="fa fa-times mr-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL ATUR NEXT BATCH PER LINE ===== -->
<div class="modal fade" id="modalNextBatch" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 rounded overflow-hidden"
             style="box-shadow:0 8px 32px rgba(0,0,0,.15);">
            <div class="modal-header bg-dark text-white border-0 py-3 px-4">
                <div>
                    <small class="d-block text-white-50 text-uppercase">Pencapaian Line</small>
                    <h6 class="modal-title font-weight-bold mb-0">Atur Next Batch per Line</h6>
                    <small class="text-white-50">
                        <i class="fa fa-info-circle mr-1"></i>
                        Override data auto dari batch_tracker &nbsp;·&nbsp; <?=$tanggal_display?>
                    </small>
                </div>
                <button type="button" class="close text-white m-0" data-dismiss="modal" style="opacity:.8;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body px-4 py-4">
                <div class="form-group mb-3">
                    <label class="small font-weight-bold text-uppercase text-muted mb-1">Line</label>
                    <select id="nbLineSelect" class="form-control rounded">
                        <option value="">— Pilih Line —</option>
                        <?php foreach($all_lines as $ln): ?>
                        <option value="<?=htmlspecialchars($ln)?>"><?=htmlspecialchars($ln)?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="nbBatchGroup" style="display:none;">
                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Batch</label>
                        <input type="text" id="nbBatchInput" class="form-control rounded" placeholder="Kode batch...">
                        <small id="nbAutoHint" class="text-muted mt-1 d-block"></small>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold text-uppercase text-muted mb-1">Produk</label>
                        <select id="nbProdukSelect" class="form-control rounded">
                            <option value="">— Pilih Produk —</option>
                            <?php foreach($mon_all_produk as $p): ?>
                            <option value="<?=(int)$p['id']?>"><?=htmlspecialchars($p['kode'])?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="nbCurrentInfo" class="mt-3 p-2 rounded" style="display:none;font-size:.82rem;background:#fff8e1;border:1px solid #ffe082;"></div>
                    <div id="nbLineRNote" class="mt-3 p-2 rounded" style="display:none;font-size:.8rem;background:#e8f4fd;border:1px solid #b6d4fe;">
                        <i class="fa fa-info-circle mr-1 text-primary"></i>
                        Line R hanya menerima batch dengan <strong>item_code awalan W</strong> dari batch_tracker.
                        Produk lain tidak bisa masuk ke line ini.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top py-2 px-4 d-flex justify-content-between align-items-center">
                <small id="nbMsg" style="font-size:.8rem;"></small>
                <div class="d-flex" style="gap:6px;">
                    <?php if($can_manage_next_batch): ?>
                    <button type="button" id="nbDelBtn" class="btn btn-sm btn-outline-danger rounded px-3" style="display:none;">
                        <i class="fa fa-times mr-1"></i>Hapus
                    </button>
                    <button type="button" id="nbSaveBtn" class="btn btn-sm btn-dark rounded px-3" style="display:none;">
                        <i class="fa fa-save mr-1"></i>Simpan
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded px-3" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/* ── Modal detail line ── */
$(document).on("click", ".line-row", function(){
    var line      = $(this).data("line");
    var status    = $(this).data("status");
    var stp       = (!status || status === "STOPPED");
    var filling   = parseFloat($(this).data("filling"))  || 0;
    var packing   = parseFloat($(this).data("packing"))  || 0;
    var pbar      = $(this).data("pbar")       || "bg-secondary";
    var tanggal   = $(this).data("tanggal")    || "";
    var batchRuah = $(this).data("batch-ruah") || "—";
    var batchKemas= $(this).data("batch-kemas")|| "—";
    var produk    = $(this).data("produk")     || "—";
    var tglDibuat = $(this).data("tgl-dibuat") || "";
    var nextKode  = $(this).data("next-kode")  || "—";
    var cSachet   = $(this).data("counter-sachet") || 0;
    var tSachet   = $(this).data("target-sachet")  || 0;
    var cPack     = $(this).data("counter-pack")   || 0;
    var tPack     = $(this).data("target-pack")    || 0;
    var nbJam     = $(this).data("nb-jam")  || "—";
    var nbTgl     = $(this).data("nb-tgl")  || "";
    var nbSisa    = $(this).data("nb-sisa") || "—";

    var statusLabel, badgeClass;
    if(status==="Ongoing"){       statusLabel="PROGRESS"; badgeClass="badge badge-pill badge-primary px-3 py-1";
    }else if(status==="Halfway"){ statusLabel="HALFWAY";  badgeClass="badge badge-pill badge-warning px-3 py-1";
    }else if(status==="Done"){    statusLabel="SELESAI";  badgeClass="badge badge-pill badge-success px-3 py-1";
    }else{                        statusLabel="STOPPED";  badgeClass="badge badge-pill badge-danger px-3 py-1"; }

    $("#mTitle").text("Line " + line);
    $("#mStatusBadge").text(statusLabel).attr("class", badgeClass);
    $("#mLine").text("Line " + line);
    $("#mProduk").text(produk);
    $("#mBatchRuah").text(batchRuah);
    $("#mBatchKemas").text(batchKemas);
    $("#mTanggal").text(tanggal);

    if(nextKode && nextKode !== "—"){
        $("#mNextKode").html('<span class="next-kode-pill"><i class="fa fa-arrow-right mr-1"></i>' + nextKode + '</span>');
    } else { $("#mNextKode").text("—"); }

    if(tglDibuat){
        var d = new Date(tglDibuat.replace(' ','T'));
        $("#mTglDibuat").text(d.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'}));
    } else { $("#mTglDibuat").text("—"); }

    $("#mCounterSachet").text(fmt(cSachet));
    $("#mTargetSachet").text(fmt(tSachet));
    $("#mCounterPack").text(fmt(cPack));
    $("#mTargetPack").text(fmt(tPack));

    var fClass = "progress-bar prog-anim " + (stp ? "bg-danger" : pbar);
    var pClass = "progress-bar prog-anim " + (stp ? "bg-danger" : "bg-dark");
    $("#mFillingBar").attr("class",fClass).css("width","0%");
    $("#mPackingBar").attr("class",pClass).css("width","0%");
    $("#mFillingPct").text("0%"); $("#mPackingPct").text("0%");
    $("#mFillingDetail").text(fmt(cSachet)+" / "+fmt(tSachet)+" sachet");
    $("#mPackingDetail").text(fmt(cPack)  +" / "+fmt(tPack)  +" pack");
    setTimeout(function(){
        $("#mFillingBar").css("width", filling+"%"); $("#mFillingPct").text(filling+"%");
        $("#mPackingBar").css("width", packing+"%"); $("#mPackingPct").text(packing+"%");
    }, 250);

    if(stp || nbJam==="—"){
        $("#mNextBatch").html('<span class="next-batch-pill na">—</span>');
        $("#mNextBatchTgl").text("");
        $("#mSisaWaktu").text("—");
    } else if(nbJam==="Selesai"){
        $("#mNextBatch").html('<span class="next-batch-pill done"><i class="fa fa-check mr-1"></i>Selesai</span>');
        $("#mNextBatchTgl").text("");
        $("#mSisaWaktu").html('<span class="text-success">0m</span>');
    } else {
        $("#mNextBatch").html('<span class="next-batch-pill"><i class="fa fa-clock-o mr-1"></i>'+nbJam+'</span>');
        $("#mNextBatchTgl").html(nbTgl ? '<i class="fa fa-calendar-o mr-1"></i>'+nbTgl : '');
        $("#mSisaWaktu").text(nbSisa);
    }
});

/* ═══════════════════════════════════════════════════════════════
   ATUR NEXT BATCH PER LINE
═══════════════════════════════════════════════════════════════ */
var nbAutoBatch      = <?= json_encode($next_batch_db2) ?>;
var nbManualData     = <?= json_encode($next_batch_manual) ?>;
var nbProdukMap      = <?= json_encode(array_column($mon_all_produk, 'kode', 'id')) ?>;
var nbRunningBatches = <?= json_encode(array_values($running_batches)) ?>;

function nbSetMsg(txt, isErr){
    $('#nbMsg').css('color', isErr ? '#dc3545' : '#198754').text(txt);
}

$('#modalNextBatch').on('hidden.bs.modal', function(){
    $('#nbLineSelect').val('');
    $('#nbBatchGroup').hide();
    $('#nbCurrentInfo').hide();
    $('#nbSaveBtn, #nbDelBtn').hide();
    nbSetMsg('', false);
});

$('#nbLineSelect').on('change', function(){
    var ln = $(this).val();
    nbSetMsg('', false);
    if(!ln){
        $('#nbBatchGroup').hide();
        $('#nbSaveBtn, #nbDelBtn').hide();
        $('#nbLineRNote').hide();
        return;
    }

    var autoBatch   = nbAutoBatch[ln]  || '';
    var manualEntry = nbManualData[ln] || null;

    $('#nbBatchInput').val(manualEntry ? manualEntry.batch_kode : autoBatch);
    $('#nbAutoHint').text(autoBatch ? 'Auto dari DB2: ' + autoBatch : 'Tidak ada data auto dari DB2');

    var isLineR = (ln === 'R');
    $('#nbProdukSelect option').each(function(){
        if($(this).val() === '') return;
        var kode = $.trim($(this).text());
        var isW  = kode.charAt(0).toUpperCase() === 'W';
        if(isLineR){ $(this).prop('disabled', !isW).toggle(isW); }
        else        { $(this).prop('disabled',  isW).toggle(!isW); }
    });
    var curPid  = $('#nbProdukSelect').val();
    if(curPid){
        var curKode = nbProdukMap[curPid] || '';
        var curIsW  = curKode.charAt(0).toUpperCase() === 'W';
        if((isLineR && !curIsW) || (!isLineR && curIsW)){ $('#nbProdukSelect').val(''); }
    }
    $('#nbProdukSelect').val(manualEntry && manualEntry.produk_id ? manualEntry.produk_id : '');
    $('#nbLineRNote').toggle(isLineR);

    if(manualEntry){
        var produkKode = manualEntry.produk_id ? (nbProdukMap[manualEntry.produk_id] || 'ID: ' + manualEntry.produk_id) : '—';
        $('#nbCurrentInfo').html(
            '<i class="fa fa-bookmark mr-1 text-warning"></i>Tersimpan: <strong>' + manualEntry.batch_kode + '</strong>'
            + ' &nbsp;·&nbsp; Produk: <strong>' + produkKode + '</strong>'
        ).show();
        $('#nbDelBtn').show();
    } else {
        $('#nbCurrentInfo').hide();
        $('#nbDelBtn').hide();
    }

    $('#nbBatchGroup').show();
    $('#nbSaveBtn').show();
});

$('#nbSaveBtn').on('click', function(){
    var ln       = $('#nbLineSelect').val();
    var kode     = $('#nbBatchInput').val().trim();
    var produkId = $('#nbProdukSelect').val();

    if(!ln)  { nbSetMsg('Pilih line terlebih dahulu.', true); return; }
    if(!kode){ nbSetMsg('Isi kode batch terlebih dahulu.', true); return; }
    if(nbRunningBatches.indexOf(kode) !== -1){
        nbSetMsg('Batch ' + kode + ' sudah ada di Batch Running. Tidak bisa dijadikan Next Batch.', true);
        return;
    }

    var nbAllLineKeys = Object.keys(Object.assign({}, nbAutoBatch, nbManualData));
    for(var i = 0; i < nbAllLineKeys.length; i++){
        var checkLn = nbAllLineKeys[i];
        if(checkLn === ln) continue;
        var displayed = nbManualData[checkLn] ? nbManualData[checkLn].batch_kode : (nbAutoBatch[checkLn] || null);
        if(displayed && displayed === kode){
            nbSetMsg('Batch ' + kode + ' sudah menjadi Next Batch untuk line ' + checkLn, true);
            return;
        }
    }

    var $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

    $.ajax({
        url   : '<?php print_link("filling_kemas/next_batch_manual_save") ?>',
        method: 'POST',
        data  : { tanggal: tanggalLaporan, line: ln, batch_kode: kode, produk_id: produkId, csrf_token: csrfToken },
        success: function(){
            nbSetMsg('Line ' + ln + ' tersimpan! Memuat ulang…', false);
            setTimeout(function(){ location.reload(); }, 1200);
        },
        error: function(xhr){
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan';
            nbSetMsg(msg, true);
        },
        complete: function(){
            $btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i>Simpan');
        }
    });
});

$('#nbDelBtn').on('click', function(){
    var ln = $('#nbLineSelect').val();
    if(!ln) return;

    var $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

    $.ajax({
        url   : '<?php print_link("filling_kemas/next_batch_manual_delete") ?>',
        method: 'POST',
        data  : { tanggal: tanggalLaporan, line: ln, csrf_token: csrfToken },
        success: function(){
            nbSetMsg('Override Line ' + ln + ' dihapus. Memuat ulang…', false);
            setTimeout(function(){ location.reload(); }, 1200);
        },
        error: function(xhr){
            var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghapus';
            nbSetMsg(msg, true);
        },
        complete: function(){
            $btn.prop('disabled', false).html('<i class="fa fa-times mr-1"></i>Hapus');
        }
    });
});

/* ═══════════════════════════════════════════════════════════════
   OPC REAL-TIME POLLING (setiap 1 detik)
   Catatan: Produk & Batch Running TIDAK di-update di sini lagi -
   sumbernya sekarang Batch Reporter (discharge), di-render server-side
   dan di-refresh tiap reload halaman (lihat get_discharge_per_line()
   di controller, cache ~<?= BATCH_REPORTER_DISCHARGE_CACHE_TTL ?>s).
   Polling ini hanya untuk Counter Sachet / Pencapaian yang real-time dari OPC.
═══════════════════════════════════════════════════════════════ */
function getLineCapacityPerHourJs(ln) {
    var line = String(ln || '').toUpperCase();
    if (line === 'V') return 40 * 60 * 12;
    if (line === 'W') return 36 * 60 * 12;
    var sachetLines = (line === 'C') ? 10 : 6;
    return 80 * 60 * sachetLines * 0.75;
}

function renderEstimateCell($row, counter, target) {
    var $estimateCell = $row.find('.estimate-pill');
    var $sisaCell = $row.find('.estimate-sisa');

    if (!target || target <= 0 || counter >= target) {
        $estimateCell.removeClass('na done').addClass('done').html('<i class="fa fa-check mr-1"></i>Selesai');
        $sisaCell.removeClass('text-success text-muted').addClass('text-success font-weight-bold').text('0m');
        return;
    }

    var sisaSachet = target - counter;
    var capacityPerHour = getLineCapacityPerHourJs($row.data('line'));
    var sisaJam = sisaSachet / capacityPerHour;
    var sisaDetik = Math.round(sisaJam * 3600);
    var now = new Date();
    var endTime = new Date(now.getTime() + sisaDetik * 1000);
    var jamStr = endTime.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
    var tglStr = endTime.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });

    $estimateCell.removeClass('na done').html('<i class="fa fa-clock-o"></i>' + jamStr);
    var h = Math.floor(sisaJam);
    var m = Math.round((sisaJam - h) * 60);
    var label = (h > 0 ? h + 'j ' : '') + m + 'm';
    $sisaCell.removeClass('text-success text-muted').addClass('text-muted font-weight-bold').text(label);
    $row.data('nb-jam', jamStr);
    $row.data('nb-tgl', tglStr);
    $row.data('nb-sisa', label);
}

function opcPollUpdate() {
    $.ajax({
        url     : '<?php print_link("filling_kemas/pencapaian_opc_json") ?>',
        method  : 'GET',
        dataType: 'json',
        success : function(data) {
            $.each(data, function(ln, opc) {
                var $row = $('.line-row[data-line="' + ln + '"]');
                if (!$row.length) return;

                // Counter Sachet + recalculate progress bar
                if (opc.counter_sachet !== undefined) {
                    var counter = parseInt(opc.counter_sachet) || 0;
                    var target  = parseInt($row.data('target-sachet')) || 0;
                    $row.data('counter-sachet', counter);

                    var $cell = $row.find('.opc-pencapaian');
                    if (target > 0) {
                        var pct = Math.round((counter / target) * 10000) / 100;
                        var pctCapped = Math.min(pct, 100);
                        var barClass = pct >= 80 ? 'bg-success' : (pct >= 50 ? 'bg-warning' : 'bg-danger');
                        if ($cell.find('.opc-pbar').length) {
                            $cell.find('.opc-pbar').css('width', pctCapped + '%')
                                .removeClass('bg-success bg-warning bg-danger bg-secondary').addClass(barClass);
                            $cell.find('.opc-pct').text(pct + '%');
                        } else {
                            $cell.html(
                                '<div class="progress rounded mb-1" style="height:6px;">' +
                                '<div class="progress-bar opc-pbar ' + barClass + '" style="width:' + pctCapped + '%"></div>' +
                                '</div>' +
                                '<small class="text-muted"><strong class="text-dark opc-pct">' + pct + '%</strong></small>'
                            );
                        }
                    }

                    renderEstimateCell($row, counter, target);
                }
            });
        }
    });
}

/* ═══════════════════════════════════════════════════════════════
   DISCHARGE POLLING (Produk & Batch Running dari Batch Reporter)
   Interval ikut cache TTL server (get_discharge_per_line) supaya tiap
   poll dapat kesempatan data baru, tanpa nambah beban ke Batch Reporter.
═══════════════════════════════════════════════════════════════ */
function dischargePollUpdate() {
    $.ajax({
        url     : '<?php print_link("filling_kemas/pencapaian_discharge_json") ?>',
        method  : 'GET',
        dataType: 'json',
        success : function(data) {
            $.each(data, function(ln, d) {
                var $row = $('.line-row[data-line="' + ln + '"]');
                if (!$row.length) return;

                var produk = d.produk || '';
                $row.find('.opc-produk').text(produk || '—');
                $row.data('produk', produk || '—');

                var br = d.batch_running || '';
                if (br) {
                    $row.find('.opc-batch').html(
                        '<span style="background:#f4f4f4;border:1px solid #e0e0e0;border-radius:6px;' +
                        'padding:3px 10px;font-size:.82rem;font-weight:700;letter-spacing:.3px;">' +
                        escHtml(br) + '</span>'
                    );
                } else {
                    $row.find('.opc-batch').html('<span class="text-muted">—</span>');
                }
                // Modal detail: Batch Ruah = batching_batch_no, Batch Kemas = discharging_batch_no
                $row.data('batch-ruah', d.batch_ruah || '—');
                $row.data('batch-kemas', br || '—');
            });
        }
    });
}

// Hanya polling kalau lagi di halaman hari ini (bukan histori)
<?php if($is_today ?? true): ?>
setInterval(opcPollUpdate, 1000);
setInterval(dischargePollUpdate, <?= (int)(BATCH_REPORTER_DISCHARGE_CACHE_TTL * 1000) ?>);
<?php endif; ?>
</script>
