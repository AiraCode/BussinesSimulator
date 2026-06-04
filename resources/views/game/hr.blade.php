@extends('layouts.game')

@section('title', 'Human Resources')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h2 class="text-xl font-bold text-white">Human Resources</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage departments, hire talent, and monitor workforce health.</p>
    </div>
    <button onclick="document.getElementById('hireModal').classList.remove('hidden')" class="bg-amber-600 hover:bg-amber-500 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">+ Hire Employee</button>
</div>

<!-- Hire Modal -->
<div id="hireModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-white mb-4">Hire New Employee</h3>
        <form method="POST" action="{{ route('game.hr.hire') }}">
            @csrf
            <div class="space-y-3">
                <div>
                    <label class="text-xs text-slate-400 block mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="text-xs text-slate-400 block mb-1">Role</label>
                    <select name="role" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                        <option value="Engineer">Engineer</option>
                        <option value="Marketing Manager">Marketing Manager</option>
                        <option value="Factory Worker">Factory Worker</option>
                        <option value="Financial Analyst">Financial Analyst</option>
                        <option value="HR Coordinator">HR Coordinator</option>
                        <option value="Sales Representative">Sales Representative</option>
                        <option value="R&D Scientist">R&D Scientist</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs text-slate-400 block mb-1">Monthly Salary ($)</label>
                    <input type="number" name="salary" value="5000" min="2000" max="50000" step="500" required class="w-full bg-slate-700 border border-slate-600 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>
            <div class="flex gap-3 mt-5">
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-500 text-white py-2 rounded-lg text-sm font-semibold transition">Hire</button>
                <button type="button" onclick="document.getElementById('hireModal').classList.add('hidden')" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg text-sm transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- HR Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Total Employees</p>
        <p class="text-2xl font-bold text-white">{{ $employees->count() }}</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Average Morale</p>
        @php $avgMorale = $employees->avg('morale') ?? 0; @endphp
        <p class="text-2xl font-bold {{ $avgMorale >= 70 ? 'text-green-400' : ($avgMorale > 40 ? 'text-amber-400' : 'text-red-400') }}">{{ number_format($avgMorale, 0) }}%</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Avg. Productivity</p>
        @php $avgProd = $employees->avg('productivity') ?? 0; @endphp
        <p class="text-2xl font-bold {{ $avgProd >= 70 ? 'text-green-400' : 'text-amber-400' }}">{{ number_format($avgProd, 0) }}%</p>
    </div>
    <div class="bg-slate-800 border border-slate-700/50 rounded-xl p-5">
        <p class="text-xs text-slate-500 font-medium mb-1">Monthly Payroll</p>
        <p class="text-2xl font-bold text-red-400 font-mono">${{ number_format($employees->sum('salary'), 0) }}</p>
    </div>
</div>

<!-- Departments -->
<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden mb-6">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Active Departments</h3>
    </div>
    <div class="p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse($departments as $dept)
            <div class="p-4 border border-slate-700/50 rounded-lg bg-slate-700/20 flex justify-between items-center">
                <div>
                    <h4 class="text-sm text-white font-semibold">{{ $dept->name }}</h4>
                    <p class="text-xs text-slate-500">Level {{ $dept->level }} &middot; Efficiency: {{ $dept->efficiency }}%</p>
                </div>
            </div>
            @empty
            <p class="text-slate-500 text-sm">No departments established yet.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Employee Roster -->
<div class="bg-slate-800 border border-slate-700/50 rounded-xl overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-700/50">
        <h3 class="text-sm font-semibold text-white">Employee Roster</h3>
    </div>
    <table class="w-full text-left text-sm">
        <thead class="border-b border-slate-700/50 text-xs text-slate-500">
            <tr>
                <th class="px-5 py-3 font-medium">Employee</th>
                <th class="px-5 py-3 font-medium">Salary</th>
                <th class="px-5 py-3 font-medium">Morale</th>
                <th class="px-5 py-3 font-medium">Productivity</th>
                <th class="px-5 py-3 font-medium">Burnout</th>
                <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700/30">
            @forelse($employees as $employee)
            <tr class="hover:bg-slate-700/20 transition">
                <td class="px-5 py-3">
                    <p class="text-white font-medium">{{ $employee->name }}</p>
                    <p class="text-xs text-slate-500">{{ $employee->role }}</p>
                </td>
                <td class="px-5 py-3 text-slate-300 font-mono text-sm">${{ number_format($employee->salary, 0) }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center">
                        <div class="w-16 h-1.5 bg-slate-700 rounded-full mr-2 overflow-hidden">
                            <div class="h-full rounded-full {{ $employee->morale >= 70 ? 'bg-green-500' : ($employee->morale > 40 ? 'bg-amber-500' : 'bg-red-500') }}" style="width: {{ $employee->morale }}%"></div>
                        </div>
                        <span class="text-xs text-slate-400">{{ $employee->morale }}%</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-slate-300 text-sm">{{ $employee->productivity }}%</td>
                <td class="px-5 py-3">
                    <span class="text-xs {{ $employee->burnout > 50 ? 'text-red-400' : ($employee->burnout > 25 ? 'text-amber-400' : 'text-green-400') }}">{{ $employee->burnout }}%</span>
                </td>
                <td class="px-5 py-3 text-right">
                    <form method="POST" action="{{ route('game.hr.fire', $employee->id) }}" onsubmit="return confirm('Fire {{ $employee->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs border border-red-500/30 text-red-400 px-3 py-1 rounded-lg hover:bg-red-500/10 transition">Dismiss</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-slate-500">No employees hired yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
