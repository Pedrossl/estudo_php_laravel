# Alimentos - Projeto de Estudo

Esse projeto foi feito pra praticar o básico de Laravel e entender como o PHP e o framework funcionam na prática. A ideia é ser um CRUD de alimentos, onde dá pra cadastrar, listar, editar e excluir. Nada muito complexo, só pra ter uma base.

## O que foi usado

- **Laravel** — framework PHP pra lidar com rotas, controllers e a comunicação com o banco
- **Bootstrap 5** — pra deixar o visual apresentável sem muito esforço
- **jQuery + AJAX** — as ações (listar, salvar, editar, excluir) acontecem sem recarregar a página
- **MySQL** — banco de dados pra guardar os alimentos
- **Blade** — sistema de templates do Laravel pra montar as páginas

## Como roda

### Requisitos

- PHP 8.2+
- Composer
- MySQL

### Passo a passo

1. Clone o repositório e instale as dependências:

```bash
git clone <url-do-repo>
cd laravel
composer install
```

1. Copie o `.env` e configure o banco:

```bash
cp .env.example .env
```

Abra o `.env` e ajuste:

```env
DB_DATABASE=nome_do_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

1. Gere a chave da aplicação e rode as migrations:

```bash
php artisan key:generate
php artisan migrate
```

1. Suba o servidor:

```bash
php artisan serve
```

Acesse em `http://127.0.0.1:8000`

## Rotas da API

| Método | Rota | O que faz |
| ------ | ---- | --------- |
| GET | `/api/alimentos` | Lista todos os alimentos |
| POST | `/api/alimentos` | Cadastra um alimento |
| PUT | `/api/alimentos/{id}` | Atualiza um alimento |
| DELETE | `/api/alimentos/{id}` | Deleta um alimento |
