<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lite ERP - 登入</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-600 to-indigo-800 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-2xl w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-600">🚀 Lite ERP</h1>
            <p class="text-gray-500 mt-2">HR 管理系統</p>
        </div>

        <!-- 帳密提示框 -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
            <p class="text-sm font-bold text-blue-900 mb-2">📋 登入帳密</p>
            <div class="bg-white p-3 rounded space-y-2">
                <div>
                    <span class="text-gray-600 text-sm">帳號：</span>
                    <span class="font-mono font-bold text-gray-800">admin</span>
                </div>
                <div>
                    <span class="text-gray-600 text-sm">密碼：</span>
                    <span class="font-mono font-bold text-gray-800">123456</span>
                </div>
            </div>
        </div>

        <?php if (isset($login_error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($login_error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">帳號</label>
                <input type="text" name="username" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-blue-50" value="admin" placeholder="admin">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">密碼</label>
                <input type="password" name="password" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-blue-50" value="123456" placeholder="••••••">
            </div>
            <button type="submit" name="login" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 transition">
                登入
            </button>
        </form>

        <p class="text-center text-gray-500 text-xs mt-6">
            💡 提示：帳密已預先填入，直接點擊「登入」按鈕
        </p>
    </div>
</body>
</html>
