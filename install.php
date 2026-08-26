<?php
declare(strict_types=1);
$configDir = __DIR__ . '/config';
$configFile = $configDir . '/database.php';
$error = '';
if (file_exists($configFile)) { header('Location: admin/login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim((string)($_POST['db_host'] ?? 'localhost'));
    $port = trim((string)($_POST['db_port'] ?? '3306'));
    $database = trim((string)($_POST['db_name'] ?? ''));
    $username = trim((string)($_POST['db_user'] ?? ''));
    $password = (string)($_POST['db_password'] ?? '');
    $adminUser = trim((string)($_POST['admin_user'] ?? 'admin'));
    $adminPassword = (string)($_POST['admin_password'] ?? '');
    if ($host === '' || $database === '' || $username === '' || $adminUser === '') $error = 'Preencha todos os campos obrigatórios.';
    elseif (!ctype_digit($port) || (int)$port < 1 || (int)$port > 65535) $error = 'A porta do MySQL é inválida.';
    elseif (strlen($adminPassword) < 8) $error = 'A senha do administrador deve ter pelo menos 8 caracteres.';
    else {
        try {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, (int)$port, $database);
            $pdo = new PDO($dsn, $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
            $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            if (!is_dir($configDir) && !mkdir($configDir, 0750, true) && !is_dir($configDir)) throw new RuntimeException('Não foi possível criar a pasta config.');
            $config = "<?php\nreturn " . var_export(['driver'=>'mysql','host'=>$host,'port'=>(string)(int)$port,'database'=>$database,'username'=>$username,'password'=>$password], true) . ";\n";
            if (file_put_contents($configFile, $config, LOCK_EX) === false) throw new RuntimeException('Não foi possível gravar config/database.php. Verifique as permissões.');
            @chmod($configFile, 0640);
            require_once __DIR__ . '/includes/db.php';
            app_bootstrap_database($pdo);
            $st = $pdo->prepare("INSERT INTO usuarios (usuario, senha_hash, nome, ativo, created_at) VALUES (?, ?, 'Administrador', 1, NOW()) ON DUPLICATE KEY UPDATE senha_hash=VALUES(senha_hash), ativo=1");
            $st->execute([$adminUser, password_hash($adminPassword, PASSWORD_DEFAULT)]);
            header('Location: admin/login.php?installed=1'); exit;
        } catch (Throwable $e) {
            if (file_exists($configFile)) @unlink($configFile);
            $error = 'Falha na instalação: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalar — Sucesso no Rádio</title>
<style>:root{color-scheme:dark}*{box-sizing:border-box}body{margin:0;background:#07111f;color:#edf3fb;font:16px/1.45 system-ui,sans-serif}.wrap{max-width:680px;margin:48px auto;padding:24px}.card{background:#101d2e;border:1px solid #263951;border-radius:16px;padding:28px;box-shadow:0 18px 60px #0006}h1{margin:0 0 8px;color:#f5c451}p{color:#aebdd0}fieldset{border:0;padding:0;margin:26px 0}legend{font-weight:700;margin-bottom:12px}label{display:block;margin:12px 0 5px;font-size:.9rem;color:#c7d2df}.grid{display:grid;grid-template-columns:1fr 130px;gap:12px}.grid label{margin-top:0}input{width:100%;padding:11px 12px;border:1px solid #344a64;border-radius:8px;background:#081423;color:#fff}button{width:100%;padding:13px;border:0;border-radius:9px;background:#e8b541;color:#17120a;font-weight:800;cursor:pointer}.error{padding:12px;border-radius:8px;background:#4b1720;color:#ffd9de}@media(max-width:600px){.wrap{margin:0;padding:14px}.card{padding:20px}.grid{grid-template-columns:1fr}}</style></head>
<body><main class="wrap"><section class="card"><h1>Sucesso no Rádio</h1><p>Instalação para hospedagem Hestia com MySQL/MariaDB.</p>
<?php if ($error !== ''): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" autocomplete="off"><fieldset><legend>Banco de dados criado no Hestia</legend>
<div class="grid"><label>Servidor<input name="db_host" value="<?= htmlspecialchars((string)($_POST['db_host'] ?? 'localhost')) ?>" required></label><label>Porta<input name="db_port" inputmode="numeric" value="<?= htmlspecialchars((string)($_POST['db_port'] ?? '3306')) ?>" required></label></div>
<label>Nome completo do banco<input name="db_name" value="<?= htmlspecialchars((string)($_POST['db_name'] ?? '')) ?>" placeholder="usuario_sucesso" required></label>
<label>Usuário completo do banco<input name="db_user" value="<?= htmlspecialchars((string)($_POST['db_user'] ?? '')) ?>" placeholder="usuario_sucesso" required></label>
<label>Senha do banco<input type="password" name="db_password" required></label></fieldset>
<fieldset><legend>Primeiro administrador</legend><label>Usuário administrativo<input name="admin_user" value="<?= htmlspecialchars((string)($_POST['admin_user'] ?? 'admin')) ?>" required></label><label>Senha administrativa (mínimo 8 caracteres)<input type="password" name="admin_password" minlength="8" required></label></fieldset>
<button type="submit">Instalar sistema</button></form></section></main></body></html>
