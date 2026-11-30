# Site Escola Higienópolis

Site institucional da Escola Higienópolis (berçário e educação infantil), feito em PHP sem banco de dados para rodar em hospedagem compartilhada.

- 16 páginas previstas na estrutura (`Design/EH _ ESTRUTURA SITE.docx`) + blog com artigos, categorias, busca e paginação.
- Identidade visual aplicada: logos originais, paleta, tipografia Axiforma e elementos gráficos de `Design/`.
- Formulários reais (matrícula, visita, contato, trabalhe conosco) com envio por SMTP.
- Textos, imagens e dados ficam em arquivos de conteúdo, separados do layout.

> **Lacunas e divergências encontradas nos materiais:** veja [docs/PENDENCIAS.md](docs/PENDENCIAS.md).

---

## 1. Requisitos da hospedagem

| Item | Mínimo |
|---|---|
| PHP | 7.4 ou superior (testado em 7.4 e 8.5) |
| Extensões PHP | `mbstring`, `openssl`, `fileinfo`, `json` (padrão na maioria das hospedagens) |
| Servidor | Apache com `mod_rewrite` (o `.htaccess` já está pronto) |
| Saída SMTP | Liberada na porta 587 (STARTTLS) ou 465 (SSL) |
| Banco de dados | Não usa |

## 2. Estrutura do projeto

```
Design/                 materiais originais (NÃO alterados)
assets-src/fotos/       fotografias-mestre usadas pelo site (sem EXIF/GPS)
tools/
  build_assets.py       gera imagens otimizadas, logos, elementos e fontes WOFF2
  empacotar.sh          gera o .zip de hospedagem em dist/
docs/PENDENCIAS.md      lacunas e divergências dos materiais
site/                   ← o site (conteúdo da pasta pública)
  index.php             controlador frontal
  .htaccess             reescrita de URL, segurança e cache
  .user.ini             limites de upload (currículo)
  assets/               css, js, fontes e imagens otimizadas
  conteudo/             ← TEXTOS E DADOS (é aqui que se edita o conteúdo)
    site.php            telefone, e-mail, endereço, redes sociais, menus, rodapé
    formularios.php     campos, rótulos e mensagens dos formulários
    paginas/*.php       textos de cada página
    blog/configuracao.php  categorias e artigos por página
    blog/artigos/*.md   artigos do blog (Markdown)
  app/                  código (bloqueado para acesso pela web)
    config.sample.php   modelo da configuração privada
    templates/          HTML das páginas
    lib/                blog, formulários, cliente SMTP
    storage/            logs técnicos, limite de envios, sessões (precisa ser gravável)
    cli/testar-smtp.php diagnóstico do SMTP
```

## 3. Instalação em hospedagem compartilhada

> ⚠️ **Não substitua o site atual sem autorização.** Para revisão, instale primeiro em um **subdomínio de homologação** (ex.: `novo.escolahigienopolis.com.br`) com `noindex => true`.

1. **Gere o pacote** (ou use o .zip já entregue em `dist/`):
   ```bash
   tools/empacotar.sh
   ```
   O .zip contém `public_html/`, `eh-config.sample.php`, este guia e as pendências.

2. **Envie os arquivos** de `public_html/` para a pasta pública do domínio/subdomínio (via gerenciador de arquivos ou FTP). Inclua os arquivos ocultos `.htaccess` e `.user.ini`.

3. **Crie a configuração privada** um nível ACIMA da pasta pública:
   - Renomeie `eh-config.sample.php` para `eh-config.php` e envie para, por exemplo, `/home/usuario/eh-config.php` (o site fica em `/home/usuario/public_html`).
   - Se a hospedagem não permitir arquivos fora da pasta pública, salve como `public_html/app/config.local.php` (a pasta `app/` é bloqueada pelo `.htaccess`).
   - Para usar outro caminho, defina a variável de ambiente `EH_CONFIG_PATH`.

