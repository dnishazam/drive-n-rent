<?= $this->extend('admin/layouts/layout') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto" x-data="{ editMode: false, showConfirm: false, showPasswordModal: false }">
    
    <div class="mb-4 space-y-2.5">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="p-4 bg-emerald-950/30 border border-emerald-500/20 text-emerald-400 rounded-lg text-xs font-medium shadow-md flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-500"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="p-4 bg-rose-950/30 border border-rose-500/20 text-rose-400 rounded-lg text-xs font-medium shadow-md flex items-center gap-2">
                <i class="fas fa-exclamation-circle text-rose-500"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
    </div>

    <form action="<?= base_url('admin/profile/update') ?>" method="POST" id="profileForm" enctype="multipart/form-data" autocomplete="off">
        <div class="bg-[#0f172a] rounded-lg overflow-hidden relative border border-slate-800/80 shadow-2xl">
            
            <div class="h-56 w-full bg-cover bg-center relative group" 
                 id="coverPreview"
                 style="background-image: url('<?= base_url('assets/img/' . ($admin['cover_photo'] ?? 'car2.jpg')) ?>');">
                
                <div x-show="editMode" class="absolute inset-0 bg-slate-950/50 backdrop-blur-xs flex items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition duration-300"
                     onclick="document.getElementById('coverInput').click()">
                    <span class="text-slate-900 text-xs font-bold bg-cyan-400 px-4 py-2 rounded-md shadow-md uppercase tracking-wider"><i class="fas fa-camera mr-1.5"></i> Change Cover</span>
                </div>
                <input type="file" name="cover_photo" id="coverInput" class="hidden" accept="image/*">
            </div>
            
            <div class="p-8 -mt-20 relative z-10">
                <div class="flex flex-col sm:flex-row items-center sm:items-end justify-between gap-4 mb-8">
                    <div class="relative group bg-[#0f172a] p-1 rounded-full border border-slate-800">
                        <img src="<?= base_url('uploads/'.($admin['image'] ?? 'default.png')) ?>" 
                             id="profilePreview"
                             class="w-36 h-36 rounded-full object-cover bg-slate-900 shadow-inner">
                        
                        <div x-show="editMode" class="absolute inset-0 bg-slate-950/40 rounded-full flex items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition"
                             onclick="document.getElementById('profileInput').click()">
                            <span class="text-white text-xl"><i class="fas fa-pencil-alt"></i></span>
                        </div>
                        <input type="file" name="image" id="profileInput" class="hidden" accept="image/*">
                    </div>

                    <button type="button" @click="editMode = !editMode" 
                            class="px-5 py-2 rounded-md text-xs font-bold tracking-wider transition uppercase shadow-md focus:outline-none"
                            :class="editMode ? 'bg-slate-800 text-slate-300 border border-slate-700' : 'bg-cyan-400 text-slate-900 hover:bg-cyan-500'">
                        <span x-text="editMode ? 'Cancel' : 'Edit Profile'"></span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider">Full User Name</label>
                        <input type="text" name="fullname" :disabled="!editMode" value="<?= esc($admin['fullname']) ?>" 
                               class="w-full mt-1.5 p-3 rounded-lg text-sm transition focus:outline-none focus:border-cyan-400 font-medium"
                               :class="editMode ? 'bg-[#1e293b] border border-slate-800 text-white' : 'bg-transparent border border-transparent text-slate-300 pointer-events-none p-0'">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider">Contact Stream Mappings</label>
                        <input type="text" name="contact" :disabled="!editMode" value="<?= esc($admin['contact']) ?>" 
                               class="w-full mt-1.5 p-3 rounded-lg text-sm transition focus:outline-none focus:border-cyan-400 font-mono font-medium"
                               :class="editMode ? 'bg-[#1e293b] border border-slate-800 text-white' : 'bg-transparent border border-transparent text-slate-300 pointer-events-none p-0'">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-[10px] font-bold text-cyan-500 uppercase tracking-wider">Operational Registry Address</label>
                        <textarea name="address" :disabled="!editMode" rows="2" 
                                  class="w-full mt-1.5 p-3 rounded-lg text-sm transition focus:outline-none focus:border-cyan-400 resize-none font-medium custom-scrollbar"
                                  :class="editMode ? 'bg-[#1e293b] border border-slate-800 text-white' : 'bg-transparent border border-transparent text-slate-300 pointer-events-none p-0'"><?= esc($admin['address'] ?? 'No configuration entry detected.') ?></textarea>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-slate-900/60 flex flex-wrap gap-3" x-show="editMode">
                    <button type="button" @click="showConfirm = true" class="py-2.5 px-6 bg-emerald-500 hover:bg-emerald-600 text-slate-950 rounded-lg text-xs font-bold tracking-wider uppercase transition">Save System Changes</button>
                    <button type="button" @click="showPasswordModal = true" class="py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 rounded-lg text-xs font-semibold tracking-wide uppercase transition">Change Password</button>
                </div>
            </div>
        </div>

        <div x-show="showConfirm" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
            <div class="bg-[#1e293b] p-6 border border-slate-800 rounded-xl shadow-2xl max-w-sm w-full text-center">
                <p class="text-slate-200 font-semibold text-sm mb-6">Commit these modifications to the structural master identity registries?</p>
                <div class="flex space-x-3">
                    <button type="button" @click="showConfirm = false" class="flex-1 py-2.5 bg-[#0f172a] text-slate-400 border border-slate-800 rounded-lg text-xs font-semibold uppercase hover:text-white transition">No</button>
                    <button type="submit" class="flex-1 py-2.5 bg-emerald-500 text-slate-950 font-bold rounded-lg text-xs uppercase hover:bg-emerald-600 transition">Yes, Write</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Realtime image pipeline buffers
    document.getElementById('profileInput').onchange = () => {
        const [file] = document.getElementById('profileInput').files;
        if (file) document.getElementById('profilePreview').src = URL.createObjectURL(file);
    }
    document.getElementById('coverInput').onchange = () => {
        const [file] = document.getElementById('coverInput').files;
        if (file) document.getElementById('coverPreview').style.backgroundImage = `url('${URL.createObjectURL(file)}')`;
    }
</script>

<?= $this->endSection() ?>