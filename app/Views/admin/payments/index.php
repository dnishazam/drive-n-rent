<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-widest mb-1">Financial Console</p>
            <h2 class="text-xl font-bold text-white uppercase tracking-wide">Manage Payments</h2>
            <p class="text-xs text-slate-400 mt-1">Monitor, review, and authorize rental transaction logs across the platform.</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-6 p-4 bg-emerald-950/30 border border-emerald-500/20 text-emerald-400 rounded-lg text-xs font-medium shadow-md flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-500"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4 pl-2">No</th>
                    <th class="pb-4">Payment ID</th>
                    <th class="pb-4">Renter Info</th>
                    <th class="pb-4">Car Allocated</th>
                    <th class="pb-4">Amount</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="text-xs divide-y divide-slate-800/40 text-slate-300">
                <?php if (!empty($payments)): ?>
                    <?php foreach ($payments as $index => $p): ?>
                        <tr class="hover:bg-slate-900/30 transition group">
                            
                            <td class="py-4 pl-2 text-slate-600 font-mono">
                                <?= $index + 1 ?>
                            </td>

                            <td class="py-4 font-bold text-cyan-400 tracking-wide font-mono">
                                #<?= esc($p['payment_id']) ?>
                            </td>

                            <td class="py-4 text-slate-200">
                                <p class="font-semibold text-white"><?= esc($p['renter_name']) ?></p>
                                <p class="text-[11px] text-slate-500 mt-0.5"><i class="fas fa-phone-alt scale-75 mr-1 text-slate-600"></i><?= esc($p['renter_contact']) ?></p>
                            </td>

                            <td class="py-4 text-slate-200">
                                <p class="font-semibold text-white"><?= esc($p['car_name']) ?></p>
                                <p class="text-[11px] text-slate-500 mt-0.5 font-mono"><i class="fas fa-id-card-alt scale-75 mr-1 text-slate-600"></i><?= esc($p['plate_number']) ?></p>
                            </td>

                            <td class="py-4 font-bold text-white font-mono text-sm">
                                RM <?= number_format($p['total_price'], 2) ?>
                            </td>

                            <td class="py-4">
                                <?php if ($p['status'] === 'approved'): ?>
                                    <span class="text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 rounded text-[9px] uppercase tracking-wider">
                                        Approved
                                    </span>
                                <?php elseif ($p['status'] === 'pending'): ?>
                                    <span class="text-amber-400 font-bold bg-amber-500/10 border border-amber-500/20 px-2.5 py-0.5 rounded text-[9px] uppercase tracking-wider">
                                        Pending
                                    </span>
                                <?php else: ?>
                                    <span class="text-rose-400 font-bold bg-rose-500/10 border border-rose-500/20 px-2.5 py-0.5 rounded text-[9px] uppercase tracking-wider">
                                        Rejected
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="py-4 text-center">
                                <a href="<?= base_url('admin/payments/view/'.$p['payment_id']) ?>"
                                   class="text-slate-300 bg-[#0f172a] border border-slate-800 hover:border-cyan-400 hover:text-cyan-400 font-semibold px-3 py-1.5 rounded-md text-[10px] uppercase tracking-wider transition inline-block">
                                    View Link
                                </a>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-500 italic">
                            No payment records logged in this operational sequence.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>