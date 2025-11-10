<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Daftar Hazard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">
  <div class="max-w-5xl mx-auto bg-white shadow rounded-2xl p-6">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-xl font-semibold">📌 Daftar Hazard</h1>
      <a href="{{ route('hazard.create') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-500">+ Lapor Hazard</a>
    </div>

    @if(session('success'))
      <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
      <table class="w-full table-auto border-collapse">
        <thead>
          <tr class="bg-slate-100 text-sm">
            <th class="border px-3 py-2 text-center">No.</th>
            <th class="border px-3 py-2 text-left">Hazard (Bahaya)</th>
            <th class="border px-3 py-2 text-left">Probability Accident</th>
            <th class="border px-3 py-2 text-center">Level</th>
            <th class="border px-3 py-2 text-left">Rekomendasi</th>
            <th class="border px-3 py-2 text-left">Pelapor</th>
            <th class="border px-3 py-2 text-center">Tanggal</th>
          </tr>
        </thead>
        <tbody class="text-sm">
          @forelse($hazards as $i => $h)
            <tr class="@if($i % 2 == 0) bg-white @else bg-slate-50 @endif">
              <td class="border px-3 py-2 text-center">{{ $i+1 }}</td>
              <td class="border px-3 py-2">{{ $h->hazard_title }}</td>
              <td class="border px-3 py-2">{{ Str::limit($h->probability_accident, 80) }}</td>
              <td class="border px-3 py-2 text-center">{{ $h->risk_level }}</td>
              <td class="border px-3 py-2">{{ Str::limit($h->recommendation, 80) }}</td>
              <td class="border px-3 py-2">{{ $h->employee->name ?? '-' }}</td>
              <td class="border px-3 py-2 text-center">{{ \Carbon\Carbon::parse($h->report_date)->format('Y-m-d') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="p-4 text-center text-gray-500">Belum ada laporan hazard.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
