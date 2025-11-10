<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Form Audit K3</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex justify-center py-10">
  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-3xl">
    <h1 class="text-xl font-bold text-slate-800 mb-6 text-center">🧾 Form Audit K3</h1>
    <form action="{{ route('audit.store') }}" method="POST" class="space-y-4">
      @csrf

      <div>
        <label class="block font-semibold mb-1">Pilih Hazard</label>
        <select name="hazard_id" class="w-full border rounded-lg px-3 py-2">
          @foreach($hazards as $hazard)
            <option value="{{ $hazard->hazard_id }}">{{ $hazard->criteria_code ?? 'Hazard '.$hazard->hazard_id }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Kriteria</label>
        <input type="text" name="criteria_code" class="w-full border rounded-lg px-3 py-2">
      </div>

      <div>
        <label class="block font-semibold mb-1">Deskripsi Temuan</label>
        <textarea name="finding_description" class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1">GAP (Kesenjangan / Temuan)</label>
        <textarea name="gap_finding" class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1">Root Cause (Akar Masalah)</label>
        <textarea name="root_cause" class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1">Related Hazard (Hazard Terkait)</label>
        <textarea name="related_hazard" class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1">Action Plan (Tindakan Perbaikan)</label>
        <textarea name="action_plan" class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>

      <div>
        <label class="block font-semibold mb-1">Process Owner</label>
        <input type="text" name="process_owner" class="w-full border rounded-lg px-3 py-2">
      </div>

      <div>
        <label class="block font-semibold mb-1">Due Date</label>
        <input type="date" name="due_date" class="w-full border rounded-lg px-3 py-2">
      </div>

      <div>
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border rounded-lg px-3 py-2">
          <option value="Reported">Reported</option>
          <option value="Open">Open</option>
          <option value="In Progress">In Progress</option>
          <option value="Closed">Closed</option>
        </select>
      </div>

      <div>
        <label class="block font-semibold mb-1">Remarks</label>
        <textarea name="remarks" class="w-full border rounded-lg px-3 py-2"></textarea>
      </div>

      <div class="flex justify-end gap-3 mt-6">
        <a href="{{ route('audit.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Batal</a>
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700">Simpan</button>
      </div>
    </form>
  </div>
</body>
</html>
