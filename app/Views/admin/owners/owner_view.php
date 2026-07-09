<?= $this->extend('admin/layouts/layout') ?>

<?= $this->section('content') ?>

<div x-data="{ showEditModal: false }" @keydown.escape.window="showEditModal = false">

    <div class="py-2">
        <div class="max-w-5xl mx-auto space-y-6">

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-6">
                    <div class="relative">
                        <?php
                            $imgPath = 'uploads/profiles/' . ($user['profile_picture'] ?? '');
                            $src = (!empty($user['profile_picture']) && file_exists(FCPATH . $imgPath))
                                ? base_url($imgPath)
                                : base_url('uploads/profiles/default-user.png');
                        ?>
                        <img id="ownerProfileCard" src="<?= $src ?>" class="w-28 h-28 rounded-full border border-slate-800 shadow-inner object-cover bg-[#0f172a] p-1" alt="Profile Asset">
                        <span class="absolute bottom-1.5 right-1.5 block h-4 w-4 rounded-full bg-emerald-400 ring-2 ring-[#1e293b]"></span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex flex-col sm:flex-row items-center gap-2">
                            <h2 class="text-xl font-bold text-slate-100 uppercase tracking-wide">
                                <?= esc($user['fullname']) ?>
                            </h2>
                            <span class="text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 rounded text-[9px] uppercase tracking-wider">
                                Active Host
                            </span>
                        </div>

                        <p class="text-cyan-400 font-mono text-xs uppercase tracking-wider">
                            Owner ID: <?= esc($user['ownid']) ?>
                        </p>

                        <p class="text-slate-400 text-xs max-w-sm leading-relaxed pt-1">
                            <i class="fas fa-map-marker-alt mr-1.5 text-slate-500"></i> <?= esc($user['address'] ?? 'No terminal address assigned.') ?>
                        </p>
                    </div>
                </div>

                <div class="p-5 bg-[#0f172a] rounded-lg border border-slate-800/80 w-full md:w-72 flex flex-col justify-between">
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-3">
                        Verified Terminals
                    </p>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-xs text-slate-300 font-medium overflow-hidden text-ellipsis">
                            <span class="mr-2 text-slate-500"><i class="far fa-envelope"></i></span>
                            <?= esc($user['email']) ?>
                        </div>

                        <div class="flex items-center text-xs text-slate-300 font-medium">
                            <span class="mr-2 text-slate-500"><i class="fas fa-phone-alt"></i></span>
                            <?= esc($user['contact']) ?>
                        </div>
                    </div>

                    <button type="button" 
                            @click="showEditModal = true"
                            class="w-full bg-cyan-400 hover:bg-cyan-500 text-slate-900 font-bold py-2 rounded-lg text-[10px] uppercase tracking-widest transition focus:outline-none">
                        Modify Registry
                    </button>
                </div>
            </div>

            <div>
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-5">
                    Ecosystem Fleet Overview
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-5 bg-[#0f172a] rounded-lg border border-slate-800/60 text-center">
                        <p class="text-2xl font-black text-slate-100 font-mono">
                            <?= count($cars ?? []) ?>
                        </p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-1">
                            Provisioned Fleet Units
                        </p>
                    </div>

                    <div class="p-5 bg-[#0f172a] rounded-lg border border-slate-800/60 text-center">
                        <p class="text-xl font-black text-emerald-400 uppercase tracking-wide pt-1">Active</p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-1.5">
                            Account Authority
                        </p>
                    </div>

                    <div class="p-5 bg-[#0f172a] rounded-lg border border-slate-800/60 text-center">
                        <p class="text-xl font-black text-cyan-400 uppercase tracking-wide pt-1">Verified</p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mt-1.5">
                            Ledger Verification
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div x-show="showEditModal" 
         x-transition 
         x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        
        <div class="bg-[#1e293b] p-6 border border-slate-800 shadow-2xl rounded-xl max-w-md w-full"
             @click.away="showEditModal = false">
            
            <div class="pb-4 border-b border-slate-800 flex justify-between items-center mb-4">
                <h4 class="text-sm font-bold text-slate-100 uppercase tracking-wide">
                    Edit Host Profile Registry
                </h4>
                <button type="button" @click="showEditModal = false" class="text-slate-500 hover:text-white focus:outline-none text-xl">&times;</button>
            </div>

            <form action="<?= base_url('admin/owners/update/' . $user['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div class="p-4 bg-[#0f172a] rounded-lg border border-slate-800 flex items-center gap-4">
                    <div class="flex-1">
                        <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider mb-2 block">
                            Update Image Asset
                        </label>
                        <input type="file" id="profilePictureInput" name="profile_picture" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-bold file:uppercase file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 transition cursor-pointer" accept="image/*">
                    </div>
                    <div class="flex-shrink-0">
                        <img id="profilePicturePreview" src="<?= $src ?>" class="w-16 h-16 rounded-full border border-slate-800 object-cover bg-[#1e293b]">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider mb-1.5 block">Full Name</label>
                    <input type="text" name="fullname" value="<?= esc($user['fullname']) ?>" required class="w-full bg-[#0f172a] border border-slate-800 rounded-lg p-3 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none transition">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider mb-1.5 block">Contact Number</label>
                    <input type="text" name="contact" value="<?= esc($user['contact']) ?>" required class="w-full bg-[#0f172a] border border-slate-800 rounded-lg p-3 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none transition">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider mb-1.5 block">Terminal Address</label>
                    <textarea name="address" rows="2" class="w-full bg-[#0f172a] border border-slate-800 rounded-lg p-3 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none custom-scrollbar transition"><?= esc($user['address'] ?? '') ?></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showEditModal = false" class="py-2.5 px-4 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 rounded-lg text-xs font-semibold uppercase transition">Cancel</button>
                    <button type="submit" class="bg-cyan-400 hover:bg-cyan-500 text-slate-900 font-bold py-2.5 px-6 rounded-lg text-xs uppercase tracking-wider shadow-lg transition">
                        Commit Changes
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<script>
// Real-time Photo Stream Buffering Engine Actions
const profileInput = document.getElementById('profilePictureInput');
const profilePreview = document.getElementById('profilePicturePreview');
const profileCard = document.getElementById('ownerProfileCard');

if(profileInput) {
    profileInput.addEventListener('change', () => {
        const file = profileInput.files[0];
        if (file) {
            const url = URL.createObjectURL(file);
            if(profilePreview) profilePreview.src = url;
            if(profileCard) profileCard.src = url;
        }
    });
}
</script>

<?= $this->endSection() ?>