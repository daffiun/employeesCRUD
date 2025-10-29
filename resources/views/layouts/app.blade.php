<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>@yield('title', 'Data Pegawai')</title>
   <link
   rel="stylesheet"
   href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
   integrity="sha512-K5ZCjDhw6lHbnqHfNfVf6vh7Y9lH8I0jzDQxzM5mQhB6QFQe5hMf0q6vuHkU5L1TzQl3U1C4dbUyz6XhL6F+2A=="
   crossorigin="anonymous"
   referrerpolicy="no-referrer"
 />
   @vite('resources/css/app.css')
</head>
<body class="flex">
   @include('layouts.sidebar')
   <main>
      @yield('content')
   </main>

</body>
</html>