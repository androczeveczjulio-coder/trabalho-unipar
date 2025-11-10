# Curriculo_UNIPAR

Projeto gerador de currículo para entrega da disciplina.

## Como rodar localmente

1. Coloque a pasta `curriculo_unipar` dentro do `htdocs` do XAMPP.
2. Inicie o Apache no XAMPP.
3. Acesse `http://localhost/curriculo_unipar/index.php`.

## Como subir para o GitHub (passo a passo que evita erros comuns do NetBeans)

### 1) Remover git local antigo (quando houver conflito)
Se você já tem uma pasta com um `.git` que veio de outra origem, isso pode causar conflitos.
No terminal, dentro da pasta do projeto:
```bash
rm -rf .git
```

### 2) Inicializar um novo repositório e fazer o primeiro commit
```bash
git init
git add .
git commit -m "Versão inicial - Curriculo_UNIPAR"
git branch -M main
```

### 3) Configurar o remote corretamente
Substitua `<URL_DO_REPOSITORIO>` pela URL do seu repositório no GitHub (HTTPS ou SSH).
Exemplo HTTPS:
```bash
git remote add origin https://github.com/SEU-USUARIO/SEU-REPO.git
```
ou SSH:
```bash
git remote add origin git@github.com:SEU-USUARIO/SEU-REPO.git
```

### 4) Push para o GitHub (pode exigir token)
Se usar HTTPS, crie um Personal Access Token no GitHub (com `repo` scope) e use como senha quando solicitado.
```bash
git push -u origin main
```

### Dicas para evitar o erro `index-pack failed` / `error occurred during unpacking on the remote end: index-pack failed`
- Verifique a URL do repositório (não use `user@github.com` no HTTPS).
- Se o repositório remoto estiver vazio, o `push` normalmente funciona sem problema.
- Se falhar por conexão, tente novamente ou mude de rede.
- Como alternativa, crie o repositório no GitHub e depois **faça o push a partir do terminal** (não pelo NetBeans) usando os comandos acima. Depois abra o projeto no NetBeans apontando para a pasta clonada.
- Se ainda der erro, tente clonar o repositório para uma pasta nova (`git clone`) e copie os arquivos para lá, então faça commit/push.

## Script helper (opcional)
Existe um script `fix_git.sh` que remove `.git`, inicializa e cria um remote placeholder. Edite antes de usar.
```bash
./fix_git.sh
```

## Estrutura do projeto
- `index.php` — formulário
- `gerar.php` — gera o currículo formatado
- `style/style.css` — estilos
- `js/script.js` — scripts
- `img/exemplo.png` — imagem placeholder

