# SENAI Tech Store — Loja de Informática, Hardware e Periféricos

Aplicação corporativa desenvolvida em **Laravel 11** para a **Semana 16 — Database Migrations, Seeders e Model Factories** da Unidade Curricular de Programação Back-End (Habilitação Técnica em Desenvolvimento de Sistemas — SENAI).

## Objetivo

Consolidar a persistência de dados relacional com o paradigma **Database as Code (DbC)**, utilizando:

- **Migrations** com `Schema::create`, chaves estrangeiras declarativas (`foreignId()->constrained()->restrictOnDelete()`) e reversão simétrica (`up()` e `down()`).
- **Models Eloquent** com proteção contra atribuição em massa (`$fillable`) e relacionamentos `HasMany` / `BelongsTo`.
- **Model Factories** integradas ao **Faker (`pt_BR`)** para geração massiva de registros realistas.
- **Database Seeders** orquestrados pelo `DatabaseSeeder` para povoamento repetível do catálogo (6 categorias, 10 fornecedores e 100 produtos).
- **Controller, Rotas e Views Blade** com layout mestre, componentes reutilizáveis (`x-card-kpi` e `x-badge-status`), filtro por categoria e paginação.

## Estrutura Principal do Projeto

```text
senai-tech-store/
├── app/
│   ├── Http/Controllers/
│   │   └── CatalogoController.php
│   ├── Models/
│   │   ├── Categoria.php
│   │   ├── Fornecedor.php
│   │   └── Produto.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── factories/
│   │   ├── CategoriaFactory.php
│   │   ├── FornecedorFactory.php
│   │   └── ProdutoFactory.php
│   ├── migrations/
│   │   ├── 2026_11_14_100000_create_categorias_table.php
│   │   ├── 2026_11_14_100001_create_fornecedores_table.php
│   │   └── 2026_11_14_100002_create_produtos_table.php
│   └── seeders/
│       ├── CategoriaSeeder.php
│       ├── FornecedorSeeder.php
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── catalogo/index.blade.php
│   ├── components/
│   │   ├── badge-status.blade.php
│   │   └── card-kpi.blade.php
│   └── layouts/app.blade.php
└── routes/web.php
```

## Configuração e Execução

1. Instale as dependências (caso ainda não tenha instalado):

```bash
composer install
```

2. Configure o arquivo `.env` de acordo com o SGBD desejado:
   - **SQLite** (padrão configurado em `.env`): certifique-se de que `database/database.sqlite` exista e que a extensão `pdo_sqlite` esteja habilitada no PHP (ou passe `-d extension=pdo_sqlite -d extension=sqlite3` nos comandos `php`).
   - **PostgreSQL** (para uso com pgAdmin / DBeaver): ajuste `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env`.

3. Execute as migrations e o povoamento inicial:

```bash
php artisan migrate:fresh --seed
```

4. Inicie o servidor local de desenvolvimento:

```bash
php artisan serve
```

Acesse no navegador: `http://localhost:8000/catalogo` (a rota `/` redireciona automaticamente para `/catalogo`).

## Roteiro de Homologação (Artisan e Tinker)

- Verificar status das migrations e lotes (`batch`):
  ```bash
  php artisan migrate:status
  ```
- Testar reversão atômica do último lote:
  ```bash
  php artisan migrate:rollback
  ```
- Recriar o banco e povoar novamente (6 categorias, 10 fornecedores e 100 produtos):
  ```bash
  php artisan migrate:fresh --seed
  ```
- Inspecionar registros e testar integridade referencial (`restrictOnDelete`) via Tinker:
  ```bash
  php artisan tinker
  ```
  ```php
  App\Models\Categoria::count();
  App\Models\Produto::count();
  $p = App\Models\Produto::with(['categoria', 'fornecedor'])->first();
  $p->categoria->nome;
  $p->fornecedor->razao_social;

  // Deve lançar QueryException por restrição de chave estrangeira:
  App\Models\Categoria::first()->delete();
  ```

## Licença

Projeto educacional baseado no framework Laravel (licença [MIT](https://opensource.org/licenses/MIT)).
