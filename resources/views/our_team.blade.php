<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <title>Ons team</title>
</head>
<body class="bg-gray-50 flex flex-col justify-center items-center h-screen text-center">
  <h1 class="text-2xl font-bold mb-4">Ons team</h1>
  <ul class="space-y-2">
    <li><strong>Emma Janssen</strong> – CEO</li>
    <li><strong>Lucas Vermeer</strong> – Developer</li>
    <li><strong>Sophie Bakker</strong> – Designer</li>
  </ul>

  <a href="{{ route('Pages.home') }}" class="mt-6 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Terug naar home</a>
</body>
</html>
