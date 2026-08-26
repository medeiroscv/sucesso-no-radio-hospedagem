# Sucesso no Rádio — Hospedagem

Versão preparada para hospedagem tradicional com **Hestia Control Panel**, **PHP 8.2+** e **MySQL/MariaDB**.

## Instalação rápida

1. Crie o banco e o usuário MySQL no Hestia.
2. Envie os arquivos para `public_html`.
3. Abra `/install.php` no domínio.
4. Informe o banco e crie o primeiro administrador.
5. Acesse `/admin/`.

O guia completo está em [HESTIA.md](HESTIA.md).

## Estrutura

- `admin/` — painel administrativo
- `cliente/` — área do cliente
- `api/` — endpoints e webhook Asaas
- `includes/` — banco, autenticação e integrações
- `uploads/` — mídias enviadas pelo painel
- `data/` — sessões e dados locais
- `config/database.php` — credenciais geradas na instalação (ignorado pelo Git)

## Diferenças desta versão

- MySQL/MariaDB via `pdo_mysql`
- instalador web para credenciais e administrador inicial
- documentação específica do Hestia
- sem dependência de Docker, EasyPanel ou PostgreSQL

## Atualizações

O painel pode consultar atualizações no GitHub. Configure `GITHUB_REPO=medeiroscv/sucesso-no-radio-hospedagem` quando o novo repositório estiver publicado.
