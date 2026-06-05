# Pétalas de Beleza 💅

Aplicação web completa para gerenciamento de um salão de beleza. Permite que clientes se cadastrem, façam login, visualizem serviços e profissionais, e realizem agendamentos online. Conta com painel administrativo para gerenciar serviços, profissionais e promoções.

---

## Objetivo

Desenvolver uma aplicação web full-stack com PHP e MySQL, cobrindo autenticação de usuários, operações CRUD, integração com banco de dados relacional via PDO e separação de responsabilidades entre páginas públicas e área administrativa.

---

## Funcionalidades

- 👤 Cadastro e login de usuários com autenticação por sessão
- 📅 Agendamento de serviços com seleção de profissional, data e horário
- 💼 Listagem de serviços com preços e descrições
- 👩‍💼 Catálogo de profissionais com busca por categoria
- 🏷️ Página de promoções
- 🔐 Painel administrativo para gerenciamento de serviços e profissionais
- 💳 Fluxo de pagamento integrado ao agendamento

---

## Estrutura do Projeto

```
petalas-de-beleza/
├── assets/
│   ├── css/              # Folhas de estilo de cada página
│   ├── js/               # Scripts front-end
│   └── img/
│       ├── logo/         # Imagens institucionais
│       ├── desconto/     # Imagens de promoções
│       ├── servicos/     # Imagens dos serviços
│       └── trabalhadores/# Fotos dos profissionais
├── config/
│   ├── conexao.php       # Configuração do banco (não versionado)
│   └── conexao.example.php # Modelo de configuração
├── uploads/              # Imagens enviadas via painel admin
├── index.php             # Página inicial
├── login.php             # Login de usuários
├── cadastro.php          # Cadastro de novos usuários
├── processar-login.php   # Processamento do login
├── processar-cadastro.php# Processamento do cadastro
├── agendamento.php       # Formulário de agendamento
├── processar-agendamento.php
├── servicos.php          # Listagem de serviços
├── profissionais.php     # Catálogo de profissionais
├── busca-profissionais.php # Busca de profissionais por categoria
├── promocao.php          # Promoções vigentes
├── sobre-nos.php         # Página institucional
├── central-ajuda.php     # Central de ajuda / FAQ
├── pagamento.php         # Página de pagamento
├── processar-pagamento.php
├── admin.php             # Painel administrativo
├── processa-servico.php  # CRUD de serviços (admin)
├── logout.php            # Encerramento de sessão
├── database.sql          # Schema e dados iniciais do banco
└── .gitignore
```

---

## Tecnologias Utilizadas

| Tecnologia | Uso |
|---|---|
| PHP | Back-end e geração de páginas dinâmicas |
| MySQL | Banco de dados relacional |
| PDO | Acesso seguro ao banco com prepared statements |
| Sessões PHP | Autenticação e controle de acesso |
| HTML5 / CSS3 | Estrutura e estilização das páginas |
| JavaScript | Validações front-end e interações dinâmicas |

---

## Como Rodar

### Pré-requisitos

- PHP 7.4 ou superior
- MySQL
- XAMPP, WAMP ou servidor local equivalente

### Configuração

1. Clone o repositório dentro da pasta pública do seu servidor (ex: `htdocs` no XAMPP):
```bash
git clone https://github.com/seu-usuario/petalas-de-beleza.git
```

2. Importe o banco de dados:
   - Abra o phpMyAdmin
   - Crie um banco chamado `petalas_de_beleza`
   - Importe o arquivo `database.sql`

3. Configure a conexão:
```bash
cp config/conexao.example.php config/conexao.php
```
Edite `config/conexao.php` com suas credenciais MySQL.

4. Inicie o servidor local (XAMPP) e acesse:
```
http://localhost/petalas-de-beleza/
```

### Acesso administrativo

Após importar o banco, use as credenciais padrão para acessar o painel admin:

- **Email:** `admin@petalasdebeleza.com`
- **Senha:** `admin123`

> ⚠️ Troque a senha após o primeiro login.

---

## Melhorias Implementadas em Relação ao Original

- Estrutura de pastas reorganizada (`assets/css`, `assets/js`, `assets/img`)
- Conexão com banco centralizada em `config/conexao.php` (sem duplicação)
- Nomes de arquivos padronizados (lowercase com hífens)
- Bug corrigido: select de serviços no agendamento usava dados errados
- Bug corrigido: query `FROM servico` corrigida para `FROM servicos`
- Removidos `echo` de debug expostos no código
- Imagens com espaços no nome renomeadas
- Schema SQL documentado em `database.sql`
- `.gitignore` configurado corretamente