4. **Permissões:** a pasta `app/storage/` e suas subpastas precisam ser graváveis pelo PHP (normalmente 755; use 775 se necessário). Os arquivos devem ficar com 644.

5. **HTTPS:** depois de instalar o certificado, descomente o bloco "HTTPS obrigatório" no `.htaccess` (ou use `'force_https' => true` na configuração).

6. **Teste:** abra o site, navegue pelas páginas e envie um formulário de teste (veja a seção 4).

### Instalação em subpasta
O site funciona em subpasta (ex.: `dominio.com.br/novo/`) sem alterar o código. Se a hospedagem exigir, descomente e ajuste `RewriteBase` no `.htaccess`.

## 4. Configuração do envio de e-mails (SMTP)

Os formulários **só mostram sucesso depois que o servidor SMTP aceita a mensagem**. Sem configuração, o site informa ao visitante que o envio não está disponível e mostra WhatsApp e e-mail da escola. Nenhuma mensagem é descartada em silêncio.

Preencha em `eh-config.php`:

```php
'app_secret' => '...valor aleatório longo...',   // php -r "echo bin2hex(random_bytes(32));"
'smtp' => [
    'host' => 'smtp.seuprovedor.com.br',
    'port' => 587,
    'encryption' => 'tls',       // 'tls' = STARTTLS (587) | 'ssl' = SMTPS (465)
    'username' => 'site@escolahigienopolis.com.br',
    'password' => '********',
    'from_email' => 'site@escolahigienopolis.com.br',
    'from_name' => 'Site Escola Higienópolis',
],
'mail' => [
    'default' => ['contato@escolahigienopolis.com.br'],
    'trabalhe' => ['direcao@escolahigienopolis.com.br'],  // opcional, por formulário
],
```

Dicas:
- Use uma caixa de e-mail do próprio domínio como remetente (`from_email`), autenticada no mesmo servidor. Isso evita que as mensagens caiam no spam. Confira se o domínio tem SPF/DKIM configurados.
- Google Workspace: `smtp.gmail.com`, porta 587, `tls`, com **senha de app**.
- Microsoft 365: `smtp.office365.com`, porta 587, `tls`.
- Hospedagens (cPanel etc.): use os dados SMTP da conta de e-mail criada no painel.
- O e-mail chega com **Reply-To** do visitante: basta responder.

**Diagnóstico** (se houver acesso SSH):
```bash
php app/cli/testar-smtp.php                      # conecta e autentica, sem enviar
php app/cli/testar-smtp.php seu@email.com.br     # envia uma mensagem de teste
```
Sem SSH, envie um formulário pelo site. Em caso de falha, o motivo técnico (sem dados pessoais) fica em `app/storage/logs/formularios.log`.

### Proteções dos formulários
- Token CSRF por sessão.
- Campo-isca (honeypot) invisível.
- Carimbo de tempo assinado (HMAC): envios em menos de 3 s ou com o formulário aberto há mais de 2 h são recusados.
- Limite de 8 envios a cada 15 min por IP (configurável em `forms`).
- Validação no navegador **e** no servidor; currículo verificado por extensão e tipo real (PDF/DOC/DOCX, até 5 MB).
- Nenhum dado pessoal é armazenado no servidor: o conteúdo vai apenas por e-mail.

### Formulário de visita
O formulário **envia uma solicitação** à escola. O site não reserva horários: a mensagem de retorno e o e-mail deixam claro que a visita só é confirmada quando a equipe entra em contato. Para agendamento automático seria necessária uma integração real de agenda, que ainda não existe.

## 5. Manutenção do conteúdo

### Editar textos
Cada página tem um arquivo em `site/conteudo/paginas/` (ex.: `bercario.php`). Altere só o texto entre aspas, sem mexer na estrutura. Use `\'` para apóstrofos dentro de aspas simples. Também é possível usar `**negrito**` e `*itálico*`.

