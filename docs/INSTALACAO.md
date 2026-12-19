# Instalação e homologação — Coletaria Express

> Importação parcial, sem dados de produção. Este guia foi elaborado a partir dos arquivos presentes no repositório e descreve um ambiente novo e isolado. Não é um procedimento de atualização de uma instalação existente.

## 1. Requisitos e estrutura

- PHP 8.4 (versão usada no CI de sintaxe), PDO e pdo_mysql; valide as extensões necessárias aos módulos.
- MariaDB (10.11 usado na verificação automatizada) ou MySQL compatível, Apache com HTTPS para homologação remota.
- Git e acesso a um banco vazio dedicado, com usuário limitado a esse banco.

| Componente | Caminho |
|---|---|
| Configuração de exemplo | [config/config.example.php](../config/config.example.php) |
| Conexão | [includes/db.php](../includes/db.php) |
| Estrutura SQL | [database/schema.sql](../database/schema.sql) |
| Login | [login.php](../login.php) |
| Diretório web | raiz (com bloqueios privados obrigatórios) |

## 2. Preparar cópia e banco descartáveis

```bash
git clone https://github.com/domgaga79/coletaria.git
cd coletaria
php -v
php -m | grep -Ei 'PDO|pdo_mysql'
```

Crie um banco **vazio** no painel MySQL/cPanel ou em uma instância local dedicada a testes; crie um usuário com acesso somente a ele. Revise o schema publicado (11 tabelas). Importe, em terminal, substituindo USUARIO_TESTE e BANCO_TESTE:

```bash
mysql -u USUARIO_TESTE -p BANCO_TESTE < database/schema.sql
```

Alternativamente selecione o banco correto no phpMyAdmin e importe o mesmo arquivo. Não importe sobre tabelas existentes. O schema contém estrutura selecionada; não traz registros iniciais.

## 3. Configurar sem versionar credenciais

Na raiz do clone, somente se o destino não existir:

```bash
umask 077
cp -n config/config.example.php config/config.php
chmod 600 config/config.php
git check-ignore config/config.php
```

Edite o arquivo local e preencha DB_HOST, DB_NAME, DB_USER e DB_PASS; ajuste BASE_URL para o endereço de homologação.  Não publique senhas, dumps ou configurações reais.

## 4. Preparar administrador fictício

O schema não contém conta padrão. Em banco novo de homologação, procure primeiro um procedimento administrativo seguro próprio. Se não estiver disponível, o exemplo abaixo é compatível com as colunas declaradas para o administrador inicial. Confirme a estrutura antes de executá-lo.

Gere um hash com PHP, digitando uma senha forte exclusiva sem eco no terminal Bash:

```bash
read -rs -p 'Senha de homologacao: ' SENHA; printf '\n'
printf '%s' "$SENHA" | php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_DEFAULT), PHP_EOL;'
unset SENHA
```

No cliente SQL conectado **ao banco descartável**, substitua SUBSTITUA_PELO_HASH pelo hash gerado localmente (nunca a senha em texto puro). Troque o e-mail fictício se necessário, sem usar conta de produção.

```sql
INSERT INTO usuarios (nome, email, senha_hash, papel, ativo)
VALUES ('Administrador de teste', 'admin@example.invalid', 'SUBSTITUA_PELO_HASH', 'ADMIN', 1);
```

Não execute novamente se a conta já existir. Outras tabelas de configuração e cadastros iniciais podem exigir preparação adicional na interface; este exemplo não é um instalador completo.

## 5. Raiz web e acesso

As páginas PHP estão na raiz do projeto. Antes de usar um host HTTP, configure Apache para negar acesso direto aos diretórios `config/`, `includes/`, `database/`, `docs/`, `.git/` e aos arquivos de ambiente/logs/backup. O .htaccess original não basta para garantir isso. Valide com requisições 403/404; não use o servidor embutido do PHP para expor a raiz a terceiros (ele ignora .htaccess).

Acesse `login.php` no host de homologação somente após validar os bloqueios. Não publique a pasta .git ou a estrutura SQL.

## 6. Checklist funcional de homologação

- [ ] Acesso inicial, login incorreto, logout e restrições por perfil.
- [ ] Material, gerador, ponto de coleta e rota.
- [ ] Agendamento e pesagem por material.
- [ ] Destinação, relatórios e movimentações financeiras.
- [ ] Dados fictícios, erros de banco, responsividade e recuperação de backup.
- [ ] URLs privadas, configuração, SQL e logs inacessíveis pela web.

Verifique permissões de operador/coletor e totais de pesagem por período.

## 7. Validação contínua

O [lint PHP](https://github.com/domgaga79/coletaria/actions/workflows/php-lint.yml) verifica a sintaxe. O [workflow de schema](https://github.com/domgaga79/coletaria/actions/workflows/schema-check.yml) carrega o SQL em MariaDB descartável e verifica a lista de tabelas e ausência de usuários iniciais. Ambos não acessam produção. A execução de fluxos de negócio acima continua sendo uma etapa separada; nenhum deploy foi feito para elaborar este manual.
