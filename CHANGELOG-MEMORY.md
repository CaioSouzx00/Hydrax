# Otimizações de memória e desempenho

## Análise inicial

- `RelatorioController`: consultas carregavam relações em profundidade (`usuarios -> carrinhos -> itens -> produto`, fornecedor -> produtos -> itens -> carrinho) apenas para contar compras/vendas. Impacto potencial: **muito alto** conforme crescem usuários, produtos e histórico.
- `ProdutoController::buscar`: catálogo carregava todas as avaliações dos 21 produtos para mostrar somente média e contagem, além de marca. Impacto: **alto** em lojas com avaliações acumuladas; agora banco retorna apenas `AVG` e `COUNT`.
- `AdminController`: históricos de compras/produtos sem paginação; carregavam todos os registros e dados amplos. Impacto: **médio/alto** em contas com histórico longo.
- Docker: PHP-FPM sem pool de baixo consumo explícito e Redis sem limite. Impacto: **alto** na RAM total em máquinas pequenas, independente do tamanho de cada request.

## Mudanças aplicadas

- Relatórios de compras por usuário, vendas por fornecedor e vendas por produto usam agregação SQL, preservando nomes, cards e totais mostrados. Evitam hidratar itens e relações irrelevantes.
- Cards do catálogo usam `withAvg` + `withCount`; a view lê `avaliacoes_count`, sem coleção completa de avaliações.
- Históricos do admin agora paginam em 12 e selecionam apenas campos usados nos cards/itens. Isso troca uma carga inicial grande por consultas menores ao navegar pelas páginas.
- PHP: `memory_limit=192M`, cache de caminhos real `2M/600s`. Pool FPM: até 3 workers, reciclagem a cada 300 requests. Redis limitado a 64 MB com eviction LRU; cache permanece opcional no Laravel.

## Antes → depois

- Relatórios: grafo Eloquent completo em memória → poucas linhas agregadas por usuário/mês, fornecedor/mês ou produto/dia.
- Busca de produtos: até 21 coleções de avaliações → duas agregações SQL por produto e relações de marca/fornecedor necessárias aos cards.
- PHP-FPM: pool padrão sem teto local → no máximo 3 processos para limitar RAM concorrente.

## Setup leve

1. Clone o repositório e entre em `Hydrax`.
2. Copie o ambiente: `cp apps/hydrax/.env.example apps/hydrax/.env` (no PowerShell: `Copy-Item apps/hydrax/.env.example apps/hydrax/.env`). Mantenha as credenciais DB compatíveis com Compose; Redis pode ser desativado usando `CACHE_STORE=file` e `SESSION_DRIVER=file`.
3. Suba os containers: `./scripts/docker-up.sh` (PowerShell: `bash scripts/docker-up.sh`).
4. Instale e inicialize: `docker exec -it hydrax_app composer install`, `docker exec -it hydrax_app php artisan key:generate`, `docker exec -it hydrax_app php artisan migrate` e, se desejado, `docker exec -it hydrax_app php artisan db:seed`.
5. Em ambiente local, opcionalmente execute `docker exec hydrax_app php artisan config:cache`, `route:cache` e `view:cache`. Para desenvolvimento com mudanças frequentes, deixe caches de config/rotas limpos; `view:cache` é opcional.
6. Acesse `http://localhost`.

## Medição

- Dentro de um controller em ambiente local, registre temporariamente `logger()->debug('request memory', ['peak_bytes' => memory_get_peak_usage(true)]);`; remova o log após comparar requests equivalentes antes/depois.
- Para consumo de containers: `docker stats hydrax_app hydrax_mysql hydrax_redis`.
- `memory_limit` é teto de proteção, não objetivo de uso; pico real deve ser comparado com mesmo dataset e fluxo.

## Variáveis úteis

- `APP_ENV=local`, `APP_DEBUG=true` no desenvolvimento; em uso otimizado local, `APP_DEBUG=false`.
- `CACHE_STORE=file` mantém degradação sem Redis; se Redis for usado, o container aplica teto de 64 MB.
- `DB_*` conforme `.env.example`; não aumente `pm.max_children` em máquina de 4 GB sem medir o pico total de MySQL e PHP.

## Checklist de validação manual

- [ ] Catálogo com filtros, paginação, contagem e wishlist.
- [ ] Carrinho, checkout e histórico de pedidos.
- [ ] Dashboards admin e fornecedor, incluindo gráficos semanais.
- [ ] Relatórios admin: compras por usuário, vendas por fornecedor, produtos por dia.
- [ ] Upload e exibição de imagens.
- [ ] Login Google quando credenciais OAuth estiverem configuradas.
- [ ] Comparar `memory_get_peak_usage(true)` em um request típico com o mesmo volume de dados.

## Limitações conhecidas

- `/ia/buscar` continua sendo experimental e pode consumir CPU/RAM ao iniciar Python; não roda durante requests comuns. O caminho externo hardcoded permanece como limitação funcional já existente.
- Uploads continuam seguindo o fluxo e tamanho atuais para preservar compatibilidade; reduzir dimensões/comprimir exige política de imagem e validação visual do produto.
- As rotas órfãs `GET /produtos` (método `listar` inexistente, sem chamadas no código) e `GET /quiz` (view inexistente, sem referências) foram removidas após smoke test registrar HTTP 500 em ambas.
