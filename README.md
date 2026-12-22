# Coletaria Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/coletaria/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/coletaria/actions/workflows/php-lint.yml)

**Site do projeto:** [coletaria.bacuridigital.com](https://coletaria.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

> **Escopo deste repositório:** importação inicial parcial do código-fonte. A estrutura SQL foi extraída sem dados de produção; credenciais, dados pessoais e dependências adicionais não acompanham a publicação. A instalação completa ainda precisa ser validada.

Sistema PHP/MySQL para controle de coleta seletiva, com foco em cooperativas, condomínios, empresas, escolas, pontos de entrega voluntária e operações de reciclagem.

## Módulos incluídos

- Login administrativo
- Dashboard com indicadores operacionais
- Cadastro de materiais recicláveis
- Cadastro de geradores/clientes
- Cadastro de pontos de coleta
- Cadastro de rotas
- Agendamentos de coleta
- Registro de coletas com pesagem por material
- Destinação da coleta
- Relatórios por período, material, bairro e status
- Configurações do sistema

## Requisitos

- PHP 8.1+
- MySQL 5.7+ ou MariaDB 10+
- Extensão PDO MySQL habilitada

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](docs/INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível com os requisitos do projeto.
2. Crie um banco vazio exclusivamente para teste e revise [database/schema.sql](database/schema.sql) antes de importá-lo. O arquivo contém estrutura selecionada; ajustes e dados iniciais podem ser necessários.
3. Copie `config/config.example.php` para `config/config.php` e configure as credenciais localmente. Não comite o arquivo de configuração real.
4. Configure a raiz pública conforme a estrutura da aplicação e valide autenticação, permissões e os módulos antes de qualquer implantação.
5. Crie os usuários iniciais por um procedimento administrativo seguro; não reutilize credenciais de demonstração.

## Acesso inicial

A importação não inclui contas pré-configuradas nem dados iniciais de produção. Crie usuários autorizados no ambiente de teste e defina senhas próprias.

## Estrutura sugerida de domínio

- `https://coletaria.bacuridigital.com/`

## Observação

Esta é uma primeira versão funcional, pronta para evoluir para recursos como QR Code em pontos de coleta, assinatura digital de comprovante, painel público, aplicativo de coleta, integração com WhatsApp e emissão de certificados ambientais.


## Atualização v1.1

- Adicionado favicon/ícone do Coletaria Express em SVG e PNG.
- Removida a rolagem lateral global em desktop e mobile.
- Tabelas agora viram cards responsivos no celular, evitando `min-width` forçado.
- Ajustes em formulários, cards e ações para não estourarem a largura da tela.

## Correção v1.2

- `includes/auth.php` ajustado para compatibilidade com PHP 7.4.
- Removidos `match (...)` e retorno `never`, que exigem versões mais novas do PHP.

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/coletaria/actions/workflows/schema-check.yml) verifica a importação das 11 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/coletaria/actions/workflows/auth-check.yml) verifica login, CSRF, usuário inativo, renovação de sessão, painel e logout em PHP e MariaDB descartáveis. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado.

### Painel principal

![Painel principal — coletaria](docs/screenshots/dashboard.jpg)

### Geradores de resíduos

![Geradores de resíduos — coletaria](docs/screenshots/geradores.jpg)

### Materiais recicláveis

![Materiais recicláveis — coletaria](docs/screenshots/materiais.jpg)

### Agendamentos de coleta

![Agendamentos de coleta — coletaria](docs/screenshots/agendamentos.jpg)

### Coletas e pesagens

![Coletas e pesagens — coletaria](docs/screenshots/coletas.jpg)

### Acesso de demonstração

![Acesso de demonstração — coletaria](docs/screenshots/login.jpg)

[Execução que gerou as capturas](https://github.com/domgaga79/coletaria/actions/runs/50483246545).

[Execução das telas operacionais](https://github.com/domgaga79/coletaria/actions/runs/50483933828).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
