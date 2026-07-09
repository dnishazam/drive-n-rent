<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="mb-4 space-y-2.5">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="p-4 bg-emerald-950/30 border border-emerald-500/20 text-emerald-400 rounded-xl text-xs font-medium shadow-md flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-500"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php elseif(session()->getFlashdata('error')): ?>
        <div class="p-4 bg-rose-950/30 border border-rose-500/20 text-rose-400 rounded-xl text-xs font-medium shadow-md flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-rose-500"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
</div>

<div class="space-y-6">
    <div class="rounded-xl overflow-hidden border border-slate-800/60 shadow-xl bg-[#0f172a]">
        <div class="h-40 w-full bg-cover bg-center opacity-40" style="background-image: url('<?= base_url('images/' . ($renter['header_pic'] ?? 'default_header.jpg')) ?>');"></div>
        
        <div class="px-8 pb-6 -mt-12 flex flex-col sm:flex-row justify-between items-center sm:items-end text-center sm:text-left gap-4">
            <div class="flex flex-col sm:flex-row items-center sm:items-end gap-5">
                <div class="relative bg-[#0f172a] p-1 rounded-full border border-slate-800">
                    <img src="<?= base_url('images/' . ($renter['profile_pic'] ?? 'default_avatar.png')) ?>" class="w-24 h-24 rounded-full object-cover bg-slate-900 shadow-inner">
                    <span class="absolute bottom-1.5 right-1.5 block h-3.5 w-3.5 rounded-full bg-emerald-400 ring-2 ring-[#0f172a]"></span>
                </div>
                <div class="pb-1">
                    <h2 class="text-xl font-bold text-white uppercase tracking-wide"><?= esc($renter['fullname']) ?></h2>
                    <p class="text-cyan-400 font-mono text-xs uppercase tracking-wider mt-0.5">
                        Renter ID: REN-<?= str_pad($renter['user_id'], 3, '0', STR_PAD_LEFT) ?>
                    </p>
                </div>
            </div>
            
            <div class="pb-1">
                <span class="text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded text-[9px] uppercase tracking-wider">
                    <?= esc($renter['status'] ?? 'Active') ?>
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60 flex flex-col">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-5 border-b border-slate-800/60 pb-2">Identity Info</h3>
            <div class="space-y-3.5 text-xs">
                <div>
                    <p class="text-slate-500 font-medium uppercase tracking-wider">Electronic Mailing Endpoint</p>
                    <p class="text-slate-200 font-semibold mt-0.5 text-sm overflow-hidden text-ellipsis"><?= esc($renter['email']) ?></p>
                </div>
                <div>
                    <p class="text-slate-500 font-medium uppercase tracking-wider">Mobile Telephony Stream</p>
                    <p class="text-slate-200 font-semibold font-mono mt-0.5 text-sm"><?= esc($renter['phone'] ?? $renter['contact']) ?></p>
                </div>
                <div>
                    <p class="text-slate-500 font-medium uppercase tracking-wider">Age Verification Profile</p>
                    <p class="text-slate-200 font-semibold mt-0.5"><?= esc($renter['age'] ?? 'N/A') ?> Years Old</p>
                </div>
                <div>
                    <p class="text-slate-500 font-medium uppercase tracking-wider">Residential Node Address</p>
                    <p class="text-slate-300 font-normal leading-relaxed mt-0.5"><?= esc($renter['address'] ?? 'No verified address mapped.') ?></p>
                </div>
            </div>
        </div>

        <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60 flex flex-col">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4 border-b border-slate-800/60 pb-2">Driving License</h3>
            <div class="bg-slate-900/40 rounded-lg p-4 border border-dashed border-slate-800 flex-1 flex flex-col justify-between">
                <p class="text-[10px] font-mono font-semibold text-cyan-400 uppercase tracking-widest mb-3">
                    License Mapping ID: <?= esc($renter['license_id'] ?? 'Pending') ?>
                </p>
                <div class="overflow-hidden rounded-md border border-slate-800 bg-slate-950 mt-auto">
                    <img src="<?= base_url('images/' . ($renter['license_pic'] ?? 'default_license.png')) ?>" class="w-full opacity-85 hover:opacity-100 transition duration-300" alt="Driving License Scan File">
                </div>
            </div>
        </div>

        <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60 flex flex-col">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4 border-b border-slate-800/60 pb-2">Reservation Logs</h3>
            <div class="space-y-3 max-h-[360px] overflow-y-auto custom-scrollbar pr-1">
                <?php if (!empty($history)): foreach ($history as $h): ?>
                    <div class="flex items-center justify-between p-3.5 bg-slate-900/30 border border-slate-800/40 rounded-lg hover:bg-slate-900/60 transition">
                        <div class="flex items-center space-x-3 min-w-0">
                            <span class="text-sm text-slate-500 flex-shrink-0"><i class="fas fa-car-side"></i></span>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-200 text-xs uppercase truncate"><?= esc($h['car_name']) ?></p>
                                <p class="text-[9px] text-slate-500 font-semibold font-mono mt-0.5"><?= date('d M Y', strtotime($h['start_date'])) ?></p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-white font-mono font-semibold text-xs">RM <?= number_format($h['total_price'], 2) ?></p>
                            <span class="text-[8px] font-bold uppercase tracking-wider block mt-0.5 <?= $h['status'] == 'approved' ? 'text-emerald-400' : 'text-amber-400' ?>">
                                <?= esc($h['status']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="text-center py-12 flex flex-col items-center justify-center h-full">
                        <span class="text-2xl text-slate-700 mb-2"><i class="fas fa-folder-open"></i></span>
                        <p class="text-slate-500 text-xs italic">No previous allocation records tracked.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>