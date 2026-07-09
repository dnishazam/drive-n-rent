<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h2 class="text-xl font-bold text-white uppercase tracking-wide">Fleet Deployment Console</h2>
        <p class="text-xs text-slate-400 mt-1">Provision, update, or remove operational luxury vehicle profiles inside the system.</p>
    </div>
    <a href="<?= base_url('admin/cars/create') ?>"
       class="bg-cyan-400 hover:bg-cyan-500 text-slate-900 font-bold py-2.5 px-4 rounded-lg text-xs uppercase tracking-wider shadow-lg shadow-cyan-500/10 transition">
       + Add System Asset
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if(!empty($cars)): foreach ($cars as $car): ?>
        <div class="bg-[#0f172a] border border-slate-800/80 p-5 rounded-lg flex flex-col justify-between hover:border-cyan-500/40 transition shadow-md group">
            <div>
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-white text-base group-hover:text-cyan-400 transition uppercase tracking-wide"><?= esc($car['name']) ?></h3>
                    <span class="text-[9px] font-bold text-cyan-500 bg-cyan-500/5 border border-cyan-500/10 px-2 py-0.5 rounded tracking-wider uppercase"><?= esc($car['type']) ?></span>
                </div>
                <p class="font-mono text-slate-400 font-medium text-xs mt-1">Rate: <span class="text-white font-bold">RM <?= esc($car['price']) ?></span> / day</p>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-800/60 flex justify-end gap-4 text-xs font-semibold">
                <a href="<?= base_url('admin/cars/edit/'.$car['id']) ?>" class="text-slate-400 hover:text-cyan-400 transition flex items-center gap-1.5"><i class="far fa-edit"></i> Modify</a>
                <a href="<?= base_url('admin/cars/delete/'.$car['id']) ?>" class="text-slate-500 hover:text-rose-400 transition flex items-center gap-1.5"
                   onclick="return confirm('Purge this operational vehicle profile completely?')">
                   <i class="far fa-trash-alt"></i> Delete
                </a>
            </div>
        </div>
    <?php endforeach; else: ?>
        <div class="col-span-full py-12 text-center text-slate-500 italic">No operational units are currently provisioned in backend repositories.</div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>