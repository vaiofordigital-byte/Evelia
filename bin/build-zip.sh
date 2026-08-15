#!/usr/bin/env bash
#
# Build an installable Evelia theme zip at dist/evelia.zip.
#
# The zip contains exactly the theme's own files - repo-level docs and
# tooling (MIGRATION_PLAN.md, CHANGELOG.md, this bin/ folder, .git, and
# similar non-theme files) are excluded, since a real WordPress
# install only needs wp-content/themes/evelia to contain the theme
# itself.
#
# Usage: bash bin/build-zip.sh
#
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DIST_DIR="${ROOT_DIR}/dist"
STAGE_DIR="${DIST_DIR}/evelia"
ZIP_PATH="${DIST_DIR}/evelia.zip"

rm -rf "${DIST_DIR}"
mkdir -p "${STAGE_DIR}"

rsync -a "${ROOT_DIR}/" "${STAGE_DIR}/" \
	--exclude ".git" \
	--exclude ".github" \
	--exclude "dist" \
	--exclude "bin" \
	--exclude "node_modules" \
	--exclude "vendor" \
	--exclude ".gitignore" \
	--exclude "MIGRATION_PLAN.md" \
	--exclude "CHANGELOG.md" \
	--exclude "README.md"

cd "${DIST_DIR}"
zip -rq "${ZIP_PATH}" "evelia"
rm -rf "${STAGE_DIR}"

echo "Built: ${ZIP_PATH} ($(du -h "${ZIP_PATH}" | cut -f1))"
echo "Install via wp-admin: Appearance -> Themes -> Add New -> Upload Theme."
