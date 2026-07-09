<?= $this->extend('admin/layouts/layout') ?>

<?= $this->section('content') ?>

<div x-data="{ showDelete: false, deleteId: null }" @keydown.escape.window="showDelete = false" @keydown.enter.window="if(showDelete) $refs.noButton.click()">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-6 p-4 bg-emerald-950/30 border border-emerald-500/20 text-emerald-400 rounded-xl flex justify-between items-center text-xs font-medium shadow-md">
            <span><i class="fas fa-check-circle mr-2"></i> Record successfully deleted from deployment registry.</span>
        </div>
    <?php endif; ?>

    <!-- Header Operations Deck -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h2 class="text-xl font-bold text-slate-100 uppercase tracking-wide">Manage Fleet Hosts</h2>
            <p class="text-xs text-slate-400 mt-1">Audit, analyze, and manage car owner profile registries.</p>
        </div>
        <div class="relative w-full sm:w-auto">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 text-xs">🔍</span>
            <input type="text" placeholder="Filter profiles..." class="w-full sm:w-64 pl-9 pr-4 py-2.5 bg-[#0f172a] border border-slate-800/80 rounded-lg text-sm text-slate-200 placeholder-slate-600 focus:border-cyan-400 focus:outline-none transition">
        </div>
    </div>

    <!-- Data Terminal Table Grid -->
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                    <th class="pb-4 pl-2">No</th>
                    <th class="pb-4">Owner ID</th>
                    <th class="pb-4">Full Name</th>
                    <th class="pb-4">Ecosystem Status</th>
                    <th class="pb-4">Profile Ledger</th>
                    <th class="pb-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-gray-800/40 text-slate-300">
                <?php if(!empty($owners)): foreach ($owners as $index => $o): ?>
                <tr class="hover:bg-slate-900/30 transition group">
                    <td class="py-4 pl-2 text-slate-600 font-mono"><?= $index + 1 ?></td>
                    <td class="py-4 font-bold text-cyan-400 tracking-wide"><?= esc($o['ownid']) ?></td>
                    <td class="py-4 text-slate-200 font-medium"><?= esc($o['fullname']) ?></td>
                    <td class="py-4">
                        <span class="text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2.5 py-0.5 rounded text-[9px] uppercase tracking-wider">ACTIVE</span>
                    </td>
                    <td class="py-4">
                        <a href="<?= base_url('admin/owners/view/'.$o['id']) ?>" class="text-slate-300 bg-[#0f172a] border border-slate-800 hover:border-cyan-400 hover:text-cyan-400 font-semibold px-3 py-1.5 rounded-md text-[10px] uppercase tracking-wider transition inline-block">View Details</a>
                    </td>
                    <td class="py-4 text-center">
                        <button @click="showDelete = true; deleteId = <?= $o['id'] ?>" class="text-slate-500 hover:text-rose-400 p-2 rounded-lg transition focus:outline-none hover:bg-rose-950/20">
                            <i class="far fa-trash-alt text-sm"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500 italic">No fleet host profiles currently recorded in the framework.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Redesigned Safe Delete Confirmation Modal Overlay -->
    <div x-show="showDelete" x-transition x-cloak x-ref="modal" x-init="$watch('showDelete', value => { if(value) $refs.noButton.focus() })" class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4" style="display: none;">
        <div class="bg-[#1e293b] p-8 border border-slate-800 rounded-xl shadow-2xl max-w-sm w-full text-center">
            <div class="text-4xl text-rose-500 mb-4"><i class="fas fa-exclamation-triangle"></i></div>
            <p class="text-slate-200 font-medium text-sm mb-6 leading-relaxed">
                Are you certain you want to purge this car owner profile from the ecosystem records?
            </p>
            <div class="flex space-x-3">
                <button x-ref="noButton" @click="showDelete = false" class="flex-1 py-3 bg-[#0f172a] text-slate-400 border border-slate-800 rounded-lg font-bold uppercase text-xs tracking-wider transition hover:text-white focus:outline-none">
                    Cancel
                </button>
                <a :href="'<?= base_url('admin/owners/delete/') ?>' + deleteId" class="flex-1 py-3 bg-rose-500 text-slate-950 rounded-lg font-bold flex items-center justify-center uppercase text-xs tracking-wider transition hover:bg-rose-600 hover:text-white">
                    Purge Record
                </a>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>