# 🚀 Lite ERP (Portfolio Project)

**English** | [正體中文](#正體中文)

A lightweight, zero-framework ERP system designed for retail HR operations. Built with **Native PHP 8**, **SQLite**, and **Tailwind CSS**.

---

## 📋 Table of Contents
- [Overview](#overview)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Quick Start](#quick-start)
- [Login Credentials](#login-credentials)
- [Security Guidelines](#security-guidelines)
- [File Structure](#file-structure)
- [中文說明](#正體中文)

---

## Overview

Lite ERP is a minimal yet functional ERP system designed for HR and retail management teams. It provides inventory tracking, point-of-sale functionality, and dashboard analytics with a clean, responsive interface. This is a **pure PHP** implementation with zero external frameworks to demonstrate core web development principles.

**Target Users**: HR teams, small retail operations, and developers learning ERP system architecture.

---

## 🎯 Key Features

- **Session-Based Authentication**: Secure login system with encrypted session management
- **Inventory Management**: Add, track, and monitor product stock levels
- **Point of Sale (POS)**: Real-time transaction processing with atomic inventory deduction
- **Dashboard Analytics**: Sales trends, revenue reports, and stock overview
- **MVC Architecture**: Clean separation between logic and presentation
- **Zero Framework Dependency**: Pure PHP 8 with no external libraries
- **SQLite Database**: Serverless, file-based storage with zero setup
- **Responsive UI**: Tailwind CSS for mobile-friendly design

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | PHP 8.x (Pure logic, no frameworks) |
| **Database** | SQLite 3 (File-based, serverless) |
| **Frontend** | Tailwind CSS (CDN) + Chart.js |
| **Architecture** | MVC (Model-View-Controller) |

---

## ⚡ Quick Start

### Requirements
- PHP 7.4+ (PHP 8.0+ recommended)
- Web server (Apache, Nginx) or PHP built-in server
- No database installation needed (SQLite)

### Setup Steps

```bash
# 1. Clone the repository
git clone <repository-url>
cd lite_erp

# 2. Start PHP development server
php -S localhost:8000

# 3. Open in browser
# Navigate to http://localhost:8000
```

### First Login
The login page displays credentials for easy access. Simply click the login button with pre-filled credentials.

---

## 🔐 Login Credentials

### Default Account
| Field | Value |
|-------|-------|
| **Username** | `admin` |
| **Password** | `123456` |

> **Note**: These are default development credentials. Change them immediately when deploying to production.

---

## 🛡️ Security Guidelines

### For Development (This Project)
✅ Default credentials are displayed on login page  
✅ Internal network deployment only  
✅ SQLite database is local and auto-initialized  

### For Production Deployment ⚠️
**CRITICAL**: Before deploying to production, implement these security measures:

1. **Change Default Credentials**
   ```php
   // In index.php, line 27:
   $valid_users = ['your_username' => password_hash('your_password', PASSWORD_BCRYPT)];
   ```

2. **Use Password Hashing**
   ```php
   // Replace plain text with:
   if (hash_equals(password_hash($_POST['password'], PASSWORD_BCRYPT), $stored_hash)) {
       $_SESSION['user'] = $username;
   }
   ```

3. **Enable HTTPS**
   - Use SSL/TLS certificates
   - Redirect HTTP to HTTPS

4. **Set Secure Session Configuration**
   ```php
   session_set_cookie_params([
       'secure' => true,      // HTTPS only
       'httponly' => true,    // No JavaScript access
       'samesite' => 'Strict'
   ]);
   ```

5. **Protect Database File**
   ```
   # .htaccess (Apache)
   <FilesMatch "\.sqlite$">
       Order allow,deny
       Deny from all
   </FilesMatch>
   ```

6. **Regular Backups**
   - Backup `database.sqlite` regularly
   - Version control the schema (not data)

7. **Update PHP Dependencies**
   - Keep PHP updated to latest stable version
   - Use `php -S` only for development

---

## 📁 File Structure

```
lite_erp/
├── index.php           # Main router & business logic
├── layout.php          # HTML template & UI
├── login.php           # Login page
├── database.sqlite     # SQLite database (auto-created)
├── .gitignore          # Excludes sensitive files
└── README.md           # This file
```

---

## 🔧 Features Breakdown

### Dashboard
- Total revenue display
- Current stock levels
- Order count
- Sales trend chart (Chart.js)

### Inventory Management
- Add new products (SKU, name, price, quantity)
- View all products in real-time
- Stock level indicators

### Point of Sale (POS)
- Select products from dropdown
- Specify quantity
- Process transactions atomically
- Update inventory automatically

---

## 🚀 Deployment Tips

### Local Testing
```bash
php -S localhost:8000
```

### Production Deployment
- Use Apache/Nginx with PHP-FPM
- Set document root to project directory
- Enable `mod_rewrite` for clean URLs (optional)
- Restrict database file access (.htaccess)

### Database Backup
```bash
cp database.sqlite database.sqlite.backup
```

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| "DB Error" message | Check PHP version (7.4+) and PDO SQLite enabled |
| Database file not created | Ensure write permissions in project directory |
| Login not working | Clear browser cookies/cache and hard refresh |
| Session expires quickly | Adjust `session.gc_maxlifetime` in php.ini |

---

## 📝 License

This is a portfolio project. Feel free to use it as a learning resource.

---

<h2 id="正體中文">正體中文</h2>

# 🚀 Lite ERP (作品集專案)

**[English](#-lite-erp-portfolio-project)** | 正體中文

輕量級的零框架 ERP 系統，專為零售和 HR 營運而設計。採用 **Native PHP 8**、**SQLite** 和 **Tailwind CSS** 開發。

---

## 📋 目錄
- [專案概述](#專案概述)
- [主要功能](#主要功能)
- [技術堆棧](#技術堆棧)
- [快速開始](#快速開始)
- [登入帳密](#登入帳密)
- [安全指南](#安全指南)
- [檔案結構](#檔案結構)

---

## 專案概述

Lite ERP 是一個設計簡潔但功能完整的 ERP 系統，專為 HR 部門和零售營運團隊而開發。它提供庫存追蹤、銷售點系統和儀表板分析，具備清爽的回應式介面。這是一個**純 PHP** 實現，零外部框架依賴，用來展示核心網頁開發原理。

**目標使用者**：HR 部門、小型零售業者、學習 ERP 系統架構的開發者。

---

## 🎯 主要功能

- **會話式身份驗證**：安全的登入系統，加密會話管理
- **庫存管理**：新增、追蹤和監控產品庫存
- **銷售點系統 (POS)**：實時交易處理，原子性庫存扣減
- **儀表板分析**：銷售趨勢、收入報告、庫存概覽
- **MVC 架構**：清晰的邏輯與表現層分離
- **零框架依賴**：純 PHP 8，無外部程式庫
- **SQLite 資料庫**：無伺服器、檔案型存儲，零設置
- **回應式設計**：Tailwind CSS 提供行動友善的介面

---

## 🛠 技術堆棧

| 層級 | 技術 |
|------|------|
| **後端** | PHP 8.x (純邏輯，無框架) |
| **資料庫** | SQLite 3 (檔案型、無伺服器) |
| **前端** | Tailwind CSS (CDN) + Chart.js |
| **架構** | MVC (模型-檢視-控制器) |

---

## ⚡ 快速開始

### 系統需求
- PHP 7.4+ (建議 PHP 8.0+)
- 網頁伺服器 (Apache、Nginx) 或 PHP 內建伺服器
- 無需另行安裝資料庫 (SQLite 內建)

### 安裝步驟

```bash
# 1. 複製倉庫
git clone <repository-url>
cd lite_erp

# 2. 啟動 PHP 開發伺服器
php -S localhost:8000

# 3. 開啟瀏覽器
# 前往 http://localhost:8000
```

### 首次登入
登入頁面上已顯示帳密，直接點擊登入按鈕即可（帳密已預填）。

---

## 🔐 登入帳密

### 預設帳戶
| 欄位 | 值 |
|------|-----|
| **帳號** | `admin` |
| **密碼** | `123456` |

> **提醒**：這是開發測試用的預設帳密。部署到正式環境時務必更改。

---

## 🛡️ 安全指南

### 開發階段（本專案）
✅ 登入頁面顯示帳密以便於測試  
✅ 限內部網路環境運行  
✅ SQLite 資料庫本機存儲，自動初始化  

### 正式環境部署 ⚠️
**重要**：部署前，務必實施以下安全措施：

1. **更改預設帳密**
   ```php
   // 在 index.php 第 27 行：
   $valid_users = ['your_username' => password_hash('your_password', PASSWORD_BCRYPT)];
   ```

2. **使用密碼雜湊**
   ```php
   // 改用雜湊：
   if (hash_equals(password_hash($_POST['password'], PASSWORD_BCRYPT), $stored_hash)) {
       $_SESSION['user'] = $username;
   }
   ```

3. **啟用 HTTPS**
   - 申請 SSL/TLS 憑證
   - 將 HTTP 重定向至 HTTPS

4. **設置安全的會話設定**
   ```php
   session_set_cookie_params([
       'secure' => true,      // 僅限 HTTPS
       'httponly' => true,    // 禁止 JavaScript 存取
       'samesite' => 'Strict'
   ]);
   ```

5. **保護資料庫檔案**
   ```
   # .htaccess (Apache)
   <FilesMatch "\.sqlite$">
       Order allow,deny
       Deny from all
   </FilesMatch>
   ```

6. **定期備份**
   - 定期備份 `database.sqlite`
   - 版本控制結構（不含資料）

7. **更新 PHP**
   - 保持 PHP 版本最新穩定版
   - `php -S` 僅供開發使用

---

## 📁 檔案結構

```
lite_erp/
├── index.php           # 主路由與業務邏輯
├── layout.php          # HTML 範本與 UI
├── login.php           # 登入頁面
├── database.sqlite     # SQLite 資料庫（自動建立）
├── .gitignore          # 排除敏感檔案
└── README.md           # 本檔案
```

---

## 🔧 功能詳解

### 儀表板
- 總收入顯示
- 現有庫存數量
- 訂單計數
- 銷售趨勢圖表 (Chart.js)

### 庫存管理
- 新增產品 (SKU、名稱、價格、數量)
- 即時檢視所有產品
- 庫存警告指示

### 銷售點系統 (POS)
- 從下拉選單選擇產品
- 輸入購買數量
- 原子性交易處理
- 自動更新庫存

---

## 🚀 部署建議

### 本地測試
```bash
php -S localhost:8000
```

### 正式環境部署
- 使用 Apache/Nginx 配合 PHP-FPM
- 設定文檔根目錄至專案資料夾
- 啟用 `mod_rewrite` 以支援偽靜態 URL (選用)
- 限制資料庫檔案存取 (.htaccess)

### 資料庫備份
```bash
cp database.sqlite database.sqlite.backup
```

---

## 🐛 常見問題排解

| 問題 | 解決方案 |
|------|--------|
| 出現 "DB Error" | 檢查 PHP 版本 (7.4+) 和 PDO SQLite 是否已啟用 |
| 資料庫檔案未建立 | 確保專案目錄有寫入權限 |
| 登入無法成功 | 清除瀏覽器 Cookie/快取，重新整理 |
| 會話快速過期 | 調整 php.ini 的 `session.gc_maxlifetime` |

---

## 📝 授權條款

這是作品集專案。歡迎作為學習資源使用。