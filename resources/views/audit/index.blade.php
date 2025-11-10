<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Audit K3</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col items-center py-10">
  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-7xl">
    <h1 class="text-2xl font-bold text-slate-800 mb-6 text-center">📋 Daftar Audit K3</h1>

    <div class="flex justify-between items-center mb-4">
      <a href="{{ route('audit.create') }}" 
         class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition">
         + Tambah Audit
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full border border-slate-300 rounded-lg text-sm">
        <thead class="bg-slate-200 text-slate-800">
          <tr>
            <th class="border px-3 py-2">Kode Kriteria</th>
            <th class="border px-3 py-2">Deskripsi Temuan</th>
            <th class="border px-3 py-2">GAP / Temuan</th>
            <th class="border px-3 py-2">Akar Masalah</th>
            <th class="border px-3 py-2">Tindakan Perbaikan</th>
            <th class="border px-3 py-2">Pemilik Proses</th>
            <th class="border px-3 py-2">Batas Waktu</th>
            <th class="border px-3 py-2">Departemen</th>
            <th class="border px-3 py-2">Status</th>
            <th class="border px-3 py-2">Catatan</th>
          </tr>
        </thead>
        <tbody class="text-slate-700">
          @forelse($audits as $audit)
          <tr class="hover:bg-slate-50 transition">
            <td class="border px-3 py-2 text-center">{{ $audit->criteria_code ?? '-' }}</td>
            <td class="border px-3 py-2">{{ Str::limit($audit->finding_description, 40) }}</td>
            <td class="border px-3 py-2">{{ Str::limit($audit->gap_finding, 40) }}</td>
            <td class="border px-3 py-2">{{ Str::limit($audit->root_cause, 40) }}</td>
            <td class="border px-3 py-2">{{ Str::limit($audit->action_plan, 40) }}</td>
            <td class="border px-3 py-2 text-center">{{ $audit->process_owner ?? '-' }}</td>
            <td class="border px-3 py-2 text-center">{{ $audit->due_date ?? '-' }}</td>
            <td class="border px-3 py-2 text-center">{{ $audit->related_hazard ?? '-' }}</td>
            <td class="border px-3 py-2 text-center">
              <span class="px-2 py-1 rounded text-white 
                @if($audit->status === 'Closed') bg-green-600 
                @elseif($audit->status === 'In Progress') bg-yellow-500 
                @elseif($audit->status === 'Open') bg-blue-600 
                @else bg-gray-500 @endif">
                {{ $audit->status }}
              </span>
            </td>
            <td class="border px-3 py-2">{{ Str::limit($audit->remarks, 30) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center text-gray-500 py-4">Belum ada data audit.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
