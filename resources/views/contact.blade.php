<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <title>Contact</title>
</head>
<body class="bg-gray-50 flex flex-col justify-center items-center h-screen text-center">
  <h1 class="text-2xl font-bold mb-4">Contact</h1>
  <p>Adres: Hoofdstraat 123, 1234 AB Amsterdam</p>
  <p>Email: info@bedrijf.nl</p>
  <p>Telefoon: 06-12345678</p>

  <a href="{{ route('Pages.home') }}" class="mt-6 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Terug naar home</a>
</body>
</html>
