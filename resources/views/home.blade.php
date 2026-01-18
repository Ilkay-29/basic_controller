<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <title>Home</title>
</head>
<body class="bg-gray-100 flex flex-col md:flex-row justify-center items-center h-screen gap-4">
  <a href="{{ route('Pages.contact') }}" class="bg-blue-500 text-white px-6 py-3 rounded hover:bg-blue-600">Contact</a>
  <a href="{{ route('Pages.aboutUs') }}" class="bg-green-500 text-white px-6 py-3 rounded hover:bg-green-600">Over ons</a>
  <a href="{{ route('Pages.ourTeam') }}" class="bg-purple-500 text-white px-6 py-3 rounded hover:bg-purple-600">Ons team</a>
</body>
</html>
