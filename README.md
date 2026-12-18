# Coletaria Express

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

## Instalação

1. Crie o banco de dados:

```sql
CREATE DATABASE bacuridi_coletaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importe o arquivo `database.sql`.

3. Edite `config/config.php` com os dados do banco.

4. Acesse o sistema pelo navegador.

## Acesso inicial

- E-mail: `admin@coletaria.local`
- Senha: `admin123`

Troque a senha após o primeiro acesso.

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
