# TJJUD | Cadastro de livros

Base inicial de um monólito Symfony 7.4, PHP 8.4, Twig, Bootstrap, Stimulus, PostgreSQL e Doctrine DBAL. Inclui implementação inicial dos três CRUDs, relatório PDF baseado em view e testes de exemplo. Não é uma entrega homologada.

## Executar
Requisitos: Docker Engine/Desktop e Docker Compose v2; Bash; internet para baixar imagens/dependências. Não é necessário instalar PHP, Composer, PostgreSQL ou Node localmente.

```bash
chmod +x setup.sh scripts/*.sh
./setup.sh

./scripts/seed.sh

# testes em banco isolado livros_test
./scripts/test.sh
```
Acesse http://localhost:8080. Cadastre autores e assuntos antes dos livros. No menu Relatório, confira os grupos e baixe o PDF.

```bash
docker compose logs -f app
docker compose exec app php bin/console debug:router
docker compose exec app php bin/console doctrine:migrations:status
docker compose stop
```
`docker compose down` remove containers, mas preserva o volume. Não use `down -v` se precisar manter dados. Para mudar porta, edite APP_PORT em `.env` e exporte a variável ou use Compose normalmente. Credenciais são apenas para desenvolvimento;

## Organização
- `setup.sh`, `Dockerfile`, `compose.yaml`: ambiente e instalação.
- `config/`: configuração Symfony, DBAL, migrations e Twig.
- `migrations/`: cinco tabelas originais, valor NUMERIC e view SQL.
- `src/Model/`: validações e regras de domínio, sem HTTP ou banco.
- `src/Repository/`: SQL parametrizado, transações e acesso à view.
- `src/Controller/`: HTTP, CSRF, respostas e tratamento específico.
- `src/Service/`: agrupamento de relatório e renderização PDF.
- `templates/`: páginas Twig e componentes compartilhados.
- `assets/`: Bootstrap e controladores Stimulus.
- `tests/`: PHPUnit (unitário e integração com PostgreSQL).
