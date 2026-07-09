<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-widest mb-1">Financial Console</p>
            <h2 class="text-xl font-bold text-white uppercase tracking-wide">Manage Refunds</h2>
            <p class="text-xs text-slate-400 mt-1">Audit, process, and authorize claim adjustments or cancellation returns.</p>
        </div>
    </div>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4 pl-2">No</th>
                    <th class="pb-4">Refund ID</th>
                    <th class="pb-4">Renter User</th>
                    <th class="pb-4">Refundable Amount</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="text-xs divide-y divide-slate-800/40 text-slate-300">
                <?php if (!empty($refunds)): ?>
                    <?php foreach ($refunds as $i => $r): ?>
                        <tr class="hover:bg-slate-900/30 transition group">
                            <td class="py-4 pl-2 text-slate-600 font-mono"><?= $i + 1 ?></td>

                            <td class="py-4 font-bold text-cyan-400 tracking-wide font-mono">
                                <?= esc($r['refund_id_custom']) ?>
                            </td>

                            <td class="py-4 text-white font-medium">
                                <?= esc($r['renter_name'] ?? '—') ?>
                            </td>

                            <td class="py-4 font-bold text-white font-mono text-sm">
                                RM <?= number_format($r['refundable_amount'], 2) ?>
                            </td>

                            <td class="py-4">
                                <?php
                                    $statusClass = match ($r['status']) {
                                        'pending'   => 'text-amber-400 bg-amber-500/10 border-amber-500/20',
                                        'processed' => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
                                        'rejected'  => 'text-rose-400 bg-rose-500/10 border-rose-500/20',
                                        default     => 'text-slate-400 bg-slate-500/10 border-slate-500/20',
                                    };
                                ?>
                                <span class="font-bold border px-2.5 py-0.5 rounded text-[9px] uppercase tracking-wider <?= $statusClass ?>">
                                    <?= esc($r['status']) ?>
                                </span>
                            </td>

                            <td class="py-4 text-center">
                                <a href="<?= base_url('admin/refunds/view/' . $r['id']) ?>"
                                   class="text-slate-300 bg-[#0f172a] border border-slate-800 hover:border-cyan-400 hover:text-cyan-400 font-semibold px-3 py-1.5 rounded-md text-[10px] uppercase tracking-wider transition inline-block">
                                    View Link
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500 italic">
                            No refund requests currently logged in this operational sequence.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>