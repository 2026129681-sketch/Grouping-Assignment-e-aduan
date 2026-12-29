@extends('layouts.portal')
@section('title', 'Pengguna & Juruteknik')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE E: USERS & TECHNICIANS -->
            <section class="space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold">Direktori Pengguna &amp; Unit Teknikal UiTM</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-7 bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-x-auto">
                        <table class="w-full text-left text-xs min-w-[480px]">
                            <thead class="border-b border-slate-200 dark:border-slate-800 text-[10px] uppercase text-slate-400">
                                <tr>
                                    <th class="py-3 px-4">No. Matrik / Staf</th>
                                    <th class="py-3 px-4">Nama Penuh</th>
                                    <th class="py-3 px-4">Peranan</th>
                                    <th class="py-3 px-4">No. Telefon</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach ($users as $u)
                                    <tr>
                                        <td class="py-3 px-4 font-mono font-bold text-purple-700">{{ $u->matric_no }}</td>
                                        <td class="py-3 px-4 font-bold">{{ $u->name }}
                                            @unless ($u->is_approved)
                                                <div class="mt-1 flex items-center gap-2">
                                                    <span class="text-amber-600">Menunggu</span>
                                                <form method="POST" action="{{ route('admin.users.approve', $u) }}">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="px-2 py-1 rounded-lg text-white font-bold bg-emerald-600">Lulus</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.users.reject', $u) }}">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="px-2 py-1 rounded-lg text-white font-bold bg-red-600">Tolak</button>
                                                </form>
                                                </div>
                                            @endunless
                                        </td>
                                        <td class="py-3 px-4 uppercase text-[10px] font-extrabold">{{ $u->role }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $u->phone }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="lg:col-span-5 bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-2.5 text-xs">
                        <h3 class="font-extrabold text-xs uppercase text-slate-400">Unit Juruteknik Fasiliti UiTM</h3>
                        @foreach ($units as $t)
                            <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                                <div>
                                    <p class="font-extrabold">{{ $t->technician_name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $t->name }} &bull; {{ $t->technician_phone }}</p>
                                </div>
                                <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600">{{ $t->duty_status }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 p-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @csrf
                    <h3 class="sm:col-span-2 font-extrabold uppercase text-slate-400">Tambah Admin</h3>
                    @if ($errors->any())
                        <p class="sm:col-span-2 text-red-600 font-bold">{{ $errors->first() }}</p>
                    @endif
                    <input name="matric_no" type="text" value="{{ old('matric_no') }}" placeholder="No. Staf (cth: ADM002)" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                    <input name="name" type="text" value="{{ old('name') }}" placeholder="Nama Penuh" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                    <input name="email" type="email" value="{{ old('email') }}" placeholder="Emel" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                    <input name="phone" type="tel" value="{{ old('phone') }}" placeholder="No. Telefon" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                    <input name="password" type="password" value="" placeholder="Kata Laluan (min. 8)" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                    <input name="password_confirmation" type="password" value="" placeholder="Sahkan Kata Laluan" required class="w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                    <select name="unit_id" class="sm:col-span-2 w-full px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Ketua Admin (semua unit)</option>
                        @foreach ($units as $t)
                            <option value="{{ $t->id }}" @selected(old('unit_id') == $t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="sm:col-span-2 py-2.5 rounded-xl bg-purple-700 text-white font-extrabold">Tambah Akaun Admin</button>
                </form>
            </section>
</main>
</div>
@include('partials.modals')
@endsection
