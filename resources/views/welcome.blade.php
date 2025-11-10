<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard K3</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col justify-center items-center">
  <div class="bg-white shadow-xl rounded-2xl p-10 max-w-2xl text-center">
    <h1 class="text-2xl font-bold text-slate-800 mb-3">🧾 Sistem K3</h1>
    <p class="text-gray-600 mb-6">
      Selamat datang di sistem digital K3.  
      Pilih menu di bawah untuk melanjutkan ke form audit atau laporan hazard.
    </p>

    <div class="flex flex-col sm:flex-row justify-center gap-4">
      <a href="{{ route('audit.index') }}"
         class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-blue-500 transition-all duration-200">
        Form Audit
      </a>
      <a href="{{ route('hazard.index') }}"
         class="inline-block bg-red-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-red-500 transition-all duration-200">
        Laporan Hazard
      </a>
    </div>
  </div>
</body>
</html>
