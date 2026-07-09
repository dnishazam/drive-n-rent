<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div>
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8 border-b border-slate-800/60 pb-1">
        <div class="flex space-x-6">
            <?php foreach (['upcoming', 'on going', 'canceled'] as $tab): ?>
                <a href="<?= base_url('admin/bookings?type='.$tab) ?>"
                   class="pb-4 text-xs font-bold uppercase tracking-wider transition-all relative
                   <?= ($current_type == $tab)
                        ? 'text-cyan-400 font-extrabold border-b-2 border-cyan-400'
                        : 'text-slate-500 hover:text-slate-300' ?>">
                    <?= $tab ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="relative w-full md:w-auto mb-3 md:mb-0">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 text-xs">🔍</span>
            <input type="text" placeholder="Search reservations..."
                class="w-full md:w-64 pl-9 pr-4 py-2 bg-[#0f172a] border border-slate-800 rounded-lg text-xs text-slate-200 placeholder-slate-600 focus:border-cyan-400 focus:outline-none transition">
        </div>
    </div>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4 pl-2">No</th>
                    <th class="pb-4">Booking ID</th>
                    <th class="pb-4">Customer</th>
                    <th class="pb-4">Start Date</th>
                    <th class="pb-4">End Date</th>
                    <th class="pb-4">Vehicle Specs</th>
                    <th class="pb-4">Gross Total</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4 text-center">Action</th>
                </tr>
            </thead>

            <tbody class="text-xs divide-y divide-slate-800/30 text-slate-300">
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $i => $b): ?>
                        <tr class="hover:bg-slate-900/30 transition">
                            <td class="py-4 pl-2 text-slate-600 font-mono"><?= $i + 1 ?></td>

                            <td class="py-4 font-bold text-cyan-400 tracking-wide font-mono">
                                <?= 'BKG-' . str_pad($b['id'], 3, '0', STR_PAD_LEFT) ?>
                            </td>

                            <td class="py-4 text-white font-medium"><?= esc($b['customer_name']) ?></td>

                            <td class="py-4 font-mono text-slate-400">
                                <?= date('d M Y', strtotime($b['start_date'])) ?>
                            </td>

                            <td class="py-4 font-mono text-slate-400">
                                <?= date('d M Y', strtotime($b['end_date'])) ?>
                            </td>

                            <td class="py-4">
                                <span class="bg-[#0f172a] text-slate-300 border border-slate-800 px-2.5 py-1 rounded text-[10px] font-semibold tracking-wide inline-block">
                                    <?= esc($b['car_name']) ?> <span class="text-slate-500 font-mono font-normal">(<?= esc($b['plate_number']) ?>)</span>
                                </span>
                            </td>

                            <td class="py-4 font-bold text-white font-mono text-sm">
                                RM <?= number_format($b['total_price'], 2) ?>
                            </td>

                            <td class="py-4">
                                <?php
                                    switch ($b['status']) {
                                        case 'approved': $c='emerald'; $t='Approved'; break;
                                        case 'pending':  $c='amber'; $t='Pending'; break;
                                        case 'rejected': $c='rose'; $t='Rejected'; break;
                                        case 'cancelled':$c='rose'; $t='Cancelled'; break;
                                        case 'completed':$c='cyan'; $t='Completed'; break;
                                        default: $c='slate'; $t=ucfirst($b['status']);
                                    }
                                ?>
                                <span class="text-<?= $c ?>-400 bg-<?= $c ?>-500/10 border border-<?= $c ?>-500/20 px-2.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider">
                                    <?= $t ?>
                                </span>
                            </td>

                            <td class="py-4 text-center">
                                <?php if ($b['status'] === 'pending'): ?>
                                    <div class="flex justify-center items-center gap-1.5">
                                        <button onclick="openConfirmModal('Approve Booking', 'Are you sure you want to authorize this reservation?', '<?= base_url('admin/booking/update/'.$b['id'].'/approved') ?>', 'emerald')"
                                                class="w-7 h-7 flex items-center justify-center bg-emerald-500 hover:bg-emerald-600 text-slate-950 rounded transition text-xs font-bold focus:outline-none">
                                            <i class="fas fa-check"></i>
                                        </button>

                                        <button onclick="openConfirmModal('Reject Booking', 'Are you sure you want to reject this reservation request?', '<?= base_url('admin/booking/update/'.$b['id'].'/rejected') ?>', 'rose')"
                                                class="w-7 h-7 flex items-center justify-center bg-rose-500 hover:bg-rose-600 text-slate-950 rounded transition text-xs font-bold focus:outline-none">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <span class="text-slate-600 text-xs italic">Completed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="py-12 text-center text-slate-500 italic">
                            No active <?= $current_type ?> allocation nodes mapped inside this track.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="confirmModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
    <div class="bg-[#1e293b] rounded-xl border border-slate-800 shadow-2xl w-full max-w-sm p-6 text-center animate-fade-in">
        <h3 id="confirmTitle" class="text-md font-bold text-slate-100 uppercase tracking-wide mb-2"></h3>
        <p id="confirmMessage" class="text-xs text-slate-400 mb-6 leading-relaxed"></p>

        <div class="flex justify-end space-x-3">
            <button id="cancelBtn" onclick="closeConfirmModal()" class="flex-1 py-2.5 rounded-lg bg-[#0f172a] text-slate-400 border border-slate-800 hover:text-white transition text-xs font-semibold uppercase">
                Cancel
            </button>
            <a id="confirmActionBtn" href="#" class="flex-1 py-2.5 rounded-lg font-bold text-xs uppercase transition text-center flex items-center justify-center">
                Execute State
            </a>
        </div>
    </div>
</div>

<script>
function openConfirmModal(title, message, url, color) {
    document.getElementById('confirmTitle').innerText = title;
    document.getElementById('confirmMessage').innerText = message;

    const yesBtn = document.getElementById('confirmActionBtn');
    yesBtn.href = url;
    
    if (color === 'emerald') {
        yesBtn.className = "flex-1 py-2.5 rounded-lg bg-emerald-500 text-slate-950 font-bold text-xs uppercase hover:bg-emerald-600 transition";
    } else {
        yesBtn.className = "flex-1 py-2.5 rounded-lg bg-rose-500 text-slate-950 font-bold text-xs uppercase hover:bg-rose-600 transition";
    }

    const modal = document.getElementById('confirmModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    setTimeout(() => { document.getElementById('cancelBtn').focus(); }, 50);
}

function closeConfirmModal() {
    const modal = document.getElementById('confirmModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

<?= $this->endSection() ?>