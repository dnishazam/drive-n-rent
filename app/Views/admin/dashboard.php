<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-[#0f172a] p-5 rounded-lg border border-slate-800/60 shadow-md">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Gross Revenue Summary</p>
        <h3 class="text-xl font-black text-cyan-400 font-mono">RM <?= number_format($totalRevenue, 2) ?></h3>
    </div>
    <div class="bg-[#0f172a] p-5 rounded-lg border border-slate-800/60 shadow-md">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Monthly Balance Cycle</p>
        <h3 class="text-xl font-black text-white font-mono">RM <?= number_format($monthlyRevenue, 2) ?></h3>
    </div>
    <div class="bg-[#0f172a] p-5 rounded-lg border border-slate-800/60 shadow-md">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Registered Fleet Hosts</p>
        <h3 class="text-xl font-bold text-slate-200 font-mono"><?= $totalOwners ?></h3>
    </div>
    <div class="bg-[#0f172a] p-5 rounded-lg border border-slate-800/60 shadow-md">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Authorized Renter Stack</p>
        <h3 class="text-xl font-bold text-slate-200 font-mono"><?= $totalRenters ?></h3>
    </div>
</div>

<div>
    <h3 class="text-sm font-bold text-white uppercase tracking-wider mb-6 pb-2 border-b border-slate-800/60">Recent Reservation Actions</h3>
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4">Booking ID</th>
                    <th class="pb-4">Renter Full Name</th>
                    <th class="pb-4">Start Window</th>
                    <th class="pb-4">End Window</th>
                    <th class="pb-4">Total Price</th>
                    <th class="pb-4">Workflow Status</th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-slate-800/30 text-slate-300">
                <?php if(!empty($recentBookings)): foreach ($recentBookings as $rb): ?>
                <tr class="hover:bg-slate-900/30 transition">
                    <td class="py-4 font-bold text-cyan-400 tracking-wide font-mono">BKG<?= str_pad($rb['id'], 3, '0', STR_PAD_LEFT) ?></td>
                    <td class="py-4 text-white font-medium"><?= esc($rb['customer_name']) ?></td>
                    <td class="py-4 font-mono text-slate-400"><?= date('d M y', strtotime($rb['start_date'])) ?></td>
                    <td class="py-4 font-mono text-slate-400"><?= date('d M y', strtotime($rb['end_date'])) ?></td>
                    <td class="py-4 font-bold text-white font-mono text-sm">RM <?= number_format($rb['total_price'], 2) ?></td>
                    <td class="py-4">
                        <span class="px-2.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider <?= $rb['status'] == 'approved' ? 'bg-emerald-500/10 border border-emerald-500/20 text-emerald-400' : 'bg-amber-500/10 border border-amber-500/20 text-amber-400' ?>">
                            <?= $rb['status'] == 'approved' ? 'Confirmed' : 'Pending' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500 italic">No operational reservation activities recorded in recent metrics.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>