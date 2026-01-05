<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lite ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white p-4 shadow-lg flex justify-between items-center">
        <a href="index.php" class="font-bold text-xl flex items-center gap-2">🚀 Lite ERP</a>
        <div class="space-x-4 flex items-center">
            <a href="index.php?page=dashboard" class="hover:text-indigo-200">Dashboard</a>
            <a href="index.php?page=inventory" class="hover:text-indigo-200">Inventory</a>
            <a href="index.php?page=pos" class="hover:text-indigo-200 font-bold text-yellow-300">POS</a>
            <span class="text-indigo-200">|</span>
            <span class="text-sm">👤 <?= htmlspecialchars($_SESSION['user'] ?? 'Guest') ?></span>
            <a href="index.php?logout=1" class="hover:text-red-300 text-red-200 text-sm">登出</a>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-4xl mx-auto mt-8 p-4">
        
        <?php if ($page == 'dashboard'): ?>
            <h2 class="text-2xl font-bold mb-6">Dashboard</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded shadow border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm">Total Revenue</div>
                    <div class="text-3xl font-bold">$<?= number_format($data['sales']) ?></div>
                </div>
                <div class="bg-white p-6 rounded shadow border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm">Total Stock</div>
                    <div class="text-3xl font-bold"><?= $data['stock'] ?></div>
                </div>
                <div class="bg-white p-6 rounded shadow border-l-4 border-purple-500">
                    <div class="text-gray-500 text-sm">Orders</div>
                    <div class="text-3xl font-bold"><?= $data['orders'] ?></div>
                </div>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-bold mb-4">Sales Trend</h3>
                <canvas id="chart" height="100"></canvas>
            </div>
            <script>
                new Chart(document.getElementById('chart'), {
                    type: 'line',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{ label: 'Revenue', data: [120, 190, 30, 50, 20, 300, <?= $data['sales'] ?>], borderColor: '#4f46e5' }]
                    }
                });
            </script>

        <?php elseif ($page == 'inventory'): ?>
            <h2 class="text-2xl font-bold mb-6">Inventory Management</h2>
            
            <!-- Add Form -->
            <form method="post" class="bg-white p-6 rounded shadow mb-8 flex gap-2">
                <input name="sku" placeholder="SKU" class="border p-2 rounded w-1/4" required>
                <input name="name" placeholder="Name" class="border p-2 rounded w-1/4" required>
                <input name="price" type="number" placeholder="Price" class="border p-2 rounded w-1/4" required>
                <input name="stock" type="number" placeholder="Qty" class="border p-2 rounded w-1/4" required>
                <button class="bg-green-600 text-white px-4 rounded hover:bg-green-700">Add</button>
            </form>

            <!-- List -->
            <div class="bg-white rounded shadow overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b"><tr><th class="p-3">SKU</th><th class="p-3">Name</th><th class="p-3">Price</th><th class="p-3">Stock</th></tr></thead>
                    <tbody>
                        <?php foreach($data['products'] as $p): ?>
                        <tr class="border-b">
                            <td class="p-3"><?= $p['sku'] ?></td>
                            <td class="p-3"><?= $p['name'] ?></td>
                            <td class="p-3">$<?= $p['price'] ?></td>
                            <td class="p-3 font-bold <?= $p['stock']<10?'text-red-500':'text-green-600' ?>"><?= $p['stock'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($page == 'pos'): ?>
            <div class="max-w-md mx-auto bg-white p-8 rounded shadow border-t-4 border-yellow-400">
                <h2 class="text-xl font-bold mb-4">⚡ POS Checkout</h2>
                <form method="post" class="space-y-4">
                    <div>
                        <label class="block font-bold mb-1">Product</label>
                        <select name="pid" class="w-full border p-2 rounded">
                            <?php foreach($data['products'] as $p): ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= $p['name'] ?> ($<?= $p['price'] ?>) - Stock: <?= $p['stock'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Quantity</label>
                        <input name="qty" type="number" value="1" min="1" class="w-full border p-2 rounded">
                    </div>
                    <button class="w-full bg-yellow-500 text-white font-bold py-2 rounded hover:bg-yellow-600">Checkout</button>
                </form>
            </div>
        <?php endif; ?>

    </main>
</body>
</html>