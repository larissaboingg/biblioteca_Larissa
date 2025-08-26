<?php require_once __DIR__.'/../../config/db.php'; ?>
<!doctype html><html lang="pt-br"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Biblioteca CRUD</title>
<link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
  <main>
    <div class="menu">
        
      <a href="autores/create.php">
        <button class="botaoInicio">
          <h4>Autores</h4>
        </button>
      </a>

      <a href="emprestimos/create.php">
        <button class="botaoInicio">
          <h4>Emprestimos</h4>
        </button>
      </a>

      <a href="leitores/create.php">
        <button class="botaoInicio">
          <h4>Leitores</h4>
        </button>
      </a>

      <a href="livros/create.php">
        <button class="botaoInicio">
          <h4>Livros</h4>
        </button>
      </a>

    </div>
  </main>
</body>
