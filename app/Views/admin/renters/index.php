<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div x-data="{ showDelete: false, deleteId: null }" @keydown.escape.window="showDelete = false" @keydown.enter.window="if(showDelete) $refs.noButton.click()">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h2 class="text-xl font-bold text-white uppercase tracking-wide">Renter Matrix</h2>
            <p class="text-xs text-slate-400 mt-1">Audit active driver accounts, system access levels, and rental authorizations.</p>
        </div>
        <div class="relative w-full sm:w-auto">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 text-xs">🔍</span>
            <input type="text" placeholder="Filter profiles..." class="w-full sm:w-64 pl-9 pr-4 py-2.5 bg-[#0f172a] border border-slate-800/80 rounded-lg text-sm text-slate-200 placeholder-slate-600 focus:border-cyan-400 focus:outline-none transition">
        </div>
    </div>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4 pl-2">No</th>
                    <th class="pb-4">Renter ID</th>
                    <th class="pb-4">Full Name</th>
                    <th class="pb-4">Ecosystem Status</th>
                    <th class="pb-4">Profile Ledger</th>
                    <th class="pb-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-slate-800/40 text-slate-300">
                <?php if(!empty($renters)): foreach ($renters as $index => $r): ?>
                <tr class="hover:bg-slate-900/30 transition group">
                    <td class="py-4 pl-2 text-slate-600 font-mono"><?= $index + 1 ?></td>
                    <td class="py-4 font-bold text-cyan-400 tracking-wide font-mono">REN<?= str_pad($r['id'], 2, '0', STR_PAD_LEFT) ?></td>
                    <td class="py-4 text-slate-200 font-medium"><?= esc($r['fullname']) ?></td>
                    <td class="py-4">
                        <span class="text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 rounded text-[9px] uppercase tracking-wider">Active</span>
                    </td>
                    <td class="py-4">
                        <a href="<?= base_url('admin/renters/view/'.$r['id']) ?>" class="text-slate-300 bg-[#0f172a] border border-slate-800 hover:border-cyan-400 hover:text-cyan-400 font-semibold px-3 py-1.5 rounded-md text-[10px] uppercase tracking-wider transition inline-block">View Details</a>
                    </td>
                    <td class="py-4 text-center">
                        <button @click="showDelete = true; deleteId = <?= $r['id'] ?>" class="text-slate-500 hover:text-rose-400 p-2 rounded-lg transition focus:outline-none hover:bg-rose-950/20">
                            <i class="far fa-trash-alt text-sm"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500 italic">No renter profile nodes currently active in database memory layers.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div x-show="showDelete" x-transition x-cloak x-ref="modal" class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4" style="display: none;">
        <div class="bg-[#1e293b] p-8 border border-slate-800 rounded-xl shadow-2xl max-w-sm w-full text-center">
            <div class="text-4xl text-rose-500 mb-4"><i class="fas fa-exclamation-triangle"></i></div>
            <p class="text-slate-200 font-medium text-sm mb-6 leading-relaxed">Are you absolutely sure you intend to delete this renter profile structure from the central ecosystem matrix?</p>
            <div class="flex space-x-3">
                <button x-ref="noButton" @click="showDelete = false" class="flex-1 py-3 bg-[#0f172a] text-slate-400 border border-slate-800 rounded-lg font-bold uppercase text-xs tracking-wider transition hover:text-white focus:outline-none">Cancel</button>
                <a :href="'<?= base_url('admin/renters/delete/') ?>' + deleteId" class="flex-1 py-3 bg-rose-500 text-slate-950 rounded-lg font-bold flex items-center justify-center uppercase text-xs tracking-wider transition hover:bg-rose-600 hover:text-white">Purge Profile</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>