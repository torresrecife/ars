# Fase 2 - Preparacao

## Objetivo
Organizar o nucleo tecnico sem alterar o comportamento funcional das telas atuais.

## Diagnostico Curto
- `index_ajax.php` concentra leitura de `$_POST`, consultas MySQL, consultas SQL Server, calculo de metas/semanas, HTML, CSS e JavaScript inline no mesmo arquivo.
- `geral_ajax.php` repete o mesmo padrao, com logica parecida de periodo, semanas, clientes, metas e agregacao.
- `js/default.js` concentra navegacao, abertura de dialogs, validacao, montagem manual de payload AJAX e callbacks de CRUD em um unico arquivo.
- Existem duplicidades de comportamento entre `index_ajax.php`, `index_ajax2.php`, `geral_ajax.php`, `geral_ajax_1.php`, `dados.php` e `dados2.php`.
- O maior custo atual nao e visual; e a mistura entre regra de negocio, transporte de dados e renderizacao.

## Proximos Alvos
1. Extrair parsing de entrada e carregamento de contexto de relatorio.
2. Isolar consultas MySQL de apoio aos relatorios.
3. Isolar montagem de consultas SQL Server por indicador/carteira.
4. Reduzir HTML inline gigante em blocos renderizaveis menores.
5. Quebrar `js/default.js` por dominio: navegacao, usuarios, semanas, clientes, andamentos, metas.

## Ordem Recomendada
1. `index_ajax.php`
2. `geral_ajax.php`
3. `js/default.js`
4. Arquivos duplicados/variantes (`index_ajax2.php`, `geral_ajax_1.php`, `dados2.php`)

## Entregas Tecnicas da Fase 2
- Criar helpers de relatorio em `inc/report_helpers.php`
- Criar funcoes de contexto para:
  - periodo atual
  - banco ativo
  - semana do mes/ano
  - layout com 4 ou 5 semanas
- Comecar a substituir consultas basicas de cabecalho/contexto antes de mexer nas consultas pesadas dos indicadores
- Manter o HTML final igual nas primeiras entregas

## Riscos
- Regras de negocio estao implicitamente espalhadas em loops e strings SQL
- Ha dependencia de encoding legado em varios pontos
- Algumas consultas SQL Server parecem ser montadas dinamicamente a partir de combinacoes de carteira, andamento e periodo

## Critério de Sucesso da Fase 2
- Relatorios continuam com a mesma saida visual
- O codigo novo passa a ter funcoes reutilizaveis para contexto e consulta
- Alteracoes futuras deixam de exigir edicao direta em arquivos monoliticos

