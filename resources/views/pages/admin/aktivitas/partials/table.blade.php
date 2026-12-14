<section class="overflow-hidden rounded-xl border border-light-outline-variant bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[980px] text-left">
            <thead class="border-b border-light-outline-variant bg-slate-50/80">
                <tr class="font-label text-label-sm uppercase tracking-[0.05em] text-light-outline">
                    <th class="px-5 py-3.5">No.</th>
                    <th class="px-5 py-3.5">Pengguna</th>
                    <th class="px-5 py-3.5">Aktivitas</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Objek</th>
                    <th class="px-5 py-3.5">Waktu</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant font-body text-body-sm">
                @forelse($activities as $index => $activity)
                    @php
                        $categoryLabels = ['pengguna'=>'Pengguna','keuangan'=>'Keuangan','data_master'=>'Data Master','chatbot'=>'Chatbot'];
                        $categoryClasses = ['pengguna'=>'bg-sky-50 text-sky-700 ring-sky-200','keuangan'=>'bg-amber-50 text-amber-700 ring-amber-200','data_master'=>'bg-violet-50 text-violet-700 ring-violet-200','chatbot'=>'bg-emerald-50 text-emerald-700 ring-emerald-200'];
                    @endphp
                    <tr class="align-top transition hover:bg-slate-50/70">
                        <td class="px-5 py-4 text-slate-500">{{ $activities->firstItem() + $index }}</td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-light-on-surface">{{ $activity->user->name ?? 'Sistem' }}</p>
                            <p class="mt-0.5 text-xs text-light-outline">{{ $activity->user->email ?? '-' }}</p>
                        </td>
                        <td class="max-w-md px-5 py-4">
                            <p class="font-medium text-slate-800">{{ $activity->description }}</p>
                            <p class="mt-1 text-xs uppercase text-light-outline">{{ str_replace('_',' ', $activity->action) }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 font-label text-label-sm ring-1 {{ $categoryClasses[$activity->category] ?? 'bg-slate-100 text-slate-700 ring-slate-200' }}">{{ $categoryLabels[$activity->category] ?? ucfirst($activity->category) }}</span>
                        </td>
                        <td class="px-5 py-4 text-light-outline">{{ $activity->subject_type ? class_basename($activity->subject_type).' #'.$activity->subject_id : '-' }}</td>
                        <td class="px-5 py-4 text-light-outline"><p>{{ $activity->created_at?->format('d M Y') }}</p><p class="mt-0.5 text-xs">{{ $activity->created_at?->format('H:i:s') }}</p></td>
                        <td class="px-5 py-4 text-right">
                            <button type="button" onclick="openActivityDetail({{ $activity->id }})" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700" title="Lihat detail">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"/><circle cx="12" cy="12" r="2.25"/></svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-16 text-center"><p class="font-label text-title-md text-light-on-surface">Belum ada aktivitas tercatat</p><p class="mt-1 font-body text-body-sm text-light-outline">Aktivitas baru akan muncul setelah modul terkait digunakan.</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($activities->hasPages())
        <div class="border-t border-light-outline-variant px-5 py-4">{{ $activities->links() }}</div>
    @endif
</section>

<div id="activityDetailModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/40 p-4">
    <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4"><div><p class="font-headline text-title-lg text-slate-900">Detail Aktivitas</p><p class="text-sm text-slate-500">Informasi audit yang tersedia</p></div><button type="button" onclick="closeActivityDetail()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">&times;</button></div>
        <div id="activityDetailContent" class="space-y-3 p-5 text-sm text-slate-700"></div>
    </div>
</div>

<script>
async function openActivityDetail(id) {
    const modal = document.getElementById('activityDetailModal');
    const content = document.getElementById('activityDetailContent');
    content.innerHTML = '<p class="text-slate-500">Memuat detail...</p>'; modal.classList.remove('hidden'); modal.classList.add('flex');
    try {
        const response = await fetch(`{{ url('/admin/aktivitas/detail') }}/${id}`, {headers:{'Accept':'application/json'}});
        if (!response.ok) throw new Error('Gagal memuat detail');
        const data = await response.json();
        const metadata = data.metadata ? JSON.stringify(data.metadata, null, 2) : '-';
        content.innerHTML = `
            <div class="grid grid-cols-2 gap-3"><div class="rounded-lg bg-slate-50 p-3"><p class="text-xs text-slate-500">Pengguna</p><p class="mt-1 font-medium">${data.user}</p></div><div class="rounded-lg bg-slate-50 p-3"><p class="text-xs text-slate-500">Waktu</p><p class="mt-1 font-medium">${data.created_at}</p></div><div class="rounded-lg bg-slate-50 p-3"><p class="text-xs text-slate-500">Kategori</p><p class="mt-1 font-medium">${data.category}</p></div><div class="rounded-lg bg-slate-50 p-3"><p class="text-xs text-slate-500">Jenis Aktivitas</p><p class="mt-1 font-medium">${data.action}</p></div></div>
            <div class="rounded-lg border border-slate-200 p-3"><p class="text-xs text-slate-500">Deskripsi</p><p class="mt-1">${data.description}</p></div>
            <div class="grid grid-cols-2 gap-3"><div class="rounded-lg border border-slate-200 p-3"><p class="text-xs text-slate-500">Objek</p><p class="mt-1">${data.subject_type ? data.subject_type.split('\\\\').pop() : '-'} ${data.subject_id ? '#'+data.subject_id : ''}</p></div><div class="rounded-lg border border-slate-200 p-3"><p class="text-xs text-slate-500">Alamat IP</p><p class="mt-1">${data.ip_address || '-'}</p></div></div>
            ${metadata !== '-' ? `<div class="rounded-lg border border-slate-200 p-3"><p class="text-xs text-slate-500">Metadata Aman</p><pre class="mt-2 whitespace-pre-wrap text-xs">${metadata}</pre></div>` : ''}`;
    } catch (error) { content.innerHTML = `<p class="text-red-600">${error.message}</p>`; }
}
function closeActivityDetail(){const modal=document.getElementById('activityDetailModal');modal.classList.add('hidden');modal.classList.remove('flex');}
</script>