Telefone, WhatsApp, e-mail, endereço, horário, redes sociais e menus ficam em `site/conteudo/site.php`. **Campos vazios (`''`) não aparecem no site.** Por exemplo, as redes sociais e o horário só aparecem depois de preenchidos.

### Trocar ou adicionar fotos
1. Coloque a foto original em `assets-src/fotos/` com um nome simples (ex.: `refeitorio.jpg`).
2. Gere as versões otimizadas:
   ```bash
   python3 -m venv .venv && .venv/bin/pip install pillow fonttools brotli
   .venv/bin/python tools/build_assets.py
   ```
3. Use o nome (sem extensão) no conteúdo, ex.: `'foto' => 'refeitorio'`. Para ajustar o enquadramento, use `'pos' => '50% 30%'` (horizontal e vertical) ou `foto_pos` nos cabeçalhos.

Espaços com `'foto' => null` exibem o selo "Foto em breve" até receberem uma imagem.

### Publicar um artigo no blog
Crie `site/conteudo/blog/artigos/nome-do-artigo.md` (o nome do arquivo vira o endereço):

```markdown
---
titulo: Título do artigo
titulo_seo: Título para o Google (opcional)
descricao: Resumo de 1 a 2 frases (aparece na listagem e no Google)
categoria: bercario            # bercario | desenvolvimento-infantil | rotina | familia
imagem: nome-da-foto           # opcional
imagem_alt: Descrição da imagem
data: 2026-12-15               # opcional; sem data, o artigo não mostra data
ordem: 4                        # usado para ordenar artigos sem data
publicado: sim                  # "nao" para rascunho
---
Texto do artigo...

## Subtítulo

- item de lista

[botao: AGENDE UMA VISITA](/agende-uma-visita)
```
Categorias e quantidade por página ficam em `site/conteudo/blog/configuracao.php`. A busca, as categorias, a paginação e o sitemap se atualizam sozinhos.

### Formulários
Rótulos, opções, assunto do e-mail e mensagens de sucesso ficam em `site/conteudo/formularios.php`.

### Equipe e vagas
- `site/conteudo/paginas/equipe.php` → `'membros'` (nome, cargo, foto, bio).
- `site/conteudo/paginas/trabalhe.php` → `'vagas'`.

## 6. Desenvolvimento local

```bash
cd site && php -S 127.0.0.1:8000 index.php
# abra http://127.0.0.1:8000
```
Para testar formulários localmente, crie `site/app/config.local.php` apontando para um servidor SMTP de teste. Esse arquivo está no `.gitignore`.

## 7. SEO e desempenho
- Título, descrição e imagem de compartilhamento por página (da copy), URL canônica, Open Graph, JSON-LD (`Preschool` e `BlogPosting`).
- `sitemap.xml` e `robots.txt` gerados automaticamente. Com `noindex => true`, o site inteiro fica fora dos buscadores (use em homologação).
- Imagens responsivas WebP/JPEG em 4 larguras, carregamento sob demanda, fontes WOFF2 com `font-display: swap` e cache longo para os arquivos estáticos.
- Animações respeitam a preferência "reduzir movimento" do sistema. O site funciona sem JavaScript (formulários, acordeões e navegação).
- O mapa do Google só carrega após clique, pois envolve cookies de terceiros.

## 8. Problemas comuns

| Sintoma | Causa provável |
|---|---|
| Páginas internas dão 404 | `mod_rewrite` desativado ou `.htaccess` não enviado. Em subpasta, ajuste `RewriteBase`. |
| "envio pelo site está temporariamente indisponível" | SMTP não configurado ou `eh-config.php` não encontrado. |
| "Não conseguimos enviar sua mensagem agora" | Falha no SMTP. Veja `app/storage/logs/formularios.log`. |
| "Sua sessão expirou" | Página aberta há muito tempo ou cookies bloqueados. Recarregue a página. |
| Currículo grande é recusado | Limites `upload_max_filesize`/`post_max_size` do PHP. O `.user.ini` sobe para 8 MB/10 MB onde a hospedagem permitir. |
