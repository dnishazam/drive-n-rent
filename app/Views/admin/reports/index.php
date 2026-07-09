<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div>
    <!-- Header Summary Strip -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-widest mb-1">Security & Integrity Desk</p>
            <h2 class="text-xl font-bold text-white uppercase tracking-wide">System Reports</h2>
            <p class="text-xs text-slate-400 mt-1">Review system infractions, vehicle breakdowns, or transactional complaints.</p>
        </div>
        <div>
            <span class="bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 px-4 py-2 rounded-lg text-xs font-mono font-bold uppercase tracking-wider block">
                Total Logs: <?= count($reports) ?>
            </span>
        </div>
    </div>

    <!-- Data Table Ledger Layout -->
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4 pl-4">ID</th>
                    <th class="pb-4">Reporter</th>
                    <th class="pb-4">Car Details</th>
                    <th class="pb-4">Problem Type</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4 text-right pr-4">Action</th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-slate-800/40 text-slate-300">
                <?php if(!empty($reports)): foreach ($reports as $r): ?>
                <tr class="hover:bg-slate-900/30 transition group">
                    <td class="py-5 pl-4 font-bold text-slate-500 font-mono">#<?= $r['id'] ?></td>

                    <!-- Reporter Info Mapping -->
                    <td class="py-5">
                        <p class="font-semibold text-white text-sm"><?= esc($r['reporter_name'] ?? 'N/A') ?></p>
                        <p class="text-[10px] text-cyan-400 font-bold uppercase tracking-wider mt-0.5">
                            <?= isset($r['reporter_type']) ? ($r['reporter_type'] === 'renter' ? 'Renter Node' : 'Host Node') : 'N/A' ?>
                        </p>
                    </td>

                    <!-- Allocated Vehicle Details -->
                    <td class="py-5">
                        <p class="font-semibold text-white text-sm"><?= esc($r['car_name'] ?? 'N/A') ?></p>
                        <p class="text-[10px] text-slate-500 font-mono mt-0.5"><?= esc($r['plate_number'] ?? 'N/A') ?></p>
                    </td>

                    <!-- Infraction Class -->
                    <td class="py-5">
                        <span class="px-2.5 py-0.5 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded text-[9px] font-bold uppercase tracking-wider">
                            <?= esc($r['problem_type'] ?? 'N/A') ?>
                        </span>
                    </td>

                    <!-- Operational Status -->
                    <td class="py-5">
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full mr-2 <?= ($r['status'] ?? '') === 'pending' ? 'bg-amber-400 shadow-[0_0_8px_#f59e0b]' : 'bg-emerald-400 shadow-[0_0_8px_#10b981]' ?>"></span>
                            <span class="text-xs font-semibold text-slate-200 uppercase tracking-wide"><?= esc($r['status'] ?? 'N/A') ?></span>
                        </div>
                    </td>

                    <!-- Interaction Gateway Links -->
                    <td class="py-5 text-right pr-4">
                        <a href="<?= base_url('admin/reports/view/'.$r['id']) ?>" 
                           class="text-slate-300 bg-[#0f172a] border border-slate-800 hover:border-cyan-400 hover:text-cyan-400 font-semibold px-3 py-2 rounded-md text-[10px] uppercase tracking-wider transition inline-block">
                            View Details
                        </a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="6" class="py-10 text-center text-slate-500 italic">No ecosystem complaint tickets currently logged.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>