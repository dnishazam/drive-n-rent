<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Drive N Rent | Admin') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- AlpineJS -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        /* --- Balanced Premium Resets (Soft Slate Foundations) --- */
        body { font-family: 'Poppins', sans-serif; background-color: #0f172a; color: #cbd5e1; }
        
        /* --- Elegant Navigation States --- */
        .sidebar-item { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); color: #94a3b8; font-weight: 500; border-radius: 6px; }
        .sidebar-item:hover { color: #22d3ee; background-color: rgba(34, 211, 238, 0.04); }
        .sidebar-active { background: linear-gradient(90deg, rgba(34, 211, 238, 0.1) 0%, rgba(30, 41, 59, 0) 100%) !important; color: #22d3ee !important; font-weight: 600; box-shadow: inset 3px 0 0 0 #22d3ee; border-radius: 0px 6px 6px 0px; }
        
        /* --- Smooth Custom Scrollbars --- */
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased">

<!-- Root Layout Wrapper -->
<div x-data="{ 
        openProfile: false, 
        openNotif: false, 
        showPasswordModal: false 
    }" class="flex min-h-screen relative">

    <!-- SIDEBAR NAVIGATION PANEL -->
    <aside class="w-72 bg-[#1e293b] p-6 flex flex-col fixed h-[calc(100vh-2rem)] top-4 left-4 z-50 shadow-2xl rounded-xl border border-slate-800/50">
        
        <!-- Brand Terminal Logo Section (Aligned precisely with index.php homepage) -->
        <div class="mb-10 px-4 text-left">
            <a href="<?= base_url('admin/dashboard') ?>" class="text-[24px] font-extrabold text-white uppercase tracking-wider block transition transform hover:scale-[1.01]">
                Drive <span class="text-cyan-400 drop-shadow-[0_0_10px_rgba(34,211,238,0.3)]">NRent</span>
            </a>
        </div>

        <!-- Scrollable Menu Track -->
        <nav class="space-y-1 flex-1 overflow-y-auto custom-scrollbar pr-1">
            <p class="text-[10px] font-bold text-cyan-500/80 uppercase mb-3 px-4 tracking-widest">Main Operations</p>
            
            <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/dashboard') ? 'sidebar-active' : '' ?>">
                <span class="mr-3.5 text-base text-slate-400"><i class="fas fa-chart-pie"></i></span> Dashboard Overview
            </a>
            
            <a href="<?= base_url('admin/bookings') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/bookings') ? 'sidebar-active' : '' ?>">
                <span class="mr-3.5 text-base text-slate-400"><i class="far fa-calendar-alt"></i></span> Rental Reservations
            </a>

            <a href="<?= base_url('admin/reports') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/reports') ? 'sidebar-active' : '' ?>">
                <span class="mr-3.5 text-base text-slate-400"><i class="far fa-file-alt"></i></span> Incident Tickets
            </a>

            <a href="<?= base_url('admin/payments') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/payments') ? 'sidebar-active' : '' ?>">
                <span class="mr-3.5 text-base text-slate-400"><i class="far fa-credit-card"></i></span> Payment Audits
            </a>

            <a href="<?= base_url('admin/refunds') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/refunds') ? 'sidebar-active' : '' ?>">
                <span class="mr-3.5 text-base text-slate-400"><i class="fas fa-history"></i></span> Payout Adjustments
            </a>

            <!-- Menu Divider Group -->
            <div class="pt-6 mt-4 border-t border-slate-800/60">
                <p class="text-[10px] font-bold text-cyan-500/80 uppercase mb-3 px-4 tracking-widest">Ecosystem Profiles</p>
                
                <a href="<?= base_url('admin/renters') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/renters') ? 'sidebar-active' : '' ?>">
                    <span class="mr-3.5 text-base text-slate-400"><i class="fas fa-users"></i></span> Renter Matrix
                </a>

                <a href="<?= base_url('admin/owners') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/owners') ? 'sidebar-active' : '' ?>">
                    <span class="mr-3.5 text-base text-slate-400"><i class="fas fa-car"></i></span> Fleet Host Profiles
                </a>

                <a href="<?= base_url('admin/profile') ?>" class="sidebar-item flex items-center px-4 py-3 text-sm mb-1 <?= (uri_string() == 'admin/profile') ? 'sidebar-active' : '' ?>">
                    <span class="mr-3.5 text-base text-slate-400"><i class="far fa-user-circle"></i></span> Admin Credentials
                </a>
            </div>
        </nav>
    </aside>

    <!-- CONTENT AND TOPBAR ROOT CONTAINER -->
    <div class="flex-1 flex flex-col ml-80 min-h-screen pr-4">

        <!-- CLEAN BLENDED TOP HEADER BAR -->
        <header class="h-20 bg-[#0f172a] flex justify-end items-center px-6 sticky top-0 z-40 backdrop-filter backdrop-blur-md bg-opacity-90">
            <div class="flex items-center space-x-5">

                <!-- Real-Time Actions Notification Engine -->
                <div class="relative" x-data="notificationDropdown()">
                    <button @click="toggle()" class="text-slate-400 hover:text-cyan-400 transition relative focus:outline-none p-2.5 rounded-lg bg-slate-800/40 border border-slate-800/60 hover:bg-slate-800/90">
                        <span class="text-sm flex items-center justify-center"><i class="far fa-bell"></i></span>
                        <span x-show="count > 0" class="absolute top-2 right-2 block h-2 w-2 rounded-full bg-rose-500 ring-2 ring-slate-800" x-cloak></span>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition x-cloak class="absolute right-0 mt-3 w-80 bg-[#1e293b] border border-slate-800 rounded-xl shadow-2xl py-3 z-50">
                        <div class="px-4 py-2 border-b border-slate-800/80 flex justify-between items-center">
                            <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-wider">Pending Approvals</p>
                        </div>
                        <div class="max-h-64 overflow-y-auto custom-scrollbar">
                            <template x-for="notif in notifications" :key="notif.id">
                                <a :href="`<?= base_url('admin/booking/update/') ?>${notif.id}/approved`" 
                                   class="block px-4 py-3 hover:bg-slate-900/40 border-b border-slate-800/40 transition">
                                    <p class="text-xs text-slate-200 font-medium" x-text="notif.customer_name + ' requested ' + notif.car_name"></p>
                                    <p class="text-[10px] text-slate-500 mt-1" x-text="new Date(notif.start_date).toLocaleDateString('en-MY', {day: 'numeric', month: 'short'})"></p>
                                </a>
                            </template>
                            <template x-if="notifications.length === 0">
                                <p class="px-4 py-4 text-slate-500 text-xs italic text-center">Ecosystem workflow schedule fully cleared.</p>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Admin Profile Card Node -->
                <div class="relative">
                    <button @click="openProfile = !openProfile" class="flex items-center space-x-3 focus:outline-none group bg-slate-800/30 pl-4 pr-2 py-1.5 border border-slate-800/40 rounded-xl hover:bg-slate-800/70 transition">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-200 tracking-wide group-hover:text-cyan-400 transition"><?= session()->get('fullname') ?? 'System Admin' ?></p>
                            <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest mt-0.5">Control Master</p>
                        </div>
                        <div class="w-9 h-9 rounded-lg border border-slate-700/60 group-hover:border-cyan-400 transition overflow-hidden bg-slate-900">
                            <?php 
                                $sessionImg = session()->get('image');
                                $profilePic = ($sessionImg) ? base_url('uploads/'.$sessionImg) : base_url('assets/img/default-admin.png');
                            ?>
                            <img src="<?= $profilePic ?>" class="w-full h-full object-cover">
                        </div>
                    </button>

                    <!-- Profile Context Dropdown Overlay -->
                    <div x-show="openProfile" @click.away="openProfile = false" x-transition x-cloak class="absolute right-0 mt-3 w-56 bg-[#1e293b] border border-slate-800 rounded-xl shadow-2xl py-2 z-50 overflow-hidden">
                        <a href="<?= base_url('admin/profile') ?>" class="flex items-center px-4 py-2.5 text-xs text-slate-300 hover:bg-slate-900/40 hover:text-cyan-400 transition">
                            <i class="far fa-user mr-3 text-sm text-slate-500"></i> My Identity Card
                        </a>
                        <button type="button" @click="showPasswordModal = true; openProfile = false" 
                                class="flex items-center px-4 py-2.5 text-xs text-slate-300 hover:bg-slate-900/40 hover:text-cyan-400 transition w-full text-left focus:outline-none">
                            <i class="fas fa-shield-alt mr-3 text-sm text-slate-500"></i> Reset Master Access
                        </button>
                        <div class="my-1 border-t border-slate-800"></div>
                        <a href="<?= base_url('logout') ?>" class="flex items-center px-4 py-2.5 text-xs text-rose-400 hover:bg-rose-950/20 hover:text-rose-400 font-semibold transition">
                            <i class="fas fa-sign-out-alt mr-3 text-sm"></i> Terminal Shutdown
                        </a>
                    </div>
                </div>

            </div>
        </header>

        <!-- CENTRAL CONTENT WORKSPACE CONTAINER -->
        <main class="p-4 flex-1">
            <!-- Flash Notification Messaging Pipeline -->
            <div class="mb-4 space-y-2.5">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="p-4 bg-emerald-950/30 border border-emerald-500/20 text-emerald-400 rounded-xl text-xs font-medium shadow-md flex items-center gap-2">
                        <i class="fas fa-check-circle text-emerald-500"></i> <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="p-4 bg-rose-950/30 border border-rose-500/20 text-rose-400 rounded-xl text-xs font-medium shadow-md flex items-center gap-2">
                        <i class="fas fa-exclamation-circle text-rose-500"></i> <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Main Page View Target Destination -->
            <div class="bg-[#1e293b] rounded-xl border border-slate-800/60 shadow-xl p-6 sm:p-8 min-h-[calc(100vh-13rem)]">
                <?= $this->renderSection('content') ?>
            </div>
        </main>

        <!-- FOOTER LAYER -->
        <footer class="py-6 text-center text-slate-500 text-[11px]">
            <p>&copy; <?= date('Y') ?> <span class="font-semibold text-slate-400">Drive N Rent Enterprise</span>. Systems fully secure and operational.</p>
        </footer>
    </div>

    <!-- SECURITY PASSWORD UPDATE POPUP MODAL -->
    <div x-show="showPasswordModal" x-cloak x-data="{ confirmChange: false }" class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <div class="bg-[#1e293b] p-8 border border-slate-800 rounded-xl shadow-2xl max-w-sm w-full relative">
            <button @click="showPasswordModal = false; confirmChange = false" class="absolute top-4 right-4 text-slate-500 hover:text-white transition focus:outline-none text-lg">&times;</button>
            
            <h3 class="text-md font-bold text-slate-100 mb-6 text-center uppercase tracking-wide border-b border-slate-800 pb-3">Update Identity Pass</h3>
            
            <form x-show="!confirmChange" action="<?= base_url('admin/profile/change-password') ?>" method="POST" id="passwordForm" class="space-y-4">
                <div>
                    <label class="text-[10px] text-cyan-500 font-semibold tracking-wider uppercase">Current Access Key</label>
                    <input type="password" name="current_password" placeholder="••••••••" class="w-full mt-1.5 p-3 bg-[#0f172a] border border-slate-800 text-white rounded-lg text-sm focus:border-cyan-400 focus:outline-none transition" required>
                </div>
                <div>
                    <label class="text-[10px] text-cyan-500 font-semibold tracking-wider uppercase">New Cipher Payload</label>
                    <input type="password" name="new_password" placeholder="••••••••" class="w-full mt-1.5 p-3 bg-[#0f172a] border border-slate-800 text-white rounded-lg text-sm focus:border-cyan-400 focus:outline-none transition" required>
                </div>
                <div>
                    <label class="text-[10px] text-cyan-500 font-semibold tracking-wider uppercase">Verify Cipher Payload</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" class="w-full mt-1.5 p-3 bg-[#0f172a] border border-slate-800 text-white rounded-lg text-sm focus:border-cyan-400 focus:outline-none transition" required>
                </div>
                
                <button type="button" @click="confirmChange = true" class="w-full py-3.5 bg-cyan-400 hover:bg-cyan-500 text-slate-900 rounded-lg font-bold text-xs tracking-wider transition uppercase mt-4 shadow-lg shadow-cyan-500/10">
                    Commit Changes
                </button>
            </form>

            <!-- Final Confirmation Action Screen -->
            <div class="text-center py-4" x-show="confirmChange" x-transition x-cloak>
                <div class="text-4xl text-cyan-400 mb-3"><i class="fas fa-fingerprint"></i></div>
                <p class="text-slate-200 font-medium text-sm mb-6 px-4">Authorize modifications to administrative authentication layers?</p>
                <div class="flex space-x-3">
                    <button type="button" @click="confirmChange = false" class="flex-1 py-2.5 bg-slate-800 text-slate-400 border border-slate-700/60 rounded-lg text-xs font-semibold uppercase hover:text-white transition">Abort</button>
                    <button type="button" @click="document.getElementById('passwordForm').submit()" class="flex-1 py-2.5 bg-emerald-500 text-slate-950 font-bold rounded-lg text-xs uppercase hover:bg-emerald-600 transition">Write Vault</button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Polling Sync Engine Pipeline Initialization -->
<script>
function notificationDropdown() {
    return {
        open: false,
        notifications: [],
        count: 0,
        toggle() {
            this.open = !this.open;
            if (this.open) this.fetch();
        },
        fetch() {
            fetch('<?= base_url('admin/notifications') ?>')
                .then(res => res.json())
                .then(data => {
                    this.notifications = data;
                    this.count = data.length;
                })
                .catch(err => console.log("Ecosystem metric stream disconnected."));
        },
        init() {
            this.fetch();
            // 10-Second Polling Loop Interval Definition
            setInterval(() => { this.fetch(); }, 10000);
        }
    }
}
</script>

</body>
</html>