<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex justify-between items-center border-b border-slate-800 pb-5">
        <div>
            <p class="text-[10px] font-mono font-bold text-cyan-400 uppercase tracking-widest mb-1">
                Transaction ID: #<?= esc($payment['payment_id']) ?>
            </p>
            <h2 class="text-xl font-bold text-white uppercase tracking-wide">
                Invoice Details Audit
            </h2>
        </div>

        <a href="<?= base_url('admin/payments') ?>"
           class="bg-[#0f172a] text-slate-400 border border-slate-800 hover:text-white hover:border-slate-600 px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest transition">
            <i class="fas fa-arrow-left mr-1.5"></i> Back to Ledger
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="p-4 bg-emerald-950/30 border border-emerald-500/20 text-emerald-400 rounded-lg text-xs font-medium shadow-md flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-500"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">

            <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60">
                <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-5">
                    Payment Statement
                </h3>

                <div class="grid grid-cols-2 gap-6 text-xs">
                    <div>
                        <p class="text-slate-500 font-bold uppercase tracking-wider">Gross Amount Transfer</p>
                        <p class="text-cyan-400 font-black text-xl font-mono mt-1">
                            RM <?= number_format($payment['total_price'], 2) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 font-bold uppercase tracking-wider mb-2">Verification Status</p>
                        <?php if ($payment['status'] === 'approved'): ?>
                            <span class="text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-1 rounded text-[9px] uppercase tracking-wider inline-block">
                                Approved
                            </span>
                        <?php elseif ($payment['status'] === 'pending'): ?>
                            <span class="text-amber-400 font-bold bg-amber-500/10 border border-amber-500/20 px-2.5 py-1 rounded text-[9px] uppercase tracking-wider inline-block">
                                Pending
                            </span>
                        <?php else: ?>
                            <span class="text-rose-400 font-bold bg-rose-500/10 border border-rose-500/20 px-2.5 py-1 rounded text-[9px] uppercase tracking-wider inline-block">
                                Rejected
                            </span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <p class="text-slate-500 font-bold uppercase tracking-wider">Dispatch Window Start</p>
                        <p class="font-bold text-slate-200 mt-1 font-mono">
                            <?= date('d M Y', strtotime($payment['start_date'])) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 font-bold uppercase tracking-wider">Dispatch Window Closing</p>
                        <p class="font-bold text-slate-200 mt-1 font-mono">
                            <?= date('d M Y', strtotime($payment['end_date'])) ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="space-y-2">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                    Gateway Remittance Proof Document
                </p>

                <?php if (!empty($payment['payment_proof'])): ?>
                    <div class="border border-slate-800 p-2 bg-[#0f172a] rounded-xl inline-block max-w-full">
                        <img src="<?= base_url('uploads/payments/' . $payment['payment_proof']) ?>" alt="Payment Proof Asset View" class="max-w-md w-full rounded-lg shadow-inner opacity-90 hover:opacity-100 transition">
                    </div>
                <?php else: ?>
                    <div class="bg-[#0f172a] text-slate-500 font-medium italic text-xs p-4 rounded-lg border border-slate-800/40">
                        <i class="fas fa-info-circle mr-2"></i>No payload voucher uploaded by sender endpoint.
                    </div>
                <?php endif; ?>
            </div>

            <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60">
                <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">
                    Assigned Fleet Asset
                </h3>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <p><span class="text-slate-500 font-medium uppercase tracking-wider mr-1">Vehicle Description:</span> <span class="text-slate-200 font-semibold"><?= esc($payment['car_name']) ?></span></p>
                    <p><span class="text-slate-500 font-medium uppercase tracking-wider mr-1">Class Segment:</span> <span class="text-slate-200 font-semibold"><?= esc($payment['car_brand']) ?></span></p>
                    <div class="col-span-2 mt-2">
                        <span class="text-cyan-400 font-mono font-bold bg-cyan-400/5 border border-cyan-400/20 px-3 py-1.5 rounded uppercase tracking-widest text-xs inline-block">
                            <?= esc($payment['plate_number']) ?>
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <div class="space-y-6">

            <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60">
                <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">
                    Renter Node Info
                </h3>

                <p class="font-bold text-slate-200 text-base mb-2"><?= esc($payment['renter_name']) ?></p>
                <div class="space-y-1 text-xs text-slate-400">
                    <p class="overflow-hidden text-ellipsis"><i class="far fa-envelope text-slate-600 mr-2"></i><?= esc($payment['renter_email']) ?></p>
                    <p><i class="fas fa-phone-alt text-slate-600 mr-2"></i><?= esc($payment['renter_contact']) ?></p>
                </div>
            </div>

            <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60">
                <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">
                    Fleet Host Node Info
                </h3>

                <p class="font-bold text-slate-200 text-base mb-2"><?= esc($payment['owner_name']) ?></p>
                <div class="space-y-1 text-xs text-slate-400">
                    <p class="overflow-hidden text-ellipsis"><i class="far fa-envelope text-slate-600 mr-2"></i><?= esc($payment['owner_email']) ?></p>
                    <p><i class="fas fa-phone-alt text-slate-600 mr-2"></i><?= esc($payment['owner_contact']) ?></p>
                </div>
            </div>

            <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60">
                <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">
                    Security Authorization
                </h3>

                <?php if ($payment['status'] === 'pending'): ?>
                    <div class="space-y-2.5">
                        <button onclick="openModal('approve')"
                                class="block w-full bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold py-3 rounded-lg text-xs uppercase tracking-wider text-center transition focus:outline-none shadow-lg shadow-emerald-500/5">
                            Authorize Settlement
                        </button>

                        <button onclick="openModal('reject')"
                                class="block w-full bg-rose-500 hover:bg-rose-600 text-slate-950 font-bold py-3 rounded-lg text-xs uppercase tracking-wider text-center transition focus:outline-none shadow-lg shadow-rose-500/5">
                            Void / Reject Receipt
                        </button>
                    </div>
                <?php else: ?>
                    <div class="w-full bg-slate-800/30 border border-slate-800 text-slate-500 font-bold py-3.5 rounded-lg text-xs uppercase tracking-wider text-center">
                        <i class="fas fa-lock mr-1.5 opacity-80"></i> Process Complete
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<div id="confirmationModal" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="bg-[#1e293b] rounded-xl border border-slate-800 shadow-2xl p-6 max-w-sm w-full text-center">
        <div class="text-3xl text-cyan-400 mb-3"><i class="fas fa-shield-alt"></i></div>
        <h3 class="text-md font-bold text-slate-100 mb-2" id="modalTitle">Confirm Ledger Entry</h3>
        <p class="text-slate-400 text-xs mb-6 leading-relaxed" id="modalMessage">Commit authorization code changes to deployment matrix?</p>
        <div class="flex space-x-3">
            <button onclick="closeModal()" class="flex-1 py-2.5 rounded-lg bg-[#0f172a] text-slate-400 border border-slate-800 hover:text-white transition text-xs font-semibold uppercase">Abort</button>
            <a href="#" id="modalConfirmBtn" class="flex-1 py-2.5 rounded-lg bg-cyan-400 text-slate-950 font-bold text-xs uppercase hover:bg-cyan-500 transition shadow-md shadow-cyan-500/10 text-center flex items-center justify-center">Commit Write</a>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('confirmationModal');

function openModal(action) {
    const message = document.getElementById('modalMessage');
    const confirmBtn = document.getElementById('modalConfirmBtn');

    if(action === 'approve') {
        message.textContent = 'Are you certain you want to authorize and clear this remittance payout invoice entry?';
        confirmBtn.href = '<?= base_url('admin/payments/approve/'.$payment['payment_id']) ?>';
    } else if(action === 'reject') {
        message.textContent = 'Void this settlement and send fallback transaction flags back to the client interface?';
        confirmBtn.href = '<?= base_url('admin/payments/reject/'.$payment['payment_id']) ?>';
    }

    modal.classList.remove('hidden');
}

function closeModal() {
    modal.classList.add('hidden');
}

window.addEventListener('click', function(e) {
    if(e.target === modal) closeModal();
});
window.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeModal();
});
</script>

<?= $this->endSection() ?>