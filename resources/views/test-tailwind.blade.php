<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind Basic Test</title>
    @vite('resources/css/app.css')
</head>
<body class="p-8">
    <h1 class="text-3xl font-bold mb-6 text-blue-600">Tailwind CSS Basic Test</h1>
    
    <!-- Test 1: Native Tailwind Classes -->
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">1. Native Tailwind Classes</h2>
        <div class="flex gap-4">
            <div class="p-4 bg-blue-500 text-white rounded-lg">Blue Box</div>
            <div class="p-4 bg-green-500 text-white rounded-lg">Green Box</div>
            <div class="p-4 bg-red-500 text-white rounded-lg">Red Box</div>
        </div>
    </div>
    
    <!-- Test 2: Custom Class (CSS biasa) -->
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">2. Custom CSS Class</h2>
        <div class="test-color">
            This uses custom CSS class (.test-color) with hex color #16697A
        </div>
    </div>
    
    <!-- Test 3: Tailwind Utility Classes -->
    <div>
        <h2 class="text-xl font-semibold mb-4">3. Tailwind Grid & Utilities</h2>
        <div class="grid grid-cols-3 gap-4">
            <div class="p-4 bg-gray-100 rounded">Grid Item 1</div>
            <div class="p-4 bg-gray-200 rounded">Grid Item 2</div>
            <div class="p-4 bg-gray-300 rounded">Grid Item 3</div>
        </div>
    </div>
    
    <p class="mt-8 text-green-600 font-medium">
        ✅ Jika Anda melihat warna-warna di atas, Tailwind berhasil!
    </p>
</body>
</html>