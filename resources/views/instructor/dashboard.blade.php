@extends('layouts.instructor')

@section('title', 'Dashboard')

@section('content')

<div class="max-w-6xl mx-auto py-4">

    <div class="mb-6">
        <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-lg p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                        <span class="bg-gradient-to-br from-cyan-500 to-blue-500 p-2 rounded-xl shadow-lg shadow-cyan-500/20">
                            <i class="ti ti-school text-white text-xl"></i>
                        </span>
                        Welcome, {{ auth()->user()->full_name }}
                    </h2>
                    <p class="text-slate-600 mt-1">Upload notes and share them with your students.</p>
                </div>
                <div>
                    <a href="{{ route('instructor.notes.create') }}" class="bg-gradient-to-r from-cyan-600 to-blue-600 hover:shadow-lg hover:shadow-cyan-600/25 text-white px-5 py-2.5 rounded-xl transition flex items-center gap-2 text-sm font-medium">
                        <i class="ti ti-plus"></i> Upload Note
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md p-5 flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $stats['my_notes'] }}</p>
                <p class="text-xs text-slate-600 font-medium">My Notes</p>
            </div>
            <i class="ti ti-file-text text-cyan-400/60 text-3xl"></i>
        </div>
        <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md p-5 flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-emerald-600">{{ $stats['total_downloads'] }}</p>
                <p class="text-xs text-slate-600 font-medium">Total Downloads</p>
            </div>
            <i class="ti ti-download text-emerald-400/60 text-3xl"></i>
        </div>
        <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md p-5 flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-amber-600">{{ $stats['this_month'] }}</p>
                <p class="text-xs text-slate-600 font-medium">This Month</p>
            </div>
            <i class="ti ti-calendar text-amber-400/60 text-3xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl border-2 border-slate-200/80 shadow-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-slate-800 text-lg flex items-center gap-2">
                <i class="ti ti-clock text-cyan-500"></i> Recent Uploads
            </h3>
            <a href="{{ route('instructor.notes.index') }}" class="text-sm text-cyan-600 hover:text-cyan-700 font-medium">
                View All →
            </a>
        </div>

        @if($recentNotes->count() > 0)
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 text-xs uppercase tracking-wider border-b-2 border-slate-200">
                        <th class="pb-2 font-medium">Title</th>
                        <th class="pb-2 font-medium">Subject</th>
                        <th class="pb-2 font-medium">Type</th>
                        <th class="pb-2 font-medium">Downloads</th>
                        <th class="pb-2 font-medium text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($recentNotes as $note)
                        <tr class="hover:bg-cyan-50/50 transition">
                            <td class="py-3 pr-4 font-medium text-slate-800">{{ $note->title }}</td>
                            <td class="py-3 pr-4 text-slate-600">{{ $note->subject ?? '—' }}</td>
                            <td class="py-3 pr-4">
                                <span class="text-xs px-2 py-0.5 rounded-full uppercase font-medium" style="background: {{ $note->file_color }}20; color: {{ $note->file_color }};">
                                    {{ $note->file_type }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-slate-600">{{ $note->downloads }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('instructor.notes.edit', $note) }}" class="text-cyan-600 hover:text-cyan-700">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center py-12 text-slate-500">
                <i class="ti ti-file-text text-4xl mb-2 block text-cyan-400/30"></i>
                <p>No notes uploaded yet.</p>
                <a href="{{ route('instructor.notes.create') }}" class="text-cyan-600 hover:underline text-sm">Upload your first note →</a>
            </div>
        @endif
    </div>
</div>

@endsection