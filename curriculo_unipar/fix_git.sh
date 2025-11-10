#!/bin/bash
# USO: edite a variável REMOTE antes de executar
REMOTE="https://github.com/SEU-USUARIO/SEU-REPO.git"
echo "Removendo .git (se existir)..."
rm -rf .git
echo "Inicializando novo repositório..."
git init
git add .
git commit -m "Versão inicial - Curriculo_UNIPAR"
git branch -M main
git remote add origin "$REMOTE"
echo "Pronto. Agora faça: git push -u origin main"
