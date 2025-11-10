<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Lapor Hazard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex justify-center items-start p-8">
  <div class="bg-white shadow rounded-2xl p-6 w-full max-w-2xl">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold">Form Laporan Hazard</h2>
      <a href="{{ route('hazard.index') }}" class="text-sm text-slate-600 underline">← Kembali</a>
    </div>

    @if ($errors->any())
      <div class="mb-4 p-3 bg-red-50 text-red-700 rounded">
        <ul class="list-disc pl-5">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('hazard.store') }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label class="block text-sm font-medium">Pelapor (karyawan)</label>
        <select name="employee_id" class="w-full border rounded px-3 py-2" required>
          <option value="">-- Pilih Pelapor --</option>
          @foreach($employees as $emp)
            <option value="{{ $emp->employee_id }}">{{ $emp->name }} — {{ $emp->department }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium">Hazard (Bahaya)</label>
        <input type="text" name="hazard_title" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium">Probability Accident (Potensi Kecelakaan)</label>
        <textarea name="probability_accident" rows="3" class="w-full border rounded px-3 py-2"></textarea>
      </div>

        <div>
          <label class="block text-sm font-medium">Level</label>
          <select name="risk_level" class="w-full border rounded px-3 py-2" required>
            <option value="Unacceptable" selected>Unacceptable</option>
            <option value="Tolerable">Tolerable</option>
            <option value="Acceptable">Acceptable</option>
          </select>
        </div>

      <div>
        <label class="block text-sm font-medium">Rekomendasi</label>
        <textarea name="recommendation" rows="3" class="w-full border rounded px-3 py-2"></textarea>
      </div>

      <div class="flex justify-end gap-3">
        <a href="{{ route('hazard.index') }}" class="px-4 py-2 border rounded text-sm">Batal</a>
        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Simpan Laporan</button>
      </div>
    </form>
  </div>
</body>
</html>
