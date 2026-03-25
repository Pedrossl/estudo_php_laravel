# Documentação do Projeto Laravel

## Comandos Utilizados no Terminal

### 1. Criação do Projeto

```bash
composer create-project laravel/laravel .
```
> Cria um novo projeto Laravel na pasta atual. Baixa o framework e todas as dependências PHP via Composer.

---

### 2. Instalação das Dependências PHP

```bash
composer install
```
> Lê o `composer.json` e instala todos os pacotes PHP na pasta `vendor/`. Necessário sempre que clonar o projeto ou quando o `composer.lock` for atualizado.

---

### 3. Geração da Chave da Aplicação

```bash
php artisan key:generate
```
> Gera uma chave de criptografia única para a aplicação e salva no `.env` como `APP_KEY`. Obrigatório para o funcionamento de sessões, cookies e dados criptografados.

---

### 4. Instalação das Dependências Node/Frontend

```bash
npm install
```
> Lê o `package.json` e instala os pacotes de frontend (Vite, Tailwind CSS, Axios, etc.) na pasta `node_modules/`.

---

### 5. Executar o Servidor de Desenvolvimento

```bash
npm run dev
```
> Inicia o Vite em modo de desenvolvimento, compilando os assets (CSS, JS) em tempo real com hot reload.

---

### 6. Compilar Assets para Produção

```bash
npm run build
```
> Gera os arquivos finais otimizados de CSS e JS na pasta `public/build/` para uso em produção.

---

### 7. Rodar as Migrations do Banco de Dados

```bash
php artisan migrate
```
> Executa todas as migrations pendentes, criando ou atualizando as tabelas no banco de dados.

---

### 8. Iniciar o Servidor PHP Embutido

```bash
php artisan serve
```
> Sobe um servidor de desenvolvimento local em `http://127.0.0.1:8000`. Útil para testar sem precisar de Nginx/Apache.

---

### 9. Rodar Tudo ao Mesmo Tempo (Dev completo)

```bash
composer dev
```
> Atalho definido no `composer.json` que roda em paralelo:
> - `php artisan serve` — servidor PHP
> - `php artisan queue:listen` — fila de jobs
> - `php artisan pail` — logs em tempo real
> - `npm run dev` — Vite (assets)

---

### 10. Limpar Caches

```bash
php artisan config:clear    # Limpa o cache de configuração
php artisan route:clear     # Limpa o cache de rotas
php artisan view:clear      # Limpa o cache de views compiladas
php artisan cache:clear     # Limpa o cache da aplicação
```
> Necessário quando mudanças em `.env` ou arquivos de config não refletem na aplicação.

---

## Problema: IntelliSense de Rotas e Assets Não Funciona no VSCode

### Causa
O VSCode não entende nativamente as funções do Laravel como `route()`, `asset()`, `url()`, `config()`, `view()`, etc. Para ter autocomplete dessas funções, é necessário instalar extensões e configurar o projeto.

---

### Solução 1 — Instalar Extensões no VSCode

Instale as seguintes extensões:

| Extensão | Para que serve |
|---|---|
| **Laravel Extra Intellisense** (`amiralizadeh9480.laravel-extra-intellisense`) | Autocomplete de `route()`, `view()`, `config()`, `env()`, assets, etc. |
| **PHP Intelephense** (`bmewburn.vscode-intelephense-client`) | IntelliSense geral de PHP: classes, métodos, imports |

---

### Solução 2 — Criar o arquivo `.vscode/settings.json`

Crie a pasta `.vscode/` na raiz do projeto e o arquivo `settings.json` dentro dela:

```json
{
    "LaravelExtraIntellisense.phpCommand": "php -r \"{code}\"",
    "intelephense.environment.phpVersion": "8.3"
}
```

> A extensão Laravel Extra Intellisense precisa executar o PHP em segundo plano para ler as rotas, configs e views registradas. Esse comando diz a ela como chamar o PHP.

---

### Solução 3 — Instalar o Laravel IDE Helper (recomendado)

Este pacote gera arquivos `.php` de helpers que ensinam o VSCode sobre Facades, Models, etc.:

```bash
# Instalar o pacote (só em desenvolvimento)
composer require --dev barryvdh/laravel-ide-helper

# Gerar helpers para Facades (ex: DB::, Auth::, Cache::)
php artisan ide-helper:generate

# Gerar helpers para Models (propriedades, relacionamentos)
php artisan ide-helper:models --nowrite

# Gerar helpers para containers/interfaces
php artisan ide-helper:meta
```

> Os arquivos gerados (`_ide_helper.php`, `_ide_helper_models.php`, `.phpstorm.meta.php`) devem ser adicionados ao `.gitignore` pois são gerados automaticamente.

Adicione ao `.gitignore`:
```
_ide_helper.php
_ide_helper_models.php
.phpstorm.meta.php
```

---

### Resumo do que fazer

1. Instalar extensão **PHP Intelephense** no VSCode
2. Instalar extensão **Laravel Extra Intellisense** no VSCode
3. Criar `.vscode/settings.json` com a configuração do PHP
4. (Opcional mas recomendado) Instalar `barryvdh/laravel-ide-helper` e rodar os comandos de geração
