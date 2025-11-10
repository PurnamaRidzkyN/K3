<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Form Laporan Hazard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
  <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-2xl p-8">
    <div class="flex justify-between items-center mb-6">
      <div>
        <h1 class="text-2xl font-semibold text-slate-800">Form Laporan Hazard</h1>
        <p class="text-sm text-gray-500">Identifikasi dan Pelaporan Bahaya di Lingkungan Kerja</p>
      </div>
      <a href="{{ route('home') }}" class="text-slate-600 hover:text-slate-900 text-sm underline">← Kembali ke Home</a>
    </div>

    <form method="POST" action="{{ route('hazard.store') }}" class="space-y-8">
      @csrf
      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Laporan</label>
          <input type="date" name="tanggal" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Pelapor</label>
          <input type="text" name="pelapor" placeholder="Nama Pelapor" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Bahaya</label>
        <input type="text" name="lokasi" placeholder="Contoh: Ruang Server, Area Produksi" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Bahaya</label>
        <textarea name="deskripsi" rows="3" placeholder="Jelaskan potensi bahaya yang ditemukan..." class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300"></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tindakan yang Disarankan</label>
        <textarea name="tindakan" rows="3" placeholder="Langkah-langkah pencegahan atau penanganan..." class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300"></textarea>
      </div>

      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Departemen Terkait</label>
          <input type="text" name="departemen" placeholder="Contoh: IT, Maintenance, Produksi" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select name="status" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300">
            <option>Open</option>
            <option>Investigasi</option>
            <option>Selesai</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
        <textarea name="catatan" rows="2" placeholder="Tambahan komentar atau observasi..." class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-red-300"></textarea>
      </div>

      <div class="flex justify-between items-center mt-8">
        <button type="reset" class="bg-red-500 text-white px-5 py-2 rounded-lg hover:bg-red-600 transition">Reset Form</button>
        <div class="flex gap-3">
          <button type="button" onclick="window.print()" class="bg-slate-700 text-white px-5 py-2 rounded-lg hover:bg-slate-800 transition">🖨️ Cetak</button>
          <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">Simpan Laporan</button>
        </div>
      </div>
    </form>
  </div>
</body>
</html>
