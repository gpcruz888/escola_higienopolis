#!/usr/bin/env bash
# Gera o pacote de hospedagem: dist/escola-higienopolis-site-AAAAMMDD.zip
#   public_html/            -> conteúdo a enviar para a pasta pública do domínio
#   eh-config.sample.php    -> modelo da configuração privada (fica FORA da pasta pública)
#   LEIA-ME-INSTALACAO.md   -> instruções
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
STAMP="$(date +%Y%m%d)"
WORK="$(mktemp -d)"
PKG="$WORK/escola-higienopolis-site"
mkdir -p "$PKG/public_html" "$ROOT/dist"

rsync -a \
  --exclude '.DS_Store' \
  --exclude 'app/config.local.php' \
  --exclude 'app/storage/logs/*' --exclude 'app/storage/ratelimit/*' --exclude 'app/storage/sessions/*' \
  --include 'app/storage/**/.gitkeep' \
  "$ROOT/site/" "$PKG/public_html/"

cp "$ROOT/site/app/config.sample.php" "$PKG/eh-config.sample.php"
cp "$ROOT/README.md" "$PKG/LEIA-ME-INSTALACAO.md"
cp "$ROOT/docs/PENDENCIAS.md" "$PKG/PENDENCIAS.md"

# verificação: nenhuma credencial no pacote
if grep -rqs "config.local" "$PKG/public_html/app" --include='config.local.php'; then echo "config.local.php encontrado no pacote" >&2; exit 1; fi

OUT="$ROOT/dist/escola-higienopolis-site-$STAMP.zip"
rm -f "$OUT"
(cd "$WORK" && zip -qr -X "$OUT" escola-higienopolis-site)
rm -rf "$WORK"
echo "Pacote gerado: $OUT ($(du -h "$OUT" | cut -f1))"
