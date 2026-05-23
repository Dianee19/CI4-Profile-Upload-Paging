<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
    </style>
</head>
<body class="bg-slate-50 p-6 md:p-12 min-h-screen">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 h-fit">
            <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Create Profile
            </h2>
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl mb-6 text-sm border border-emerald-100 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('errors')): ?>
                <div class="bg-rose-50 text-rose-700 p-4 rounded-xl mb-6 text-sm border border-rose-100 space-y-1">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <?= $error ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('profile/upload') ?>" method="post" enctype="multipart/form-data" class="space-y-5">
                <?= csrf_field() ?>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                    <input type="text" name="name" value="<?= old('name') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-sm transition-all" placeholder="e.g. John Doe" required>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Avatar / Photo</label>
                    <input type="file" name="avatar" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:transition-all cursor-pointer" required>
                </div>
                
                <button type="submit" class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-bold hover:bg-slate-800 shadow-sm transition-all text-sm mt-2">Upload Profile</button>
            </form>
        </div>

        <div class="md:col-span-2 bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Registered Users
                </h2>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-slate-400 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                                <th class="pb-4 w-20">Avatar</th>
                                <th class="pb-4">User Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if(!empty($users)): ?>
                                <?php foreach($users as $user): ?>
                                <tr class="hover:bg-slate-50/50 transition-all">
                                    <td class="py-4">
                                        <img src="<?= base_url('uploads/' . $user['avatar']) ?>" class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm" alt="User profile token">
                                    </td>
                                    <td class="py-4">
                                        <p class="font-bold text-slate-800 text-sm"><?= esc($user['name']) ?></p>
                                        <p class="text-xs text-slate-400">Database Entry ID: #<?= $user['id'] ?></p>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="py-8 text-center text-sm text-slate-400">No active profile directories records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-center">
                <div class="[&_ul]:flex [&_ul]:gap-2 [&_li]:inline-block [&_a]:px-4 [&_a]:py-2 [&_a]:bg-slate-50 [&_a]:border [&_a]:border-slate-200 [&_a]:rounded-xl [&_a]:text-xs [&_a]:font-bold [&_a]:text-slate-600 [&_a]:transition-all hover:[&_a]:bg-blue-50 hover:[&_a]:text-blue-600 hover:[&_a]:border-blue-200 [&_span]:px-4 [&_span]:py-2 [&_span]:bg-blue-600 [&_span]:text-white [&_span]:rounded-xl [&_span]:text-xs [&_span]:font-bold [&_span]:shadow-sm">
                    <?= $pager->links() ?>
                </div>
            </div>

        </div>
    </div>
</body>
</html>