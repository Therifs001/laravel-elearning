<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Admin Dashboard
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Roboto', sans-serif;
        }
  </style>
 </head>
 <body class="bg-gray-100">
 
<x-sidebar-admin />

   <!-- Main content -->
   <div class="flex-1 p-10">
    <h1 class="text-3xl font-semibold mb-6">
     Dashboard
    </h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
     <!-- Card 1 -->
     <div class="bg-white p-6 rounded-lg shadow-lg">
      <div class="flex items-center">
       <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
        <i class="fas fa-users text-blue-500 text-2xl">
        </i>
       </div>
       <div class="ml-4">
        <h2 class="text-xl font-semibold">
         Users
        </h2>
        <p class="text-gray-600">
         1,234
        </p>
       </div>
      </div>
     </div>
    </div>
 </body>
</html>
