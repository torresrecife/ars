# Relatos internos de problemas

O ARS possui um módulo interno para registrar problemas encontrados pelos usuários autenticados. O fluxo aceita descrição, passos para reproduzir, prioridade e uma imagem capturada pelo navegador ou anexada manualmente.

## Acesso

- Usuários autenticados acessam `reportar-problema` pelo botão no topo do sistema.
- Usuários administrativos acessam `admin/relatos` para filtrar, consultar e atualizar o status.
- Os relatos são filtrados pela origem definida em `BUG_REPORT_SOURCE`, cujo padrão no ARS é `ARS`.

## Reutilização no Petição Fácil

O armazenamento usa a tabela `bug_reports` e mantém a origem em cada registro. A integração com o Petição Fácil deve preservar a separação de dados definindo `BUG_REPORT_SOURCE=PETICAO_FACIL` e usando seu próprio fluxo de autenticação. Não se deve compartilhar a sessão, a tabela de usuários ou permissões entre os dois projetos.

A captura de tela depende da permissão do navegador (`getDisplayMedia`). Quando essa permissão não estiver disponível, o formulário oferece o upload manual de uma imagem.
