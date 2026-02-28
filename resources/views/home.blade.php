<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>XSY - Hệ thống bán lẻ điện thoại</title>
</head>
<body class="bg-gray-100">
    <nav class="bg-red-600 p-4 shadow-lg sticky top-0 z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center text-white">
            <a href="/" class="text-2xl font-bold italic">Nhóm 8 - sáng thứ 4</a>
            <div class="flex gap-6 text-sm font-medium">
                <a href="#" class="hover:underline">Điện thoại</a>
                <a href="#" class="hover:underline">Laptop</a>
                <a href="{{ route('admin.users') }}" class="bg-white text-red-600 px-3 py-1 rounded">Admin Panel</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto mt-6 px-4">
        <div class="bg-gradient-to-r from-red-500 to-orange-500 rounded-2xl p-8 text-white">
            <h1 class="text-4xl font-black italic">SĂN DEAL HOT!</h1>
            <p class="mt-2 opacity-90">Giảm giá lên đến 50% cho các dòng Flagship.</p>
        </div>
    </div>

    <main class="max-w-6xl mx-auto p-4 mt-4">
        <h2 class="text-xl font-bold mb-6 flex items-center gap-2">🔥 KHUYẾN MÃI CỰC HOT</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($products as $product)
            <div class="bg-white p-4 rounded-xl shadow-sm hover:shadow-md transition group cursor-pointer border border-transparent hover:border-red-200">
                <img src="{{ $product['image'] }}" class="w-full h-48 object-contain mb-4 group-hover:scale-105 transition">
                <h3 class="font-bold text-sm h-10 overflow-hidden">{{ $product['name'] }}</h3>
                <div class="mt-2">
                    <span class="text-red-600 font-bold text-lg">{{ number_format($product['price']) }}đ</span>
                    <span class="text-gray-400 text-xs line-through ml-2">{{ number_format($product['old_price']) }}đ</span>
                </div>
                <button class="w-full mt-4 bg-red-100 text-red-600 py-2 rounded-lg font-bold text-xs hover:bg-red-600 hover:text-white transition">MUA NGAY</button>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>