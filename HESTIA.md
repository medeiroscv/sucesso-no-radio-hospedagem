# Instalação no Hestia Control Panel

## Requisitos

- PHP 8.2 ou superior
- Extensões `pdo_mysql`, `mbstring`, `curl`, `fileinfo` e `gd`
- MySQL 8 ou MariaDB 10.5 ou superior
- Apache ou Nginx + Apache (configuração padrão do Hestia)

## Passo a passo

1. No Hestia, crie o domínio em **Web**.
2. Em **DB**, crie um banco MySQL, um usuário e uma senha forte. Anote os nomes completos gerados pelo painel.
3. Envie o conteúdo deste repositório para `web/SEU-DOMINIO/public_html/`.
4. Abra `https://SEU-DOMINIO/install.php`, informe os dados do banco e crie o administrador.
5. Entre em `https://SEU-DOMINIO/admin/`.
6. Confirme que `config/database.php` está com permissão `640` e pertence ao usuário do domínio.

O instalador deixa de aceitar novas instalações assim que `config/database.php` existe.

## Pastas graváveis

O PHP precisa escrever em `uploads/`, `data/` e `config/`. Se necessário, via SSH:

```bash
chmod 750 uploads data config
```

Não use permissão `777`.

## Cron de cobranças

Se o financeiro estiver habilitado, crie no Hestia um cron diário apontando para a URL exibida em **Admin → Assinaturas**. Use sempre o token configurado no painel.
