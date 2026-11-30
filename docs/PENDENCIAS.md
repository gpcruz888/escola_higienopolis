# Pendências, lacunas e divergências

Levantamento feito sobre a pasta `Design/` (copy, briefing, estrutura, apresentação de identidade, logos, elementos e fontes).
Os itens abaixo **não foram inventados no site**: ficaram em branco, foram ocultados, receberam um marcador visível ("Foto em breve") ou usam material equivalente do próprio acervo, como indicado.

---

## 1. Divergências que precisam de decisão

| # | Divergência | Onde | O que o site usa hoje |
|---|---|---|---|
| D1 | **Ano de fundação:** a copy diz "Fundada em 1983" (Home) e "fundada no final de 1983" (Sobre nós). O **selo do logo** diz **"DESDE 1984"**. | `copy paginas/01. HOME`, `02. SOBRE NÓS`, `LOGO (1).png` | 1983 (texto da copy). O selo é exibido como foi entregue, sem alteração. Confirmar qual ano vale. |
| D2 | **E-mail:** o briefing traz `direcao@escolahigienopolis.com.br`. A copy (Home e Matrículas) traz `contato@escolahigienopolis.com.br`. | BRIEFING × copy | `contato@` como e-mail público. `direcao@` pode ser usado como destinatário dos formulários (configuração privada). |
| D3 | **"Vagas abertas para 2026"** (Home) × "vagas disponíveis para o **próximo ano letivo**" (Matrículas). Hoje é novembro de 2026, então o "próximo ano letivo" seria 2027. | `01. HOME`, `MATRÍCULAS` | Texto mantido como está na copy. Pode ser alterado em `conteudo/paginas/home.php`. |
| D4 | **Atividades Extras:** a estrutura indica "Artes · música · esporte", mas a copy lista Ballet, Natação, Judô, Capoeira e Curso de Férias. | ESTRUTURA × `07. ATIVIDADES EXTRAS` | Copy. |
| D5 | **Infraestrutura:** a descrição de SEO cita "auditório, splash park, tanque de areia", mas a página só descreve Parque, Refeitório, Sala de estimulação, Sala do sono, Solarium e Biblioteca. "Sobre nós" cita auditório e refeitório. | `03. INFRAESTRUTURA` | Descrição de SEO mantida como aprovada. Os espaços sem texto não foram criados. Confirmar se splash park, tanque de areia e auditório devem ganhar cards. |
| D6 | **Paleta:** no PDF, os blocos de cor aparecem em tons diferentes dos HEX indicados (ex.: #AD0E0A aparece como ~#9E251A). Os PNG de elementos usam exatamente os HEX declarados. O logo usa um vermelho ligeiramente diferente (#AC1917). | `Higienopolis_Apresentação_02.pdf` | HEX declarados (#AD0E0A, #EB7038, #FFAF00, #785B7B, #FF555D, #FFFFFF). A diferença do PDF é de perfil de cor. Logos usados sem alteração. |
| D7 | **Parcerias:** o briefing cita parceria com a "Red Baloon". A copy da Home fala apenas em "instituições renomadas", e Atividades Extras cita a Escola Mundo Azul (natação). | BRIEFING × copy | Somente o que está na copy. Confirmar se as parcerias devem ser nomeadas. |
| D8 | **Imagem do artigo "Adaptação ao berçário":** a imagem indicada parece ser ilustrativa ou gerada, e não uma foto da escola. | `BLOG 1` | Usada como indicada. Confirmar uso. |

## 2. Fotografias inacessíveis

As fotos estão referenciadas na copy por links do Google Drive (não estão na pasta `Design/`). **11 de 25** puderam ser baixadas e foram usadas. **14 links retornam "404 – não encontrado"** (arquivo removido ou sem compartilhamento público), e a pasta de fotos da equipe também está inacessível.

| Página / seção | Link (ID do arquivo) | Solução provisória |
|---|---|---|
| Home – Vagas abertas | `1XvHSWE1H7gwThlQl0SXQlChAmd-omqaa` | Foto do parque (escalada) do acervo |
| Sobre nós – Nossa equipe | pasta `1Gyj-3LRPR4pl-hMN_NXzW0k5NvQj_WZs` | Foto professora + crianças no parque |
| Sobre nós – Infraestrutura | `1eexZSrcR3CuncqGlEzayGFPSda2dkhp0` | Foto da biblioteca |
| Infraestrutura – topo | `1cdSWOPULslYxEuEi8C7Njc5AWi3i8AXh` | Foto de crianças no parque |
| Infraestrutura – Parque | `1XZuog6jtivrkq6czJK1Abb3UriVqvomc` | Foto do parque (escalada) do acervo |
| Infraestrutura – Refeitório | `1SxRmg-Pwt9X9Sslxwu_SJ6VVKDb2CvDA` | **"Foto em breve"** (sem foto equivalente) |
| Infraestrutura – Sala de estimulação | `1p4kxJaJ5VvTLlGsZ03kPT7aJlmeli8I3` | **"Foto em breve"** |
| Infraestrutura – Sala do sono | `1Tyrv46-pUxeSacPE5NCUBwdS2fL4RKZD` | **"Foto em breve"** |
| Berçário – topo | `1VyW7a5Xjn0Tl4BqYFhxFF3ojE8HFVI6L` | Foto do solarium (espaço do berçário) |
| Educação Infantil – topo | `1gf972nlAoO1M4onJsTOYX8YeeTfsnyvO` | Foto professora + crianças |
| Educação Infantil – galeria (4) | `1H19EK_AkI3aUeSJVSDhIiMBRflbQIxPU`, `1Q9D_1d3qpYOLhGhzp7fNR0EdVSp1JksQ`, `1yIPLfKbnKNb7VKstXGyhSRvHrr8BfLsa`, `1dR90Do32xJ4DSpLWW2GFYKb-9g1auTyz` | Fotos do acervo (parque, movimento, artes, biblioteca) |
| Blog – Desenvolvimento infantil | `1oMU9qUjILWGDz82WftuPh8y0O5NHW6SC` | Foto professora + crianças |

Também não há foto de: Natação, Judô, Curso de Férias (a copy não indica imagem) e do card "Berçário" na Home (usa composição gráfica da marca).

**Ação:** liberar o compartilhamento desses arquivos ("qualquer pessoa com o link") ou enviá-los diretamente. A troca é feita conforme o README, seção 5.

Fotos obtidas e onde estão: `assets-src/fotos/` (masters sem metadados de localização). A foto histórica teve o rodapé "Scanned with CamScanner" recortado.

## 3. Conteúdo ausente nos materiais

| Item | Situação no site | Onde preencher |
|---|---|---|
| Horário de atendimento (estrutura pede "Contato: endereço · mapa · **horários**") | Oculto até ser preenchido | `conteudo/site.php` → `horario_atendimento` |
| URLs do Instagram, Facebook e LinkedIn (citados na Home) | Ícones ocultos até haver URL | `conteudo/site.php` → `redes` |
| Depoimentos (estrutura da Home: "Hero · diferenciais · **depoimentos** · CTA") | Seção não criada (não há depoimentos) | Enviar depoimentos autorizados |
| Nossa equipe: nomes, cargos, fotos | Página com o texto aprovado da copy, sem membros fictícios | `conteudo/paginas/equipe.php` → `membros` |
| Trabalhe conosco: texto de cultura e vagas | Usa apenas trechos aprovados (equipe e valores do briefing) e um aviso de banco de talentos | `conteudo/paginas/trabalhe.php` |
| Matrículas: "documentos" (citado na estrutura) | Não exibido | Enviar lista de documentos |
| Política de Privacidade | **Minuta técnica** que descreve o que o site realmente faz. Falta revisão jurídica, razão social, CNPJ e encarregado (DPO) | `conteudo/paginas/privacidade.php` |
| Página Filosofia | Montada com "Nossa filosofia educacional" (Sobre nós) e propósito, missão e valores do **briefing** | Validar |
| Página Agende uma visita / Contato | Sem copy própria: reaproveitam as chamadas "Venha nos conhecer" e "Prefere falar com a gente agora?" | Validar |
| Datas dos artigos do blog | Não exibidas (não informadas) | Campo `data:` em cada `.md` |
| Texto alternativo das fotos | Descrições objetivas do que aparece na foto | Revisar se desejar |

## 4. Itens criados para a interface (validar)

Itens que não constam na copy, mas são necessários para os formulários e filtros funcionarem:

- Opções de **dias** (Segunda a Sexta) e **horários** (Manhã, Tarde, Indiferente) nos formulários de matrícula e visita.
- **Assuntos** do formulário de contato e **áreas** do Trabalhe conosco.
- Agrupamento dos **filtros da Infraestrutura** ("Ao ar livre", "Para os bebês", "Convivência e aprendizagem"), derivado das descrições da copy.
- **Categorias do blog:** Berçário, Desenvolvimento infantil, Rotina e Família (da estrutura). A categoria "Rotina" ainda não tem artigos.
- Microtextos de interface (mensagens de erro, sucesso e avisos).

Todos ficam em `conteudo/` e podem ser alterados sem mexer no código.

## 5. Configuração pendente para publicação

- [ ] Credenciais SMTP e destinatários (`eh-config.php`, ver README seção 4). Até isso ser feito, os formulários informam que o envio está indisponível e mostram o WhatsApp.
- [ ] `app_secret` aleatório.
- [ ] URL definitiva (`site.url`) e HTTPS.
- [ ] Ambiente de homologação com `noindex => true`, **sem substituir o site atual** até a autorização.
- [ ] **Licença da fonte Axiforma (Kastelov):** confirmar se a licença cobre uso como webfont (incorporação em site). Os arquivos foram convertidos para WOFF2 a partir dos OTF entregues.
