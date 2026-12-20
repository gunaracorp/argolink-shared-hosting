#!/bin/bash
# ============================================================
# ARGOLINK — Auto-deploy mandiri di cPanel (tanpa klik, tanpa secrets)
# ------------------------------------------------------------
# Dipanggil oleh cPanel Cron Jobs (mis. tiap 10 menit). Script ini
# menarik update dari GitHub lalu menyalin ke public_html — logika
# yang sama persis dengan .cpanel.yml, jadi hasilnya identik dengan
# tombol "Deploy Head Commit".
#
# Pasang di cPanel → Cron Jobs (per 10 menit):
#   */10 * * * *  /bin/bash "$HOME/repositories/argolink-shared-hosting/cpanel/auto-deploy.sh" >> "$HOME/.argolink-autodeploy.log" 2>&1
#
# Catatan: ganti nama folder repo di atas bila saat Create di
# cPanel Git™ Version Control Anda memakai nama lain.
# config.php di public_html (berisi kredensial DB Anda) tidak akan
# pernah ditimpa — dibackup & dipulihkan otomatis tiap deploy.
# ============================================================
set -u
export PATH=/usr/local/bin:/usr/bin:/bin:$PATH

REPO_DIR="$(cd "$(dirname "$0")/.." && pwd)"
DEPLOYPATH="$HOME/public_html"

log(){ echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*"; }

cd "$REPO_DIR" 2>/dev/null || { log "ERROR: repo tidak ditemukan di $REPO_DIR"; exit 0; }

git fetch origin main --quiet 2>/dev/null || { log "fetch gagal (kondisi jaringan) — coba run berikutnya"; exit 0; }

LOCAL=$(git rev-parse HEAD 2>/dev/null || echo "?")
REMOTE=$(git rev-parse origin/main 2>/dev/null || echo "?")
FORCE=${FORCE_DEPLOY:-0}
# Deploy diperlukan bila: ada update di remote, ATAU public_html belum berisi
# situs (deploy pertama pada clone baru), ATAU dijalankan dengan FORCE_DEPLOY=1.
if [ "$LOCAL" = "$REMOTE" ] && [ -f "$DEPLOYPATH/index.php" ] && [ "$FORCE" != "1" ]; then
  log "ok: sudah terbaru ($LOCAL) — tidak ada aksi"
  exit 0
fi
if [ "$LOCAL" = "$REMOTE" ]; then
  log "repo sudah terbaru ($LOCAL) — deploy karena public_html kosong / FORCE=1"
else
  log "update ditemukan: $LOCAL → $REMOTE — menarik & deploy..."
  git reset --hard origin/main --quiet
fi

/bin/mkdir -p "$DEPLOYPATH"
(test -f "$DEPLOYPATH/includes/config.php" && /bin/cp -f "$DEPLOYPATH/includes/config.php" "$HOME/.argolink-config-backup.php") || true
/bin/cp -R site/. "$DEPLOYPATH"/
(test -f "$HOME/.argolink-config-backup.php" && /bin/cp -f "$HOME/.argolink-config-backup.php" "$DEPLOYPATH/includes/config.php") || true
(test -f "$DEPLOYPATH/includes/config.php" || /bin/cp -f site/includes/config.php "$DEPLOYPATH/includes/config.php") || true

log "SELESAI: live site di-update ke $REMOTE"
