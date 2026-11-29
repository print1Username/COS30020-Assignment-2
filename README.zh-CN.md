<p align="center">
  <a href="README.md">🇬🇧 English</a> &nbsp;|&nbsp; <a href="README.zh-CN.md"><b>🇨🇳 简体中文</b></a>
</p>

# COS30020-Assignment-2

这是一个基于 PHP 和 MySQL 的桌游社区网站，为 **COS30020 高级 Web 开发（作业 2）** 而制作。

项目包含用户注册与登录、桌游目录、活动、社区帖子、可裁剪头像的个人资料，以及用于管理账户、目录条目、活动、社区内容的管理员后台。

## 功能

- **身份验证**：邮箱与密码登录，密码使用 `password_hash` / `password_verify` 加密，登录时重新生成 Session，并按角色（`user` /
  `admin`）控制访问。
- **桌游目录**：浏览桌游、查看详情，并可在管理后台维护条目。
- **Smart Feature（智能功能条目）**：关联目录条目的游戏条目，可附带 PDF 说明。
- **活动**：浏览活动并报名。
- **社区**：浏览帖子与社区详情页，支持图片上传。
- **个人资料**：查看和修改个人信息与头像（在浏览器中裁剪）。
- **管理后台**：管理账户、目录、活动、社区帖子、审核记录和 Smart Feature。

## 项目结构（概览）

| 路径                                                                                          | 用途                                                   |
|-----------------------------------------------------------------------------------------------|--------------------------------------------------------|
| `index.php`、`login.php`、`main_menu.php`、`main_menu_admin.php`                              | 入口页面与菜单                                         |
| `*_db.php`                                                                                    | 各功能的数据库操作                                     |
| `db_connect.php`                                                                              | 连接 MySQL，首次运行时自动创建数据库和数据表           |
| `db_setup.php`                                                                                | 写入默认数据（仅在初始化时使用）                       |
| `reformat_db.php`                                                                             | **破坏性**重置脚本，需手动在命令行运行（见下文）       |
| `auth.php`                                                                                    | Session 检查，包含 `requireUser()` 与 `requireAdmin()` |
| `database/*.sql`                                                                              | 数据表结构文件                                         |
| `data/*.json`                                                                                 | 种子数据（账户、目录、活动、社区）                     |
| `tests/admin_authorization_test.php`                                                          | 管理员权限测试脚本                                     |
| `style/`、`components/`、`img/`                                                               | 前端 CSS、JavaScript 与静态图片                        |
| `profile_images/`、`community_images/`、`smart_feature_images/`、`smart_feature_description/` | 上传文件与示例文件                                     |

## 运行环境要求

- **PHP 8.0 或更高版本**（代码使用了 `match`、`str_contains`、构造函数属性提升以及 `catch` 中的联合类型）。
- PHP 扩展：
    - `pdo_mysql`：数据库访问
    - `fileinfo`：检查上传图片和 PDF 的 MIME 类型
    - `session`、`json`：大多数 PHP 版本默认启用
- **MySQL 8.0** 或 **MariaDB 10.4+**（数据表使用 `utf8mb4` 编码）。
- Web 服务器，例如 Apache（XAMPP / MAMP / WAMP）或 PHP 内置服务器。
- 首次加载页面需要联网，因为 Bootstrap 和 Bootstrap Icons 通过 jsDelivr CDN 加载。

### PHP 配置

请确保 `php.ini` 中已启用以下设置：

```ini
extension=pdo_mysql
extension=fileinfo
file_uploads=On
upload_max_filesize=10M
post_max_size=12M
```

图片和 PDF 上传需要足够大的 `upload_max_filesize` 与 `post_max_size`。修改 `php.ini` 后请重启 Web 服务器。

## 安装步骤

### 1. 克隆仓库

```bash
git clone https://github.com/print1Username/COS30020-Assignment-2.git
cd COS30020-Assignment-2
```

也可以把文件夹放到 Web 根目录下。使用 XAMPP 时，通常是 `C:\xampp\htdocs\COS30020-Assignment-2`。

### 2. 配置数据库连接

连接设置位于 `db_connect.php`：

```php
$host = "localhost";
$dbName = "cos30020a2";
$dbUser = "root";
$dbPass = "";
```

如果你的 MySQL 使用其他账号或密码，请修改 `$dbUser` 和 `$dbPass`。数据库名为 `cos30020a2`。

> **注意：** 默认的 `root` 用户且密码为空，仅适合本地开发环境。请勿在公网服务器上使用。

### 3. 启动服务器

**方式 A：PHP 内置服务器**

```bash
php -S localhost:8000
```

然后访问 `http://localhost:8000/index.php`。

**方式 B：XAMPP / MAMP**

启动 Apache 和 MySQL，然后访问 `http://localhost/COS30020-Assignment-2/index.php`。

