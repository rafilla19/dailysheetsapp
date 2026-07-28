<!-- ═══════════════════════════════════════════
     TAB 3 : MONITORING
═══════════════════════════════════════════ -->
<div class="dash-tab-pane" id="tab-monitoring">
<?php
$mon_produk_arr = [];
foreach($all_records as $_r){ if(!empty($_r['produk_kode'])) $mon_produk_arr[$_r['produk_kode']] = true; }
ksort($mon_produk_arr);
if(empty($mon_produk_arr)) foreach(array_keys($target_per_produk_default) as $_p) $mon_produk_arr[$_p] = true;
$mon_produk_json = json_encode(array_keys($mon_produk_arr));
?>
<style>
.mon-card  { border:1px solid #e9ecef; border-radius:8px; overflow:hidden; margin-bottom:16px; box-shadow:0 1px 4px rgba(0,0,0,.05); }
.mon-tbl   { width:100%; border-collapse:collapse; font-size:.82rem; }
.mon-tbl td,.mon-tbl th { padding:5px 8px; vertical-align:middle; }
.mon-tbl tbody tr { border-bottom:1px solid #f0f0f0; }
.mon-tbl tbody tr:hover { background:#fffbf5; }
.mon-ho    { background:#212529; color:#fff; text-align:center; font-weight:700; font-size:.9rem; }
.mon-hg    { background:#212529; color:#fff; text-align:center; font-weight:700; font-size:.9rem; }
.mon-hl    { background:#212529; color:#fff; font-weight:700; font-size:.82rem; }
.mon-cols-o th { background:#f8f9fa; font-weight:700; font-size:.75rem; text-transform:uppercase; color:#555; border-bottom:2px solid #212529; }
.mon-cols-g th { background:#f8f9fa; font-weight:700; font-size:.75rem; text-transform:uppercase; color:#555; border-bottom:2px solid #212529; }
.mon-cols-l th { background:#f8f9fa; font-weight:700; font-size:.75rem; text-transform:uppercase; color:#555; border-bottom:2px solid #212529; }
.mon-subhdr td { background:#495057; color:#fff; font-weight:600; font-size:.78rem; text-align:center; padding:3px 8px; }
.mon-total td  { background:#f5f5f5; font-weight:700; border-top:2px solid #dee2e6; }
.mon-inp,.mon-sel { border:none; border-bottom:1px solid #ddd; width:100%; padding:2px 4px; font-size:.82rem; background:transparent; }
.mon-inp:focus,.mon-sel:focus { outline:none; border-bottom-color:#212529; background:#f8f9fa; }
.mon-sig   { text-align:center; font-weight:700; }
.mon-del   { background:none; border:none; color:#adb5bd; padding:0 2px; cursor:pointer; font-size:.85rem; line-height:1; }
.mon-del:hover { color:#dc3545; }
.mon-edit  { background:none; border:none; color:#6c9fcf; padding:0 2px; cursor:pointer; font-size:.85rem; line-height:1; margin-right:3px; }
.mon-edit:hover { color:#0056b3; }
.mon-add   { width:100%; background:none; border:1px dashed #ddd; color:#aaa; font-size:.78rem; padding:5px; cursor:pointer; border-radius:0 0 6px 6px; }
.mon-add:hover { background:#fafafa; color:#666; }
.mon-note  { padding:6px 10px; border-top:1px solid #f0f0f0; }
.mon-note-lbl { font-size:.72rem; color:#999; }
.mon-note-inp { border:none; border-bottom:1px dashed #ddd; font-size:.8rem; width:100%; background:transparent; padding:1px 4px; }
.mon-note-inp:focus { outline:none; border-bottom-color:#212529; }
</style>

<div class="mon-wrap">

<div class="mon-topbar">
    <small class="text-muted">
        <i class="fa fa-calendar-o mr-1"></i><?= $tanggal_display ?>
    </small>
    <div class="d-flex align-items-center" style="gap:12px;"></div>
</div>

<div class="mon-grid">

    <?php /* 1. TIPPING */ ?>
    <div class="mon-card mon-card-manual">
        <div class="mon-card-header">
            <div class="mon-card-header-left">
                <span class="mon-card-title">Tipping</span>
            </div>
            <div class="mon-card-total">Total <strong id="monTotTipping">0</strong> batch</div>
        </div>
        <table class="mon-tbl">
            <colgroup><col style="width:18%"><col style="width:10%"><col style="width:52%"><col style="width:10%"><col style="width:10%"></colgroup>
            <thead><tr>
                <th>Produk</th><th class="tc">Shift</th><th>Aktual</th><th class="tc">Σ</th><th class="tc"></th>
            </tr></thead>
            <tbody id="monTippingApiBody"></tbody>
            <tbody id="monTippingBody">
                <tr class="mon-empty-row"><td colspan="5">Belum ada entri — klik tambah</td></tr>
            </tbody>
        </table>
        <?php if($can_manage_monitoring): ?>
        <button class="mon-add-btn" data-toggle="modal" data-target="#modalAddTipping">
            <i class="fa fa-plus"></i> Tambah entri
        </button>
        <?php endif; ?>
    </div>

    <?php /* 2. RM SIAP TIPPING */ ?>
    <div class="mon-card mon-card-manual">
        <div class="mon-card-header">
            <div class="mon-card-header-left">
                <span class="mon-card-title">RM siap tipping</span>
            </div>
            <div class="mon-card-total">Total <strong id="monTotRmTip">0</strong> batch</div>
        </div>
        <table class="mon-tbl">
            <colgroup><col style="width:18%"><col style="width:10%"><col style="width:52%"><col style="width:10%"><col style="width:10%"></colgroup>
            <thead><tr>
                <th>Produk</th><th class="tc">Shift</th><th>Aktual</th><th class="tc">Σ</th><th class="tc"></th>
            </tr></thead>
            <tbody id="monRmTipBody">
                <tr class="mon-empty-row"><td colspan="5">Belum ada entri — klik tambah</td></tr>
            </tbody>
        </table>
        <?php if($can_manage_monitoring): ?>
        <button class="mon-add-btn" data-toggle="modal" data-target="#modalAddRmTipping">
            <i class="fa fa-plus"></i> Tambah entri
        </button>
        <?php endif; ?>
    </div>

    <?php /* 3. RM SIAP TIMBANG */ ?>
    <div class="mon-card mon-card-manual">
        <div class="mon-card-header">
            <div class="mon-card-header-left">
                <span class="mon-card-title">RM siap timbang</span>
            </div>
            <div class="mon-card-total">Total <strong id="monTotRmTim">0</strong> batch</div>
        </div>
        <table class="mon-tbl">
            <colgroup><col style="width:18%"><col style="width:10%"><col style="width:52%"><col style="width:10%"><col style="width:10%"></colgroup>
            <thead><tr>
                <th>Produk</th><th class="tc">Shift</th><th>Aktual</th><th class="tc">Σ</th><th class="tc"></th>
            </tr></thead>
            <tbody id="monRmTimBody">
                <tr class="mon-empty-row"><td colspan="5">Belum ada entri — klik tambah</td></tr>
            </tbody>
        </table>
        <?php if($can_manage_monitoring): ?>
        <button class="mon-add-btn" data-toggle="modal" data-target="#modalAddRmTimbang">
            <i class="fa fa-plus"></i> Tambah entri
        </button>
        <?php endif; ?>
    </div>

    <?php /* 4. SPARE BULK */ ?>
    <div class="mon-card mon-card-manual">
        <div class="mon-card-header">
            <div class="mon-card-header-left">
                <span class="mon-card-title">Spare bulk</span>
            </div>
            <div class="mon-card-total">Total <strong id="monTotSpare">0</strong> batch</div>
        </div>
        <table class="mon-tbl">
            <colgroup><col style="width:16%"><col style="width:42%"><col style="width:24%"><col style="width:10%"><col style="width:8%"></colgroup>
            <thead><tr>
                <th>Produk</th><th>Aktual</th><th>Note</th><th class="tc">Σ</th><th class="tc"></th>
            </tr></thead>
            <tbody id="monSpareBulkApiBody"></tbody>
            <tbody id="monSpareBody">
                <tr class="mon-empty-row"><td colspan="5">Belum ada entri — klik tambah</td></tr>
            </tbody>
        </table>
        <?php if($can_manage_monitoring): ?>
        <button class="mon-add-btn" data-toggle="modal" data-target="#modalAddSpare">
            <i class="fa fa-plus"></i> Tambah entri
        </button>
        <?php endif; ?>
    </div>

</div><!-- /mon-grid DB -->

<div class="mon-grid" style="margin-top:1rem;">

    <?php /* 5. BATCHING */ ?>
    <div class="mon-card mon-card-manual">
        <div class="mon-card-header">
            <div class="mon-card-header-left">
                <span class="mon-card-title">Batching</span>
            </div>
            <div class="mon-card-total">Total <strong id="monTotBatching">0</strong> batch</div>
        </div>
        <table class="mon-tbl">
            <colgroup><col style="width:18%"><col style="width:10%"><col style="width:52%"><col style="width:10%"><col style="width:10%"></colgroup>
            <thead><tr>
                <th>Produk</th><th class="tc">Shift</th><th>Aktual</th><th class="tc">Σ</th><th class="tc"></th>
            </tr></thead>
            <tbody id="monBatchingBody">
                <tr class="mon-empty-row"><td colspan="5">Belum ada entri — klik tambah baris</td></tr>
            </tbody>
        </table>
        <?php if($can_manage_monitoring): ?>
        <button class="mon-add-btn" data-toggle="modal" data-target="#modalAddBatching">
            <i class="fa fa-plus"></i> Tambah entri
        </button>
        <?php endif; ?>
    </div>

    <?php /* 6. BR SUDAH SETOR QA */ ?>
    <div class="mon-card mon-card-manual">
        <div class="mon-card-header">
            <div class="mon-card-header-left">
                <span class="mon-card-title">BR sudah setor QA</span>
            </div>
            <div class="mon-card-total">Total <strong id="monTotBr">0</strong> BN</div>
        </div>
        <table class="mon-tbl">
            <colgroup><col style="width:46%"><col style="width:20%"><col style="width:24%"><col style="width:10%"></colgroup>
            <thead><tr>
                <th>Batch</th><th>Produk</th><th class="tc">Σ BN</th><th class="tc"></th>
            </tr></thead>
            <tbody id="monBrBody">
                <tr class="mon-empty-row"><td colspan="4">Belum ada BR yang disetor ke QA</td></tr>
            </tbody>
        </table>
        <?php if($can_manage_monitoring): ?>
        <button class="mon-add-btn" data-toggle="modal" data-target="#modalAddBr">
            <i class="fa fa-plus"></i> Tambah entri
        </button>
        <?php endif; ?>
    </div>

</div><!-- /mon-grid manual -->

<!-- ── Modal: Tambah Entri Batching ───────────────────────────────── -->
<div class="modal fade" id="modalAddBatching" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Tambah Entri Batching</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="mbProduk" placeholder="Kode produk, mis. XEBJ3">
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Shift</label>
                    <select class="form-control form-control-sm" id="mbShift">
                        <option value="">— Pilih Shift —</option>
                        <?php foreach($mon_all_shift as $s): ?>
                        <option value="<?=(int)$s['id']?>"><?=htmlspecialchars($s['shift'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Aktual Batch <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="mbAktual" placeholder="JB001, JB002-JB005, JB010...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Range: JB001-JB005</small>
                </div>
                <div id="mbError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnSubmitBatching">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Tambah BR Sudah Setor QA ───────────────────────────── -->
<div class="modal fade" id="modalAddBr" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Tambah BR Sudah Setor QA</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Batch Record (BR) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="mbrBatch" placeholder="JB001, JB002, JB003...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Range: JB001-JB005</small>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="mbrProduk" placeholder="Kode produk, mis. XEBJ3">
                </div>
                <div id="mbrError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnSubmitBr">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Tambah Entri Tipping ──────────────────────────────────── -->
<div class="modal fade" id="modalAddTipping" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Tambah Entri Tipping</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="mtProduk" placeholder="Kode produk, mis. XEBJ3">
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Shift</label>
                    <select class="form-control form-control-sm" id="mtShift">
                        <option value="">— Pilih Shift —</option>
                        <?php foreach($mon_all_shift as $s): ?>
                        <option value="<?=(int)$s['id']?>"><?=htmlspecialchars($s['shift'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Aktual <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="mtAktual" placeholder="HM372, HM383, HM390...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Total dihitung otomatis.</small>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Note</label>
                    <input type="text" class="form-control form-control-sm" id="mtNote" placeholder="Catatan (opsional)">
                </div>
                <div id="mtError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnSubmitTipping">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Tambah Entri RM Siap Tipping ──────────────────────────── -->
<div class="modal fade" id="modalAddRmTipping" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Tambah Entri RM Siap Tipping</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="mrtProduk" placeholder="Kode produk, mis. XEBJ3">
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Shift</label>
                    <select class="form-control form-control-sm" id="mrtShift">
                        <option value="">— Pilih Shift —</option>
                        <?php foreach($mon_all_shift as $s): ?>
                        <option value="<?=(int)$s['id']?>"><?=htmlspecialchars($s['shift'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Aktual <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="mrtAktual" placeholder="HM372, HM383, HM390...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Total dihitung otomatis.</small>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Note</label>
                    <input type="text" class="form-control form-control-sm" id="mrtNote" placeholder="Catatan (opsional)">
                </div>
                <div id="mrtError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnSubmitRmTipping">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Tambah Entri RM Siap Timbang ──────────────────────────── -->
<div class="modal fade" id="modalAddRmTimbang" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Tambah Entri RM Siap Timbang</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="mrmProduk" placeholder="Kode produk, mis. XEBJ3">
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Shift</label>
                    <select class="form-control form-control-sm" id="mrmShift">
                        <option value="">— Pilih Shift —</option>
                        <?php foreach($mon_all_shift as $s): ?>
                        <option value="<?=(int)$s['id']?>"><?=htmlspecialchars($s['shift'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Aktual <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="mrmAktual" placeholder="HM372, HM383, HM390...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Total dihitung otomatis.</small>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Note</label>
                    <input type="text" class="form-control form-control-sm" id="mrmNote" placeholder="Catatan (opsional)">
                </div>
                <div id="mrmError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnSubmitRmTimbang">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Tambah Entri Spare Bulk ───────────────────────────────── -->
<div class="modal fade" id="modalAddSpare" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Tambah Entri Spare Bulk</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="mspProduk" placeholder="Kode produk, mis. XEBJ3">
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Aktual <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="mspAktual" placeholder="HM372, HM383, HM390...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Total dihitung otomatis.</small>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Note</label>
                    <input type="text" class="form-control form-control-sm" id="mspNote" placeholder="Catatan (opsional)">
                </div>
                <div id="mspError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnSubmitSpare">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

</div><!-- /mon-wrap -->
</div><!-- /tab-monitoring -->

<!-- ── Modal: Edit Baris IBC ────────────────────────────────────────── -->
<div class="modal fade" id="monApiEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border:none;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <div class="modal-header" style="background:#212529;color:#fff;border-radius:10px 10px 0 0;padding:14px 20px;border:none;">
                <span class="modal-title" id="monApiEditTitle" style="font-weight:700;font-size:.92rem;letter-spacing:.3px;">Edit Baris</span>
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;opacity:.7;font-size:1.2rem;">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px 20px 8px;">
                <input type="hidden" id="monApiEditId">
                <input type="hidden" id="monApiEditType">
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Produk</label>
                    <input type="text" class="form-control form-control-sm" id="monApiEditProduk" placeholder="Kode produk">
                </div>
                <div class="form-group mb-3" id="monApiEditShiftGroup">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Shift</label>
                    <select class="form-control form-control-sm" id="monApiEditShift">
                        <option value="">— Pilih Shift —</option>
                        <?php foreach($mon_all_shift as $s): ?>
                        <option value="<?=(int)$s['id']?>"><?=htmlspecialchars($s['shift'])?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Aktual <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm" id="monApiEditAktual" placeholder="JB001, JB002, JB003...">
                    <small class="text-muted" style="font-size:.72rem;">Pisahkan dengan koma. Total dihitung otomatis.</small>
                </div>
                <div class="form-group mb-2">
                    <label style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#555;letter-spacing:.4px;">Note</label>
                    <input type="text" class="form-control form-control-sm" id="monApiEditNote" placeholder="Catatan (opsional)">
                </div>
                <div id="monApiEditError" class="text-danger" style="font-size:.78rem;display:none;"></div>
            </div>
            <div class="modal-footer" style="padding:12px 20px;border-top:1px solid #f0f0f0;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-dark rounded px-4" id="btnMonApiEditSave">
                    <i class="fa fa-check mr-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Modal: Konfirmasi Hapus Data Monitoring ──────────────────────── -->
<div class="modal fade" id="monConfirmDeleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width:340px;">
        <div class="modal-content" style="border:none;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,.2);">
            <div class="modal-body text-center" style="padding:30px 24px 16px;">
                <div style="width:52px;height:52px;border-radius:50%;background:#fff3cd;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                    <i class="fa fa-trash" style="font-size:1.3rem;color:#d9534f;"></i>
                </div>
                <p style="font-size:.95rem;font-weight:700;margin-bottom:4px;color:#212529;">Hapus data ini?</p>
                <p class="text-muted" style="font-size:.8rem;margin-bottom:0;">Data yang dihapus tidak bisa dikembalikan.</p>
            </div>
            <div class="modal-footer justify-content-center" style="padding:8px 24px 22px;border:none;gap:10px;">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded px-4" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-danger rounded px-4" id="monConfirmDeleteBtn">
                    <i class="fa fa-trash mr-1"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<script>
/* ═══════════════════════════════════════════════════════════════
   MONITORING TAB
═══════════════════════════════════════════════════════════════ */
(function(){
    var MON_KEY           = 'monitoring_v1_' + tanggalLaporan;
    var canManageMonitoring = <?= $can_manage_monitoring ? 'true' : 'false' ?>;
    var MON_PRODUK        = <?= $mon_produk_json ?? '[]' ?>;
    var MON_ALL_PRODUK    = <?= json_encode(array_values($mon_all_produk)) ?>;
    var MON_ALL_SHIFT     = <?= json_encode(array_values($mon_all_shift)) ?>;
    var monBatchingDbData  = <?= json_encode(array_values($mon_batching_js)) ?>;
    var monBrDbData        = <?= json_encode(array_values($mon_br_js)) ?>;
    var monTippingDbData    = <?= json_encode(array_values($mon_tipping_js)) ?>;
    var monTippingApiDbData = <?= json_encode(array_values($mon_tipping_api_js)) ?>;
    var monRmTipDbData      = <?= json_encode(array_values($mon_rm_tip_js)) ?>;
    var monRmTimDbData     = <?= json_encode(array_values($mon_rm_tim_js)) ?>;
    var monSpareDbData     = <?= json_encode(array_values($mon_spare_js)) ?>;
    var monSpareApiDbData  = <?= json_encode(array_values($mon_spare_api_js)) ?>;
    var monReady           = false;

    function pOpts(sel){
        var h = '<option value="">—</option>';
        MON_PRODUK.forEach(function(p){ h += '<option'+(p===sel?' selected':'')+'>'+escHtml(p)+'</option>'; });
        return h;
    }
    function sOpts(sel){
        var h = '<option value="">-</option>';
        [1,2,3].forEach(function(s){ h += '<option value="'+s+'"'+(String(sel)===String(s)?' selected':'')+'>'+s+'</option>'; });
        return h;
    }
    function pOptsId(sel){
        var h='<option value="">—</option>';
        MON_ALL_PRODUK.forEach(function(p){
            h+='<option value="'+p.id+'"'+(String(p.id)===String(sel)?' selected':'')+'>'+escHtml(p.kode)+'</option>';
        });
        return h;
    }
    function sOptsId(sel){
        var h='<option value="">—</option>';
        MON_ALL_SHIFT.forEach(function(s){
            h+='<option value="'+s.id+'"'+(String(s.id)===String(sel)?' selected':'')+'>'+escHtml(s.shift)+'</option>';
        });
        return h;
    }

    function monActionsCell(){
        if(!canManageMonitoring) return '<td></td>';
        return '<td style="white-space:nowrap;"><button class="mon-edit" title="Edit baris ini"><i class="fa fa-pencil"></i></button><button class="mon-del" title="Hapus baris ini"><i class="fa fa-times"></i></button></td>';
    }

    function cntItems(str){
        if(!str||!str.trim()) return 0;
        var n=0;
        str.split(',').forEach(function(item){
            item=item.trim(); if(!item) return;
            var m=item.match(/[A-Z]{2}(\d+)\s*[-–]\s*(?:[A-Z]{2})?(\d+)/i);
            if(m) n+=Math.abs(parseInt(m[2])-parseInt(m[1]))+1;
            else  n+=1;
        });
        return n;
    }

    function rowTipping(d){ d=d||{};
        return '<tr>'
            +'<td><select class="mon-sel" onchange="monSave()">'+pOpts(d.p)+'</select></td>'
            +'<td><select class="mon-sel" onchange="monSave()">'+sOpts(d.s)+'</select></td>'
            +'<td><input class="mon-inp" type="text" value="'+escHtml(d.a||'')+'" oninput="monSave()"></td>'
            +'<td><input class="mon-inp mon-sig mon-tsig" type="number" min="0" value="'+(d.sig||'')+'" style="width:38px;text-align:center;" oninput="monCalc(\'t\')"></td>'
            +'<td><button class="mon-del" onclick="$(this).closest(\'tr\').remove();monCalc(\'t\');monSave()"><i class="fa fa-times"></i></button></td>'
            +'</tr>';
    }
    function rowWeighing(d){ d=d||{};
        return '<tr>'
            +'<td><select class="mon-sel" onchange="monSave()">'+pOpts(d.p)+'</select></td>'
            +'<td><select class="mon-sel" onchange="monSave()">'+sOpts(d.s)+'</select></td>'
            +'<td><input class="mon-inp" type="text" value="'+escHtml(d.a||'')+'" oninput="monSave()"></td>'
            +'<td><input class="mon-inp mon-sig" type="number" min="0" value="'+(d.sig||'')+'" style="width:38px;text-align:center;" oninput="monSave()"></td>'
            +'<td><button class="mon-del" onclick="$(this).closest(\'tr\').remove();monSave()"><i class="fa fa-times"></i></button></td>'
            +'</tr>';
    }
    function rowBatching(d){ d=d||{};
        var a=d.a||'', sig=cntItems(a), pLabel=d.p?escHtml(d.p):'—', sLabel='—';
        MON_ALL_SHIFT.forEach(function(s){ if(String(s.id)===String(d.s)) sLabel=escHtml(s.shift); });
        var $tr=$('<tr></tr>');
        $tr.html('<td>'+pLabel+'</td>'
            +'<td class="tc">'+sLabel+'</td>'
            +'<td style="white-space:normal;word-break:break-word;">'+escHtml(a)+'</td>'
            +'<td class="mon-sig mon-bsig">'+sig+'</td>'
            +'<td style="white-space:nowrap;"><button class="mon-edit" title="Edit baris ini"><i class="fa fa-pencil"></i></button><button class="mon-del" title="Hapus baris ini"><i class="fa fa-times"></i></button></td>');
        $tr.data('row',{p:d.p||'',s:d.s||'',a:a});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            $editTargetBatching=$tr;
            $('#mbProduk').val(row.p||''); $('#mbShift').val(row.s||''); $('#mbAktual').val(row.a||'');
            $('#modalAddBatching .modal-title').text('Edit Entri Batching');
            $('#modalAddBatching').modal('show');
        });
        $tr.find('.mon-del').on('click',function(){ monConfirmDelete(function(){ $tr.remove(); monCalc('b'); doSaveBatching(); }); });
        return $tr;
    }
    function rowSpare(d){ d=d||{};
        var sig=cntItems(d.b||'');
        return '<tr>'
            +'<td><select class="mon-sel" onchange="monSave()">'+pOpts(d.p)+'</select></td>'
            +'<td><input class="mon-inp mon-sbat" type="text" value="'+escHtml(d.b||'')+'" placeholder="JB001, JB002-JB005..." oninput="monAutoSig(this,\'mon-ssig\');monCalc(\'s\');monSave()"></td>'
            +'<td><input class="mon-inp" type="text" value="'+escHtml(d.n||'')+'" placeholder="catatan..." oninput="monSave()"></td>'
            +'<td class="mon-sig mon-ssig">'+sig+'</td>'
            +'<td><button class="mon-del" onclick="$(this).closest(\'tr\').remove();monCalc(\'s\');monSave()"><i class="fa fa-times"></i></button></td>'
            +'</tr>';
    }
    function rowBr(d){ d=d||{};
        var br=d.br||'', sig=cntItems(br), pLabel=d.p?escHtml(d.p):'—';
        var $tr=$('<tr></tr>');
        $tr.html('<td style="white-space:normal;word-break:break-word;">'+escHtml(br)+'</td>'
            +'<td>'+pLabel+'</td>'
            +'<td class="mon-sig mon-brsig">'+sig+'</td>'
            +'<td style="white-space:nowrap;"><button class="mon-edit" title="Edit baris ini"><i class="fa fa-pencil"></i></button><button class="mon-del" title="Hapus baris ini"><i class="fa fa-times"></i></button></td>');
        $tr.data('row',{br:br,p:d.p||''});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            $editTargetBr=$tr;
            $('#mbrBatch').val(row.br||''); $('#mbrProduk').val(row.p||'');
            $('#modalAddBr .modal-title').text('Edit BR Setor QA');
            $('#modalAddBr').modal('show');
        });
        $tr.find('.mon-del').on('click',function(){ monConfirmDelete(function(){ $tr.remove(); monCalc('br'); doSaveBr(); }); });
        return $tr;
    }

    function rowTippingDb(d){ d=d||{};
        var sig=cntItems(d.aktual||'');
        var $tr=$('<tr></tr>');
        $tr.html('<td>'+escHtml(d.produk||'—')+'</td>'
            +'<td class="tc">'+escHtml(d.shift||'—')+'</td>'
            +'<td style="white-space:normal;line-height:1.8">'+escHtml(d.aktual||'')+'</td>'
            +'<td class="num mon-ttsig">'+sig+'</td>'
            +monActionsCell());
        $tr.data('row',{produk:d.produk||'',shift_id:d.shift_id||0,aktual:d.aktual||'',note:d.note||''});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            $editTargetTipping=$tr;
            $('#mtProduk').val(row.produk||''); $('#mtShift').val(row.shift_id||'');
            $('#mtAktual').val(row.aktual||''); $('#mtNote').val(row.note||'');
            $('#modalAddTipping .modal-title').text('Edit Entri Tipping');
            $('#modalAddTipping').modal('show');
        });
        $tr.find('.mon-del').on('click',function(){ monConfirmDelete(function(){ $tr.remove(); monCalcTipping(); doSaveTipping(); }); });
        return $tr;
    }
    function rowTippingApiDb(d){ d=d||{};
        var sig = cntItems(d.aktual||'');
        var $tr = $('<tr></tr>').attr('data-source','api');
        $tr.html('<td><span style="font-size:.65rem;background:#17a2b8;color:#fff;border-radius:3px;padding:1px 5px;margin-right:4px;font-weight:700;vertical-align:middle;">IBC</span>'+escHtml(d.produk||'—')+'</td>'
            +'<td class="tc">'+(d.shift?escHtml(d.shift):'<span style="color:#aaa;">—</span>')+'</td>'
            +'<td style="white-space:normal;line-height:1.8">'+escHtml(d.aktual||'')+'</td>'
            +'<td class="num mon-ttsig">'+sig+'</td>'
            +monActionsCell());
        $tr.data('row',{id:d.id||0,produk:d.produk||'',aktual:d.aktual||'',note:d.note||'',shift_id:d.shift_id||0,shift:d.shift||'',source:'api'});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            monApiEditOpen({id:row.id, produk:row.produk, aktual:row.aktual, note:row.note, shift_id:row.shift_id,
                type:'tipping', $tr:$tr, calcFn:monCalcTipping});
        });
        $tr.find('.mon-del').on('click',function(){
            var rowId = d.id||0;
            monConfirmDelete(function(){
                if(rowId){
                    $.ajax({url:_urlDeleteEntry,method:'POST',dataType:'json',
                        data:{id:rowId,csrf_token:csrfToken}
                    }).always(function(){ $tr.remove(); monCalcTipping(); });
                } else { $tr.remove(); monCalcTipping(); }
            });
        });
        return $tr;
    }
    function rowSpareBulkApiDb(d){ d=d||{};
        var sig = cntItems(d.aktual||'');
        var $tr = $('<tr></tr>').attr('data-source','api');
        $tr.html('<td><span style="font-size:.65rem;background:#17a2b8;color:#fff;border-radius:3px;padding:1px 5px;margin-right:4px;font-weight:700;vertical-align:middle;">IBC</span>'+escHtml(d.produk||'—')+'</td>'
            +'<td style="white-space:normal;line-height:1.8">'+escHtml(d.aktual||'')+'</td>'
            +'<td class="muted" style="font-size:.78rem;">'+escHtml(d.note||'—')+'</td>'
            +'<td class="num mon-sparsig">'+sig+'</td>'
            +monActionsCell());
        $tr.data('row',{id:d.id||0,produk:d.produk||'',aktual:d.aktual||'',note:d.note||'',source:'api'});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            monApiEditOpen({id:row.id, produk:row.produk, aktual:row.aktual, note:row.note,
                type:'spare', $tr:$tr, calcFn:monCalcSpare});
        });
        $tr.find('.mon-del').on('click',function(){
            var rowId = d.id||0;
            monConfirmDelete(function(){
                if(rowId){
                    $.ajax({url:_urlDeleteEntry,method:'POST',dataType:'json',
                        data:{id:rowId,csrf_token:csrfToken}
                    }).always(function(){ $tr.remove(); monCalcSpare(); });
                } else { $tr.remove(); monCalcSpare(); }
            });
        });
        return $tr;
    }
    function rowRmTipDb(d){ d=d||{};
        var sig=cntItems(d.aktual||'');
        var $tr=$('<tr></tr>');
        $tr.html('<td>'+escHtml(d.produk||'—')+'</td>'
            +'<td class="tc">'+escHtml(d.shift||'—')+'</td>'
            +'<td style="white-space:normal;line-height:1.8">'+escHtml(d.aktual||'')+'</td>'
            +'<td class="num mon-rtsig">'+sig+'</td>'
            +monActionsCell());
        $tr.data('row',{produk:d.produk||'',shift_id:d.shift_id||0,aktual:d.aktual||'',note:d.note||''});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            $editTargetRmTip=$tr;
            $('#mrtProduk').val(row.produk||''); $('#mrtShift').val(row.shift_id||'');
            $('#mrtAktual').val(row.aktual||''); $('#mrtNote').val(row.note||'');
            $('#modalAddRmTipping .modal-title').text('Edit Entri RM Siap Tipping');
            $('#modalAddRmTipping').modal('show');
        });
        $tr.find('.mon-del').on('click',function(){ monConfirmDelete(function(){ $tr.remove(); monCalcRmTip(); doSaveRmTipping(); }); });
        return $tr;
    }
    function rowRmTimDb(d){ d=d||{};
        var sig=cntItems(d.aktual||'');
        var $tr=$('<tr></tr>');
        $tr.html('<td>'+escHtml(d.produk||'—')+'</td>'
            +'<td class="tc">'+escHtml(d.shift||'—')+'</td>'
            +'<td style="white-space:normal;line-height:1.8">'+escHtml(d.aktual||'')+'</td>'
            +'<td class="num mon-rmsig">'+sig+'</td>'
            +monActionsCell());
        $tr.data('row',{produk:d.produk||'',shift_id:d.shift_id||0,aktual:d.aktual||'',note:d.note||''});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            $editTargetRmTim=$tr;
            $('#mrmProduk').val(row.produk||''); $('#mrmShift').val(row.shift_id||'');
            $('#mrmAktual').val(row.aktual||''); $('#mrmNote').val(row.note||'');
            $('#modalAddRmTimbang .modal-title').text('Edit Entri RM Siap Timbang');
            $('#modalAddRmTimbang').modal('show');
        });
        $tr.find('.mon-del').on('click',function(){ monConfirmDelete(function(){ $tr.remove(); monCalcRmTim(); doSaveRmTimbang(); }); });
        return $tr;
    }
    function rowSpareDb(d){ d=d||{};
        var sig=cntItems(d.aktual||'');
        var $tr=$('<tr></tr>');
        $tr.html('<td>'+escHtml(d.produk||'—')+'</td>'
            +'<td style="white-space:normal;line-height:1.8">'+escHtml(d.aktual||'')+'</td>'
            +'<td class="muted" style="font-size:.78rem;">'+escHtml(d.note||'—')+'</td>'
            +'<td class="num mon-sparsig">'+sig+'</td>'
            +monActionsCell());
        $tr.data('row',{produk:d.produk||'',aktual:d.aktual||'',note:d.note||''});
        $tr.find('.mon-edit').on('click',function(){
            var row=$tr.data('row');
            $editTargetSpare=$tr;
            $('#mspProduk').val(row.produk||'');
            $('#mspAktual').val(row.aktual||''); $('#mspNote').val(row.note||'');
            $('#modalAddSpare .modal-title').text('Edit Entri Spare Bulk');
            $('#modalAddSpare').modal('show');
        });
        $tr.find('.mon-del').on('click',function(){ monConfirmDelete(function(){ $tr.remove(); monCalcSpare(); doSaveSpare(); }); });
        return $tr;
    }

    function monAutoSig(inp, sigClass){
        $(inp).closest('tr').find('.'+sigClass).text(cntItems(inp.value));
    }
    function monCalcTipping(){
        var s=0;
        $('#monTippingApiBody .mon-ttsig, #monTippingBody .mon-ttsig').each(function(){ s+=parseInt($(this).text())||0; });
        $('#monTotTipping,#monFtTipping').text(s);
    }
    function monCalcRmTip(){
        var s=0; $('#monRmTipBody .mon-rtsig').each(function(){ s+=parseInt($(this).text())||0; });
        $('#monTotRmTip,#monFtRmTip').text(s);
    }
    function monCalcRmTim(){
        var s=0; $('#monRmTimBody .mon-rmsig').each(function(){ s+=parseInt($(this).text())||0; });
        $('#monTotRmTim,#monFtRmTim').text(s);
    }
    function monCalcSpare(){
        var s=0;
        $('#monSpareBulkApiBody .mon-sparsig, #monSpareBody .mon-sparsig').each(function(){ s+=parseInt($(this).text())||0; });
        $('#monTotSpare,#monFtSpare').text(s);
    }
    function monCalc(type){
        if(type==='t'){  var s=0; $('#monTippingBody .mon-tsig').each(function(){ s+=parseInt($(this).val())||0; }); $('#monTotTipping').text(s); }
        if(type==='b'){  var s=0; $('#monBatchingBody .mon-bsig').each(function(){ s+=parseInt($(this).text())||0; }); $('#monTotBatching,#monFtBatching').text(s); }
        if(type==='s'){  var s=0; $('#monSpareBody .mon-ssig').each(function(){ s+=parseInt($(this).text())||0; }); $('#monTotSpare').text(s); }
        if(type==='br'){ var s=0; $('#monBrBody .mon-brsig').each(function(){ s+=parseInt($(this).text())||0; }); $('#monTotBr,#monFtBr').text(s); }
    }

    window.monAddRow = function(type){
        if(type==='tipping') { $('#monTippingBody').append(rowTipping()); monSave(); }
        if(type==='wtip')    { $('#monWeighingBody').append(rowWeighing()); monSave(); }
        if(type==='wtim')    { $('#monWeighing2Body').append(rowWeighing()); monSave(); }
        if(type==='spare')   { $('#monSpareBody').append(rowSpare()); monSave(); }
    };

    window.monAutoSig = monAutoSig;

    window.monSave = function(){
        try{ localStorage.setItem(MON_KEY, JSON.stringify({})); } catch(e){}
    };

    var _urlBatching    = '<?php print_link("filling_kemas/save_monitoring_batching") ?>';
    var _urlBr          = '<?php print_link("filling_kemas/save_monitoring_br") ?>';
    var _urlTipping     = '<?php print_link("filling_kemas/save_monitoring_tipping") ?>';
    var _urlDeleteEntry = '<?php print_link("filling_kemas/delete_monitoring_entry") ?>';
    var _urlUpdateEntry = '<?php print_link("filling_kemas/update_monitoring_entry") ?>';
    var _urlRmTipping = '<?php print_link("filling_kemas/save_monitoring_rm_tipping") ?>';
    var _urlRmTimbang = '<?php print_link("filling_kemas/save_monitoring_rm_timbang") ?>';
    var _urlSpare     = '<?php print_link("filling_kemas/save_monitoring_spare") ?>';

    function doSaveBatching(){
        var rows=[];
        $('#monBatchingBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row&&(row.p||row.a)) rows.push({produk:row.p,shift_id:row.s,aktual:row.a});
        });
        $.ajax({url:_urlBatching,method:'POST',dataType:'json',
            data:{tanggal:tanggalLaporan,rows:JSON.stringify(rows),csrf_token:csrfToken}
        });
    }
    function doSaveBr(){
        var rows=[];
        $('#monBrBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row&&(row.br||row.p)) rows.push({aktual:row.br,produk:row.p});
        });
        $.ajax({url:_urlBr,method:'POST',dataType:'json',
            data:{tanggal:tanggalLaporan,rows:JSON.stringify(rows),csrf_token:csrfToken}
        });
    }
    window.doSaveBatching=doSaveBatching;
    window.doSaveBr=doSaveBr;

    function doSaveTipping(){
        var rows=[];
        $('#monTippingBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row&&(row.produk||row.aktual)) rows.push({produk:row.produk,shift_id:row.shift_id,aktual:row.aktual,note:row.note});
        });
        $.ajax({url:_urlTipping,method:'POST',dataType:'json',
            data:{tanggal:tanggalLaporan,rows:JSON.stringify(rows),csrf_token:csrfToken}
        }).done(function(r){ if(r&&r.status==='ok') monShowToast('<i class="fa fa-check mr-1"></i>Data tipping disimpan', 'success'); })
          .fail(function(xhr){ monShowToast('Gagal simpan tipping ('+xhr.status+')', 'error'); });
    }
    function doSaveRmTipping(){
        var rows=[];
        $('#monRmTipBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row&&(row.produk||row.aktual)) rows.push({produk:row.produk,shift_id:row.shift_id,aktual:row.aktual,note:row.note});
        });
        $.ajax({url:_urlRmTipping,method:'POST',dataType:'json',
            data:{tanggal:tanggalLaporan,rows:JSON.stringify(rows),csrf_token:csrfToken}
        }).done(function(r){ if(r&&r.status==='ok') monShowToast('<i class="fa fa-check mr-1"></i>Data RM siap tipping disimpan', 'success'); })
          .fail(function(xhr){ monShowToast('Gagal simpan RM tipping ('+xhr.status+')', 'error'); });
    }
    function doSaveRmTimbang(){
        var rows=[];
        $('#monRmTimBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row&&(row.produk||row.aktual)) rows.push({produk:row.produk,shift_id:row.shift_id,aktual:row.aktual,note:row.note});
        });
        $.ajax({url:_urlRmTimbang,method:'POST',dataType:'json',
            data:{tanggal:tanggalLaporan,rows:JSON.stringify(rows),csrf_token:csrfToken}
        }).done(function(r){ if(r&&r.status==='ok') monShowToast('<i class="fa fa-check mr-1"></i>Data RM siap timbang disimpan', 'success'); })
          .fail(function(xhr){ monShowToast('Gagal simpan RM timbang ('+xhr.status+')', 'error'); });
    }
    function doSaveSpare(){
        var rows=[];
        $('#monSpareBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row&&(row.produk||row.aktual)) rows.push({produk:row.produk,aktual:row.aktual,note:row.note});
        });
        $.ajax({url:_urlSpare,method:'POST',dataType:'json',
            data:{tanggal:tanggalLaporan,rows:JSON.stringify(rows),csrf_token:csrfToken}
        }).done(function(r){ if(r&&r.status==='ok') monShowToast('<i class="fa fa-check mr-1"></i>Data spare bulk disimpan', 'success'); })
          .fail(function(xhr){ monShowToast('Gagal simpan spare bulk ('+xhr.status+')', 'error'); });
    }

    var $editTargetBatching = null;
    $('#btnSubmitBatching').on('click', function(){
        var pid = $('#mbProduk').val();
        var sid = $('#mbShift').val();
        var a   = $('#mbAktual').val().trim();
        if(!a){ $('#mbError').text('Aktual batch wajib diisi.').show(); return; }
        $('#mbError').hide();
        if($editTargetBatching){
            var $t=$editTargetBatching; $editTargetBatching=null;
            var pLabel=pid?escHtml(pid):'—', sLabel='—';
            MON_ALL_SHIFT.forEach(function(s){ if(String(s.id)===String(sid)) sLabel=escHtml(s.shift); });
            $t.data('row',{p:pid,s:sid,a:a});
            $t.find('td').eq(0).text(pLabel); $t.find('td').eq(1).text(sLabel);
            $t.find('td').eq(2).text(a); $t.find('.mon-bsig').text(cntItems(a));
            monCalc('b'); doSaveBatching();
            $('#mbProduk').val(''); $('#mbShift').val(''); $('#mbAktual').val('');
            $('#modalAddBatching').modal('hide');
            return;
        }
        var $existing = null;
        $('#monBatchingBody tr:not(.mon-empty-row)').each(function(){
            var row=$(this).data('row');
            if(row && String(row.p)===String(pid) && String(row.s)===String(sid)){ $existing=$(this); return false; }
        });
        if($existing){
            var row = $existing.data('row');
            row.a  = row.a ? row.a+', '+a : a;
            $existing.data('row', row);
            $existing.find('td').eq(2).text(row.a);
            $existing.find('.mon-bsig').text(cntItems(row.a));
        } else {
            $('#monBatchingBody tr.mon-empty-row').remove();
            $('#monBatchingBody').append(rowBatching({p:pid,s:sid,a:a}));
        }
        monCalc('b'); doSaveBatching();
        $('#mbProduk').val(''); $('#mbShift').val(''); $('#mbAktual').val('');
        $('#modalAddBatching').modal('hide');
    });
    $('#modalAddBatching').on('hidden.bs.modal', function(){ $editTargetBatching=null; $('#modalAddBatching .modal-title').text('Tambah Entri Batching'); $('#mbError').hide(); });

    var $editTargetBr = null;
    $('#btnSubmitBr').on('click', function(){
        var br  = $('#mbrBatch').val().trim();
        var pid = $('#mbrProduk').val();
        if(!br){ $('#mbrError').text('Batch record wajib diisi.').show(); return; }
        $('#mbrError').hide();
        if($editTargetBr){
            var $t=$editTargetBr; $editTargetBr=null;
            var pLabel=pid?escHtml(pid):'—';
            $t.data('row',{br:br,p:pid});
            $t.find('td').eq(0).text(br); $t.find('td').eq(1).text(pLabel);
            $t.find('.mon-brsig').text(cntItems(br));
            monCalc('br'); doSaveBr();
            $('#mbrBatch').val(''); $('#mbrProduk').val('');
            $('#modalAddBr').modal('hide');
            return;
        }
        var $existing = null;
        if(pid){
            $('#monBrBody tr:not(.mon-empty-row)').each(function(){
                var row=$(this).data('row');
                if(row && String(row.p)===String(pid)){ $existing=$(this); return false; }
            });
        }
        if($existing){
            var row = $existing.data('row');
            row.br = row.br ? row.br+', '+br : br;
            $existing.data('row', row);
            $existing.find('td').eq(0).text(row.br);
            $existing.find('.mon-brsig').text(cntItems(row.br));
        } else {
            $('#monBrBody tr.mon-empty-row').remove();
            $('#monBrBody').append(rowBr({br:br,p:pid}));
        }
        monCalc('br'); doSaveBr();
        $('#mbrBatch').val(''); $('#mbrProduk').val('');
        $('#modalAddBr').modal('hide');
    });
    $('#modalAddBr').on('hidden.bs.modal', function(){ $editTargetBr=null; $('#modalAddBr .modal-title').text('Tambah BR Sudah Setor QA'); $('#mbrError').hide(); });

    var _monDelCallback = null;
    function monConfirmDelete(callback){
        _monDelCallback = callback;
        $('#monConfirmDeleteModal').modal('show');
    }
    $('#monConfirmDeleteBtn').on('click', function(){
        $('#monConfirmDeleteModal').modal('hide');
        if(_monDelCallback){ _monDelCallback(); _monDelCallback = null; }
    });
    $('#monConfirmDeleteModal').on('hidden.bs.modal', function(){ _monDelCallback = null; });

    var _monApiEditContext = null;
    function monApiEditOpen(ctx){
        _monApiEditContext = ctx;
        var title = ctx.type === 'spare' ? 'Edit Spare Bulk (IBC)' : 'Edit Tipping (IBC)';
        $('#monApiEditTitle').text(title);
        $('#monApiEditId').val(ctx.id||'');
        $('#monApiEditType').val(ctx.type||'');
        $('#monApiEditProduk').val(ctx.produk||'');
        $('#monApiEditShift').val(ctx.shift_id||'');
        $('#monApiEditShiftGroup').toggle(ctx.type !== 'spare');
        $('#monApiEditAktual').val(ctx.aktual||'');
        $('#monApiEditNote').val(ctx.note||'');
        $('#monApiEditError').hide();
        $('#monApiEditModal').modal('show');
    }
    $('#btnMonApiEditSave').on('click', function(){
        var ctx  = _monApiEditContext;
        var id   = parseInt($('#monApiEditId').val())||0;
        var produk  = $('#monApiEditProduk').val().trim();
        var shiftId = ctx.type !== 'spare' ? $('#monApiEditShift').val() : '';
        var shiftLabel = shiftId ? $('#monApiEditShift option:selected').text() : '';
        var aktual  = $('#monApiEditAktual').val().trim();
        var note    = $('#monApiEditNote').val().trim();
        if(!aktual){ $('#monApiEditError').text('Aktual wajib diisi.').show(); return; }
        if(!id){ $('#monApiEditError').text('ID tidak valid.').show(); return; }
        $('#monApiEditError').hide();
        var $btn = $(this);
        var origHtml = $btn.html();
        $btn.prop('disabled',true).html('<i class="fa fa-spinner fa-spin mr-1"></i>Menyimpan...');
        $.ajax({url:_urlUpdateEntry, method:'POST', dataType:'json',
            data:{id:id, produk:produk, shift_id:shiftId, aktual:aktual, note:note, csrf_token:csrfToken}
        }).done(function(r){
            $btn.prop('disabled',false).html(origHtml);
            if(r && r.status==='ok'){
                var $tr = ctx.$tr;
                var row = $tr.data('row');
                row.produk = produk; row.aktual = aktual; row.note = note; row.shift_id = shiftId; row.shift = shiftLabel;
                $tr.data('row', row);
                var sig = cntItems(aktual);
                if(ctx.type==='spare'){
                    $tr.find('td').eq(0).html('<span style="font-size:.65rem;background:#17a2b8;color:#fff;border-radius:3px;padding:1px 5px;margin-right:4px;font-weight:700;vertical-align:middle;">IBC</span>'+escHtml(produk||'—'));
                    $tr.find('td').eq(1).text(aktual);
                    $tr.find('td').eq(2).text(note||'—');
                    $tr.find('.mon-sparsig').text(sig);
                    if(ctx.calcFn) ctx.calcFn();
                } else {
                    $tr.find('td').eq(0).html('<span style="font-size:.65rem;background:#17a2b8;color:#fff;border-radius:3px;padding:1px 5px;margin-right:4px;font-weight:700;vertical-align:middle;">IBC</span>'+escHtml(produk||'—'));
                    $tr.find('td').eq(1).html(shiftLabel?escHtml(shiftLabel):'<span style="color:#aaa;">—</span>');
                    $tr.find('td').eq(2).text(aktual);
                    $tr.find('.mon-ttsig').text(sig);
                    if(ctx.calcFn) ctx.calcFn();
                }
                monShowToast('<i class="fa fa-check mr-1"></i>Data berhasil diperbarui', 'success');
                $('#monApiEditModal').modal('hide');
            } else {
                $('#monApiEditError').text(r&&r.message ? r.message : 'Gagal menyimpan.').show();
            }
        }).fail(function(xhr){
            $btn.prop('disabled',false).html(origHtml);
            $('#monApiEditError').text('Koneksi error ('+xhr.status+'). Coba lagi.').show();
        });
    });
    $('#monApiEditModal').on('hidden.bs.modal', function(){ _monApiEditContext=null; $('#monApiEditError').hide(); });

    function monShowToast(msg, type){
        var cls = type==='success' ? 'background:#28a745' : 'background:#dc3545';
        var $t = $('<div style="position:fixed;top:18px;right:18px;z-index:9999;padding:10px 18px;border-radius:8px;color:#fff;font-size:.85rem;font-weight:600;box-shadow:0 4px 16px rgba(0,0,0,.2);'+cls+'">'+msg+'</div>');
        $('body').append($t);
        setTimeout(function(){ $t.fadeOut(300, function(){ $t.remove(); }); }, 2200);
    }

    function monSaveWithFeedback(url, rows, $btn, $errDiv, onSuccess){
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i>Menyimpan...');
        $.ajax({
            url: url, method: 'POST', dataType: 'json',
            data: {tanggal: tanggalLaporan, rows: JSON.stringify(rows), csrf_token: csrfToken}
        }).done(function(r){
            $btn.prop('disabled', false).html(origHtml);
            if(r && r.status === 'ok'){
                monShowToast('<i class="fa fa-check mr-1"></i>Data berhasil disimpan ke database', 'success');
                if(onSuccess) onSuccess();
            } else {
                var errMsg = (r && r.errors && r.errors.length) ? r.errors[0] : 'Gagal menyimpan data';
                $errDiv.text(errMsg).show();
            }
        }).fail(function(xhr){
            $btn.prop('disabled', false).html(origHtml);
            $errDiv.text('Koneksi error ('+xhr.status+'). Coba lagi.').show();
        });
    }

    var $editTargetTipping = null;
    $('#btnSubmitTipping').on('click', function(){
        var produk = $('#mtProduk').val().trim();
        var sid    = $('#mtShift').val();
        var sLabel = sid ? $('#mtShift option:selected').text() : '—';
        var aktual = $('#mtAktual').val().trim();
        var note   = $('#mtNote').val().trim();
        if(!aktual){ $('#mtError').text('Aktual wajib diisi.').show(); return; }
        $('#mtError').hide();
        var $btn = $(this);
        if($editTargetTipping){
            var $t=$editTargetTipping; $editTargetTipping=null;
            $t.data('row',{produk:produk,shift_id:sid,aktual:aktual,note:note});
            $t.find('td').eq(0).text(produk||'—'); $t.find('td').eq(1).text(sLabel);
            $t.find('td').eq(2).text(aktual); $t.find('.mon-ttsig').text(cntItems(aktual));
            var rows=[]; $('#monTippingBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,shift_id:r.shift_id,aktual:r.aktual,note:r.note}); });
            monSaveWithFeedback(_urlTipping, rows, $btn, $('#mtError'), function(){
                monCalcTipping(); $('#mtProduk').val(''); $('#mtShift').val(''); $('#mtAktual').val(''); $('#mtNote').val('');
                $('#modalAddTipping').modal('hide');
            });
        } else {
            var rows = [];
            $('#monTippingBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,shift_id:r.shift_id,aktual:r.aktual,note:r.note}); });
            rows.push({produk:produk, shift_id:sid, aktual:aktual, note:note});
            monSaveWithFeedback(_urlTipping, rows, $btn, $('#mtError'), function(){
                $('#monTippingBody tr.mon-empty-row').remove();
                $('#monTippingBody').append(rowTippingDb({produk:produk,shift:sLabel,shift_id:sid,aktual:aktual,note:note}));
                monCalcTipping();
                $('#mtProduk').val(''); $('#mtShift').val(''); $('#mtAktual').val(''); $('#mtNote').val('');
                $('#modalAddTipping').modal('hide');
            });
        }
    });
    $('#modalAddTipping').on('hidden.bs.modal', function(){ $editTargetTipping=null; $('#modalAddTipping .modal-title').text('Tambah Entri Tipping'); $('#mtError').hide(); });

    var $editTargetRmTip = null;
    $('#btnSubmitRmTipping').on('click', function(){
        var produk = $('#mrtProduk').val().trim();
        var sid    = $('#mrtShift').val();
        var sLabel = sid ? $('#mrtShift option:selected').text() : '—';
        var aktual = $('#mrtAktual').val().trim();
        var note   = $('#mrtNote').val().trim();
        if(!aktual){ $('#mrtError').text('Aktual wajib diisi.').show(); return; }
        $('#mrtError').hide();
        var $btn = $(this);
        if($editTargetRmTip){
            var $t=$editTargetRmTip; $editTargetRmTip=null;
            $t.data('row',{produk:produk,shift_id:sid,aktual:aktual,note:note});
            $t.find('td').eq(0).text(produk||'—'); $t.find('td').eq(1).text(sLabel);
            $t.find('td').eq(2).text(aktual); $t.find('.mon-rtsig').text(cntItems(aktual));
            var rows=[]; $('#monRmTipBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,shift_id:r.shift_id,aktual:r.aktual,note:r.note}); });
            monSaveWithFeedback(_urlRmTipping, rows, $btn, $('#mrtError'), function(){
                monCalcRmTip(); $('#mrtProduk').val(''); $('#mrtShift').val(''); $('#mrtAktual').val(''); $('#mrtNote').val('');
                $('#modalAddRmTipping').modal('hide');
            });
        } else {
            var rows = [];
            $('#monRmTipBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,shift_id:r.shift_id,aktual:r.aktual,note:r.note}); });
            rows.push({produk:produk, shift_id:sid, aktual:aktual, note:note});
            monSaveWithFeedback(_urlRmTipping, rows, $btn, $('#mrtError'), function(){
                $('#monRmTipBody tr.mon-empty-row').remove();
                $('#monRmTipBody').append(rowRmTipDb({produk:produk,shift:sLabel,shift_id:sid,aktual:aktual,note:note}));
                monCalcRmTip();
                $('#mrtProduk').val(''); $('#mrtShift').val(''); $('#mrtAktual').val(''); $('#mrtNote').val('');
                $('#modalAddRmTipping').modal('hide');
            });
        }
    });
    $('#modalAddRmTipping').on('hidden.bs.modal', function(){ $editTargetRmTip=null; $('#modalAddRmTipping .modal-title').text('Tambah Entri RM Siap Tipping'); $('#mrtError').hide(); });

    var $editTargetRmTim = null;
    $('#btnSubmitRmTimbang').on('click', function(){
        var produk = $('#mrmProduk').val().trim();
        var sid    = $('#mrmShift').val();
        var sLabel = sid ? $('#mrmShift option:selected').text() : '—';
        var aktual = $('#mrmAktual').val().trim();
        var note   = $('#mrmNote').val().trim();
        if(!aktual){ $('#mrmError').text('Aktual wajib diisi.').show(); return; }
        $('#mrmError').hide();
        var $btn = $(this);
        if($editTargetRmTim){
            var $t=$editTargetRmTim; $editTargetRmTim=null;
            $t.data('row',{produk:produk,shift_id:sid,aktual:aktual,note:note});
            $t.find('td').eq(0).text(produk||'—'); $t.find('td').eq(1).text(sLabel);
            $t.find('td').eq(2).text(aktual); $t.find('.mon-rmsig').text(cntItems(aktual));
            var rows=[]; $('#monRmTimBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,shift_id:r.shift_id,aktual:r.aktual,note:r.note}); });
            monSaveWithFeedback(_urlRmTimbang, rows, $btn, $('#mrmError'), function(){
                monCalcRmTim(); $('#mrmProduk').val(''); $('#mrmShift').val(''); $('#mrmAktual').val(''); $('#mrmNote').val('');
                $('#modalAddRmTimbang').modal('hide');
            });
        } else {
            var rows = [];
            $('#monRmTimBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,shift_id:r.shift_id,aktual:r.aktual,note:r.note}); });
            rows.push({produk:produk, shift_id:sid, aktual:aktual, note:note});
            monSaveWithFeedback(_urlRmTimbang, rows, $btn, $('#mrmError'), function(){
                $('#monRmTimBody tr.mon-empty-row').remove();
                $('#monRmTimBody').append(rowRmTimDb({produk:produk,shift:sLabel,shift_id:sid,aktual:aktual,note:note}));
                monCalcRmTim();
                $('#mrmProduk').val(''); $('#mrmShift').val(''); $('#mrmAktual').val(''); $('#mrmNote').val('');
                $('#modalAddRmTimbang').modal('hide');
            });
        }
    });
    $('#modalAddRmTimbang').on('hidden.bs.modal', function(){ $editTargetRmTim=null; $('#modalAddRmTimbang .modal-title').text('Tambah Entri RM Siap Timbang'); $('#mrmError').hide(); });

    var $editTargetSpare = null;
    $('#btnSubmitSpare').on('click', function(){
        var produk = $('#mspProduk').val().trim();
        var aktual = $('#mspAktual').val().trim();
        var note   = $('#mspNote').val().trim();
        if(!aktual){ $('#mspError').text('Aktual wajib diisi.').show(); return; }
        $('#mspError').hide();
        var $btn = $(this);
        if($editTargetSpare){
            var $t=$editTargetSpare; $editTargetSpare=null;
            $t.data('row',{produk:produk,aktual:aktual,note:note});
            $t.find('td').eq(0).text(produk||'—'); $t.find('td').eq(1).text(aktual);
            $t.find('td').eq(2).text(note||'—'); $t.find('.mon-sparsig').text(cntItems(aktual));
            var rows=[]; $('#monSpareBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,aktual:r.aktual,note:r.note}); });
            monSaveWithFeedback(_urlSpare, rows, $btn, $('#mspError'), function(){
                monCalcSpare(); $('#mspProduk').val(''); $('#mspAktual').val(''); $('#mspNote').val('');
                $('#modalAddSpare').modal('hide');
            });
        } else {
            var rows = [];
            $('#monSpareBody tr:not(.mon-empty-row)').each(function(){ var r=$(this).data('row'); if(r) rows.push({produk:r.produk,aktual:r.aktual,note:r.note}); });
            rows.push({produk:produk, aktual:aktual, note:note});
            monSaveWithFeedback(_urlSpare, rows, $btn, $('#mspError'), function(){
                $('#monSpareBody tr.mon-empty-row').remove();
                $('#monSpareBody').append(rowSpareDb({produk:produk,aktual:aktual,note:note}));
                monCalcSpare();
                $('#mspProduk').val(''); $('#mspAktual').val(''); $('#mspNote').val('');
                $('#modalAddSpare').modal('hide');
            });
        }
    });
    $('#modalAddSpare').on('hidden.bs.modal', function(){ $editTargetSpare=null; $('#modalAddSpare .modal-title').text('Tambah Entri Spare Bulk'); $('#mspError').hide(); });

    function monDoLoad(){
        var emptyMsg5 = '<tr class="mon-empty-row"><td colspan="5" style="text-align:center;color:#aaa;font-style:italic;padding:12px;">Belum ada entri — klik Tambah entri</td></tr>';
        var emptyMsg4 = '<tr class="mon-empty-row"><td colspan="4" style="text-align:center;color:#aaa;font-style:italic;padding:12px;">Belum ada entri — klik Tambah entri</td></tr>';

        $('#monTippingApiBody').empty();
        monTippingApiDbData.forEach(function(d){ $('#monTippingApiBody').append(rowTippingApiDb(d)); });
        $('#monTippingBody').empty();
        if(monTippingDbData.length>0){
            monTippingDbData.forEach(function(d){ $('#monTippingBody').append(rowTippingDb(d)); });
        } else if(monTippingApiDbData.length === 0) { $('#monTippingBody').html(emptyMsg5); }

        $('#monRmTipBody').empty();
        if(monRmTipDbData.length>0){
            monRmTipDbData.forEach(function(d){ $('#monRmTipBody').append(rowRmTipDb(d)); });
        } else { $('#monRmTipBody').html(emptyMsg5); }

        $('#monRmTimBody').empty();
        if(monRmTimDbData.length>0){
            monRmTimDbData.forEach(function(d){ $('#monRmTimBody').append(rowRmTimDb(d)); });
        } else { $('#monRmTimBody').html(emptyMsg5); }

        $('#monSpareBulkApiBody').empty();
        monSpareApiDbData.forEach(function(d){ $('#monSpareBulkApiBody').append(rowSpareBulkApiDb(d)); });
        $('#monSpareBody').empty();
        if(monSpareDbData.length>0){
            monSpareDbData.forEach(function(d){ $('#monSpareBody').append(rowSpareDb(d)); });
        } else if(monSpareApiDbData.length === 0) { $('#monSpareBody').html(emptyMsg5); }

        $('#monBatchingBody').empty();
        if(monBatchingDbData.length>0){
            monBatchingDbData.forEach(function(d){ $('#monBatchingBody').append(rowBatching(d)); });
        } else {
            $('#monBatchingBody').html('<tr class="mon-empty-row"><td colspan="5" style="text-align:center;color:#aaa;font-style:italic;padding:12px;">Belum ada entri — klik Tambah entri</td></tr>');
        }
        $('#monBrBody').empty();
        if(monBrDbData.length>0){
            monBrDbData.forEach(function(d){ $('#monBrBody').append(rowBr(d)); });
        } else {
            $('#monBrBody').html('<tr class="mon-empty-row"><td colspan="4" style="text-align:center;color:#aaa;font-style:italic;padding:12px;">Belum ada BR yang disetor ke QA</td></tr>');
        }

        monCalcTipping(); monCalcRmTip(); monCalcRmTim(); monCalcSpare();
        monCalc('b'); monCalc('br');
    }

    window.monInitIfNeeded = function(){
        if(monReady) return;
        monReady = true;
        monDoLoad();
    };

})();
</script>
