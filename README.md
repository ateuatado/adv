# ADV — Gestão Jurídica · Correios

Sistema interno de gestão de processos trabalhistas para a Assessoria Jurídica dos Correios (ECT).

## Stack

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.2 + CodeIgniter 4 |
| Frontend | Bootstrap 5 + Design System próprio (dark, glassmorphism) |
| Banco | MySQL 8 / MariaDB |
| Servidor | Apache (XAMPP em desenvolvimento) |
| Importação | PhpSpreadsheet (leitura de .xlsx) |
| Fonte de dados | Planilha interna ECT + API DataJud/CNJ |

## Funcionalidades

- **Importação em lote** de planilha Excel com 19.000+ processos (sem consulta à API — ~3 min)
- **Dashboard por perfil** (Admin / Gestor / Advogado / Visualizador) com dados reais do banco
- **Gestão de processos** com campos específicos dos Correios (IUS, SEI, Matéria, CPF, Matrícula)
- **Gestão de usuários** com matrícula ECT, perfis de acesso e toggle ativo/inativo
- **Integração com API DataJud** para enriquecimento individual de processos (classe, vara, movimentações)
- **Timeline de movimentações** por processo

## Instalação (desenvolvimento local / XAMPP)

```bash
# 1. Clone o repositório
git clone https://github.com/ateuatado/adv.git
cd adv

# 2. Instale as dependências PHP
composer install

# 3. Configure o ambiente
cp .env.example .env
# Edite o .env com seus dados de banco e baseURL

# 4. Crie o banco de dados
# Importe o SQL em: artefatos/banco_de_dados.sql
# mysql -u root adv_juridico < artefatos/banco_de_dados.sql

# 5. Permissões (Linux/Mac)
chmod -R 777 writable/

# 6. Aponte o Apache para public/
# Veja configuração abaixo
```

## Configuração Apache (XAMPP)

No `httpd-vhosts.conf` ou `httpd.conf`:

```apache
# Acesso via http://localhost/adv/
Alias /adv "C:/xampp/htdocs/adv/public"
<Directory "C:/xampp/htdocs/adv/public">
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

## Deploy em estação Windows (rede interna dos Correios)

```
URL alvo: https://nomedamaquina/adv/
```

1. Copie todos os arquivos (exceto `vendor/`) para a estação
2. Execute `composer install --no-dev` na estação
3. Importe o banco via phpMyAdmin
4. Configure o `.env` com `app.baseURL = 'https://nomedamaquina/adv/'`
5. Configure o Apache conforme acima
6. Verifique as permissões da pasta `writable/`

> **Alternativa sem git**: compacte o projeto em `.zip`, copie via Drive/pendrive e extraia na estação.

## Perfis de Acesso

| Perfil | Acesso |
|---|---|
| `admin` | Acesso total + gestão de usuários |
| `gestor` | Dashboard completo + importação de planilhas |
| `advogado` | Processos e prazos |
| `visualizador` | Somente leitura |

## Estrutura de pastas relevante

```
app/
├── Controllers/
│   ├── Dashboard.php       — Dashboards por perfil (dados reais do banco)
│   ├── Importacoes.php     — Importação planilha + integração DataJud
│   ├── Processos.php       — CRUD de processos
│   └── Usuarios.php        — Gestão de usuários
├── Services/
│   ├── CnjApiService.php   — Cliente da API DataJud/CNJ
│   └── PlanilhaService.php — Parser de .xlsx com auto-detecção de colunas
├── Views/
│   ├── dashboard/          — Admin, Gestor, Advogado, Visualizador
│   ├── importacoes/        — Upload, preview, resultado, log
│   ├── processos/          — Lista, detalhe, formulário
│   └── usuarios/           — Lista, formulário
artefatos/                  — [ignorado no git] planilhas e scripts locais
public/                     — Raiz do servidor web
writable/                   — Cache, logs, uploads (ignorados no git)
```

## Banco de Dados

Tabelas principais:

| Tabela | Descrição |
|---|---|
| `processos` | Processos trabalhistas (37 campos) |
| `movimentacoes` | Histórico de movimentações do CNJ |
| `assuntos_processo` | Assuntos/matérias por processo |
| `usuarios` | Equipe jurídica com perfis de acesso |
| `tribunais_config` | Configuração de acesso à API por tribunal |
| `cnj_sync_log` | Log de todas as operações com a API |

## Variáveis de Ambiente

Veja [`.env.example`](.env.example) para a lista completa de variáveis necessárias.

---

*Sistema desenvolvido para uso interno — ECT / Assessoria Jurídica*
