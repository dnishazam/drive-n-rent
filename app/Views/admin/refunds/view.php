<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex justify-between items-center border-b border-slate-800 pb-5">
        <div>
            <p class="text-[10px] font-mono font-bold text-cyan-400 uppercase tracking-widest mb-1">Adjustment Claims Desk</p>
            <h2 class="text-xl font-bold text-white uppercase tracking-wide">Refund Details Audit</h2>
        </div>
        <a href="<?= base_url('admin/refunds') ?>"
           class="bg-[#0f172a] text-slate-400 border border-slate-800 hover:text-white hover:border-slate-600 px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest transition">
            <i class="fas fa-arrow-left mr-1.5"></i> Back to Ledger
        </a>
    </div>

    <div class="bg-rose-500/5 border border-rose-500/20 text-rose-400 p-4 rounded-lg text-xs flex items-start gap-2.5 leading-relaxed">
        <span class="mt-0.5"><i class="fas fa-exclamation-triangle"></i></span>
        <div>
            This adjustment instance is linked directly to <strong class="text-white">Booking Instance: #<?= esc($refund['booking_id']) ?></strong>. 
            Ensure confirmation criteria have been fully evaluated prior to initializing the final state write.
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">
                Renter Information
            </h3>
            <p class="font-bold text-slate-200 text-base mb-2"><?= esc($refund['renter_name']) ?></p>
            <div class="space-y-1 text-xs text-slate-400">
                <p class="overflow-hidden text-ellipsis"><i class="far fa-envelope text-slate-600 mr-2"></i><?= esc($refund['renter_email']) ?></p>
            </div>
        </div>

        <div class="p-6 bg-[#0f172a] rounded-lg border border-slate-800/60 flex flex-col justify-between">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3">
                Booking Reference Ledger
            </h3>
            <div class="space-y-1.5 text-xs text-slate-300">
                <p><span class="text-slate-500 font-medium uppercase tracking-wider mr-1">Booking Link:</span> <span class="font-mono text-white font-semibold">#<?= esc($refund['booking_id']) ?></span></p>
                <p>
                    <span class="text-slate-500 font-medium uppercase tracking-wider mr-1">Remittance Base:</span> 
                    <span class="font-bold text-cyan-400 font-mono">RM <?= number_format($refund['total_price'], 2) ?></span>
                </p>
                <p class="flex items-center gap-1.5">
                    <span class="text-slate-500 font-medium uppercase tracking-wider">Current State:</span> 
                    <span class="capitalize text-white font-semibold"><?= esc($refund['status']) ?></span>
                </p>

                <?php if (!empty($refund['payment_proof'])): ?>
                    <p class="pt-2 flex items-center">
                        <span class="text-slate-500 font-medium uppercase tracking-wider mr-2">Linked Voucher:</span>
                        <a href="<?= base_url('uploads/payments/' . $refund['payment_proof']) ?>" target="_blank" class="text-cyan-400 font-semibold hover:underline flex items-center gap-1">
                            <i class="far fa-file-image"></i> View Document File
                        </a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <form id="refundForm" action="<?= base_url('admin/refunds/update/' . $refund['id']) ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label class="text-[10px] text-cyan-500 font-semibold tracking-wider uppercase mb-1.5 block">Alter Transaction State</label>
            <select name="status" class="w-full bg-[#0f172a] border border-slate-800 text-slate-200 rounded-lg p-3 text-sm focus:border-cyan-400 focus:outline-none cursor-pointer">
                <option value="pending" <?= $refund['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="processed" <?= $refund['status'] === 'processed' ? 'selected' : '' ?>>Processed</option>
                <option value="rejected" <?= $refund['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>

        <div>
            <label class="text-[10px] text-cyan-500 font-semibold tracking-wider uppercase mb-1.5 block">Console Administrator Audit Notes</label>
            <textarea name="admin_note" rows="4" placeholder="Enter administrative validation summaries or adjustment arguments..." class="w-full bg-[#0f172a] border border-slate-800 text-white rounded-lg p-3 text-sm focus:border-cyan-400 focus:outline-none custom-scrollbar transition"><?= esc($refund['admin_note']) ?></textarea>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="button" onclick="openModal()" class="bg-cyan-400 hover:bg-cyan-500 text-slate-900 font-bold py-3.5 px-6 rounded-lg text-xs uppercase tracking-wider shadow-lg shadow-cyan-500/10 transition focus:outline-none">
                Update Status Code
            </button>
            <a href="<?= base_url('admin/refunds') ?>" class="text-xs text-slate-400 font-semibold tracking-wide hover:text-white transition">
                Discard Changes
            </a>
        </div>
    </form>
</div>

<div id="confirmationModal" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="bg-[#1e293b] rounded-xl border border-slate-800 shadow-2xl p-6 max-w-sm w-full text-center">
        <div class="text-3xl text-cyan-400 mb-3"><i class="fas fa-history"></i></div>
        <h3 class="text-md font-bold text-slate-100 mb-2">Confirm Adjustment Matrix</h3>
        <p class="text-slate-400 text-xs mb-6 leading-relaxed">Are you confident in committing this refund transaction status modification to the primary system database layer?</p>
        <div class="flex space-x-3">
            <button onclick="closeModal()" class="flex-1 py-2.5 rounded-lg bg-[#0f172a] text-slate-400 border border-slate-800 hover:text-white transition text-xs font-semibold uppercase">Abort</button>
            <button onclick="submitForm()" class="flex-1 py-2.5 rounded-lg bg-cyan-400 text-slate-950 font-bold text-xs uppercase hover:bg-cyan-500 transition shadow-md shadow-cyan-500/10">Commit Write</button>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('confirmationModal');

function openModal() {
    modal.classList.remove('hidden');
}

function closeModal() {
    modal.classList.add('hidden');
}

function submitForm() {
    document.getElementById('refundForm').submit();
}

window.addEventListener('click', e => {
    if (e.target === modal) closeModal();
});
window.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
});
</script>

<?= $this->endSection() ?>