### 4. 首次运行（自动初始化）

你**不需要**手动创建数据库或数据表。首次加载页面时，`db_connect.php` 会自动：

1. 如果 `cos30020a2` 数据库不存在，则创建它（utf8mb4 编码）。
2. 根据 `database/*.sql` 创建所有数据表。
3. 补充缺失的字段和外键（例如 `smart_feature_table` 上的 `catalog_id`）。
4. 从 `data/` 和 `db_setup.php` 写入默认数据，包括：
    - 3 个默认账户（见下文）
    - 来自 `data/catalog.json` 的目录条目
    - 来自 `data/activities.json` 的活动
    - 来自 `data/community.json` 的社区帖子
    - 示例 Smart Feature 条目（Catan、Ticket to Ride、Carcassonne、7 Wonders）
    - 首页轮播图，来自 `img/boardgame-1.jpg` 至 `boardgame-5.jpg`

只有当 `account_table` 为空时才会写入账户数据，因此已有账户不会被覆盖。

## 默认账户

首次运行时会自动创建以下三个账户，可用于测试不同角色。

| 角色   | 邮箱                | 密码    | 姓名       |
|--------|---------------------|---------|------------|
| 管理员 | `admin@swin.edu.my` | `admin` | Admin User |
| 用户 1 | `user1@swin.edu.my` | `user1` | Alex Tan   |
| 用户 2 | `user2@swin.edu.my` | `user2` | Sam Lee    |

- **admin** 登录后进入 `main_menu_admin.php`，可使用管理后台的各项功能。
- **user1** 和 **user2** 以普通会员身份登录，进入 `main_menu.php`。

> **安全提示：** 这些密码仅用于课程作业和本地测试。在任何真实部署前，请修改密码或删除这些账户。

## 重要：`reformat_db.php`（手动执行，具有破坏性）

`reformat_db.php` 是**手动重置工具**，**不会**由 Web 服务器自动运行。

它的作用：

1. 删除 `cos30020a2` 数据库中的**所有数据表**。
2. 重新创建表结构，并载入默认种子数据。

**警告：**

- 所有数据都会丢失，包括用户账户、活动、社区帖子和上传记录。
- **请先备份数据库**（例如使用 `mysqldump`）。
- 该脚本只能在命令行运行。通过浏览器访问会返回 `403 CLI only.`

手动运行方法：

```bash
php reformat_db.php
```

完成后会显示 `Database setup completed.`，默认账户也会被恢复。

## 运行测试

管理员权限测试用于检查：仅限管理员的页面会拒绝非管理员和已被降级的账户，并且 Session 能被正确失效。请在命令行中运行：

```bash
php tests/admin_authorization_test.php
```

预期输出：

```
PASS: Existing Admin session
PASS: Admin account demotion
PASS: Admin account deletion
PASS: Unauthorized access after session invalidation
```

所有测试通过时脚本返回退出码 `0`，任一测试失败时返回 `1`。该脚本只能在 CLI 模式下运行。

## 特别说明

- **管理员权限会与数据库二次核对。** `auth.php` 中的 `requireAdmin()` 不只信任 Session，还会检查该账户在 `account_table`
  中是否仍为管理员。如果不是，Session 会被销毁，用户会被跳转到登录页。
- **目录与 Smart Feature 保持同步。** `catalog_smart_sync.php` 会让 `smart_feature_table` 与 `catalog_info`
  保持一致，每次初始化数据库连接时都会执行。
- **图片以二进制形式存入数据库。** 目录和社区图片保存在数据库中，文件路径作为备用。头像会以文件形式保存在
  `profile_images/<邮箱>/` 下，同时也写入数据库。
- **上传内容会被验证。** 图片和 PDF 使用 `fileinfo` 检查 MIME 类型，而不只是看文件扩展名。

## 常见问题

| 问题                             | 可能原因与解决方法                                                                               |
|----------------------------------|--------------------------------------------------------------------------------------------------|
| `Database connection failed.`    | MySQL 未启动，或 `db_connect.php` 中的账号密码有误。请查看 PHP 错误日志获取具体信息。            |
| 空白页或 500 错误                | 开发时可开启 `display_errors`，并查看 Apache 或 PHP 错误日志。                                   |
| 图片上传失败                     | 在 `php.ini` 中增大 `upload_max_filesize` 和 `post_max_size`，然后重启服务器。                   |
| 登录后访问管理页面被跳转回登录页 | `account_table` 中该账户的类型不是 `admin`。请检查数据库，或在测试副本上运行 `reformat_db.php`。 |
| 默认头像缺失                     | 确认克隆仓库时 `profile_images/` 文件夹中的文件完整。                                            |

## 许可

本项目为学术课程作业（COS30020）而创建。重用其中任何部分前，请先咨询你的课程讲师。
