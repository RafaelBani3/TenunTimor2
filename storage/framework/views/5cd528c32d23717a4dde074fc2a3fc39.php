<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TenunTimor - Laravel Backend</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        .info { background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .links { display: flex; gap: 10px; flex-wrap: wrap; }
        .links a { background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .links a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧵 TenunTimor Backend API</h1>
        <div class="info">
            <p><strong>Selamat datang di TenunTimor Laravel Backend!</strong></p>
            <p>API ini menyediakan data produk tenun tradisional Timor.</p>
        </div>
        
        <h2>📋 API Endpoints</h2>
        <div class="links">
            <a href="/api/products">📦 Semua Produk</a>
            <a href="/api/categories">🏷️ Kategori</a>
            <a href="/api/products?category=1">🎨 Produk Kategori 1</a>
            <a href="/api/products?is_rentable=true">🔄 Produk Sewa</a>
        </div>

        <h2>🔗 Frontend</h2>
        <div class="info">
            <p>Frontend React berjalan di: <a href="http://localhost:3001" target="_blank">http://localhost:3001</a></p>
            <p>Backend API berjalan di: <a href="http://localhost:8000" target="_blank">http://localhost:8000</a></p>
        </div>

        <h2>⚙️ Status Sistem</h2>
        <div class="info">
            <p>✅ Laravel Backend: Running</p>
            <p>✅ PostgreSQL Database: Connected</p>
            <p>✅ React Frontend: Running</p>
            <p>✅ Cart Functionality: Implemented</p>
        </div>
    </div>
</body>
</html><?php /**PATH C:\laragon\www\COBA\resources\views/welcome.blade.php ENDPATH**/ ?>